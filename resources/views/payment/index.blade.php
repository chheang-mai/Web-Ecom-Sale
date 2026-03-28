@extends('master')
@section('title', 'Payment')

@section('content')
<div class="container my-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="mb-1">Payment</h2>
      <div class="text-muted">Complete your purchase securely</div>
    </div>
    <a href="{{ route('checkout') }}" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left"></i> Back
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="row g-4">

    {{-- LEFT: Payment Methods --}}
    <div class="col-lg-7">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <h5 class="mb-3">Choose a payment method</h5>

          <form action="{{ route('payment.pay', $order->id) }}" method="POST" id="paymentForm">
            @csrf

            {{-- Method: Cash --}}
            <label class="border rounded-3 p-3 w-100 d-flex align-items-center gap-3 mb-3 payment-option">
              <input class="form-check-input mt-0" type="radio" name="method" value="cash" checked>
              <div class="flex-grow-1">
                <div class="fw-semibold">Cash on Delivery</div>
                <div class="text-muted small">Pay when your shoes arrive.</div>
              </div>
              <span class="badge bg-success-subtle text-success border border-success-subtle">Popular</span>
            </label>

            {{-- Method: QR --}}
            <label class="border rounded-3 p-3 w-100 d-flex align-items-center gap-3 mb-3 payment-option">
              <input class="form-check-input mt-0" type="radio" name="method" value="qr">
              <div class="flex-grow-1">
                <div class="fw-semibold">QR Payment</div>
                <div class="text-muted small">Scan QR code to pay instantly.</div>
              </div>
              <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Fast</span>
            </label>

            {{-- QR box (hidden unless selected) --}}
            <div id="qrBox" class="border rounded-3 p-3 mb-3 d-none">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="fw-semibold">Scan to pay</div>
                <span class="text-muted small">Order #{{ $order->id }}</span>
              </div>

              <div class="row align-items-center g-3">
                <div class="col-md-4">
                  {{-- Put your real QR image here --}}
                  <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="height: 160px;">
                    <img
                      src="{{ ('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTiJe_wMaWB9EMQq6jnsLJCacwoTwdOQy6uvg&s') }}"
                      alt="QR Code"
                      style="max-height:140px; max-width:140px;"
                      onerror="this.style.display='none';"
                    >
                    <div class="text-muted small" id="qrFallback" style="display:none;">QR image not found</div>
                  </div>
                </div>
                <div class="col-md-8">
                  <div class="text-muted small mb-2">
                    Open your banking app and scan the QR code. After successful payment, click <b>Pay Now</b>.
                  </div>
                  <ul class="small text-muted mb-0">
                    <li>Make sure amount matches the total.</li>
                    <li>Do not refresh the page while paying.</li>
                  </ul>
                </div>
              </div>
            </div>

            {{-- Method: Card --}}
            <
            

            @error('method')
              <div class="text-danger small mb-3">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn btn-dark w-100 py-2">
              Pay Now
            </button>

            <div class="text-muted small mt-3 text-center">
              By confirming, you agree to our terms & conditions.
            </div>
          </form>
        </div>
      </div>
    </div>

    {{-- RIGHT: Order Summary --}}
    <div class="col-lg-5">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <h5 class="mb-3">Order summary</h5>

          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Order ID</span>
            <span class="fw-semibold">#{{ $order->id }}</span>
          </div>

          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Status</span>
            <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
              {{ $order->status }}
            </span>
          </div>

          <hr>

          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="text-muted small">Total</div>
              <div class="fs-4 fw-bold">${{ number_format($order->total, 2) }}</div>
            </div>
            <div class="text-end">
              <div class="text-muted small">Secure checkout</div>
              <div class="small fw-semibold">SSL Protected</div>
            </div>
          </div>

          <div class="alert alert-light border mt-3 mb-0">
            <div class="small text-muted">
              Tip: Choose <b>Cash on Delivery</b> if you don’t have online payment.
            </div>
          </div>
        </div>
      </div>

      <div class="mt-3 text-muted small">
        Need help? Contact support from the footer.
      </div>
    </div>

  </div>
</div>

{{-- Small style improvements (Bootstrap only) --}}
<style>
  .payment-option { cursor: pointer; transition: .15s ease; }
  .payment-option:hover { border-color: #212529 !important; background: #fafafa; }
  .form-check-input { transform: scale(1.1); }
</style>

<script>
  // Show QR box only when QR is selected
  (function () {
    const radios = document.querySelectorAll('input[name="method"]');
    const qrBox = document.getElementById('qrBox');

    function toggleQR() {
      const selected = document.querySelector('input[name="method"]:checked')?.value;
      if (selected === 'qr') qrBox.classList.remove('d-none');
      else qrBox.classList.add('d-none');
    }

    radios.forEach(r => r.addEventListener('change', toggleQR));
    toggleQR();
  })();
</script>
@endsection