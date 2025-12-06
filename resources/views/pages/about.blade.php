@extends('layouts.app')

@section('title', 'من نحن')

@section('description', 'تعرف علينا.')

@section('content')

    <x-page-banner title="من نحن" />

    <section class="py-12 sm:py-16 md:py-20 bg-white">
        <div class="container mx-auto px-4">
            <!-- Page Title -->
            <div class="text-center mb-12" data-aos="fade-up">
                <h1
                    class="text-3xl sm:text-4xl md:text-5xl font-bold bg-gradient-to-r from-amber-600 to-yellow-500 bg-clip-text text-transparent">
                    من نحن
                </h1>
            </div>

            <!-- Company Story Section -->
            <div class="grid lg:grid-cols-2 gap-12 items-center mb-16 md:mb-24">
                <div data-aos="fade-right">
                    @if(!empty($aboutSettings['story_image']))
                        <img src="{{ asset('storage/' . $aboutSettings['story_image']) }}" alt="قصتنا"
                            class="rounded-2xl shadow-2xl w-full h-full object-cover">
                    @else
                        <img src="https://placehold.co/800x600/1f2937/fbbf24?text=Our+Story" alt="قصتنا"
                            class="rounded-2xl shadow-2xl w-full h-full object-cover">
                    @endif
                </div>
                <div data-aos="fade-left">
                    <span
                        class="inline-block text-amber-600 font-semibold text-xs sm:text-sm uppercase mb-2 sm:mb-3">قصتنا</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">عن شركتنا</h2>

                    @if(!empty($aboutSettings['description_paragraph_1']))
                        <p class="text-gray-600 leading-relaxed mb-4">
                            {{ $aboutSettings['description_paragraph_1'] }}
                        </p>
                    @endif

                    @if(!empty($aboutSettings['description_paragraph_2']))
                        <p class="text-gray-600 leading-relaxed mb-4">
                            {{ $aboutSettings['description_paragraph_2'] }}
                        </p>
                    @endif

                    @if(!empty($aboutSettings['description_paragraph_3']))
                        <p class="text-gray-600 leading-relaxed">
                            {{ $aboutSettings['description_paragraph_3'] }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- Mission & Vision Section -->
            <div class="grid md:grid-cols-2 gap-8 md:gap-12">
                @if(!empty($aboutSettings['mission_content']))
                    <div class="bg-gray-50 rounded-2xl p-8 shadow-lg" data-aos="fade-up">
                        <h3 class="text-2xl font-bold text-amber-600 mb-3">مهمتنا</h3>
                        <p class="text-gray-600 leading-relaxed">
                            {{ $aboutSettings['mission_content'] }}
                        </p>
                    </div>
                @endif

                @if(!empty($aboutSettings['vision_content']))
                    <div class="bg-gray-50 rounded-2xl p-8 shadow-lg" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="text-2xl font-bold text-amber-600 mb-3">رؤيتنا</h3>
                        <p class="text-gray-600 leading-relaxed">
                            {{ $aboutSettings['vision_content'] }}
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>

@endsection