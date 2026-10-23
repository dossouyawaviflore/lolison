<?php

namespace App\Services;

use App\Mail\OrderProcessingMail;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class OrderStatusService
{
    public const STATUSES = [
        'pending',
        'confirmed',
        'processing',
        'preparation',
        'shipped',
        'delivered',
        'cancelled',
    ];

    public function allowedTransitions(string $from): array
    {
        return match ($from) {
            'pending' => ['confirmed', 'processing', 'preparation', 'cancelled'],
            'confirmed' => ['processing', 'preparation', 'shipped', 'cancelled'],
            'processing' => ['preparation', 'shipped', 'delivered', 'cancelled'],
            'preparation' => ['shipped', 'delivered', 'cancelled'],
            'shipped' => ['delivered', 'cancelled'],
            'delivered' => [],
            'cancelled' => [],
            default => ['confirmed', 'processing', 'preparation', 'shipped', 'delivered', 'cancelled'],
        };
    }

    public function updateStatus(Order $order, string $newStatus, ?string $note = null, bool $force = false): Order
    {
        $fromStatus = $order->status;

        if (! in_array($newStatus, self::STATUSES, true)) {
            throw new \InvalidArgumentException('Statut invalide.');
        }

        if (! $force && $fromStatus !== $newStatus && ! in_array($newStatus, $this->allowedTransitions($fromStatus), true)) {
            throw new \InvalidArgumentException('Transition de statut non autorisee.');
        }

        if ($fromStatus === $newStatus) {
            return $order;
        }

        $order->status = $newStatus;
        $order->save();

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'from_status' => $fromStatus,
            'to_status' => $newStatus,
            'note' => $note,
        ]);

        if ($newStatus === 'cancelled') {
            try {
                app(StockService::class)->releaseForOrder($order);
            } catch (\Throwable $e) {
                // Ne pas bloquer le changement de statut si la liberation echoue
            }
        }

        if ($newStatus === 'processing') {
            try {
                app(StockService::class)->deductForOrder($order);
            } catch (\Throwable $e) {
                throw $e;
            }

            try {
                $order->loadMissing(['items.product', 'payment']);
                Mail::to($order->customer_email)->send(new OrderProcessingMail($order));
            } catch (\Throwable $e) {
                // Ne pas bloquer le changement de statut si l'envoi echoue
            }
        }

        return $order->fresh();
    }
}
