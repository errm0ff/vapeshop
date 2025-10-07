<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    // Страница оформления заказа
    public function index()
    {
        $cartItems = app('App\Http\Controllers\CartController')->getCartItems();
        
        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
        
        $total = app('App\Http\Controllers\CartController')->calculateTotal($cartItems);
        
        return view('checkout.index', compact('cartItems', 'total'));
    }

    // Обработка заказа
    public function process(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
            'payment_method' => 'required|in:card,paypal'
        ]);

        $cartItems = app('App\Http\Controllers\CartController')->getCartItems();
        $total = app('App\Http\Controllers\CartController')->calculateTotal($cartItems);

        // Создание заказа
        $order = Order::create([
            'order_number' => 'VAPE-' . Str::random(10),
            'user_id' => auth()->id(),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'total_amount' => $total,
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending'
        ]);

        // Создание элементов заказа
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['product']->current_price
            ]);

            // Обновление количества на складе
            $product = Product::find($item['id']);
            $product->decrement('stock', $item['quantity']);
        }

        // Очистка корзины
        session()->forget('cart');

        // Здесь будет интеграция с платежной системой
        if ($request->payment_method === 'card') {
            return $this->processCardPayment($order);
        } else {
            return $this->processPayPalPayment($order);
        }
    }

    // Обработка оплаты картой (заглушка)
    private function processCardPayment($order)
    {
        // Интеграция с Stripe или другой платежной системой
        // Для демонстрации просто помечаем как оплаченный
        $order->update([
            'payment_status' => 'completed',
            'status' => 'processing'
        ]);

        return redirect()->route('order.confirmation', $order->order_number)
                         ->with('success', 'Order placed successfully!');
    }

    // Обработка PayPal оплаты (заглушка)
    private function processPayPalPayment($order)
    {
        // Интеграция с PayPal
        $order->update([
            'payment_status' => 'completed',
            'status' => 'processing'
        ]);

        return redirect()->route('order.confirmation', $order->order_number)
                         ->with('success', 'Order placed successfully!');
    }

    // Подтверждение заказа
    public function confirmation($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        
        return view('checkout.confirmation', compact('order'));
    }
}