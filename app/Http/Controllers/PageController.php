<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class PageController extends Controller
{
    public function home()
    {
        $categories = Category::all();
        $products = Product::latest()->take(8)->get();
        return view('home', compact('categories', 'products'));
    }
}