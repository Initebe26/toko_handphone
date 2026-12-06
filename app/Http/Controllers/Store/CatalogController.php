<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::active()
            ->with(['brand', 'category', 'primaryImage', 'variants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');

        if ($request->filled('q')) {
            $search = $request->string('q')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')));
        }

        if ($request->filled('brand')) {
            $query->whereHas('brand', fn ($q) => $q->where('slug', $request->string('brand')));
        }

        if ($request->filled('min_price')) {
            $min = (float) $request->input('min_price');
            $query->whereRaw('COALESCE(discount_price, base_price) >= ?', [$min]);
        }

        if ($request->filled('max_price')) {
            $max = (float) $request->input('max_price');
            $query->whereRaw('COALESCE(discount_price, base_price) <= ?', [$max]);
        }

        if ($request->boolean('in_stock')) {
            $query->whereHas('variants', fn ($q) => $q->where('is_active', true)->where('stock', '>', 0));
        }

        $sort = $request->string('sort')->toString();
        match ($sort) {
            'price_asc' => $query->orderByRaw('COALESCE(discount_price, base_price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(discount_price, base_price) DESC'),
            'popular' => $query->orderByDesc('reviews_count')->latest(),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::active()->orderBy('name')->get();
        $brands = Brand::active()->orderBy('name')->get();

        return view('store.catalog.index', compact('products', 'categories', 'brands'));
    }

    public function show(Product $product): View
    {
        abort_if(!$product->is_active, 404);

        $product->load([
            'brand',
            'category',
            'images',
            'variants' => fn ($q) => $q->where('is_active', true),
            'reviews' => fn ($q) => $q->where('is_visible', true)->with('user')->latest(),
        ]);

        $isWishlisted = auth()->check()
            ? auth()->user()->wishlists()->where('product_id', $product->id)->exists()
            : false;

        $relatedProducts = Product::active()
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('category_id', $product->category_id)
                  ->orWhere('brand_id', $product->brand_id);
            })
            ->with(['brand', 'category', 'primaryImage', 'variants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->limit(4)
            ->get();

        return view('store.catalog.show', compact('product', 'isWishlisted', 'relatedProducts'));
    }
}