<?php

use App\Enums\OrderStatus;
use App\Mail\OrderProcessing;
use App\Mail\OrderShipped;
use App\Models\Order;
use App\Services\OrderNotifier;
use App\Services\StoreSettings;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Orders')] class extends Component {
    use WithPagination;

    #[Url]
    public string $status = '';

    public ?int $shippingOrderId = null;
    public string $trackingNumber = '';

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function resendConfirmation(int $orderId, OrderNotifier $notifier): void
    {
        $order = Order::whereIn('status', [OrderStatus::Paid, OrderStatus::Processing, OrderStatus::Shipped])->findOrFail($orderId);

        if ($notifier->sendConfirmation($order, force: true)) {
            Flux::toast(text: __('Confirmation email sent to :email.', ['email' => $order->email]), variant: 'success');
        } else {
            Flux::toast(text: __('The email could not be sent. Check the mail settings and logs.'), variant: 'danger');
        }
    }

    public function sendProcessing(int $orderId): void
    {
        $order = Order::whereIn('status', [OrderStatus::Paid, OrderStatus::Processing])->findOrFail($orderId);
        $settings = app(StoreSettings::class);

        try {
            $mail = Mail::to($order->email);
            $cc = collect($settings->copyRecipients())
                ->reject(fn ($e) => strtolower($e) === strtolower($order->email))
                ->values()
                ->all();
            if ($cc) {
                $mail->cc($cc);
            }
            $mail->send(new OrderProcessing($order));

            $order->update(['processing_sent_at' => now(), 'status' => OrderStatus::Processing]);
            Flux::toast(text: __('Processing email sent to :email.', ['email' => $order->email]), variant: 'success');
        } catch (\Throwable $e) {
            report($e);
            Flux::toast(text: __('The email could not be sent. Check the mail settings and logs.'), variant: 'danger');
        }
    }

    public function openShippingModal(int $orderId): void
    {
        $order = Order::whereIn('status', [OrderStatus::Paid, OrderStatus::Processing, OrderStatus::Shipped])->findOrFail($orderId);
        $this->shippingOrderId = $order->id;
        $this->trackingNumber = $order->tracking_number ?? '';

        Flux::modal('shipping-modal')->show();
    }

    public function sendShipped(): void
    {
        $this->validate([
            'trackingNumber' => ['required', 'string', 'max:100'],
        ]);

        $order = Order::whereIn('status', [OrderStatus::Paid, OrderStatus::Processing, OrderStatus::Shipped])->findOrFail($this->shippingOrderId);
        $settings = app(StoreSettings::class);

        $order->update([
            'tracking_number' => trim($this->trackingNumber),
        ]);

        try {
            $mail = Mail::to($order->email);
            $cc = collect($settings->copyRecipients())
                ->reject(fn ($e) => strtolower($e) === strtolower($order->email))
                ->values()
                ->all();
            if ($cc) {
                $mail->cc($cc);
            }
            $mail->send(new OrderShipped($order->fresh()));

            $order->update(['shipped_sent_at' => now(), 'status' => OrderStatus::Shipped]);
            Flux::toast(text: __('Shipped email sent to :email.', ['email' => $order->email]), variant: 'success');
        } catch (\Throwable $e) {
            report($e);
            Flux::toast(text: __('The email could not be sent. Check the mail settings and logs.'), variant: 'danger');
        }

        $this->shippingOrderId = null;
        $this->trackingNumber = '';
        Flux::modal('shipping-modal')->close();
    }

    /**
     * @return LengthAwarePaginator<int, Order>
     */
    #[Computed]
    public function orders(): LengthAwarePaginator
    {
        return Order::query()
            ->with('items')
            ->when(OrderStatus::tryFrom($this->status), fn ($query, OrderStatus $status) => $query->where('status', $status))
            ->latest()
            ->paginate(15);
    }
}; ?>

<section class="w-full">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <flux:heading size="xl" level="1">{{ __('Orders') }}</flux:heading>
            <flux:subheading>{{ __('Orders placed through the storefront.') }}</flux:subheading>
        </div>
        <flux:select wire:model.live="status" class="w-44">
            <flux:select.option value="">{{ __('All statuses') }}</flux:select.option>
            @foreach (\App\Enums\OrderStatus::cases() as $case)
                <flux:select.option :value="$case->value">{{ $case->label() }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <div class="mt-6 space-y-3">
        @forelse ($this->orders as $order)
            <details wire:key="order-{{ $order->id }}" class="group rounded-xl border border-zinc-200 dark:border-zinc-700">
                <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3 p-4">
                    <div>
                        <span class="font-semibold">{{ $order->number() }}</span>
                        <span class="ms-2 text-sm text-zinc-500">{{ $order->created_at->format('M j, Y g:i A') }}</span>
                        <div class="text-sm text-zinc-500">{{ $order->name }}{{ $order->company ? ' · '.$order->company : '' }} &middot; {{ $order->email }}</div>
                    </div>
                    <div class="flex items-center gap-3">
                        @unless ($order->user_id)
                            <flux:badge size="sm" color="zinc">{{ __('Guest') }}</flux:badge>
                        @endunless
                        <flux:badge :color="$order->status->color()">{{ $order->status->label() }}</flux:badge>
                        <span class="font-semibold">{{ $order->formattedTotal() }}</span>
                    </div>
                </summary>
                <div class="grid gap-6 border-t border-zinc-200 p-4 text-sm dark:border-zinc-700 md:grid-cols-2">
                    <ul class="space-y-1">
                        @foreach ($order->items as $item)
                            <li class="flex justify-between gap-3">
                                <span>{{ $item->quantity }} &times; {{ $item->name }} <span class="font-mono text-xs text-zinc-500">({{ $item->sku }})</span></span>
                                <span>{{ $item->formattedLineTotal() }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <dl class="space-y-1 md:col-span-2 md:max-w-xs md:justify-self-end md:w-full">
                        <div class="flex justify-between"><dt>{{ __('Subtotal') }}</dt><dd>{{ $order->formattedSubtotal() }}</dd></div>
                        @if ($order->shipping_carrier)
                            <div class="flex justify-between gap-3"><dt>{{ __('Shipping') }} <span class="text-zinc-500">({{ $order->shipping_carrier }}, {{ $order->shipping_timeframe }})</span></dt><dd>{{ $order->formattedShipping() }}</dd></div>
                        @endif
                        @if ($order->tax_cents > 0)
                            <div class="flex justify-between"><dt>{{ $order->tax_label }}</dt><dd>{{ $order->formattedTax() }}</dd></div>
                        @endif
                        <div class="flex justify-between border-t border-zinc-200 pt-1 font-semibold dark:border-zinc-700"><dt>{{ __('Total') }}</dt><dd>{{ $order->formattedTotal() }}</dd></div>
                    </dl>
                    <address class="not-italic text-zinc-600 dark:text-zinc-400">
                        {{ $order->name }}<br>
                        @if ($order->company){{ $order->company }}<br>@endif
                        {{ $order->address_line1 }}<br>
                        @if ($order->address_line2){{ $order->address_line2 }}<br>@endif
                        {{ $order->city }}, {{ $order->state }} {{ $order->postal_code }} {{ $order->country }}
                        @if ($order->phone)<br>{{ $order->phone }}@endif
                    </address>

                    @if ($order->tracking_number)
                        <div class="md:col-span-2">
                            <flux:text size="sm">
                                <span class="font-medium">{{ __('Tracking:') }}</span>
                                <a href="https://www.ups.com/track?loc=en_US&tracknum={{ $order->tracking_number }}" target="_blank" class="text-blue-600 underline hover:text-blue-800 dark:text-blue-400">{{ $order->tracking_number }}</a>
                            </flux:text>
                        </div>
                    @endif

                    @if (in_array($order->status, [\App\Enums\OrderStatus::Paid, \App\Enums\OrderStatus::Processing, \App\Enums\OrderStatus::Shipped]))
                        <div class="space-y-3 border-t border-zinc-200 pt-4 dark:border-zinc-700 md:col-span-2">
                            {{-- Email status --}}
                            <div class="space-y-1 text-sm text-zinc-500">
                                @if ($order->confirmation_sent_at)
                                    <div>{{ __('Confirmation emailed :when.', ['when' => $order->confirmation_sent_at->format('M j, Y g:i A')]) }}</div>
                                @endif
                                @if ($order->processing_sent_at)
                                    <div>{{ __('Processing email sent :when.', ['when' => $order->processing_sent_at->format('M j, Y g:i A')]) }}</div>
                                @endif
                                @if ($order->shipped_sent_at)
                                    <div>{{ __('Shipped email sent :when.', ['when' => $order->shipped_sent_at->format('M j, Y g:i A')]) }}</div>
                                @endif
                                @unless ($order->confirmation_sent_at || $order->processing_sent_at || $order->shipped_sent_at)
                                    <div>{{ __('No emails have been sent for this order.') }}</div>
                                @endunless
                            </div>

                            {{-- Action buttons --}}
                            <div class="flex flex-wrap gap-2">
                                <flux:button wire:click="resendConfirmation({{ $order->id }})" size="sm" icon="paper-airplane" data-test="resend-confirmation">
                                    {{ $order->confirmation_sent_at ? __('Resend confirmation') : __('Send confirmation') }}
                                </flux:button>
                                <flux:button wire:click="sendProcessing({{ $order->id }})" size="sm" icon="clock" variant="filled" color="amber" data-test="send-processing">
                                    {{ $order->processing_sent_at ? __('Resend processing') : __('Send processing') }}
                                </flux:button>
                                <flux:button wire:click="openShippingModal({{ $order->id }})" size="sm" icon="truck" variant="filled" color="green" data-test="send-shipped">
                                    {{ $order->shipped_sent_at ? __('Resend shipped') : __('Mark shipped') }}
                                </flux:button>
                            </div>
                        </div>
                    @endif
                </div>
            </details>
        @empty
            <flux:text class="py-8 text-center">{{ __('No orders yet.') }}</flux:text>
        @endforelse
    </div>

    <div class="mt-6">
        <flux:pagination :paginator="$this->orders" />
    </div>

    {{-- Shipping modal --}}
    <flux:modal name="shipping-modal" class="w-full max-w-md">
        <form wire:submit="sendShipped" class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Ship order') }}</flux:heading>
                <flux:subheading>{{ __('Enter the UPS tracking number. The customer will receive an email with a link to track their package.') }}</flux:subheading>
            </div>

            <flux:input wire:model="trackingNumber" :label="__('UPS tracking number')" required autofocus placeholder="1Z999AA10123456784" />

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary" icon="paper-airplane">{{ __('Send shipped email') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</section>
