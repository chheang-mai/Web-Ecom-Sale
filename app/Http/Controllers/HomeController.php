<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
  public function index()
{
    // New Products (NON promotion)
    $latestProducts = Product::whereColumn('sales_price', '>=', 'regular_price')
        ->orderBy('id', 'desc')
        ->limit(4)
        ->get();

    // Promotion Products
    $promotionProducts = Product::whereColumn('sales_price', '<', 'regular_price')
        ->orderBy('id', 'desc')
        ->limit(4)
        ->get();

    // Popular Products
    $mostViewsProducts = Product::orderBy('views', 'desc')
        ->limit(4)
        ->get();

    return view('home', compact(
        'latestProducts',
        'promotionProducts',
        'mostViewsProducts'
    ));
}



}
