<h1>Thank you for your order, {{ $customer->name }}</h1>

<p>We received order #{{ $customer->id }} and will deliver it to {{ $customer->address }}.</p>

<table cellpadding="6">
    <tr><th align="left">Product</th><th>Quantity</th><th align="right">Total</th></tr>
    @foreach($carts as $cart)
        <tr>
            <td>{{ $cart->product->name ?? 'Product #'.$cart->product_id }}</td>
            <td align="center">{{ $cart->pty }}</td>
            <td align="right">{{ \App\Helpers\Helper::money($cart->price * $cart->pty) }}</td>
        </tr>
    @endforeach
    <tr>
        <td colspan="2"><strong>Total amount</strong></td>
        <td align="right"><strong>{{ \App\Helpers\Helper::money($carts->sum(fn ($cart) => $cart->price * $cart->pty)) }}</strong></td>
    </tr>
</table>
