<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;

class LandingController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with('category')
            ->where('status', 'active')
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        $categories = ProductCategory::where('is_active', true)
            ->withCount(['products' => fn($q) => $q->where('status', 'active')])
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $stats = [
            'products' => Product::where('status', 'active')->count(),
            'categories' => ProductCategory::where('is_active', true)->count(),
        ];

        return view('landing', compact('featuredProducts', 'categories', 'stats'));
    }
}
