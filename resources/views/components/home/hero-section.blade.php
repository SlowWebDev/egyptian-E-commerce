<section class="relative h-[60vh] sm:h-[70vh] md:h-[85vh] min-h-[500px] overflow-hidden">
    <div class="swiper hero-swiper h-full">
        <div class="swiper-wrapper">
@foreach($settings['hero_slides'] as $index => $slide)
    <div class="swiper-slide">
        <div class="relative h-full">
            <!-- Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-black/60 via-black/30 to-amber-900/40 z-10"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent z-10"></div>


            @php
                $desktopImage = $slide['image'];
                $mobileImage = !empty($slide['mobile_image']) ? $slide['mobile_image'] : $desktopImage;
                $hasCustomMobile = !empty($slide['mobile_image']);
            @endphp

            @php
                // Determine image source
                $imageSrc = $hasCustomMobile && !empty($mobileImage) ? $mobileImage : $desktopImage;
                $imageUrl = Storage::url($imageSrc);
            @endphp

            @if($hasCustomMobile && !empty($mobileImage) && !empty($desktopImage))
                <picture class="absolute inset-0 w-full h-full">
                    <source media="(max-width: 767px)" srcset="{{ Storage::url($mobileImage) }}">
                    <source media="(min-width: 768px)" srcset="{{ Storage::url($desktopImage) }}">
                    <img src="{{ Storage::url($desktopImage) }}" 
                         alt="Hero slide {{ $index + 1 }}" 
                         class="absolute inset-0 w-full h-full object-cover object-center"
                         style="object-fit: cover; object-position: center;"
                         width="1920" height="1080"
                         {{ $index === 0 ? 'fetchpriority="high" loading="eager"' : 'loading="lazy"' }}
                         decoding="async">
                </picture>
            @else
                <img src="{{ $imageUrl }}" 
                     alt="Hero slide {{ $index + 1 }}" 
                     class="absolute inset-0 w-full h-full object-cover object-center"
                     style="object-fit: cover; object-position: center;"
                     width="1920" height="1080"
                     {{ $index === 0 ? 'fetchpriority="high" loading="eager"' : 'loading="lazy"' }}
                     decoding="async">
            @endif

            <!-- Hero Content -->
            <div class="absolute inset-0 z-20 flex items-center px-4 sm:px-6 md:px-12 lg:px-20">
                <div class="max-w-3xl space-y-3 sm:space-y-4 md:space-y-6">
                    <!-- Main Title -->
                    @php
                        $title = $slide['title'] ?: 'Mansour Furniture';
                        $titleWords = explode(' ', $title, 2);
                    @endphp
                    <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-8xl font-black leading-normal">
                        <span class="block bg-gradient-to-r from-amber-400 via-amber-300 to-yellow-500 bg-clip-text text-transparent">
                            {{ $titleWords[0] ?? 'Mansour' }}
                        </span>
                        @if(isset($titleWords[1]))
                        <span class="block text-white mt-0.5 sm:mt-1">
                            {{ $titleWords[1] }}
                        </span>
                        @endif
                    </h1>
                    
                    <!-- Subtitle -->
                    <p class="text-sm sm:text-base md:text-xl lg:text-2xl text-white/90 font-light max-w-xl drop-shadow-lg">
                        {{ $slide['subtitle'] ?: 'Premium Furniture for Your Dream Space' }}
                    </p>

                    <!-- Single CTA Button -->
                    <div class="pt-3 sm:pt-4 md:pt-6">
                        <a href="{{ $slide['button_link'] ?: route('products.index') }}" 
                           class="inline-flex items-center gap-2 px-4 py-2 sm:px-5 sm:py-2.5 md:px-6 md:py-3 bg-gradient-to-r from-amber-500 via-yellow-500 to-amber-600 hover:from-amber-600 hover:via-yellow-600 hover:to-amber-700 text-white font-bold text-xs sm:text-sm rounded-lg shadow-xl hover:shadow-amber-500/50 transition-all duration-300 hover:scale-105">
                            {{ $slide['button_text'] ?: 'Explore Collection' }}
                            <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

        </div>
        
        <!-- Pagination -->
        <div class="swiper-pagination [&>span.swiper-pagination-bullet]:bg-white/50 [&>span.swiper-pagination-bullet-active]:bg-amber-400 [&>span.swiper-pagination-bullet-active]:w-12 [&>span.swiper-pagination-bullet]:transition-all"></div>
    </div>
           
</section>
