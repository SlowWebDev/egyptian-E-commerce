@extends('layouts.app')

@section('title', 'منتجات الأثاث لدينا')
@section('description', 'تصفح مجموعة الأثاث الفاخرة لدينا')

@section('content')
<x-page-banner title="منتجاتنا" />

<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-12 gap-6">
            <!-- Desktop Sidebar Filters -->
            <aside class="hidden lg:block lg:col-span-3">
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fas fa-filter text-amber-500"></i>
                        تصفية
                    </h2>
                    <x-products.filters :categories="$categories" :counts="$categoryCounts ?? []" />
                </div>
            </aside>

            <!-- Main Content -->
            <div class="col-span-12 lg:col-span-9">
                <!-- Top Bar -->
                <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <!-- Results Count & Mobile Filter Button -->
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-600">
                                <span class="font-semibold text-gray-900">{{ $products->total() }}</span> منتجات وجدت
                            </div>
                            <button type="button" class="lg:hidden inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-sm font-semibold transition-colors filters-open">
                                <i class="fas fa-sliders-h"></i>
                                تصفية
                            </button>
                        </div>

                        <!-- Sort Dropdown -->
                        <form action="{{ route('products.index') }}" method="GET" class="flex items-center gap-2 no-ajax">
                            @foreach(request()->except('sort') as $key => $val)
                                @if(is_array($val))
                                    @foreach($val as $v)
                                        <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                    @endforeach
                                @else
                                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                @endif
                            @endforeach
                            <label for="sort" class="text-sm text-gray-600 font-medium">ترتيب حسب:</label>
                            <select id="sort" name="sort" class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" onchange="this.form.submit()">
                                <option value="best" {{ request('sort','best')=='best' ? 'selected' : '' }}>الأكثر مبيعاً</option>
                                <option value="newest" {{ request('sort')=='newest' ? 'selected' : '' }}>الأحدث أولاً</option>
                                <option value="price_asc" {{ request('sort')=='price_asc' ? 'selected' : '' }}>السعر: من الأقل للأعلى</option>
                                <option value="price_desc" {{ request('sort')=='price_desc' ? 'selected' : '' }}>السعر: من الأعلى للأقل</option>
                            </select>
                        </form>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
                    <form action="{{ route('products.index') }}" method="GET" class="no-ajax">
                        @foreach(request()->except('search') as $key => $val)
                            @if(is_array($val))
                                @foreach($val as $v)
                                    <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                            @endif
                        @endforeach
                        <div class="relative">
                            <input type="text" 
                                   name="search" 
                                   placeholder="ابحث عن أثاث..." 
                                   value="{{ request('search') }}" 
                                   class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all">
                            <button type="submit" class="absolute left-3 top-1/2 -translate-y-1/2 text-amber-500 hover:text-amber-600 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                            @if(request('search'))
                            <a href="{{ route('products.index', request()->except('search')) }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </a>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Active Filters Tags -->
                @if(request()->hasAny(['search', 'types', 'availability', 'min_price', 'max_price']))
                <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm font-semibold text-gray-700">الفلاتر النشطة:</span>
                        
                        @if(request('search'))
                        <span class="inline-flex items-center gap-2 px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-sm">
                            بحث: "{{ request('search') }}"
                            <a href="{{ route('products.index', request()->except('search')) }}" class="hover:text-amber-900">
                                <i class="fas fa-times"></i>
                            </a>
                        </span>
                        @endif

                        @if(request('types'))
                        @foreach((array)request('types') as $type)
                        <span class="inline-flex items-center gap-2 px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-sm">
                            {{ ucfirst($type) }}
                            <a href="{{ route('products.index', array_merge(request()->except('types'), ['types' => array_diff((array)request('types'), [$type])])) }}" class="hover:text-amber-900">
                                <i class="fas fa-times"></i>
                            </a>
                        </span>
                        @endforeach
                        @endif

                        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1 px-3 py-1 bg-gray-100 text-gray-700 hover:bg-gray-200 rounded-full text-sm font-medium transition-colors">
                            <i class="fas fa-redo text-xs"></i>
                            مسح الكل
                        </a>
                    </div>
                </div>
                @endif

                <!-- Products Grid -->
                <x-products.product-grid :products="$products" />
            </div>
        </div>

        <!-- Mobile Filters Drawer -->
        <div class="lg:hidden">
            <div class="filters-overlay fixed inset-0 bg-black/60 opacity-0 invisible transition-all duration-300 z-[60]"></div>
            <aside class="filters-drawer fixed inset-y-0 left-0 w-[320px] max-w-[90vw] bg-white shadow-2xl transform -translate-x-full transition-transform duration-300 z-[70] overflow-y-auto">
                <div class="sticky top-0 bg-white px-4 py-4 border-b flex items-center justify-between z-10">
                    <h3 class="text-lg font-bold text-gray-900">تصفية</h3>
                    <button type="button" class="filters-close p-2 text-gray-600 hover:text-gray-900 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="p-4">
                    <x-products.filters :categories="$categories" :counts="$categoryCounts ?? []" />
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
