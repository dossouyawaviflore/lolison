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
            return (int) $product->batches()
                ->available()
                ->notExpired()
                ->sum('quantity_remaining');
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

        if ($product->stock_managed_by_batches) {
            return $product->batches()->expired()->available()->exists();
        }

        return false;
    }

    public function ensureBatchTracking(Product $product): void
    {
        if ($product->batches()->exists()) {
            $product->forceFill(['stock_managed_by_batches' => true])->save();
            return;
        }

        if ((int) $product->stock > 0) {
            DB::transaction(function () use ($product) {
                $batch = $product->batches()->create([
                    'batch_number' => 'LEGACY-' . $product->sku . '-' . $product->id . '-' . now()->format('YmdHis'),
                    'received_at' => now()->toDateString(),
                    'expiration_date' => null,
                    'quantity_initial' => (int) $product->stock,
                    'quantity_remaining' => (int) $product->stock,
                    'is_legacy' => true,
                ]);

                $this->logMovement($product, $batch->id, 'in', (int) $product->stock, 0, (int) $product->stock, 'Initialisation automatique des lots', 'Migration automatique');
            });

            $product->forceFill(['stock_managed_by_batches' => true])->save();
        }
    }

    public function addStock(Product $product, int $quantity, array $batchData = [], ?string $reason = null, ?string $note = null): ProductBatch
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('La quantite doit etre superieure a 0.');
        }

        return DB::transaction(function () use ($product, $quantity, $batchData, $reason, $note) {
            $product = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();
            $this->ensureBatchTracking($product);

            $batchNumber = $batchData['batch_number'] ?? ('LOT-' . strtoupper(uniqid()));
            $expirationDate = $batchData['expiration_date'] ?? null;

            if ($expirationDate) {
                $product->forceFill(['has_expiration' => true])->save();
            }

            $existing = $product->batches()->where('batch_number', $batchNumber)->first();

            if ($existing) {
                $before = (int) $existing->quantity_remaining;
                $existing->increment('quantity_remaining', $quantity);
                $existing->quantity_initial = $existing->quantity_initial + $quantity;
                $existing->received_at = $existing->received_at ?? ($batchData['received_at'] ?? now()->toDateString());
                if ($expirationDate) {
                    $existing->expiration_date = $expirationDate;
                }
                if (! empty($batchData['purchase_cost'])) {
                    $existing->purchase_cost = $batchData['purchase_cost'];
                }
                if (! empty($batchData['supplier'])) {
                    $existing->supplier = $batchData['supplier'];
                }
                $existing->save();

                $this->logMovement($product, $existing->id, 'in', $quantity, $before, $before + $quantity, $reason ?? 'Entree en stock', $note);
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

            $this->logMovement($product, $batch->id, 'in', $quantity, 0, $quantity, $reason ?? 'Entree en stock', $note);
            $this->syncGlobalStock($product);

            return $batch;
        });
    }

    public function adjustStock(Product $product, ProductBatch $batch, int $delta, string $reason): void
    {
        if ($reason === '') {
            throw new \InvalidArgumentException('Un motif est obligatoire pour une correction de stock.');
        }

        DB::transaction(function () use ($product, $batch, $delta, $reason) {
            $product = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();
            $batch = ProductBatch::where('id', $batch->id)->lockForUpdate()->firstOrFail();

            if ($batch->product_id !== $product->id) {
                throw new \InvalidArgumentException('Ce lot n\'appartient pas a ce produit.');
            }

            $before = (int) $batch->quantity_remaining;
            $after = $before + $delta;

            if ($after < 0) {
                throw new \InvalidArgumentException('La correction ne peut pas rendre le stock negatif.');
            }

            $batch->quantity_remaining = $after;
            $batch->save();

            $this->logMovement($product, $batch->id, 'adjustment', $delta, $before, $after, 'Correction de stock', $reason);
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
                    throw new \Exception('Impossible de deduire le stock : ce produit possede encore des lots expirés disponibles. Veuillez les retirer ou les corriger.');
                }

                $available = $this->getAvailableStock($product);

                if ($available < $item->quantity) {
                    throw new \Exception('Stock insuffisant pour ' . $product->name . '. Disponible: ' . $available . ', demande: ' . $item->quantity);
                }

                if ($product->stock_managed_by_batches || $product->batches()->exists()) {
                    $this->deductByFefo($product, $order, $item);
                } else {
                    $before = (int) $product->stock;
                    $product->decrement('stock', $item->quantity);
                    $product->refresh();
                    $this->logMovement($product, null, 'out', $item->quantity, $before, (int) $product->stock, 'Sortie commande', 'Commande ' . $order->order_number);
                    if ($product->reserved_stock >= $item->quantity) {
                        $product->decrement('reserved_stock', $item->quantity);
                    }
                }
            }

            $order->forceFill(['stock_deducted_at' => now()])->save();

            return true;
        });
    }

    public function deductByFefo(Product $product, Order $order, OrderItem $item): void
    {
        $remaining = $item->quantity;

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
            $batch->quantity_remaining = $before - $take;
            $batch->save();

            $item->batches()->create([
                'product_batch_id' => $batch->id,
                'quantity' => $take,
            ]);

            $this->logMovement($product, $batch->id, 'out', $take, $before, $before - $take, 'Sortie FEFO', 'Commande ' . $order->order_number);
            $remaining -= $take;
        }

        if ($remaining > 0) {
            throw new \Exception('Impossible d\'affecter les lots pour ' . $product->name . ' (' . $remaining . ' unite(s) non affectee(s)).');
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
                            $batch->quantity_remaining = $before + (int) $assignment->quantity;
                            $batch->save();
                            $this->logMovement($product, $batch->id, 'release', (int) $assignment->quantity, $before, $before + (int) $assignment->quantity, 'Liberation lot (annulation)', 'Commande ' . $order->order_number);
                        }
                    }
                    $item->batches()->delete();
                } elseif ($product->manage_stock) {
                    $before = (int) $product->stock;
                    $product->increment('stock', $item->quantity);
                    $product->refresh();
                    $this->logMovement($product, null, 'release', $item->quantity, $before, (int) $product->stock, 'Liberation stock (annulation)', 'Commande ' . $order->order_number);
                    if ((int) $product->reserved_stock < (int) $item->quantity) {
                        $product->reserved_stock = max(0, (int) $product->reserved_stock - (int) $item->quantity);
                        $product->save();
                    } else {
                        $product->decrement('reserved_stock', $item->quantity);
                    }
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

    protected function logMovement(Product $product, ?int $batchId, string $type, int $quantity, int $before, int $after, string $reason, ?string $note = null): void
    {
        StockMovement::create([
            'product_id' => $product->id,
            'product_batch_id' => $batchId,
            'order_id' => null,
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
