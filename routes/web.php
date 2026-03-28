<?php

use App\Http\Controllers\{
    HomeController,
    NewsController,
    NewsDetailController,
    ProductDetailController,
    SearchController,
    ShopController,
    CartController,
    OrderController,
    PaymentController
   
};
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('auth/register', [AuthController::class, 'register'])->name('register');
Route::post('auth/submit-register', [AuthController::class, 'createUser'])->name('submit.register');
Route::get('auth/login', [AuthController::class, 'login'])->name('login');
Route::post('auth/submit-login', [AuthController::class, 'submitLogin'])->name('submit.login');
Route::post('auth/logout', [AuthController::class, 'submitLogout'])->name('logout');
// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    // Checkout
  Route::get('/checkout', [OrderController::class, 'index'])
    ->name('checkout');

    Route::post('/order/place', [OrderController::class, 'placeOrder'])
        ->name('order.place');

    // Payment Flow
    Route::get('/payment/{order}', [PaymentController::class, 'show'])
        ->name('payment.show');

    Route::post('/payment/{order}/pay', [PaymentController::class, 'pay'])
        ->name('payment.pay');

    Route::get('/payment/{order}/success', [PaymentController::class, 'success'])
        ->name('payment.success');
});



// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product-details/{id}', [ProductDetailController::class, 'index'])->name('product.details');
Route::get('/product/filter', [ShopController::class, 'filterProduct'])->name('product.filter');
Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/news-detail/{id}', [NewsDetailController::class, 'index'])->name('news.details');
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Cart Routes (Public)
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Authenticated Routes
