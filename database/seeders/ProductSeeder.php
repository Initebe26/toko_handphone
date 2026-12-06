<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $flagship = Category::where('slug', 'flagship-smartphone')->first();
        $midRange = Category::where('slug', 'mid-range-smartphone')->first();
        $gaming = Category::where('slug', 'gaming-phone')->first();

        $apple = Brand::where('slug', 'apple')->first();
        $samsung = Brand::where('slug', 'samsung')->first();
        $xiaomi = Brand::where('slug', 'xiaomi')->first();
        $asus = Brand::where('slug', 'asus-rog')->first();

        $productsData = [
            [
                'category_id' => $flagship->id,
                'brand_id' => $samsung->id,
                'name' => 'Samsung Galaxy S24 Ultra 5G',
                'slug' => 'samsung-galaxy-s24-ultra-5g',
                'sku' => 'SM-S928B-ID',
                'short_description' => 'Layar Dynamic AMOLED 2X 6.8 inci, Snapdragon 8 Gen 3 for Galaxy, Kamera 200MP, dan S-Pen terintegrasi.',
                'description' => "Samsung Galaxy S24 Ultra hadir dengan rangka Titanium tangguh, Galaxy AI terintegrasi, layar QHD+ 120Hz anti-reflektif, kamera utama 200MP dengan 5x Optical Zoom, serta baterai 5000mAh dengan pengisian cepat 45W. Garansi Resmi SEIN 1 Tahun.",
                'base_price' => 19999000,
                'discount_price' => 18499000,
                'discount_start' => now()->subDays(2),
                'discount_end' => now()->addMonths(2),
                'weight_grams' => 550,
                'is_featured' => true,
                'image' => 'https://placehold.co/600x600/1e293b/ffffff?text=Galaxy+S24+Ultra',
                'variants' => [
                    ['sku_variant' => 'SM-S928-BLK-256', 'color_name' => 'Titanium Black', 'color_hex' => '#1e293b', 'size_or_capacity' => '12GB/256GB', 'price_adjustment' => 0, 'stock' => 15],
                    ['sku_variant' => 'SM-S928-GRY-512', 'color_name' => 'Titanium Gray', 'color_hex' => '#64748b', 'size_or_capacity' => '12GB/512GB', 'price_adjustment' => 2000000, 'stock' => 8],
                    ['sku_variant' => 'SM-S928-VIO-1TB', 'color_name' => 'Titanium Violet', 'color_hex' => '#6d28d9', 'size_or_capacity' => '12GB/1TB', 'price_adjustment' => 5000000, 'stock' => 3],
                ],
            ],
            [
                'category_id' => $flagship->id,
                'brand_id' => $apple->id,
                'name' => 'Apple iPhone 15 Pro Max',
                'slug' => 'apple-iphone-15-pro-max',
                'sku' => 'IP15PM-ID',
                'short_description' => 'Desain Titanium aerospace-grade, Chip A17 Pro, Kamera Telefoto 5x, dan port USB-C kecepatan tinggi.',
                'description' => "iPhone 15 Pro Max menggabungkan material Titanium ringan dengan chip A17 Pro kelas konsol. Sistem kamera Pro 48MP dengan zoom optik 5x. Garansi Resmi Apple Indonesia (IMEI terdaftar).",
                'base_price' => 22999000,
                'discount_price' => null,
                'discount_start' => null,
                'discount_end' => null,
                'weight_grams' => 520,
                'is_featured' => true,
                'image' => 'https://placehold.co/600x600/334155/ffffff?text=iPhone+15+Pro+Max',
                'variants' => [
                    ['sku_variant' => 'IP15PM-NAT-256', 'color_name' => 'Natural Titanium', 'color_hex' => '#94a3b8', 'size_or_capacity' => '8GB/256GB', 'price_adjustment' => 0, 'stock' => 12],
                    ['sku_variant' => 'IP15PM-BLU-512', 'color_name' => 'Blue Titanium', 'color_hex' => '#1e3a8a', 'size_or_capacity' => '8GB/512GB', 'price_adjustment' => 3500000, 'stock' => 6],
                ],
            ],
            [
                'category_id' => $midRange->id,
                'brand_id' => $xiaomi->id,
                'name' => 'Xiaomi Redmi Note 13 Pro+ 5G',
                'slug' => 'xiaomi-redmi-note-13-pro-plus-5g',
                'sku' => 'XM-RN13PP-ID',
                'short_description' => 'Kamera 200MP OIS, Layar Lengkung AMOLED 1.5K 120Hz, 120W HyperCharge, dan sertifikasi tahan air IP68.',
                'description' => "Redmi Note 13 Pro+ 5G membawa fitur flagship ke kelas menengah dengan Dimensity 7200-Ultra, pengisian daya 120W penuh dalam 19 menit, serta perlindungan IP68. Garansi Resmi Xiaomi Indonesia.",
                'base_price' => 5999000,
                'discount_price' => 5499000,
                'discount_start' => now()->subDays(1),
                'discount_end' => now()->addMonth(),
                'weight_grams' => 480,
                'is_featured' => true,
                'image' => 'https://placehold.co/600x600/0f172a/ffffff?text=Redmi+Note+13+Pro+',
                'variants' => [
                    ['sku_variant' => 'RN13PP-BLK-256', 'color_name' => 'Midnight Black', 'color_hex' => '#09090b', 'size_or_capacity' => '8GB/256GB', 'price_adjustment' => 0, 'stock' => 25],
                    ['sku_variant' => 'RN13PP-PUR-512', 'color_name' => 'Aurora Purple', 'color_hex' => '#a855f7', 'size_or_capacity' => '12GB/512GB', 'price_adjustment' => 500000, 'stock' => 18],
                ],
            ],
            [
                'category_id' => $gaming->id,
                'brand_id' => $asus->id,
                'name' => 'ASUS ROG Phone 8 Pro',
                'slug' => 'asus-rog-phone-8-pro',
                'sku' => 'ASUS-ROG8P-ID',
                'short_description' => 'Snapdragon 8 Gen 3, Layar LTPO AMOLED 165Hz, AirTrigger ultrasonik, dan AniMe Vision LED.',
                'description' => "ASUS ROG Phone 8 Pro dirancang untuk gamer kompetitif dengan sistem pendingin GameCool 8, baterai 5500mAh, sertifikasi IP68, dan dukungan AeroActive Cooler X.",
                'base_price' => 14999000,
                'discount_price' => null,
                'discount_start' => null,
                'discount_end' => null,
                'weight_grams' => 620,
                'is_featured' => true,
                'image' => 'https://placehold.co/600x600/18181b/ffffff?text=ROG+Phone+8+Pro',
                'variants' => [
                    ['sku_variant' => 'ROG8P-BLK-512', 'color_name' => 'Phantom Black', 'color_hex' => '#18181b', 'size_or_capacity' => '16GB/512GB', 'price_adjustment' => 0, 'stock' => 7],
                    ['sku_variant' => 'ROG8P-BLK-1TB', 'color_name' => 'Phantom Black', 'color_hex' => '#18181b', 'size_or_capacity' => '24GB/1TB', 'price_adjustment' => 4000000, 'stock' => 2],
                ],
            ],
        ];

        foreach ($productsData as $item) {
            $variants = $item['variants'];
            $image = $item['image'];
            unset($item['variants'], $item['image']);

            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['is_active' => true])
            );

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                ['image_path' => $image, 'sort_order' => 1]
            );

            foreach ($variants as $variant) {
                ProductVariant::updateOrCreate(
                    ['sku_variant' => $variant['sku_variant']],
                    array_merge($variant, [
                        'product_id' => $product->id,
                        'min_stock_alert' => 5,
                        'is_active' => true,
                    ])
                );
            }
        }
    }
}