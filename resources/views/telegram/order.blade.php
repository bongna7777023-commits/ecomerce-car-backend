<b>🛒 New Order!</b>

Order: <b>#{{ $orderNumber }}</b>
Customer: <b>{{ $name }}</b>
Email: {{ $email }}
@if($phone) Phone: {{ $phone }} @endif

Items:
@foreach ($items as $item)
  - {{ $item['name'] }} x{{ $item['quantity'] }} — ${{ number_format($item['total'], 2) }}
@endforeach

Subtotal: ${{ number_format($subtotal, 2) }}
Shipping: ${{ number_format($shippingFee, 2) }}
<b>Total: ${{ number_format($total, 2) }}</b>

Address: {{ $address }}
