@props(['product'])

@php
    $primaryImage = $product->primaryImage?->image_path ?? $product->images->first()?->image_path;
    $imageUrl = \App\Services\FileUploadService::getImageUrl($primaryImage);
    $totalStock = (int) ($product->variants_sum_stock ?? $product->variants->sum('stock'));
    $hasDiscount = $product->isDiscountActive();
    $displayPrice = $product->effective_price;
    $isNew = $product->created_at && $product->created_at->gte(now()->subDays(14));
@endphp

<div class="group relative flex flex-col overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500 hover:shadow-xl hover:shadow-emerald-950/10">
    <a href="{{ route('catalog.show', $product->slug) }}" class="relative block aspect-square overflow-hidden bg-neutral-100">
        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover object-center transition duration-500 group-hover:scale-105 {{ $totalStock <= 0 ? 'opacity-50 grayscale' : '' }}">

        <!-- Badges Kiri Atas -->
        <div class="absolute left-3 top-3 flex flex-col gap-1.5">
            @if($totalStock <= 0)
                <span class="rounded-lg bg-neutral-950/90 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-white backdrop-blur-sm">Stok Habis</span>
            @else
                @if($hasDiscount)
                    @php
                        $discountPercent = round((($product->base_price - $product->discount_price) / $product->base_price) * 100);
                    @endphp
                    <span class="rounded-lg bg-emerald-500 px-2.5 py-1 text-[11px] font-extrabold text-neutral-950 shadow-sm">Hemat {{ $discountPercent }}%</span>
                @endif
                @if($isNew)
                    <span class="rounded-lg bg-neutral-950 px-2.5 py-1 text-[11px] font-bold text-emerald-400 shadow-sm">New Release</span>
                @endif
            @endif
        </div>

        <!-- Badge Garansi Resmi Kanan Atas -->
        <span class="absolute right-3 top-3 rounded-full bg-neutral-950/85 px-2.5 py-0.5 text-[10px] font-bold text-emerald-400 shadow-sm backdrop-blur-sm">
            Garansi Resmi
        </span>

        <!-- Overlay Quick View Hitam-Hijau saat Hover -->
        <div class="absolute inset-x-3 bottom-3 translate-y-3 opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
            <span class="block w-full rounded-xl bg-neutral-950/95 py-2 text-center text-xs font-extrabold text-emerald-400 shadow-lg ring-1 ring-emerald-500/40 backdrop-blur-sm">
                Pilih Varian & Beli
            </span>
        </div>
    </a>

    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-center justify-between text-[11px]">
            <span class="rounded-md bg-neutral-900 px-2 py-0.5 font-bold uppercase tracking-wider text-emerald-400">{{ $product->brand?->name ?? 'Official' }}</span>
            <span class="font-medium text-neutral-400">{{ $product->category?->name }}</span>
        </div>

        <a href="{{ route('catalog.show', $product->slug) }}" class="mt-2 line-clamp-2 text-sm font-bold leading-snug text-neutral-900 transition-colors group-hover:text-emerald-600">
            {{ $product->name }}
        </a>

        <!-- Pilihan Varian -->
        @if($product->variants->isNotEmpty())
            <div class="mt-2 flex flex-wrap gap-1">
                @foreach($product->variants->pluck('size_or_capacity')->unique()->take(3) as $cap)
                    <span class="rounded border border-neutral-200 bg-neutral-50 px-1.5 py-0.5 text-[10px] font-semibold text-neutral-700">{{ $cap }}</span>
                @endforeach
            </div>
        @endif

        <div class="mt-auto pt-3.5">
            @if($hasDiscount)
                <p class="text-xs font-medium text-neutral-400 line-through">{{ format_rupiah($product->base_price) }}</p>
                <p class="text-base font-extrabold tracking-tight text-emerald-600">{{ format_rupiah($displayPrice) }}</p>
            @else
                <p class="text-base font-extrabold tracking-tight text-neutral-900">{{ format_rupiah($displayPrice) }}</p>
            @endif

            <div class="mt-3 flex items-center justify-between border-t border-neutral-100 pt-2.5 text-xs">
                <span class="flex items-center gap-1 font-semibold text-neutral-700">
                    <svg class="h-3.5 w-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    {{ number_format($product->reviews_avg_rating ?? 0, 1) }} <span class="font-normal text-neutral-400">({{ $product->reviews_count ?? 0 }})</span>
                </span>
                @if($totalStock > 0 && $totalStock <= 5)
                    <span class="font-bold text-amber-600">Sisa {{ $totalStock }} unit</span>
                @elseif($totalStock > 5)
                    <span class="font-semibold text-emerald-600">Tersedia ({{ $totalStock }})</span>
                @else
                    <span class="font-medium text-neutral-400">Habis</span>
                @endif
            </div>
        </div>
    </div>
</div>
