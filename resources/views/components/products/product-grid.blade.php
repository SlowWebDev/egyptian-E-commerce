@props(['products'])

<div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-4 md:gap-6 lg:gap-8">
    @forelse($products as $product)
        <x-products.card :product="$product" />
    @empty
        <!-- Skeleton placeholders to preview layout -->
        @for($i = 0; $i < 9; $i++)
            <div class="group bg-white rounded-xl sm:rounded-2xl overflow-hidden shadow-lg border border-amber-100 animate-pulse">
                <div class="relative aspect-[3/4] lg:aspect-[4/5] bg-gray-200 skeleton"></div>
                <div class="p-4">
                    <div class="h-4 w-3/4 mb-2 skeleton"></div>
                    <div class="h-3 w-full mb-2 skeleton"></div>
                    <div class="h-3 w-5/6 skeleton"></div>
                </div>
            </div>
        @endfor
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-12">
    {{ $products->links() }}
</div>
