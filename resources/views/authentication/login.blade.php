@extends('authentication.master')

@section('title')
    Login
@endsection
@section('content')
<div class="container">
  <div class="row min-vh-100 justify-content-center align-items-center">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">

      <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body p-4 p-md-5">

          <h3 class="text-center fw-bold mb-1">Welcome Back</h3>
          <p class="text-center text-muted mb-4">
            Login to continue shopping 👟
          </p>

          @if (Session::has('success'))
            <div class="alert alert-success" id="alert">{{ Session::get('success') }}</div>
          @endif

          @if (Session::has('error'))
            <div class="alert alert-danger" id="alert">{{ Session::get('error') }}</div>
          @endif

          <form action="{{ route('submit.login') }}" method="POST">
            @csrf

            <!-- Email or Username -->
            <div class="mb-3">
              <label class="form-label fw-semibold">Email or Username</label>
              <input
                type="text"
                class="form-control form-control-lg"
                name="name_email"
                placeholder="Enter your email or username"
                autofocus
              />
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label class="form-label fw-semibold">Password</label>
              <input
                type="password"
                class="form-control form-control-lg"
                name="password"
                placeholder="Enter password"
              />
            </div>

            <!-- Remember Me -->
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember-me" name="remember" value="true" />
                <label class="form-check-label" for="remember-me">Remember me</label>
              </div>

              {{-- Optional: add forgot password link later --}}
              {{-- <a href="#" class="text-decoration-none small fw-semibold">Forgot?</a> --}}
            </div>

            @if (Session::has('status'))
              <div class="mb-3">
                <small class="text-danger">Invalid Username or Password</small>
              </div>
            @endif

            <button type="submit" class="btn btn-dark btn-lg w-100 rounded-3">
              Sign In
            </button>
          </form>

          <p class="text-center mt-4 mb-0">
            New on our platform?
            <a href="/auth/register" class="text-decoration-none fw-semibold">Create an account</a>
          </p>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection
