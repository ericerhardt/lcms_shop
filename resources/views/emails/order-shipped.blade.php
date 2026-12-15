<x-mail::message>
# {{ __('Order :number — Shipped', ['number' => $order->number()]) }}

{{ __('Hi :name,', ['name' => $order->name]) }}

{{ __('Great news! Your order has been shipped.') }}

@if ($order->tracking_number)
**{{ __('Tracking number:') }}** {{ $order->tracking_number }}

<x-mail::button :url="$trackingUrl">
{{ __('Track your package') }}
</x-mail::button>
@endif

<x-mail::table>
| {{ __('Item') }} | {{ __('Qty') }} |
| :-- | :-: |
@foreach ($order->items as $item)
| {{ $item->name }} ({{ $item->sku }}) | {{ $item->quantity }} |
@endforeach
</x-mail::table>

**{{ __('Shipping to') }}**<br>
{{ $order->name }}<br>
@if ($order->company){{ $order->company }}<br>@endif
{{ $order->address_line1 }}<br>
@if ($order->address_line2){{ $order->address_line2 }}<br>@endif
{{ $order->city }}, {{ $order->state }} {{ $order->postal_code }} {{ $order->country }}

{{ __('If you have any questions about your shipment, just reply to this email.') }}

{{ __('Thanks,') }}<br>
{{ $storeName }}
</x-mail::message>
