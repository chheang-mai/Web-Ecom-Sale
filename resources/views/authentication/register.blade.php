@extends('authentication.master')

@section('title')
    Register
@endsection



@section('content')
<div class="container">
  <div class="row min-vh-100 justify-content-center align-items-center">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">

      <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body p-4 p-md-5">

          <h3 class="text-center fw-bold mb-1">Create Account</h3>
          <p class="text-center text-muted mb-4">
            Join our shoes store and start shopping 👟
          </p>

          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $err)
                  <li>{{ $err }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('submit.register') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
              <label class="form-label fw-semibold">Username</label>
              <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter username">
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Email</label>
              <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter email">
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Password</label>
              <input type="password" name="password" class="form-control form-control-lg" placeholder="Password">
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Confirm Password</label>
              <input type="password" name="password_confirmation" class="form-control form-control-lg" placeholder="Confirm password">
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold">Profile Photo</label>
              <input type="file" name="profile" class="form-control form-control-lg">
            </div>

            <button type="submit" class="btn btn-dark btn-lg w-100 rounded-3">
              Sign Up
            </button>
          </form>

          <p class="text-center mt-4 mb-0">
            Already have an account?
            <a href="/auth/login" class="text-decoration-none fw-semibold">Login</a>
          </p>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection
