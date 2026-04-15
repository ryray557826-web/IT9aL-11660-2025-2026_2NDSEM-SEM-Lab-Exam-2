<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Rice;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index() {
        $orders = Order::with('rice', 'user')->get();
        $riceItems = Rice::where('stock', '>', 0)->get();
        return view('orders.index', compact('orders', 'riceItems'));
    }

    public function store(Request $request) {
        $request->validate([
            'rice_id' => 'required|exists:rice,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $rice = Rice::findOrFail($request->rice_id);
        
        // Calculation logic (Requirement 3)
        $totalPrice = $rice->price * $request->quantity;

        Order::create([
            'user_id' => auth()->id(),
            'rice_id' => $request->rice_id,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
            'status' => 'unpaid',
        ]);

        // Optional: Decrease stock
        $rice->decrement('stock', $request->quantity);

        return back()->with('success', 'Order created!');
    }

    public function markAsPaid(Order $order) {
        $order->update(['status' => 'paid']);
        return back()->with('success', 'Payment updated!');
    }
    
    public function destroy(Order $order) {
        $order->delete();
        return back();
    }
    public function paymentHistory()
{
    $orders = \App\Models\Order::latest()->get();
    
    $totalPaid = \App\Models\Order::where('status', 'paid')->sum('total_price');
    $totalPending = \App\Models\Order::where('status', 'pending')->sum('total_price');

    return view('payments.history', compact('orders', 'totalPaid', 'totalPending'));
}
}