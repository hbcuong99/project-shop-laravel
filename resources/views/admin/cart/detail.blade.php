@extends('admin.main')

@section('content')
    <div class="customer mt-3">
        <ul>
            <li>Customer name: <strong>{{ $customer->name }}</strong></li>
            <li>Phone Number: <strong>{{ $customer->phone }}</strong></li>
            <li>Address: <strong>{{ $customer->address }}</strong></li>
            <li>Email: <strong>{{ $customer->email }}</strong></li>
            <li>Note: <strong>{{ $customer->content }}</strong></li>
        </ul>
    </div>

    <div class="carts">
        @php $total = 0; @endphp
        <table class="table">
            <tbody>
            <tr class="table_head">
                <th class="column-1">IMG</th>
                <th class="column-2">Product</th>
                <th class="column-3">Price</th>
                <th class="column-4">Quantity</th>
                <th class="column-5">Total</th>
            </tr>

            @foreach($carts as $key => $cart)
                @php
                    $price = $cart->price * $cart->pty;
                    $total += $price;
                @endphp
                <tr>
                    <td class="column-1">
                        <div class="how-itemcart1">
                            @if($cart->product)
                            <img src="{{ $cart->product->thumb }}" alt="{{ $cart->product->name }}" style="width: 100px">
                        @endif
                        </div>
                    </td>
                    <td class="column-2">{{ $cart->product->name ?? 'Deleted product #'.$cart->product_id }}</td>
                    <td class="column-3">{{ \App\Helpers\Helper::money($cart->price) }}</td>
                    <td class="column-4">{{ $cart->pty }}</td>
                    <td class="column-5">{{ \App\Helpers\Helper::money($price) }}</td>

                </tr>
            @endforeach
                <tr>
                    <td colspan="4" class="text-right">Total amount</td>
                    <td>{{ \App\Helpers\Helper::money($total) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
