@extends('master')

@section('title')
Shop Page
@endsection

@push('styles')
<style>
/* PAGE BACKGROUND */
body { background-color: #F8FAFC; }

/* PRODUCT CARD */
.product-card{
  background:#fff;
  border-radius:18px;
  border:none;
  box-shadow:0 10px 25px rgba(0,0,0,.08), 0 4px 10px rgba(0,0,0,.05);
  transition:transform .25s ease, box-shadow .25s ease;
}
.product-card:hover{
  transform:translateY(-6px);
  box-shadow:0 20px 40px rgba(0,0,0,.12), 0 8px 16px rgba(0,0,0,.08);
}
.product-card img{
  border-top-left-radius:18px;
  border-top-right-radius:18px;
}

/* BADGE */
.badge-promo{
  background:#DC2626;
  color:#fff;
  padding:6px 12px;
  font-size:.75rem;
  border-radius:999px;
}

/* BUTTON */
.btn-cart{
  background-color:#111827;
  color:#fff;
  border-radius:12px;
  font-weight:600;
  transition:all .25s ease;
}
.btn-cart:hover{
  background-color:#2563EB;
  color:#fff;
}
</style>
@endpush

@section('content')

@php
  function discountPercent($regular, $sale) {
    if($regular <= 0 || $sale <= 0) return null;
    return number_format((($regular - $sale) / $regular) * 100, 2);
  }
@endphp

<div class="bg-light py-4">
  <div class="container">
    <div class="row g-4">

      {{-- LEFT: PRODUCTS --}}
      <div class="col-12 col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3 class="fw-bold mb-0">Shop</h3>
          <span class="text-muted small">Browse all products</span>
        </div>

        <div class="row g-4" id="productGrid">
          @include('partials.shop_grid', ['products' => $products])
        </div>

        {{-- Pagination (initial load only) --}}
        <div class="mt-4">
          {{ $products->links('pagination::bootstrap-5') }}
        </div>
      </div>
      

      {{-- RIGHT: FILTER --}}
      <div class="col-12 col-lg-3">
        <div class="card border-0 rounded-4 shadow-sm p-3">
          <h5 class="fw-bold mb-3">Category</h5>

          <div class="list-group list-group-flush">
            <a href="/shop" class="list-group-item list-group-item-action">
              ALL
            </a>

            @foreach ($listCategories as $listCategory)
              <a href="#"
                 class="list-group-item list-group-item-action category-link"
                 data-category="{{ $listCategory->id }}">
                {{ $listCategory->category_name }}
              </a>
            @endforeach
          </div>
        </div>
      </div>
      

    </div>
  </div>
</div>
@endsection

@section('script')
<script>
$(document).on('click', '.category-link', function(e) {
  e.preventDefault();
  const category = $(this).data('category');

  $.ajax({
    url: "{{ route('product.filter') }}",
    method: "GET",
    data: { category },
    success: function(html) {
      // Replace only the grid (cards)
      $('#productGrid').html(html);
      // Hide pagination after ajax (optional)
      // $('.pagination').closest('.mt-4').hide();
    },
    error: function(xhr) {
      console.log("AJAX error:", xhr.status);
      console.log(xhr.responseText);
      alert("Filter failed: " + xhr.status);
    }
  });
});
</script>
@endsection
