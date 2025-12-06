@props(['categories' => []])
<section class="py-12 sm:py-16 md:py-20 bg-gradient-to-b from-white to-amber-50/20">
    <div class="container mx-auto px-4">
        <!-- Section Title -->
        <div class="text-center mb-8 sm:mb-12 md:mb-16" data-aos="fade-up">
            <span class="inline-block text-amber-600 font-semibold text-xs sm:text-sm uppercase mb-2 sm:mb-3">تصفح
                المجموعات</span>
            <h2
                class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold bg-gradient-to-r from-amber-600 to-yellow-500 bg-clip-text text-transparent mb-2 sm:mb-3 md:mb-4">
                أقسامنا</h2>
            <p class="text-gray-600 text-sm sm:text-base md:text-lg max-w-2xl mx-auto px-4">اكتشف أثاث فاخر لكل غرفة في
                منزلك</p>
        </div>

        <!-- Categories Grid - Responsive -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            @php
                $items = collect($categories ?? [])->filter(fn($c) => ($c['visible'] ?? false))->sortBy('order');
            @endphp
            @forelse($items as $i => $c)
                <a href="{{ $c['link'] ?: route('products.index') }}"
                    class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 cursor-pointer"
                    data-aos="fade-up" data-aos-delay="{{ 100 + ($i * 100) }}" aria-label="View {{ $c['title'] }} category">
                    <div class="aspect-[4/5] overflow-hidden">
                        @if(!empty($c['image']))
                            <img src="{{ asset('storage/' . $c['image']) }}" alt="{{ $c['title'] }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @else
                            <img src="https://placehold.co/800x1000/1f2937/fbbf24?text={{ urlencode($c['title'] ?: 'Category') }}"
                                alt="{{ $c['title'] }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @endif
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-5 text-white">
                        <h3 class="text-xl sm:text-2xl font-bold">{{ $c['title'] }}</h3>
                        @if(!empty($c['subtitle']))
                            <p class="text-sm text-white/80">{{ $c['subtitle'] }}</p>
                        @endif
                        <div
                            class="mt-3 flex items-center text-amber-400 text-sm font-semibold opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform group-hover:translate-x-1">
                            <span>استكشف</span>
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </div>
                    </div>
                </a>
            @empty
                <!-- No categories message -->
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">لا توجد أقسام متاحة في الوقت الحالي.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>