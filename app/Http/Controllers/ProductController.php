<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $query = Product::active();

        if (request('category')) {
            $query->where('category', request('category'));
        }

        $products = $query->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get();

        $categories = Category::active()->orderBy('sort_order')->get();
        $currentCategory = request('category');

        return view('public.products', compact('products', 'categories', 'currentCategory'));
    }

    public function show(string $slug)
    {
        $product = Product::active()->where('slug', $slug)->firstOrFail();
        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->where('category', $product->category)
            ->take(3)
            ->get();

        return view('public.product-detail', compact('product', 'related'));
    }
}
