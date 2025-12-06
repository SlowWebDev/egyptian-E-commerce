@props(['features' => []])
<section class="py-12 sm:py-16 md:py-20 bg-gradient-to-b from-amber-50/20 to-white">
    <div class="container mx-auto px-4">
        <!-- Section Title -->
        <div class="text-center mb-8 sm:mb-12 md:mb-16" data-aos="fade-up">
            <span
                class="inline-block text-amber-600 font-semibold text-xs sm:text-sm uppercase mb-2 sm:mb-3">خدماتنا</span>
            <h2
                class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold bg-gradient-to-r from-amber-600 to-yellow-500 bg-clip-text text-transparent mb-2 sm:mb-3 md:mb-4">
                ماذا نقدم</h2>
            <p class="text-gray-600 text-sm sm:text-base md:text-lg max-w-2xl mx-auto px-4">حلول أثاث متكاملة من
                الاختيار إلى التركيب</p>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 max-w-6xl mx-auto">
            @php
                $items = collect($features ?? [])->filter(fn($f) => ($f['visible'] ?? false))->sortBy('order');
            @endphp
            @foreach($items as $i => $f)
                <div class="bg-white rounded-2xl p-6 border border-amber-100 hover:border-amber-400 transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-1"
                    data-aos="fade-up" data-aos-delay="{{ 100 + ($i * 100) }}">
                    <div
                        class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-amber-500 to-yellow-500 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="{{ $f['icon'] }} text-white text-2xl" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2 text-center">{{ $f['title'] }}</h3>
                    <p class="text-gray-600 text-sm text-center leading-relaxed">{{ $f['description'] }}</p>
                </div>
            @endforeach
        </div>

        <!-- CTA Section -->
        <div class="text-center mt-12 sm:mt-16" data-aos="fade-up" data-aos-delay="400">
            <div class="inline-block bg-gradient-to-r from-amber-500 to-yellow-500 rounded-2xl p-1 shadow-lg">
                <div class="bg-white rounded-xl px-6 py-5 sm:px-8 sm:py-6">
                    <p class="text-gray-900 font-semibold text-base sm:text-lg mb-3">هل تحتاج مساعدة في اختيار الأثاث
                        المثالي؟</p>
                    <a href="{{ route('contact.index') }}"
                        class="inline-flex items-center gap-2 px-6 py-2.5 sm:px-8 sm:py-3 bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-white font-bold text-sm sm:text-base rounded-lg shadow-lg transition-all duration-300 hover:scale-105">
                        <span>تواصل مع فريقنا</span>
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>