<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->latest()->paginate(12);
        return view('products', compact('products'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $relatedProducts = Product::where('id', '!=', $product->id)
            ->where('is_active', true)
            ->latest()
            ->take(3)
            ->get();
        return view('product-detail', compact('product', 'relatedProducts'));
    }
}
