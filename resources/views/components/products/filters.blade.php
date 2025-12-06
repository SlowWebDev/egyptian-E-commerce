@props(['categories', 'counts' => []])

<!-- Sidebar Filters -->
<form action="{{ route('products.index') }}" method="GET" class="space-y-6 no-ajax">
    <!-- Preserve other params -->
    @foreach(request()->only(['search', 'sort']) as $k => $v)
        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
    @endforeach

    <div>
        <h3 class="text-sm font-semibold text-gray-900 mb-3">التوفر</h3>
        <div class="space-y-2 text-sm text-gray-700">
            <label class="flex items-center gap-2">
                <input type="radio" name="availability" value="in" {{ request('availability') === 'in' ? 'checked' : '' }}>
                <span>متوفر</span>
            </label>
            <label class="flex items-center gap-2">
                <input type="radio" name="availability" value="out" {{ request('availability') === 'out' ? 'checked' : '' }}>
                <span>غير متوفر</span>
            </label>
            <label class="flex items-center gap-2">
                <input type="radio" name="availability" value="" {{ request('availability') == '' ? 'checked' : '' }}>
                <span>الكل</span>
            </label>
        </div>
    </div>

    <div>
        <h3 class="text-sm font-semibold text-gray-900 mb-3">السعر</h3>
        <div class="flex items-center gap-3">
            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="0"
                class="w-24 p-2 border border-gray-300 rounded-md text-sm">
            <span class="text-gray-500">إلى</span>
            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="5000"
                class="w-28 p-2 border border-gray-300 rounded-md text-sm">
        </div>
    </div>

    <div>
        <h3 class="text-sm font-semibold text-gray-900 mb-3">نوع المنتج</h3>
        <div class="space-y-2 text-sm text-gray-700 max-h-64 overflow-auto pr-1">
            @php $selected = (array) request('types', []); @endphp
            @foreach($categories as $category)
                <label class="flex items-center justify-between gap-2">
                    <span class="flex items-center gap-2">
                        <input type="checkbox" name="types[]" value="{{ $category }}" {{ in_array($category, $selected) ? 'checked' : '' }}>
                        <span>{{ ucfirst($category) }}</span>
                    </span>
                    @if(isset($counts[$category]))
                        <span class="text-gray-400">({{ $counts[$category] }})</span>
                    @endif
                </label>
            @endforeach
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit"
            class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-md text-sm font-semibold">تطبيق</button>
        <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:text-amber-600">إعادة تعيين</a>
    </div>
</form>