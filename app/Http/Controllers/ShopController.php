<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(){
       $listCategories = Category::all();
       $products       = Product::paginate(2);
       $recommendedProducts = Product::orderBy('views', 'desc')
    ->limit(4)
    ->get();

return view('shop', compact('products', 'listCategories', 'recommendedProducts'));

       
    }
   public function filterProduct(Request $request)
{
    try {
        $category_id = $request->query('category');

        $products = Product::where('category_id', $category_id)
            ->orderByDesc('id')
            ->get();

        // IMPORTANT: make sure this view exists and is a real partial
        return view('partials.shop_grid', compact('products'))->render();

    } catch (\Throwable $e) {
        return response("Filter error: " . $e->getMessage(), 500);
    }
    
}

}
