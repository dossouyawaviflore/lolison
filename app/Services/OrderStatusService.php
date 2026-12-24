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
            throw new \InvalidArgumentException('Transition de statut non autorisée.');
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
                // Ne pas bloquer le changement de statut si la libération échoue
            }
        }

        if ($newStatus === 'processing') {
            // 1.1: la déduction principale est faite à la création de commande.
            // On garde une déduction de rattrapage idempotente pour les anciennes commandes.
            try {
                app(StockService::class)->deductForOrder($order);
            } catch (\Throwable $e) {
                throw $e;
            }

            $fresh = $order->fresh();
            if (! $fresh->processing_notified_at && filled($fresh->customer_email)) {
                try {
                    $fresh->loadMissing(['items.product', 'payment']);
                    Mail::to($fresh->customer_email)->send(new OrderProcessingMail($fresh));
                    $fresh->forceFill(['processing_notified_at' => now()])->save();
                } catch (\Throwable $e) {
                    // Ne pas bloquer le changement de statut si l'envoi échoue
                }
            }
        }

        return $order->fresh();
    }
}
