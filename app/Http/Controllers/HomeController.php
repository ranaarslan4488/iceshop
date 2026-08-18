<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()->featured()
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::active()
                ->latest()
                ->take(4)
                ->get();
        }

        $categories = Category::active()->featured()
            ->orderBy('sort_order')
            ->get();

        if ($categories->isEmpty()) {
            $categories = Category::active()
                ->orderBy('sort_order')
                ->take(6)
                ->get();
        }

        $settings = Setting::getAll();

        return view('public.home', compact('featuredProducts', 'categories', 'settings'));
    }
}
