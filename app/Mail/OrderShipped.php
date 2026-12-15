<?php

namespace App\Mail;

use App\Models\Order;
use App\Services\StoreSettings;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderShipped extends Mailable
{
    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        $settings = app(StoreSettings::class);
        $replyTo = $settings->contactEmail();

        return new Envelope(
            subject: __('Your order :number has shipped', ['number' => $this->order->number()]),
            replyTo: $replyTo ? [new Address($replyTo, $settings->storeName())] : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.order-shipped',
            with: [
                'storeName' => app(StoreSettings::class)->storeName(),
                'trackingUrl' => 'https://www.ups.com/track?loc=en_US&tracknum='.$this->order->tracking_number,
            ],
        );
    }
}
