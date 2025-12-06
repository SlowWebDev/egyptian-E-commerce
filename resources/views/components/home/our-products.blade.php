@props(['products'])

<section class="py-12 sm:py-16 md:py-20 bg-white">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-8 sm:mb-12 md:mb-16" data-aos="fade-up">
            <span class="inline-block text-amber-600 font-semibold text-xs sm:text-sm uppercase mb-2 sm:mb-3">أحدث
                الوصولات</span>
            <h2
                class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold bg-gradient-to-r from-amber-600 to-yellow-500 bg-clip-text text-transparent mb-2 sm:mb-3 md:mb-4">
                منتجاتنا
            </h2>
            <p class="text-gray-600 text-sm sm:text-base md:text-lg max-w-2xl mx-auto px-4">اكتشف أحدث مجموعة أثاث لدينا
            </p>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="max-w-7xl mx-auto px-4" data-aos="fade-up" data-aos-delay="100">
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-4 sm:gap-5 md:gap-6">
            @foreach($products->sortByDesc('created_at')->take(4) as $product)
                <div
                    class="group bg-white rounded-xl sm:rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 border border-amber-100 hover:border-amber-400 flex flex-col h-full">
                    <!-- Image Container -->
                    <a href="{{ route('products.buy', $product->slug) }}" class="relative aspect-[4/5] overflow-hidden"
                        aria-label="View details for {{ $product->title }}">
                        <img src="{{ $product->image_url }}" alt="{{ $product->title }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            loading="lazy" decoding="async">

                        <!-- Gradient Overlay on hover -->
                        <div
                            class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>

                        <!-- New Badge -->
                        @if(isset($product->created_at) && $product->created_at && \Carbon\Carbon::parse($product->created_at)->gt(now()->subDays(30)))
                            <div
                                class="absolute top-2 left-2 sm:top-3 sm:left-3 px-2 py-0.5 sm:px-3 sm:py-1 bg-gradient-to-r from-amber-500 to-yellow-500 text-white text-[10px] sm:text-xs font-bold rounded-full shadow-lg">
                                جديد
                            </div>
                        @endif
                    </a>

                    <!-- Content -->
                    <div class="p-3 sm:p-4 md:p-5 flex flex-col flex-grow">
                        <h3
                            class="text-base sm:text-lg font-bold text-gray-900 mb-1.5 sm:mb-2 line-clamp-2 min-h-[2.5rem] sm:min-h-[3.5rem] group-hover:text-amber-600 transition-colors duration-300">
                            {{ $product->title }}
                        </h3>
                        <p class="text-gray-600 text-xs sm:text-sm line-clamp-2 leading-relaxed flex-grow">
                            {{ $product->description }}
                        </p>

                        <!-- Footer -->
                        <div class="mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-gray-100 flex items-center justify-between">
                            <span
                                class="text-amber-600 font-semibold text-xs sm:text-sm">{{ ucfirst($product->category ?? 'Premium') }}</span>
                            <a href="{{ route('products.buy', $product->slug) }}"
                                class="text-amber-600 hover:text-amber-700 transition-colors" aria-hidden="true"
                                tabindex="-1">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- View All Button -->
        <div class="text-center mt-8 sm:mt-10 md:mt-12" data-aos="fade-up" data-aos-delay="200">
            <a href="{{ route('products.index') }}"
                class="inline-flex items-center gap-2 px-6 py-2.5 sm:px-7 sm:py-3 md:px-8 md:py-3 bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-white font-bold text-sm sm:text-base rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                <span>عرض كل المنتجات</span>
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6">
                    </path>
                </svg>
            </a>
        </div>
    </div>
</section>