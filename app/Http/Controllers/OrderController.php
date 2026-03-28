<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth; // Missing import
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
class OrderController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
    }

    public function index()
    {
        // Add cart validation
        if (!session()->has('cart') || empty(session('cart'))) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        return view('cart.checkout');
    }

  public function placeOrder(Request $request)
{
    if (!session()->has('cart') || empty(session('cart'))) {
        return redirect()->route('cart.index')->with('error', 'Your cart is empty');
    }

    $cart = session()->get('cart');
    $total = 0;

    foreach ($cart as $id => $details) {
        if (!isset($details['price']) || !isset($details['quantity'])) {
            return redirect()->back()->with('error', 'Invalid cart items');
        }
        $total += $details['price'] * $details['quantity'];
    }

    try {
        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $total,
            'status' => 'pending',
            // recommended fields (add columns if you don’t have them yet)
            'payment_status' => 'unpaid',
            'payment_method' => null,
        ]);

        foreach ($cart as $id => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $details['quantity'],
                'price' => $details['price'],
            ]);
        }

       // session()->forget('cart');  // ❌ move this to payment success

return redirect()->route('payment.show', $order->id)
    ->with('success', 'Order created! Please complete payment.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Failed to place order: '.$e->getMessage());
    }
}
    public function show($id)
{
    $order = Order::with('items.product')->findOrFail($id);
    return view('orders.show', compact('order'));
}

}
