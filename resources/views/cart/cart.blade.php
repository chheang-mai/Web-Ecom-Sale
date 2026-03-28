@extends('master')

@section('title', 'Your Cart')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">Your Shopping Cart</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($cart) > 0)
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Thumbnail</th>
                <th>Product</th>
                <th>Price (USD)</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach ($cart as $id => $item)
                @php $subtotal = $item['price'] * $item['quantity']; @endphp
                @php $total += $subtotal; @endphp
                <tr>
                    <td>
                        @if (!empty($item['thumbnail']))
                            <img src="http://127.0.0.1/profile/{{ $item['thumbnail'] }}" width="80">
                        @else
                            <span>No image</span>
                        @endif
                    </td>
                    <td>{{ $item['name'] }}</td>
                    <td>${{ number_format($item['price'], 2) }}</td>
                    <td>
                        <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex">
                            @csrf
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control me-2" style="width: 80px;">
                            <button type="submit" class="btn btn-sm btn-success">Update</button>
                        </form>
                    </td>
                    <td>${{ number_format($subtotal, 2) }}</td>
                    <td>
                        <a href="{{ route('cart.remove', $id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Remove this product?')">Remove</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-end">
        <h4>Total: ${{ number_format($total, 2) }}</h4>
        <form action="{{ route('checkout') }}" method="GET">
            <button type="submit" class="btn btn-primary">Proceed to Checkout</button>
        </form>
    </div>

    @else
        <p>Your cart is empty.</p>
    @endif
</div>
@endsection
