<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\StockMutation;
use App\Services\ActivityLogService;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly FileUploadService $fileUploadService,
        private readonly ActivityLogService $activityLogService
    ) {}

    public function index(Request $request): View
    {
        $query = Product::with(['category', 'brand', 'primaryImage'])
            ->withSum('variants', 'stock')
            ->withCount('variants');

        if ($request->filled('q')) {
            $search = $request->string('q')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->integer('brand_id'));
        }

        $products = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'brands'));
    }

    public function create(): View
    {
        $categories = Category::active()->orderBy('name')->get();
        $brands = Brand::active()->orderBy('name')->get();

        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $product = DB::transaction(function () use ($request, $validated) {
            $slug = Str::slug($validated['name']);
            if (Product::withTrashed()->where('slug', $slug)->exists()) {
                $slug .= '-' . strtolower(Str::random(5));
            }

            $product = Product::create([
                'category_id' => $validated['category_id'],
                'brand_id' => $validated['brand_id'],
                'name' => $validated['name'],
                'slug' => $slug,
                'sku' => strtoupper($validated['sku']),
                'short_description' => $validated['short_description'] ?? null,
                'description' => $validated['description'],
                'base_price' => $validated['base_price'],
                'discount_price' => $validated['discount_price'] ?? null,
                'discount_start' => $validated['discount_start'] ?? null,
                'discount_end' => $validated['discount_end'] ?? null,
                'weight_grams' => $validated['weight_grams'],
                'is_active' => $request->boolean('is_active', true),
                'is_featured' => $request->boolean('is_featured'),
            ]);

            // Simpan Galeri Gambar
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $imageFile) {
                    $path = $this->fileUploadService->uploadImage($imageFile, 'products');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'sort_order' => $index + 1,
                    ]);
                }
            }

            // Simpan Varian Warna & Kapasitas RAM/ROM
            foreach ($validated['variants'] as $variantData) {
                $initialStock = (int) $variantData['stock'];
                $variant = ProductVariant::create([
                    'product_id' => $product->id,
                    'sku_variant' => strtoupper($variantData['sku_variant']),
                    'color_name' => $variantData['color_name'],
                    'color_hex' => $variantData['color_hex'] ?? '#1e293b',
                    'size_or_capacity' => $variantData['size_or_capacity'],
                    'price_adjustment' => $variantData['price_adjustment'] ?? 0,
                    'stock' => $initialStock,
                    'min_stock_alert' => $variantData['min_stock_alert'] ?? 5,
                    'is_active' => true,
                ]);

                if ($initialStock > 0) {
                    StockMutation::create([
                        'product_variant_id' => $variant->id,
                        'user_id' => auth()->id(),
                        'type' => 'in',
                        'quantity' => $initialStock,
                        'stock_before' => 0,
                        'stock_after' => $initialStock,
                        'reference_type' => 'InitialStock',
                        'notes' => 'Stok awal saat pembuatan produk',
                    ]);
                }
            }

            return $product;
        });

        $this->activityLogService->log('create', 'products', "Menambahkan produk baru: {$product->name} ({$product->sku}).", $product);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Produk handphone dan variannya berhasil disimpan.');
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'brand', 'images', 'variants', 'reviews.user']);
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'variants']);
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $product, $validated) {
            $product->update([
                'category_id' => $validated['category_id'],
                'brand_id' => $validated['brand_id'],
                'name' => $validated['name'],
                'sku' => strtoupper($validated['sku']),
                'short_description' => $validated['short_description'] ?? null,
                'description' => $validated['description'],
                'base_price' => $validated['base_price'],
                'discount_price' => $validated['discount_price'] ?? null,
                'discount_start' => $validated['discount_start'] ?? null,
                'discount_end' => $validated['discount_end'] ?? null,
                'weight_grams' => $validated['weight_grams'],
                'is_active' => $request->boolean('is_active'),
                'is_featured' => $request->boolean('is_featured'),
            ]);

            if ($request->hasFile('images')) {
                $hasPrimary = $product->images()->where('is_primary', true)->exists();
                $nextOrder = (int) $product->images()->max('sort_order') + 1;

                foreach ($request->file('images') as $index => $imageFile) {
                    $path = $this->fileUploadService->uploadImage($imageFile, 'products');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => !$hasPrimary && $index === 0,
                        'sort_order' => $nextOrder + $index,
                    ]);
                }
            }
        });

        $this->activityLogService->log('update', 'products', "Memperbarui informasi produk: {$product->name}.", $product);

        return back()->with('success', 'Informasi produk berhasil diperbarui.');
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_if($image->product_id !== $product->id, 404);

        $wasPrimary = $image->is_primary;
        $this->fileUploadService->deleteFile($image->image_path);
        $image->delete();

        if ($wasPrimary) {
            $nextImage = $product->images()->first();
            $nextImage?->update(['is_primary' => true]);
        }

        return back()->with('success', 'Foto produk berhasil dihapus.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        $this->activityLogService->log('delete', 'products', "Menghapus (soft delete) produk: {$name}.", $product);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus dari katalog.');
    }
}