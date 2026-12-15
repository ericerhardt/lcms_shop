<?php

namespace App\Mail;

use App\Models\Order;
use App\Services\StoreSettings;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderProcessing extends Mailable
{
    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        $settings = app(StoreSettings::class);
        $replyTo = $settings->contactEmail();

        return new Envelope(
            subject: __('Your order :number is being processed', ['number' => $this->order->number()]),
            replyTo: $replyTo ? [new Address($replyTo, $settings->storeName())] : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.order-processing',
            with: [
                'storeName' => app(StoreSettings::class)->storeName(),
            ],
        );
    }
}
