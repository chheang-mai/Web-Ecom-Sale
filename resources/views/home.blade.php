@extends('master')

@section('title')
Home Page
@endsection

@push('styles')
<!-- <style>
  /* PAGE BACKGROUND */
  body {
    background-color: #F8FAFC;
  }

  /* PRODUCT CARD */
  .product-card {
    background: #FFFFFF;
    border-radius: 18px;
    border: none;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08), 0 4px 10px rgba(0, 0, 0, 0.05);
    transition: transform .25s ease, box-shadow .25s ease;
  }

  /* HOVER EFFECT */
  .product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12), 0 8px 16px rgba(0, 0, 0, 0.08);
  }

  /* PRODUCT IMAGE */
  .product-card img {
    border-top-left-radius: 18px;
    border-top-right-radius: 18px;
  }

  /* BADGE */
  .badge-promo {
    background: #DC2626;
    color: #fff;
    padding: 6px 12px;
    font-size: 0.75rem;
    border-radius: 999px;
  }

  /* PRICE */
  .price-sale {
    font-weight: 700;
    color: #DC2626;
  }

  .price-regular {
    font-weight: 600;
    color: #111827;
  }

  .price-old {
    color: #6B7280;
    font-size: 0.85rem;
  }

  /* BUTTON */
  .btn-cart {
    background-color: #111827;
    color: #fff;
    border-radius: 12px;
    font-weight: 600;
    transition: all .25s ease;
  }

  .btn-cart:hover {
    background-color: #2563EB;
    color: #fff;
  }
</style> -->
@endpush


@section('content')

<div class="bg-light py-4">
  <div class="container" id="productGrid">

    {{-- Alerts --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- HERO --}}
    <div class="p-4 p-md-5 mb-4 rounded-4 shadow-sm text-white"
      style="background: linear-gradient(135deg,#111827,#374151);">
      <div class="row align-items-center g-4">
        <div class="col-md-7">
          <h1 class="fw-bold mb-2">Step into Style 👟</h1>
          <p class="mb-3 text-white-50">
            Discover new arrivals, promotions, and most popular shoes — all in one place.
          </p>
          <a href="#new-products" class="btn btn-light btn-lg rounded-3 fw-semibold">Shop New Arrivals</a>
          <a href="#promotions" class="btn btn-outline-light btn-lg rounded-3 ms-2">View Promotions</a>
        </div>
        <div class="col-md-5 text-center">
          <div class="bg-white bg-opacity-10 rounded-4 p-4">
            <div class="fs-1">
              <img
                src="https://media.giphy.com/media/8cAUoSNGJrMyc/giphy-downsized-large.gif"
                alt="Shoe promotion gif"
                class="img-fluid rounded-3"
                style="max-height: 220px; object-fit: contain;" />
            </div>

            <div class="fw-semibold">Limited-time discounts</div>
            <div class="text-white-50 small">Grab deals before they’re gone</div>
          </div>
        </div>
      </div>
    </div>

    {{-- SECTION COMPONENT --}}
    @php
    function discountPercent($regular, $sale) {
    if($regular <= 0 || $sale <=0) return null;
      return number_format((($regular - $sale) / $regular) * 100, 2);
      }
      @endphp




      {{-- NEW PRODUCTS --}}
      <div id="new-products" class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="fw-bold mb-0">New Products</h3>
      <span class="text-muted small">Fresh arrivals</span>
  </div>
  @if($latestProducts->isEmpty())
  <div class="alert alert-info">No new products available.</div>
  @endif



  <div class="row g-4 mb-5">
    @foreach ($latestProducts as $p)
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card">

        <div class="position-relative">
          <a href="/product-details/{{ $p->id }}">
            <img
              src="http://127.0.0.1/profile/{{ $p->thumbnail }}"
              class="card-img-top"
              alt=""
              style="height: 280px; object-fit: cover;">
          </a>
        </div>


        <div class="card-body">
          <h6 class="fw-semibold mb-1 text-truncate">{{ $p->name }}</h6>

          <div class="mb-3">
            @if($p->sales_price < $p->regular_price)
              <div class="small text-muted">
                <span class="text-decoration-line-through">US {{ $p->regular_price }}</span>
                <span class="badge bg-success-subtle text-success ms-2">
                  -{{ discountPercent($p->regular_price, $p->sales_price) }}%
                </span>
              </div>
              <div class="fw-bold text-danger">US {{ $p->sales_price }}</div>
              @else
              <div class="fw-bold">US {{ $p->regular_price }}</div>
              @endif
          </div>


          <form action="{{ route('cart.add') }}" method="POST" class="mt-auto">
            @csrf
            <input type="hidden" name="product_id" value="{{ $p->id }}">

            <div class="d-flex gap-2">
              <input type="number" name="quantity" value="1" min="1"
                class="form-control" style="max-width: 90px;">
              <button type="submit" class="btn btn-cart w-100 rounded-3">
                Add to Cart
              </button>

            </div>
          </form>

        </div>
      </div>
    </div>
    @endforeach
  </div>


  {{-- PROMOTION PRODUCTS --}}
  <div id="promotions" class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Promotion Products</h3>
    <span class="text-muted small">Best deals</span>
  </div>

  <div class="row g-4 mb-5">
    @foreach ($promotionProducts as $p)
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card">
        <div class="position-relative">
          @if($p->sales_price < $p->regular_price)
            <span class="badge badge-promo position-absolute top-0 start-0 m-3">
              Promotion
            </span>
            @endif



            <a href="/product-details/{{ $p->id }}">
              <img
                src="http://127.0.0.1/profile/{{ $p->thumbnail }}"
                class="card-img-top"
                alt=""
                style="height: 280px; object-fit: cover;">
            </a>
        </div>

        <div class="card-body">
          <h6 class="fw-semibold mb-1 text-truncate">{{ $p->name }}</h6>

          <div class="mb-3">
            @if($p->sales_price < $p->regular_price)
              <div class="small text-muted">
                <span class="text-decoration-line-through">
                  US {{ $p->regular_price }}
                </span>
                <span class="badge bg-success-subtle text-success ms-2">
                  -{{ discountPercent($p->regular_price, $p->sales_price) }}%
                </span>
              </div>
              <div class="fw-bold text-danger">US {{ $p->sales_price }}</div>
              @else
              <div class="fw-bold">US {{ $p->regular_price }}</div>
              @endif

          </div>

          <form action="{{ route('cart.add') }}" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $p->id }}">
            <div class="d-flex gap-2">
              <input type="number" name="quantity" value="1" min="1"
                class="form-control" style="max-width: 90px;">
              <button type="submit" class="btn btn-cart w-100 rounded-3">
                Add to Cart
              </button>

            </div>
          </form>

        </div>
      </div>
    </div>
    @endforeach
  </div>


  {{-- POPULAR PRODUCTS --}}
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Popular Products</h3>
    <span class="text-muted small">Most viewed</span>
  </div>

  <div class="row g-4">
    @foreach ($mostViewsProducts as $p)
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card">
        <div class="position-relative">
          @if($p->sales_price < $p->regular_price)
            <span class="badge badge-promo position-absolute top-0 start-0 m-3">
              Promotion
            </span>
            @endif


            <a href="/product-details/{{ $p->id }}">
              <img
                src="http://127.0.0.1/profile/{{ $p->thumbnail }}"
                class="card-img-top"
                alt=""
                style="height: 280px; object-fit: cover;">
            </a>
        </div>

        <div class="card-body">
          <h6 class="fw-semibold mb-1 text-truncate">{{ $p->name }}</h6>

          <div class="mb-3">
            @if($p->sales_price < $p->regular_price)
              <div class="small text-muted">
                <span class="text-decoration-line-through">US {{ $p->regular_price }}</span>
                <span class="badge bg-success-subtle text-success ms-2">
                  -{{ discountPercent($p->regular_price, $p->sales_price) }}%
                </span>
              </div>
              <div class="fw-bold text-danger">US {{ $p->sales_price }}</div>
              @else
              <div class="fw-bold">US {{ $p->regular_price }}</div>
              @endif
          </div>


          <form action="{{ route('cart.add') }}" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $p->id }}">
            <div class="d-flex gap-2">
              <input type="number" name="quantity" value="1" min="1"
                class="form-control" style="max-width: 90px;">
              <button type="submit" class="btn btn-cart w-100 rounded-3">
                Add to Cart
              </button>

            </div>
          </form>

        </div>
      </div>
    </div>
    @endforeach
  </div>

</div>
</div>

{{-- Small hover effect (optional) --}}
<!-- <style>
  .product-card { transition: transform .2s ease, box-shadow .2s ease; }
  .product-card:hover { transform: translateY(-3px); box-shadow: 0 .75rem 2rem rgba(0,0,0,.08)!important; }
</style> -->

@endsection