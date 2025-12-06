@extends('admin.layouts.admin')

@section('title', 'Products Management')
@section('description', 'Manage your products catalog')

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Products</h2>
            <p class="admin-page-description">Manage your products catalog</p>

            {{-- Category filter (admin-side) --}}
            <form action="{{ route('admin.products.index') }}" method="GET" class="mt-3 flex flex-wrap items-center gap-2 text-xs md:text-sm">
                <span class="text-gray-400">Filter by category:</span>
                <select name="category" class="admin-input w-40 md:w-56" onchange="this.form.submit()">
                    <option value="all">All</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category', 'all') === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>
                @if(request('category') && request('category') !== 'all')
                    <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-300">Reset</a>
                @endif
            </form>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.products.create') }}" class="admin-btn-primary">
                <i class="fas fa-plus"></i>
                <span>Add New Product</span>
            </a>
            <a href="{{ route('admin.products.bulk.export') }}" class="admin-btn-secondary">
                <i class="fas fa-file-csv"></i>
                <span>Export CSV</span>
            </a>
            <div class="relative inline-block group" id="bulk-import-container">
                <button type="button" class="admin-btn-secondary" id="bulk-import-btn">
                    <i class="fas fa-file-import"></i>
                    <span>Bulk Import</span>
                </button>
                
                <div id="bulk-import-dropdown" class="hidden absolute right-0 mt-2 w-96 bg-gray-800 rounded-xl shadow-2xl p-6 z-50 border border-gray-700 transform transition-all duration-200 origin-top-right">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-white">Import Products</h3>
                        <button type="button" id="close-import-btn" class="text-gray-400 hover:text-white">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <!-- Example CSV Download -->
                    <div class="mb-4 p-3 bg-blue-900/20 border border-blue-700/50 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2 text-sm text-blue-300">
                                <i class="fas fa-info-circle"></i>
                                <span>Need help? Download example</span>
                            </div>
                            <a href="{{ route('admin.products.bulk.template') }}" class="text-xs px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded transition-colors">
                                <i class="fas fa-download mr-1"></i> CSV Template
                            </a>
                        </div>
                    </div>

                    <form action="{{ route('admin.products.bulk.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4" id="bulk-import-form">
                        @csrf
                        
                        <!-- CSV File -->
                        <div class="group/file">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-file-csv text-green-500 mr-2"></i> 1. CSV File (Required)
                            </label>
                            <div class="relative">
                                <input type="file" name="sheet" accept=".csv" required id="import-csv"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div class="bg-gray-700 rounded-lg p-3 border border-gray-600 group-hover/file:border-blue-500 transition-colors flex items-center justify-between">
                                    <span class="text-sm text-gray-400 truncate" id="csv-filename">Choose CSV file...</span>
                                    <i class="fas fa-upload text-gray-500"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Direct Images -->
                        <div class="group/file">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-images text-purple-500 mr-2"></i> 2. Product Images (Required)
                            </label>
                            <div class="relative">
                                <input type="file" name="images[]" multiple accept="image/*" id="import-images"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div class="bg-gray-700 rounded-lg p-3 border border-gray-600 group-hover/file:border-blue-500 transition-colors flex items-center justify-between">
                                    <span class="text-sm text-gray-400 truncate" id="images-filename">Choose images...</span>
                                    <i class="fas fa-upload text-gray-500"></i>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Images will be matched by name (e.g. 'sofa' matches 'sofa.jpg')
                            </p>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="admin-btn-primary w-full justify-center relative overflow-hidden" id="import-submit-btn">
                                <span class="relative z-10 flex items-center">
                                    <i class="fas fa-file-import mr-2"></i> Start Import
                                </span>
                                <div class="absolute inset-0 bg-blue-600 w-0 transition-all duration-300" id="import-progress"></div>
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Backdrop -->
                <div id="import-backdrop" class="fixed inset-0 z-40 hidden bg-black/50 backdrop-blur-sm transition-opacity" onclick="document.getElementById('bulk-import-dropdown').classList.add('hidden'); this.classList.add('hidden');"></div>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <form action="{{ route('admin.products.bulk') }}" method="POST" id="products-bulk-form">
            @csrf
            <div class="flex flex-col gap-3 mb-3 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-2 text-xs text-gray-400">
                    <input id="select-all-products" type="checkbox" class="admin-checkbox">
                    <label for="select-all-products">Select all on this page</label>
                </div>
                <div class="flex flex-wrap items-center gap-2 md:gap-3">
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <div class="flex items-center gap-2">
                            <select name="category" class="admin-input w-40 md:w-56">
                                <option value="">Select existing...</option>
                                @foreach(($categories ?? []) as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <span class="hidden sm:inline text-gray-400 text-xs">or</span>
                        <div class="flex items-center gap-2">
                            <input type="text" name="new_category" placeholder="New category name"
                                class="admin-input w-40 md:w-56" />
                        </div>
                        <button type="submit" name="action" value="set_category"
                            class="admin-btn-secondary flex items-center gap-2">
                            <i class="fas fa-tags"></i>
                            <span>Assign Category</span>
                        </button>
                    </div>
                    <button type="submit" name="action" value="publish"
                        class="admin-btn-success flex items-center gap-2">
                        <i class="fas fa-upload"></i>
                        <span>Publish Selected</span>
                    </button>
                    <button type="submit" name="action" value="draft"
                        class="admin-btn-secondary flex items-center gap-2">
                        <i class="fas fa-file-alt"></i>
                        <span>Set as Draft</span>
                    </button>
                    <button type="submit" name="action" value="delete"
                        class="admin-btn-danger flex items-center gap-2"
                        onclick="return confirm('Are you sure you want to delete the selected products? This cannot be undone.');">
                        <i class="fas fa-trash"></i>
                        <span>Delete Selected</span>
                    </button>
                </div>
            </div>
        </form>

        <div class="admin-table-container">
            <table class="admin-main-table">
                    <thead>
                        <tr>
                            <th class="admin-table-header w-10">
                                <input id="select-all-products-header" type="checkbox" class="admin-checkbox" form="products-bulk-form">
                            </th>
                            <th class="admin-table-header">Product</th>
                            <th class="admin-table-header hidden md:table-cell">Category</th>
                            <th class="admin-table-header">Price</th>
                            <th class="admin-table-header">Stock</th>
                            <th class="admin-table-header">Status</th>
                            <th class="admin-table-header hidden lg:table-cell">Created</th>
                            <th class="admin-table-header">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="admin-table-body">
                        @forelse($products as $product)
                            <tr class="admin-table-row">
                                <td class="admin-table-cell">
                                    <input type="checkbox" name="selected_products[]" value="{{ $product->id }}"
                                        class="admin-checkbox product-select-checkbox" form="products-bulk-form">
                                </td>
                                <td class="admin-table-cell" style="min-width: 200px;">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 flex-shrink-0">
                                        <img src="{{ $product->image ? Storage::url($product->image) : 'https://placehold.co/100/1f2937/fbbf24?text=Product' }}"
                                            alt="{{ $product->title }}" class="w-full h-full object-cover rounded-lg">
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm font-medium text-white truncate">{{ $product->title }}</div>
                                        @if($product->description)
                                            <div class="text-xs text-gray-400 truncate">
                                                {{ Str::limit($product->description, 40) }}</div>
                                        @endif
                                        {{-- Show category on mobile --}}
                                        <div class="md:hidden mt-1">
                                            <span class="text-xs px-2 py-0.5 rounded-full bg-blue-900/50 text-blue-300">
                                                {{ ucfirst($product->category ?? 'Uncategorized') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="admin-table-cell hidden md:table-cell">
                                <span class="admin-badge admin-badge-info">
                                    {{ ucfirst($product->category ?? 'Uncategorized') }}
                                </span>
                            </td>
                            <td class="admin-table-cell whitespace-nowrap">
                                @if($product->hasDiscount())
                                    <div class="flex flex-col">
                                        <span class="text-gray-400 line-through text-xs">EGP
                                            {{ number_format($product->price) }}</span>
                                        <span class="text-white font-semibold text-sm">EGP
                                            {{ number_format($product->sale_price) }}</span>
                                    </div>
                                @else
                                    <span class="font-semibold text-white text-sm">EGP
                                        {{ number_format($product->price ?? 0) }}</span>
                                @endif
                            </td>
                            <td class="admin-table-cell whitespace-nowrap">
                                <span
                                    class="text-sm font-semibold {{ $product->stock > 0 ? 'text-green-400' : 'text-red-400' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td class="admin-table-cell whitespace-nowrap">
                                @if($product->status === 'published')
                                    <span class="admin-status-published">Published</span>
                                @else
                                    <span class="admin-status-draft">Draft</span>
                                @endif
                            </td>
                            <td class="admin-table-cell text-gray-400 hidden lg:table-cell">
                                {{ $product->created_at->format('M d, Y') }}
                            </td>
                            <td class="admin-table-cell">
                                <div class="admin-table-actions">
                                    <a href="{{ route('products.show', $product->slug) }}" 
                                       class="admin-action-btn text-white bg-gray-600 hover:bg-gray-500" 
                                       title="View Product" 
                                       target="_blank">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" 
                                       class="admin-action-btn text-white bg-blue-600 hover:bg-blue-700" 
                                       title="Edit Product">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.reviews.index', $product) }}" 
                                       class="admin-action-btn text-white bg-yellow-600 hover:bg-yellow-700" 
                                       title="Reviews">
                                        <i class="fas fa-star"></i>
                                        <span class="text-xs">{{ $product->reviews_count ?? 0 }}</span>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="admin-action-btn text-white bg-red-600 hover:bg-red-700" 
                                                title="Delete Product"
                                                onclick="return confirm('Are you sure you want to delete this product?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="admin-table-cell">
                                <div class="admin-empty-state">
                                    <i class="fas fa-box-open"></i>
                                    <p class="title">No Products Found</p>
                                    <p class="description">Start by adding your first product to the catalog</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
     </div>

    {{-- Pagination --}}
    @if($products->hasPages())
        <div class="admin-mt-6">
            {{ $products->links() }}
        </div>
    @endif
@endsection