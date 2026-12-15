<x-mail::message>
# {{ __('Order :number — Processing', ['number' => $order->number()]) }}

{{ __('Hi :name,', ['name' => $order->name]) }}

{{ __('We have received your order and it is now being processed. We will notify you once it has shipped.') }}

<x-mail::table>
| {{ __('Item') }} | {{ __('Qty') }} |
| :-- | :-: |
@foreach ($order->items as $item)
| {{ $item->name }} ({{ $item->sku }}) | {{ $item->quantity }} |
@endforeach
</x-mail::table>

**{{ __('Order total:') }}** {{ $order->formattedTotal() }}

{{ __('If you have any questions about your order, just reply to this email.') }}

{{ __('Thanks,') }}<br>
{{ $storeName }}
</x-mail::message>
