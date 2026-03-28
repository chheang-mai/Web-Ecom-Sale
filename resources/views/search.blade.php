@extends('master')

@section('title')
Search Result
@endsection

@section('content')
<div class="bg-light py-4">
  <div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="fw-bold mb-0">Search Result</h3>
      <span class="text-muted small">
        Keyword: {{ $filter ?? '' }}
      </span>
    </div>

    <div class="row g-4">
      @include('partials.shop_grid', ['products' => $products])
    </div>

    <div class="mt-4">
      {{ $products->links('pagination::bootstrap-5') }}
    </div>

  </div>
</div>
@endsection
