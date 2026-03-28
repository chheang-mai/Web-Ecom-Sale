@extends('master')
@section('title', 'Payment Success')

@section('content')
<div class="container my-5">

  {{-- Header --}}
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="mb-1">Payment Success</h2>
      <div class="text-muted">Thank you for your purchase!</div>
    </div>
    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
      Continue Shopping
    </a>
  </div>

  {{-- Success Card --}}
  <div class="card shadow-sm border-0">
    <div class="card-body p-4 p-lg-5">

      <div class="text-center mb-4">
        <div class="success-icon mx-auto mb-3">
          ✓
        </div>
        <h3 class="mb-1">Payment Completed</h3>
        <p class="text-muted mb-0">
          Your order has been confirmed and will be processed soon.
        </p>
      </div>

      <div class="row g-4">

        {{-- Order Summary --}}
        <div class="col-lg-7">
          <div class="border rounded-3 p-4 h-100">
            <h5 class="mb-3">Order details</h5>

            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted">Order ID</span>
              <span class="fw-semibold">#{{ $order->id }}</span>
            </div>

            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted">Payment Status</span>
              <span class="badge bg-success-subtle text-success border border-success-subtle">
                {{ $order->payment_status ?? 'paid' }}
              </span>
            </div>

            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted">Payment Method</span>
              <span class="fw-semibold text-capitalize">
                {{ $order->payment_method ?? 'N/A' }}
              </span>
            </div>

            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted">Order Status</span>
              <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                {{ $order->status ?? 'confirmed' }}
              </span>
            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center">
              <div>
                <div class="text-muted small">Total Paid</div>
                <div class="fs-3 fw-bold">
                  ${{ number_format($order->total, 2) }}
                </div>
              </div>
              <div class="text-end text-muted small">
                <div>Secure Checkout</div>
                <div class="fw-semibold text-dark">SSL Protected</div>
              </div>
            </div>

            <div class="alert alert-light border mt-3 mb-0">
              <div class="small text-muted">
                Tip: Keep your order number for support requests.
              </div>
            </div>
          </div>
        </div>

        {{-- Next Steps --}}
        <div class="col-lg-5">
          <div class="border rounded-3 p-4 h-100">
            <h5 class="mb-3">What’s next?</h5>

            <ul class="list-unstyled mb-4">
              <li class="d-flex gap-3 mb-3">
                <div class="step-dot">1</div>
                <div>
                  <div class="fw-semibold">We prepare your items</div>
                  <div class="text-muted small">Your shoes will be packed carefully.</div>
                </div>
              </li>
              <li class="d-flex gap-3 mb-3">
                <div class="step-dot">2</div>
                <div>
                  <div class="fw-semibold">We ship your order</div>
                  <div class="text-muted small">Delivery will start soon.</div>
                </div>
              </li>
              <li class="d-flex gap-3">
                <div class="step-dot">3</div>
                <div>
                  <div class="fw-semibold">You receive & enjoy</div>
                  <div class="text-muted small">Thanks for shopping with us!</div>
                </div>
              </li>
            </ul>

            <div class="d-grid gap-2">
              <a href="{{ route('shop') }}" class="btn btn-dark py-2">
                Continue Shopping
              </a>
              {{-- Optional: if you have order detail page, link it --}}
              {{-- <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-secondary">View Order</a> --}}
              <a href="{{ route('home') }}" class="btn btn-outline-secondary py-2">
                Back to Home
              </a>
            </div>

            <div class="text-muted small mt-3">
              Need help? Contact support from the footer.
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>
</div>

<style>
  .success-icon{
    width: 72px;
    height: 72px;
    border-radius: 999px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size: 34px;
    font-weight: 800;
    background: #e9f7ef;
    color: #198754;
    border: 1px solid rgba(25,135,84,.25);
  }
  .step-dot{
    width: 30px;
    height: 30px;
    border-radius: 999px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight: 700;
    background: #f1f3f5;
    color: #212529;
    flex: 0 0 30px;
  }
</style>
@endsection