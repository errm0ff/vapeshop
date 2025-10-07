<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['track', 'trackOrder']);
    }

    // Страница отслеживания заказа
    public function track()
    {
        return view('orders.track');
    }

    // Обработка запроса отслеживания
    public function trackOrder(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string',
            'email' => 'required|email'
        ]);

        $order = Order::where('order_number', $request->order_number)
                     ->where('email', $request->email)
                     ->first();

        if (!$order) {
            return back()->with('error', 'Order not found. Please check your order number and email.');
        }

        return view('orders.track', compact('order'));
    }

    // Список заказов в админке
    public function index()
    {
        $orders = Order::with('items.product')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    // Обновление статуса заказа
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);

        $order->update([
            'status' => $request->status,
            'tracking_number' => $request->tracking_number
        ]);

        return redirect()->route('admin.orders')->with('success', 'Order status updated successfully!');
    }
}