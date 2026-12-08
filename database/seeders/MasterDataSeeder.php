<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\PaymentMethod;
use App\Models\Promotion;
use App\Models\ShippingMethod;
use App\Models\StoreSetting;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori Handphone
        $categories = [
            ['name' => 'Flagship Smartphone', 'slug' => 'flagship-smartphone', 'description' => 'Smartphone kelas atas dengan performa dan kamera terbaik'],
            ['name' => 'Mid-Range Smartphone', 'slug' => 'mid-range-smartphone', 'description' => 'Smartphone kelas menengah dengan rasio harga dan performa optimal'],
            ['name' => 'Gaming Phone', 'slug' => 'gaming-phone', 'description' => 'Smartphone khusus gaming dengan sistem pendingin dan layar refresh rate tinggi'],
            ['name' => 'Entry Level', 'slug' => 'entry-level', 'description' => 'Smartphone terjangkau untuk kebutuhan komunikasi harian'],
            ['name' => 'Foldable & Flip', 'slug' => 'foldable-flip', 'description' => 'Smartphone layar lipat inovatif'],
        ];
        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], array_merge($cat, ['is_active' => true]));
        }

        // Merek Handphone
        $brands = [
            ['name' => 'Apple', 'slug' => 'apple', 'description' => 'iPhone Resmi iBox & Digimap'],
            ['name' => 'Samsung', 'slug' => 'samsung', 'description' => 'Samsung Galaxy Resmi SEIN'],
            ['name' => 'Xiaomi', 'slug' => 'xiaomi', 'description' => 'Xiaomi, Redmi, & POCO Resmi Indonesia'],
            ['name' => 'OPPO', 'slug' => 'oppo', 'description' => 'OPPO Smartphone Resmi Indonesia'],
            ['name' => 'vivo', 'slug' => 'vivo', 'description' => 'vivo Smartphone Resmi Indonesia'],
            ['name' => 'ASUS ROG', 'slug' => 'asus-rog', 'description' => 'Republic of Gamers Smartphone'],
        ];
        foreach ($brands as $brand) {
            Brand::updateOrCreate(['slug' => $brand['slug']], array_merge($brand, ['is_active' => true]));
        }

        // Metode Pembayaran
        $payments = [
            [
                'name' => 'Transfer Bank BCA',
                'code' => 'TRANSFER_BCA',
                'type' => 'bank_transfer',
                'account_number' => '8830912345',
                'account_holder' => 'PT GadgetStore Indonesia',
                'instructions' => 'Transfer sesuai nominal tagihan hingga 3 digit terakhir ke rekening BCA di atas, lalu unggah bukti transfer.',
            ],
            [
                'name' => 'Transfer Bank Mandiri',
                'code' => 'TRANSFER_MANDIRI',
                'type' => 'bank_transfer',
                'account_number' => '1310098765432',
                'account_holder' => 'PT GadgetStore Indonesia',
                'instructions' => 'Transfer ke rekening Mandiri di atas dan unggah bukti transaksi untuk verifikasi admin.',
            ],
            [
                'name' => 'QRIS / E-Wallet (GoPay, OVO, DANA)',
                'code' => 'EWALLET_QRIS',
                'type' => 'ewallet',
                'account_number' => '081234567890',
                'account_holder' => 'GadgetStore Official',
                'instructions' => 'Lakukan transfer E-Wallet ke nomor tujuan dan unggah tangkapan layar bukti berhasil.',
            ],
            [
                'name' => 'Virtual Account BNI',
                'code' => 'VA_BNI',
                'type' => 'virtual_account',
                'account_number' => '9880123456789012',
                'account_holder' => 'PT GadgetStore Indonesia',
                'instructions' => 'Bayar melalui ATM atau Mobile Banking BNI menu Virtual Account.',
            ],
        ];
        foreach ($payments as $pay) {
            PaymentMethod::updateOrCreate(['code' => $pay['code']], array_merge($pay, ['is_active' => true]));
        }

        // Jasa Pengiriman
        $shippings = [
            ['courier_name' => 'JNE', 'service_name' => 'REG (Reguler + Asuransi)', 'cost_per_kg' => 18000, 'estimated_days' => '2-3 Hari'],
            ['courier_name' => 'JNE', 'service_name' => 'YES (Yakin Esok Sampai)', 'cost_per_kg' => 32000, 'estimated_days' => '1 Hari'],
            ['courier_name' => 'J&T Express', 'service_name' => 'EZ (Reguler)', 'cost_per_kg' => 17000, 'estimated_days' => '2-3 Hari'],
            ['courier_name' => 'SiCepat', 'service_name' => 'BEST (Besok Sampai Tujuan)', 'cost_per_kg' => 28000, 'estimated_days' => '1-2 Hari'],
        ];
        foreach ($shippings as $ship) {
            ShippingMethod::updateOrCreate(
                ['courier_name' => $ship['courier_name'], 'service_name' => $ship['service_name']],
                array_merge($ship, ['is_active' => true])
            );
        }

       // Promo & Voucher
        $promotions = [
            [
                'code' => 'GADGETBARU',
                'name' => 'Diskon Pelanggan Baru Rp 250.000',
                'discount_type' => 'fixed',
                'discount_value' => 250000,
                'min_purchase' => 3000000,
                'max_discount' => 250000,
                'usage_limit' => 100,
                'used_count' => 0,
                'start_date' => now()->subDay(),
                'end_date' => now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'FLAGSHIP10',
                'name' => 'Diskon 10% Pembelian Flagship (Maks. Rp 1.000.000)',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'min_purchase' => 8000000,
                'max_discount' => 1000000,
                'usage_limit' => 50,
                'used_count' => 0,
                'start_date' => now()->subDay(),
                'end_date' => now()->addMonths(3),
                'is_active' => true,
            ],
        ];
        foreach ($promotions as $promo) {
            Promotion::updateOrCreate(['code' => $promo['code']], $promo);
        }

        // Banner Beranda (Menyalin aset lokal agar aman saat migrate:fresh)
        $sourceBanner = public_path('images/banners/promo-smartphone.jpg');
        $targetBanner = 'banners/promo-smartphone.jpg';

        if (file_exists($sourceBanner)) {
            \Illuminate\Support\Facades\Storage::disk('public')->put(
                $targetBanner,
                file_get_contents($sourceBanner)
            );
            $bannerImagePath = $targetBanner;
        } else {
            $bannerImagePath = 'https://placehold.co/1200x420/0f172a/ffffff?text=Promo+Spesial+Smartphone+-+Diskon+20%25';
        }

        Banner::where('image_path', 'like', '%placehold.co%')->delete();

        Banner::updateOrCreate(
            ['title' => 'Promo Spesial Smartphone'],
            [
                'subtitle' => 'Diskon Hingga 20% + Gratis Ongkir ke Seluruh Indonesia',
                'image_path' => $bannerImagePath,
                'link_url' => '/products',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        // Pengaturan Toko
        $settings = [
            ['key' => 'store_name', 'value' => 'GadgetStore ID', 'group' => 'general'],
            ['key' => 'store_tagline', 'value' => 'Pusat Handphone Resmi & Bergaransi', 'group' => 'general'],
            ['key' => 'store_email', 'value' => 'cs@gadgetstore.id', 'group' => 'contact'],
            ['key' => 'store_phone', 'value' => '0812-3456-7890', 'group' => 'contact'],
            ['key' => 'store_whatsapp', 'value' => '6281234567890', 'group' => 'contact'],
            ['key' => 'store_address', 'value' => 'Ruko Roxy Mas Blok C2 No. 18, Jakarta Pusat 10150', 'group' => 'contact'],
            ['key' => 'operational_hours', 'value' => 'Senin - Minggu, 09.00 - 21.00 WIB', 'group' => 'contact'],
        ];
        foreach ($settings as $setting) {
            StoreSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}