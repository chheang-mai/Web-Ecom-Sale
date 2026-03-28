

@forelse ($products as $p)
  <div class="col-12 col-sm-6 col-lg-4">
    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card">

      <div class="position-relative">
        @if($p->sales_price < $p->regular_price)
          <span class="badge badge-promo position-absolute top-0 start-0 m-3">Promotion</span>
        @endif

        <a href="/product-details/{{ $p->id }}">
          <img
            src="http://127.0.0.1/profile/{{ $p->thumbnail }}"
            class="card-img-top"
            alt=""
            style="height: 280px; object-fit: cover;"
          >
        </a>
      </div>

      <div class="card-body">
        <h6 class="fw-semibold mb-1 text-truncate">{{ $p->name }}</h6>

        <div class="mb-3">
         @if($p->sales_price < $p->regular_price)
  @php
    $percent = ($p->regular_price > 0)
      ? number_format((($p->regular_price - $p->sales_price) / $p->regular_price) * 100, 2)
      : 0;
  @endphp

  <div class="small text-muted">
    <span class="text-decoration-line-through">US {{ $p->regular_price }}</span>
    <span class="badge bg-success-subtle text-success ms-2">
      -{{ $percent }}%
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
@empty
  <div class="col-12">
    <div class="alert alert-info">No products found.</div>
  </div>
@endforelse
