<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItemBatch;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $productId = $request->integer('product_id') ?: null;
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $products = Product::orderBy('name')->get(['id', 'name', 'sku']);

        $movements = StockMovement::with([
            'product:id,name,sku,price,sale_price,sale_starts_at,sale_ends_at',
            'batch:id,product_id,batch_number,received_at,purchase_cost',
        ])
            ->orderBy('product_id')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $orderNumbers = $movements
            ->map(fn (StockMovement $movement) => $this->extractOrderNumber($movement->note))
            ->filter()
            ->unique()
            ->values();

        $orders = Order::whereIn('order_number', $orderNumbers)
            ->get(['id', 'order_number', 'created_at'])
            ->keyBy('order_number');

        $salePrices = $this->salePriceLookup($orderNumbers);

        $events = [];

        foreach ($movements as $movement) {
            $orderNumber = $this->extractOrderNumber($movement->note);
            $order = $orderNumber ? $orders->get($orderNumber) : null;
            $batch = $movement->batch;

            $date = $this->operationDate($movement, $batch, $order);
            $type = $movement->type;
            $quantity = (int) $movement->quantity;

            $delta = match ($type) {
                StockMovement::TYPE_IN,
                StockMovement::TYPE_RETURN,
                StockMovement::TYPE_RELEASE => $quantity,
                StockMovement::TYPE_OUT => -$quantity,
                StockMovement::TYPE_ADJUSTMENT => $quantity,
                default => 0,
            };

            $purchased = in_array($type, [StockMovement::TYPE_IN, StockMovement::TYPE_RETURN], true)
                ? $quantity
                : 0;

            $sold = $type === StockMovement::TYPE_OUT ? $quantity : 0;

            $unitCost = $batch?->purchase_cost !== null ? (float) $batch->purchase_cost : null;
            $unitPrice = $this->resolveUnitPrice($movement, $orderNumber, $batch, $salePrices);

            $events[] = [
                'product_id' => $movement->product_id,
                'product' => $movement->product?->name ?? 'Produit supprimé',
                'sku' => $movement->product?->sku,
                'date' => $date,
                'sort' => $date->timestamp * 100000 + $movement->id,
                'movement_id' => $movement->id,
                'reference' => $orderNumber ?: ($batch?->batch_number ?: 'MVT-' . $movement->id),
                'delta' => $delta,
                'purchased' => $purchased,
                'sold' => $sold,
                'unit_cost' => $unitCost,
                'unit_price' => $unitPrice,
                'type' => $type,
                'reason' => $movement->reason,
                'note' => $movement->note,
            ];
        }

        $events = collect($events)
            ->sortBy([['product_id', 'asc'], ['sort', 'asc']])
            ->values();

        $running = [];
        $rows = [];

        foreach ($events as $event) {
            $productKey = $event['product_id'];
            $initial = $running[$productKey] ?? 0;
            $base = $initial + $event['purchased'];
            $final = $initial + $event['delta'];
            $running[$productKey] = $final;

            $unitCost = $event['unit_cost'];
            $unitPrice = $event['unit_price'];

            $rows[] = [
                ...$event,
                'stock_initial' => $initial,
                'stock_base' => $base,
                'total_cost' => $unitCost !== null ? $unitCost * $event['purchased'] : null,
                'revenue' => $unitPrice !== null ? $unitPrice * $event['sold'] : null,
                'margin' => $unitCost !== null && $unitPrice !== null
                    ? ($unitPrice - $unitCost) * $event['sold']
                    : null,
                'stock_final' => $final,
                'observation' => $this->observation($event),
            ];
        }

        $rows = collect($rows);

        if ($productId) {
            $rows = $rows->where('product_id', $productId);
        }

        if ($search !== '') {
            $needle = mb_strtolower($search);

            $rows = $rows->filter(function (array $row) use ($needle) {
                return str_contains(mb_strtolower($row['product']), $needle)
                    || str_contains(mb_strtolower((string) $row['sku']), $needle)
                    || str_contains(mb_strtolower((string) $row['reference']), $needle)
                    || str_contains(mb_strtolower((string) $row['observation']), $needle);
            });
        }

        if ($dateFrom) {
            $rows = $rows->filter(fn (array $row) => $row['date']->toDateString() >= $dateFrom);
        }

        if ($dateTo) {
            $rows = $rows->filter(fn (array $row) => $row['date']->toDateString() <= $dateTo);
        }

        $rows = $rows->values();

        $totals = [
            'purchased' => (int) $rows->sum('purchased'),
            'total_cost' => (float) $rows->sum(fn (array $row) => $row['total_cost'] ?? 0),
            'sold' => (int) $rows->sum('sold'),
            'revenue' => (float) $rows->sum(fn (array $row) => $row['revenue'] ?? 0),
            'margin' => (float) $rows->sum(fn (array $row) => $row['margin'] ?? 0),
        ];

        $hasCostData = $rows->contains(fn (array $row) => $row['unit_cost'] !== null);

        $perPage = 50;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $paginated = new LengthAwarePaginator(
            $rows->forPage($page, $perPage)->values(),
            $rows->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.inventory.index', [
            'rows' => $paginated,
            'products' => $products,
            'totals' => $totals,
            'hasCostData' => $hasCostData,
            'search' => $search,
            'productId' => $productId,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    private function extractOrderNumber(?string $note): ?string
    {
        if (! $note) {
            return null;
        }

        if (preg_match('/Commande\s+([A-Za-z0-9_-]+)/u', $note, $matches)) {
            return $matches[1];
        }

        return null;
    }

    private function operationDate(StockMovement $movement, $batch, ?Order $order): Carbon
    {
        if ($movement->type === StockMovement::TYPE_OUT && $order?->created_at) {
            return Carbon::parse($order->created_at);
        }

        if ($movement->type === StockMovement::TYPE_IN && $batch?->received_at) {
            return Carbon::parse($batch->received_at);
        }

        return Carbon::parse($movement->created_at);
    }

    private function resolveUnitPrice(
        StockMovement $movement,
        ?string $orderNumber,
        $batch,
        Collection $salePrices
    ): ?float {
        if ($movement->type === StockMovement::TYPE_OUT && $orderNumber && $batch) {
            $key = $orderNumber . '|' . $batch->id . '|' . (int) $movement->quantity;

            if ($salePrices->has($key)) {
                return (float) $salePrices->get($key);
            }
        }

        if ($movement->product) {
            return (float) $movement->product->current_price;
        }

        return null;
    }

    private function salePriceLookup(Collection $orderNumbers): Collection
    {
        if ($orderNumbers->isEmpty()) {
            return collect();
        }

        return OrderItemBatch::query()
            ->join('order_items', 'order_items.id', '=', 'order_item_batches.order_item_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.order_number', $orderNumbers)
            ->get([
                'orders.order_number',
                'order_item_batches.product_batch_id',
                'order_item_batches.quantity',
                'order_items.price',
            ])
            ->mapWithKeys(fn ($row) => [
                $row->order_number . '|' . $row->product_batch_id . '|' . (int) $row->quantity => $row->price,
            ]);
    }

    private function observation(array $event): string
    {
        $parts = [];

        if ($event['reason']) {
            $parts[] = $event['reason'];
        }

        if ($event['note']) {
            $parts[] = $event['note'];
        }

        if ($event['type'] === StockMovement::TYPE_ADJUSTMENT) {
            $parts[] = 'Correction de stock (' . ($event['delta'] >= 0 ? '+' : '') . $event['delta'] . ')';
        }

        if ($event['type'] === StockMovement::TYPE_RELEASE) {
            $parts[] = 'Libération de stock';
        }

        return implode(' — ', array_unique($parts)) ?: '—';
    }
}
