<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderProcessingMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre commande ' . $this->order->order_number . ' est en cours de traitement - LOLI\'SON GLOBAL',
        );
    }

    public function content(): Content
    {
        $this->order->loadMissing(['items.product', 'payment']);

        return new Content(
            markdown: 'emails.orders.processing',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
