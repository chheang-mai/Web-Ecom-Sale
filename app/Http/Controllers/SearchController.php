<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
   public function index(Request $request)
{
    $filter = $request->get('filter');

    $products = Product::when($filter, function ($q) use ($filter) {
            $q->where('name', 'like', "%{$filter}%");
        })
        ->orderBy('id','desc')
        ->get();

    // Return ONLY HTML cards (no header/footer)
    return view('partials.shop_grid', compact('products'))->render();
}


}
