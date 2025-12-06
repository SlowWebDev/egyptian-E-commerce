@props(['product'])

<div
    class="group bg-white rounded-xl sm:rounded-2xl overflow-hidden shadow-md md:hover:shadow-xl transition-all duration-500 border border-amber-100 hover:border-amber-400 flex flex-col h-full md:hover:-translate-y-1">
    <a href="{{ route('products.buy', $product->slug) }}" class="relative aspect-[4/5] overflow-hidden">
        <img src="{{ $product->image_url }}" alt="{{ $product->title }}"
            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" loading="lazy"
            decoding="async">

        <!-- Gradient Overlay on hover -->
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
        </div>

        <!-- Discount Badge -->
        @if($product->hasDiscount())
            <div
                class="absolute top-2 left-2 sm:top-3 sm:left-3 px-2 py-0.5 sm:px-3 sm:py-1 bg-gradient-to-r from-red-500 to-red-600 text-white text-[10px] sm:text-xs font-bold rounded-full shadow-lg">
                -{{ $product->discount_percentage }}%
            </div>
        @elseif(isset($product->created_at) && $product->created_at && \Carbon\Carbon::parse($product->created_at)->gt(now()->subDays(30)))
            <div
                class="absolute top-2 left-2 sm:top-3 sm:left-3 px-2 py-0.5 sm:px-3 sm:py-1 bg-gradient-to-r from-amber-500 to-yellow-500 text-white text-[10px] sm:text-xs font-bold rounded-full shadow-lg">
                جديد
            </div>
        @endif
    </a>

    <!-- Content -->
    <div class="p-3 sm:p-4 md:p-6 flex flex-col flex-grow">
        <h3
            class="text-sm sm:text-base md:text-xl font-bold text-gray-900 mb-1 sm:mb-2 line-clamp-2 group-hover:text-amber-600 transition-colors duration-300">
            <a href="{{ route('products.buy', $product->slug) }}" class="hover:text-amber-600">{{ $product->title }}</a>
        </h3>

        <div class="mt-auto pt-2 sm:pt-3">
            <div class="flex items-center justify-between">
                <span class="px-2 py-1 rounded-full text-[10px] md:text-xs bg-amber-50 text-amber-700 border-amber-200">
                    {{ ucfirst($product->category ?? 'Product') }}
                </span>
                <div class="text-right">
                    @if($product->hasDiscount())
                        <div class="text-gray-400 line-through text-[10px] md:text-xs">
                            EGP {{ number_format($product->price) }}
                        </div>
                        <div class="text-red-600 font-extrabold text-sm md:text-lg">
                            EGP {{ number_format($product->sale_price) }}
                        </div>
                    @else
                        <span class="text-gray-900 font-extrabold text-sm md:text-lg">
                            EGP {{ number_format($product->price ?? 0) }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="mt-2 flex items-center justify-between gap-2">
                <button type="button" data-add-to-cart data-slug="{{ $product->slug }}" data-qty="1"
                    class="inline-flex items-center gap-2 px-3 py-1.5 text-xs md:text-sm bg-amber-500 hover:bg-amber-600 text-white rounded-md transition-colors">
                    أضف إلى السلة
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m5-9v9m4-9v9m4-9l2 9" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>