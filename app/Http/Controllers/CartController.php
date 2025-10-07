<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Показать корзину
    public function index()
    {
        $cartItems = $this->getCartItems();
        $total = $this->calculateTotal($cartItems);
        
        return view('cart.index', compact('cartItems', 'total'));
    }

    // Добавить в корзину
    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity']++;
        } else {
            $cart[$productId] = [
                'name' => $product->name,
                'price' => $product->current_price,
                'image' => $product->image,
                'quantity' => 1,
                'stock' => $product->stock
            ];
        }
        
        session()->put('cart', $cart);
        
        return response()->json([
            'success' => true,
            'cart_count' => $this->getCartCount(),
            'message' => 'Product added to cart!'
        ]);
    }

    // Обновить количество
    public function update(Request $request, $productId)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }
        
        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    // Удалить из корзины
    public function remove($productId)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }
        
        return redirect()->route('cart.index')->with('success', 'Product removed from cart!');
    }

    // Получить элементы корзины
    private function getCartItems()
    {
        $cart = session()->get('cart', []);
        $items = [];
        
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $items[] = [
                    'id' => $productId,
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['quantity'] * $item['price']
                ];
            }
        }
        
        return $items;
    }

    // Подсчитать общую сумму
    private function calculateTotal($cartItems)
    {
        return array_sum(array_column($cartItems, 'subtotal'));
    }

    // Получить количество товаров в корзине
    private function getCartCount()
    {
        $cart = session()->get('cart', []);
        return array_sum(array_column($cart, 'quantity'));
    }
}