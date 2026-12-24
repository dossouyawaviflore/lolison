<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function getAvailableStock(Product $product): int
    {
        if ($product->stock_managed_by_batches) {
            return (int) $product->batches()->available()->notExpired()->sum('quantity_remaining');
        }

        $stock = (int) $product->stock;
        $reserved = (int) $product->reserved_stock;
        if ($reserved > $stock) {
            $reserved = $stock;
        }

        return max(0, $stock - $reserved);
    }

    public function hasExpiredAvailableStock(Product $product): bool
    {
        if (! $product->manage_stock) {
            return false;
        }

        return $product->batches()->expired()->available()->exists();
    }

    public function ensureBatchTracking(Product $product): void
    {
        if ($product->batches()->exists()) {
            if (! $product->stock_managed_by_batches) {
                $product->forceFill(['stock_managed_by_batches' => true])->save();
            }
            return;
        }

        if ((int) $product->stock > 0) {
            DB::transaction(function () use ($product) {
                $product = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();
                if ($product->batches()->exists()) {
                    $product->forceFill(['stock_managed_by_batches' => true])->save();
                    return;
                }
                $batch = $product->batches()->create([
                    'batch_number' => 'LEGACY-' . ($product->code ?? $product->sku ?? $product->id) . '-' . $product->id . '-' . now()->format('YmdHis'),
                    'received_at' => now()->toDateString(),
                    'expiration_date' => null,
                    'quantity_initial' => (int) $product->stock,
                    'quantity_remaining' => (int) $product->stock,
                    'is_legacy' => true,
                ]);

                $this->logMovement($product, $batch->id, StockMovement::TYPE_IN, (int) $product->stock, 0, (int) $product->stock, 'Initialisation automatique des lots', 'Migration automatique');
                $product->forceFill(['stock_managed_by_batches' => true])->save();
            });
        }
    }

    public function addStock(Product $product, int $quantity, array $batchData = [], ?string $reason = null, ?string $note = null): ProductBatch
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('La quantité doit être supérieure à 0.');
        }

        return DB::transaction(function () use ($product, $quantity, $batchData, $reason, $note) {
            $product = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();
            $this->ensureBatchTracking($product);

            $batchNumber = trim((string) ($batchData['batch_number'] ?? '')) ?: ('LOT-' . strtoupper(uniqid()));
            $expirationDate = $batchData['expiration_date'] ?? null;

            if ($expirationDate) {
                $product->forceFill(['has_expiration' => true])->save();
            }

            $existing = $product->batches()->where('batch_number', $batchNumber)->lockForUpdate()->first();

            if ($existing) {
                $before = (int) $existing->quantity_remaining;
                $existing->quantity_remaining = $before + $quantity;
                $existing->quantity_initial = (int) $existing->quantity_initial + $quantity;
                $existing->received_at = $existing->received_at ?? ($batchData['received_at'] ?? now()->toDateString());
                if ($expirationDate) {
                    $existing->expiration_date = $expirationDate;
                }
                if (isset($batchData['purchase_cost']) && $batchData['purchase_cost'] !== '') {
                    $existing->purchase_cost = $batchData['purchase_cost'];
                }
                if (! empty($batchData['supplier'])) {
                    $existing->supplier = $batchData['supplier'];
                }
                $existing->save();

                $this->logMovement($product, $existing->id, StockMovement::TYPE_IN, $quantity, $before, $before + $quantity, $reason ?? 'Entrée en stock', $note);
                $this->syncGlobalStock($product);

                return $existing->fresh();
            }

            $batch = $product->batches()->create([
                'batch_number' => $batchNumber,
                'received_at' => $batchData['received_at'] ?? now()->toDateString(),
                'expiration_date' => $expirationDate,
                'quantity_initial' => $quantity,
                'quantity_remaining' => $quantity,
                'purchase_cost' => $batchData['purchase_cost'] ?? null,
                'supplier' => $batchData['supplier'] ?? null,
                'is_legacy' => false,
            ]);

            $this->logMovement($product, $batch->id, StockMovement::TYPE_IN, $quantity, 0, $quantity, $reason ?? 'Entrée en stock', $note);
            $product->forceFill(['stock_managed_by_batches' => true])->save();
            $this->syncGlobalStock($product);

            return $batch;
        });
    }

    public function adjustStock(Product $product, ProductBatch $batch, int $delta, string $reason): void
    {
        if (trim($reason) === '') {
            throw new \InvalidArgumentException('Un motif est obligatoire pour une correction de stock.');
        }

        DB::transaction(function () use ($product, $batch, $delta, $reason) {
            $product = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();
            $batch = ProductBatch::where('id', $batch->id)->lockForUpdate()->firstOrFail();

            if ($batch->product_id !== $product->id) {
                throw new \InvalidArgumentException('Ce lot n\'appartient pas à ce produit.');
            }

            $before = (int) $batch->quantity_remaining;
            $after = $before + $delta;

            if ($after < 0) {
                throw new \InvalidArgumentException('La correction ne peut pas rendre le stock négatif.');
            }

            $batch->quantity_remaining = $after;
            $batch->save();

            $this->logMovement($product, $batch->id, StockMovement::TYPE_ADJUSTMENT, $delta, $before, $after, 'Correction de stock', $reason);
            $this->syncGlobalStock($product);
        });
    }

    public function deductForOrder(Order $order): bool
    {
        if ($order->getAttribute('stock_deducted_at')) {
            return false;
        }

        return DB::transaction(function () use ($order) {
            $order = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if ($order->getAttribute('stock_deducted_at')) {
                return false;
            }

            $order->loadMissing(['items.product']);

            foreach ($order->items as $item) {
                $product = Product::where('id', $item->product_id)->lockForUpdate()->first();
                if (! $product || ! $product->manage_stock) {
                    continue;
                }

                if ($this->hasExpiredAvailableStock($product)) {
                    throw new \RuntimeException('Impossible de déduire le stock : ce produit possède encore des lots expirés disponibles. Veuillez les retirer ou les corriger.');
                }

                $available = $this->getAvailableStock($product);
                if ($available < $item->quantity) {
                    throw new \RuntimeException('Stock insuffisant pour ' . $product->name . '. Disponible: ' . $available . ', demandé: ' . $item->quantity);
                }

                if ($product->stock_managed_by_batches || $product->batches()->exists()) {
                    $this->ensureBatchTracking($product);
                    $this->deductByFefo($product, $order, $item);
                } else {
                    $before = (int) $product->stock;
                    $after = max(0, $before - (int) $item->quantity);
                    $product->forceFill(['stock' => $after])->save();
                    $this->logMovement($product, null, StockMovement::TYPE_OUT, (int) $item->quantity, $before, $after, 'Sortie commande', 'Commande ' . $order->order_number, $order->id);
                }
            }

            $order->forceFill(['stock_deducted_at' => now()])->save();

            return true;
        });
    }

    public function deductByFefo(Product $product, Order $order, OrderItem $item): void
    {
        $remaining = (int) $item->quantity;

        $batches = $product->batches()
            ->where('quantity_remaining', '>', 0)
            ->notExpired()
            ->orderByRaw('CASE WHEN expiration_date IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('expiration_date', 'asc')
            ->orderBy('id', 'asc')
            ->lockForUpdate()
            ->get();

        foreach ($batches as $batch) {
            if ($remaining <= 0) {
                break;
            }

            $take = min($remaining, (int) $batch->quantity_remaining);
            $before = (int) $batch->quantity_remaining;
            $after = $before - $take;
            $batch->forceFill(['quantity_remaining' => $after])->save();

            $item->batches()->create([
                'product_batch_id' => $batch->id,
                'quantity' => $take,
            ]);

            $this->logMovement($product, $batch->id, StockMovement::TYPE_OUT, $take, $before, $after, 'Sortie FEFO', 'Commande ' . $order->order_number, $order->id);
            $remaining -= $take;
        }

        if ($remaining > 0) {
            throw new \RuntimeException('Impossible d\'affecter les lots pour ' . $product->name . ' (' . $remaining . ' unité(s) non affectée(s)).');
        }

        $this->syncGlobalStock($product);
    }

    public function releaseForOrder(Order $order): bool
    {
        return DB::transaction(function () use ($order) {
            $order = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if (! $order->getAttribute('stock_deducted_at')) {
                return false;
            }

            $order->loadMissing(['items.product', 'items.batches.batch']);

            foreach ($order->items as $item) {
                $product = Product::where('id', $item->product_id)->lockForUpdate()->first();
                if (! $product) {
                    continue;
                }

                if ($item->batches()->exists()) {
                    foreach ($item->batches as $assignment) {
                        $batch = $assignment->batch ? ProductBatch::where('id', $assignment->batch->id)->lockForUpdate()->first() : null;
                        if ($batch) {
                            $before = (int) $batch->quantity_remaining;
                            $after = $before + (int) $assignment->quantity;
                            $batch->forceFill(['quantity_remaining' => $after])->save();
                            $this->logMovement($product, $batch->id, StockMovement::TYPE_RELEASE, (int) $assignment->quantity, $before, $after, 'Libération lot (annulation)', 'Commande ' . $order->order_number, $order->id);
                        }
                    }
                    $item->batches()->delete();
                    $this->syncGlobalStock($product);
                } elseif ($product->manage_stock) {
                    $before = (int) $product->stock;
                    $after = $before + (int) $item->quantity;
                    $product->forceFill(['stock' => $after])->save();
                    $this->logMovement($product, null, StockMovement::TYPE_RELEASE, (int) $item->quantity, $before, $after, 'Libération stock (annulation)', 'Commande ' . $order->order_number, $order->id);
                }
            }

            $order->forceFill(['stock_deducted_at' => null])->save();

            return true;
        });
    }

    public function syncGlobalStock(Product $product): void
    {
        if (! $product->stock_managed_by_batches && ! $product->batches()->exists()) {
            return;
        }

        $total = (int) $product->batches()->sum('quantity_remaining');
        $product->forceFill(['stock' => $total, 'stock_managed_by_batches' => true])->save();
    }

    protected function logMovement(Product $product, ?int $batchId, string $type, int $quantity, int $before, int $after, string $reason, ?string $note = null, ?int $orderId = null): void
    {
        StockMovement::create([
            'product_id' => $product->id,
            'product_batch_id' => $batchId,
            'order_id' => $orderId,
            'user_id' => Auth::id(),
            'type' => $type,
            'quantity' => $quantity,
            'quantity_before' => $before,
            'quantity_after' => $after,
            'reason' => $reason,
            'note' => $note,
        ]);
    }
}
