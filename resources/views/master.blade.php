<!DOCTYPE html>
<html lang="en">
    <head>
        <title>@yield('title')</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ url('theme.css') }}" rel="stylesheet">
        <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css'" rel="stylesheet"> -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    </head>
    @stack('styles')
    <style>
/* HEADER */
header .container{
  display:flex;
  align-items:center;
  gap:20px;
}
header .menu{
  display:flex;
  gap:18px;
  list-style:none;
  margin:0;
  padding:0;
}
header .search{
  position:relative;
}

/* ✅ GLOBAL PRODUCT CARD STYLES (outside) */
.product-card {
  background: #FFFFFF;
  border-radius: 18px;
  border: none;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08), 0 4px 10px rgba(0,0,0,0.05);
  transition: transform .25s ease, box-shadow .25s ease;
}

.product-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.12), 0 8px 16px rgba(0,0,0,0.08);
}

.badge-promo {
  background: #DC2626;
  color: #fff;
  padding: 6px 12px;
  font-size: 0.75rem;
  border-radius: 999px;
}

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
</style>

    <body>    
        <header>
            <div class="container">
                <div class="logo">
                    <a href="/">
                        <h1>
                            OG FASHION
                        </h1> 
                    </a>
                </div>
                <ul class="menu">
                    <li>
                        <a href="/">HOME</a>
                    </li>
                    <li>
                        <a href="/shop">SHOP</a>
                    </li>
                    <li>
                        <a href="/news">NEWS</a>
                    </li>
                </ul>
                <div class="search">
                    <form>
                        <input type="text" name="filter" id="search-box" class="box" placeholder="SEARCH HERE">

                        <img width="25" height="25" style="margin-left: 180px;" class="position-absolute" src="{{ url('search.png') }}" alt="">
                    </form>
                </div>
                
<div class="d-flex align-items-center ms-auto gap-3">

  {{-- Cart --}}
  <a href="{{ route('cart.index') }}" class="btn btn-outline-dark position-relative">
    🛒 Cart
    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
      {{ $cartCount ?? 0 }}
    </span>
  </a>

  {{-- Auth Area --}}
  @guest
      <a class="btn btn-dark" href="{{ route('login') }}">Login</a>
      <a class="btn btn-outline-dark" href="{{ route('register') }}">Sign up</a>
  @else
      <div class="dropdown">
        <button class="btn btn-light border dropdown-toggle d-flex align-items-center gap-2"
                type="button" data-bs-toggle="dropdown" aria-expanded="false">

          {{-- Profile image --}}
          <img
            src="{{ asset('image/' . auth()->user()->profile) }}"
            alt="Profile"
            class="rounded-circle"
            style="width:36px;height:36px;object-fit:cover;"
          />

          <div class="text-start lh-sm">
            <div class="fw-semibold">{{ auth()->user()->name }}</div>
            <div class="text-muted" style="font-size:12px;">{{ auth()->user()->email }}</div>
          </div>
        </button>

        <ul class="dropdown-menu dropdown-menu-end">
          <li>
            <a class="dropdown-item" href="#">My Orders</a>
          </li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="dropdown-item text-danger">Logout</button>
            </form>
          </li>
        </ul>
      </div>
  @endguest

</div>


            </div>
        </header>

        <div class="content">
            @yield('content')
        </div>


        <footer>
            <span>
                AllRight Recieved @ 2025
            </span>
        </footer>

    </body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @yield('script')
    <script>
$(document).ready(function () {

  // only run on pages that have productGrid
  if (!$('#productGrid').length) return;

  $('#search-box').on('keyup', function () {
    let filter = $(this).val();

    // 🔁 RESET when input is empty
    if (filter.trim() === '') {
      location.reload();
      return;
    }

    $.ajax({
      url: '/search',
      method: 'GET',
      data: { filter },
      success: function (response) {
        $('#productGrid').html(response);
      },
      error: function (xhr) {
        console.log(xhr.responseText);
      }
    });
  });

});
</script>

</html>