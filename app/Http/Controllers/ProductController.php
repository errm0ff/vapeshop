<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Главная страница со списком продуктов
    public function index(Request $request)
    {
        $query = Product::where('is_active', true);
        
        // Фильтрация по категории
        if ($request->has('category') && $request->category != 'all') {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        
        // Поиск
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $products = $query->paginate(12);
        $categories = Category::where('is_active', true)->get();
        
        return view('products.index', compact('products', 'categories'));
    }

    // Страница отдельного продукта
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
                         ->where('is_active', true)
                         ->firstOrFail();
        
        $relatedProducts = Product::where('category_id', $product->category_id)
                                 ->where('id', '!=', $product->id)
                                 ->where('is_active', true)
                                 ->limit(4)
                                 ->get();
        
        return view('products.show', compact('product', 'relatedProducts'));
    }

    // Продукты по категории
    public function byCategory($categorySlug)
    {
        $category = Category::where('slug', $categorySlug)
                           ->where('is_active', true)
                           ->firstOrFail();
        
        $products = $category->products()
                           ->where('is_active', true)
                           ->paginate(12);
        
        return view('products.category', compact('products', 'category'));
    }
}