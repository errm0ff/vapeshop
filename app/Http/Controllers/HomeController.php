<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
   public function index()
    {
        $featuredProducts = Product::where('is_featured', true)
                                 ->where('is_active', true)
                                 ->limit(8)
                                 ->get();
        
        $categories = Category::where('is_active', true)->get();
        
        return view('home', compact('featuredProducts', 'categories'));
    }
}
