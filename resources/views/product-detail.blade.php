@extends('master')

@section('title')
    Product Detail Page
@endsection

@section('content')
<main class="shop product-detail">

    <section class="review">
        <div class="container">
            <div class="row">
                <div class="col-5">
                    <div class="thumbnail">
                        <img width="400" height="450" src="http://localhost/profile/{{ $product->thumbnail }}" alt="{{ $product->name }}">
                    </div>
                </div>
                <div class="col-7">
                    <div class="detail">
                        <div class="price-list">
  @if($product->sales_price < $product->regular_price)
    <div class="regular-price text-decoration-line-through">US {{ $product->regular_price }}</div>
    <div class="sale-price">US {{ $product->sales_price }}</div>
    <div class="sale-price text-danger">
      {{ number_format((($product->regular_price - $product->sales_price) / $product->regular_price) * 100, 2) }}% Off
    </div>
  @else
    <div class="regular-price">US {{ $product->regular_price }}</div>
  @endif
</div>

                        <h5 class="title">{{ $product->name }}</h5>
                        <div class="group-size">
                            <span class="title">Color Available</span>
                            <div class="group">
                                {{ ucwords($product->color, ',') }}
                            </div>
                        </div>
                        <div class="group-size">
                            <span class="title">Size Available</span>
                            <div class="group">
                                {{ ucwords($product->size, ',') }}
                            </div>
                        </div>
                        <div class="group-size">
                            <span class="title">Description</span>
                            <div class="description">
                                {{ $product->description }}
                            </div>
                        </div>

                        {{-- Add to Cart Form --}}
                        <form action="{{ route('cart.add') }}" method="POST" class="mt-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="input-group mb-3">
                                <input type="number" name="quantity" value="1" min="1" class="form-control" style="width: 60px;">
                                <button type="submit" class="btn btn-primary">Add to Cart</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="fw-bold mb-0">Related Products</h3>
      <span class="text-muted small">You may also like</span>
    </div>

    <div class="row g-4">
      @include('partials.shop_grid', ['products' => $relatedProducts])
    </div>
  </div>
</section>


</main>

{{-- Session messages (optional, you can keep them in master.blade.php if preferred) --}}
@if(session('success'))
    <div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger mt-3">{{ session('error') }}</div>
@endif

@endsection