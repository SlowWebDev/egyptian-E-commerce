@props(['testimonials'])

<section class="py-12 sm:py-16 md:py-20 bg-white overflow-hidden">
    <div class="container mx-auto px-4">
        <!-- Section Title -->
        <div class="text-center mb-8 sm:mb-12 md:mb-16" data-aos="fade-up">
            <span class="inline-block text-amber-600 font-semibold text-xs sm:text-sm uppercase mb-2 sm:mb-3">آراء
                العملاء</span>
            <h2
                class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold bg-gradient-to-r from-amber-600 to-yellow-500 bg-clip-text text-transparent mb-2 sm:mb-3 md:mb-4">
                ماذا يقول عملاؤنا</h2>
            <p class="text-gray-600 text-sm sm:text-base md:text-lg max-w-2xl mx-auto px-4">تجارب حقيقية من عملاء راضين
            </p>
        </div>

        <!-- Testimonials Scroller -->
        <div class="relative w-full overflow-hidden py-6 sm:py-8 md:py-12">
            <div class="flex animate-scroll" data-aos="fade-up" data-aos-delay="200">
                @foreach($testimonials as $testimonial)
                    <!-- Testimonial Card -->
                    <div
                        class="flex-shrink-0 w-72 sm:w-80 md:w-96 mx-2 sm:mx-3 md:mx-4 p-4 sm:p-5 md:p-6 bg-amber-50 rounded-xl sm:rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 ease-in-out flex flex-col">
                        <div class="flex items-center mb-3 sm:mb-4">
                            <div
                                class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-br from-amber-600 to-yellow-500 rounded-full flex items-center justify-center text-white font-bold text-lg sm:text-xl mr-3 sm:mr-4 shadow-sm">
                                {{ $testimonial->initials }}
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-base sm:text-lg">{{ $testimonial->name }}</h4>
                                <p class="text-gray-500 text-xs sm:text-sm">{{ $testimonial->location }}</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                            {{ $testimonial->comment }}
                        </p>
                    </div>
                @endforeach
                {{-- Duplicate testimonials for seamless loop --}}
                @foreach($testimonials as $testimonial)
                    <!-- Testimonial Card -->
                    <div
                        class="flex-shrink-0 w-72 sm:w-80 md:w-96 mx-2 sm:mx-3 md:mx-4 p-4 sm:p-5 md:p-6 bg-amber-50 rounded-xl sm:rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 ease-in-out flex flex-col">
                        <div class="flex items-center mb-3 sm:mb-4">
                            <div
                                class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-br from-amber-600 to-yellow-500 rounded-full flex items-center justify-center text-white font-bold text-lg sm:text-xl mr-3 sm:mr-4 shadow-sm">
                                {{ $testimonial->initials }}
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-base sm:text-lg">{{ $testimonial->name }}</h4>
                                <p class="text-gray-500 text-xs sm:text-sm">{{ $testimonial->location }}</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                            {{ $testimonial->comment }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <style>
            @keyframes scroll {
                0% {
                    transform: translateX(0);
                }

                100% {
                    transform: translateX(-50%);
                }
            }

            .animate-scroll {
                animation: scroll 120s linear infinite;
                width: max-content;
            }

            .animate-scroll:hover {
                animation-play-state: paused;
            }
        </style>
    </div>
</section>