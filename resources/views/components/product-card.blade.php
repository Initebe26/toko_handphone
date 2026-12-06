@props(['product'])

@php
    $primaryImage = $product->primaryImage?->image_path ?? $product->images->first()?->image_path;
    $imageUrl = \App\Services\FileUploadService::getImageUrl($primaryImage);
    $totalStock = (int) ($product->variants_sum_stock ?? $product->variants->sum('stock'));
    $hasDiscount = $product->isDiscountActive();
    $displayPrice = $product->effective_price;
    $isNew = $product->created_at && $product->created_at->gte(now()->subDays(14));
@endphp

<div class="card group flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md">
    <a href="{{ route('catalog.show', $product->slug) }}" class="relative block aspect-square overflow-hidden bg-slate-100">
        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover object-center transition duration-300 group-hover:scale-105 {{ $totalStock <= 0 ? 'opacity-60 grayscale' : '' }}">

        <!-- Badges -->
        <div class="absolute left-2.5 top-2.5 flex flex-col gap-1.5">
            @if($totalStock <= 0)
                <span class="rounded-md bg-slate-800 px-2 py-0.5 text-[11px] font-bold uppercase text-white">Stok Habis</span>
            @else
                @if($hasDiscount)
                    @php
                        $discountPercent = round((($product->base_price - $product->discount_price) / $product->base_price) * 100);
                    @endphp
                    <span class="rounded-md bg-rose-600 px-2 py-0.5 text-[11px] font-bold text-white">-{{ $discountPercent }}%</span>
                @endif
                @if($isNew)
                    <span class="rounded-md bg-emerald-600 px-2 py-0.5 text-[11px] font-bold text-white">Baru</span>
                @endif
            @endif
        </div>
    </a>

    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-center justify-between text-xs text-slate-500">
            <span class="font-semibold uppercase tracking-wide text-blue-600">{{ $product->brand?->name ?? 'Official' }}</span>
            <span>{{ $product->category?->name }}</span>
        </div>

        <a href="{{ route('catalog.show', $product->slug) }}" class="mt-1.5 line-clamp-2 text-sm font-bold text-slate-900 group-hover:text-blue-600">
            {{ $product->name }}
        </a>

        <!-- Varian Summary -->
        @if($product->variants->isNotEmpty())
            <p class="mt-1.5 truncate text-xs text-slate-500">
                Varian: {{ $product->variants->pluck('size_or_capacity')->unique()->take(3)->implode(', ') }}
            </p>
        @endif

        <div class="mt-auto pt-3">
            @if($hasDiscount)
                <p class="text-xs text-slate-400 line-through">{{ format_rupiah($product->base_price) }}</p>
                <p class="text-base font-extrabold text-rose-600">{{ format_rupiah($displayPrice) }}</p>
            @else
                <p class="text-base font-extrabold text-slate-900">{{ format_rupiah($displayPrice) }}</p>
            @endif

            <div class="mt-2 flex items-center justify-between border-t border-slate-100 pt-2 text-xs text-slate-500">
                <span class="flex items-center gap-1">
                    <svg class="h-3.5 w-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    {{ number_format($product->reviews_avg_rating ?? 0, 1) }} ({{ $product->reviews_count ?? 0 }})
                </span>
                <span>Stok: {{ $totalStock }}</span>
            </div>
        </div>
    </div>
</div>