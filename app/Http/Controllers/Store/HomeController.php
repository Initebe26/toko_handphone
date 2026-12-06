<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Banner::active()->orderBy('sort_order')->get();
        $brands = Brand::active()->withCount('products')->get();
        $categories = Category::active()->withCount('products')->get();

        $featuredProducts = Product::active()
            ->where('is_featured', true)
            ->with(['brand', 'category', 'primaryImage', 'variants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->latest()
            ->limit(8)
            ->get();

        $latestProducts = Product::active()
            ->with(['brand', 'category', 'primaryImage', 'variants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->latest()
            ->limit(8)
            ->get();

        return view('store.home', compact(
            'banners',
            'brands',
            'categories',
            'featuredProducts',
            'latestProducts'
        ));
    }
}