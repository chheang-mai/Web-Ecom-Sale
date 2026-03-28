<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function show(Order $order)
    {
        if (Auth::check() && $order->user_id !== Auth::id()) abort(403);

        // If already paid, go success
        if (($order->payment_status ?? 'unpaid') === 'paid') {
            return redirect()->route('payment.success', $order->id);
        }

        // ✅ show payment screen
        return view('payment.index', compact('order'));
    }

    public function pay(Request $request, Order $order)
    {
        if (Auth::check() && $order->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'method' => 'required|in:cash,qr,card',
        ]);

        $order->update([
            'payment_method' => $validated['method'],
            'payment_status' => 'paid',
            'status' => 'confirmed',
        ]);

        session()->forget('cart');

        return redirect()->route('payment.success', $order->id);
    }

    public function success(Order $order)
    {
        if (Auth::check() && $order->user_id !== Auth::id()) abort(403);

        return view('payment.success', compact('order'));
    }
}