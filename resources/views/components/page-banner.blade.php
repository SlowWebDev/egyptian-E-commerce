@props(['title', 'breadcrumb' => 'الرئيسية'])

<section
    class="relative py-16 sm:py-20 md:py-24 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white overflow-hidden">
    <!-- Animated Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0"
            style="background-image: radial-gradient(circle at 2px 2px, rgba(251, 191, 36, 0.15) 1px, transparent 0); background-size: 40px 40px;">
        </div>
    </div>

    <!-- Gradient Overlays -->
    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
    <div class="absolute top-0 left-0 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-yellow-500/10 rounded-full blur-3xl"></div>

    <div class="relative z-10 container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <h1
                class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-4 bg-gradient-to-r from-white via-amber-50 to-white bg-clip-text text-transparent">
                {{ $title }}
            </h1>
            <div class="flex items-center justify-center gap-2 text-sm sm:text-base text-gray-300">
                <a href="/" class="hover:text-amber-400 transition-colors">{{ $breadcrumb }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-amber-400">{{ $title }}</span>
            </div>
        </div>
    </div>
</section>