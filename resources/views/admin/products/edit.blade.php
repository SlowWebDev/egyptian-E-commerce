@extends('admin.layouts.admin')

@section('title', 'Edit Product - ' . $product->title)
@section('description', 'Edit product details')

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Edit Product</h2>
            <p class="admin-page-description">Update product: {{ $product->title }}</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <a href="{{ route('admin.products.index') }}" class="admin-btn-secondary">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Products</span>
            </a>
        </div>
    </div>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="w-full space-y-6">
            <!-- Product Information -->
            <div class="admin-card">
                <h3 class="text-lg font-semibold text-white mb-4">Product Information</h3>

                <div class="space-y-4">
                    <!-- Title -->
                    <div>
                        <label class="admin-label">Product Title *</label>
                        <input type="text" name="title" value="{{ old('title', $product->title) }}" class="admin-input"
                            required>
                        @error('title')
                            <p class="admin-error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="admin-label">Category</label>
                        <input type="text" name="category" value="{{ old('category', $product->category) }}"
                            class="admin-input" placeholder="e.g., Furniture, Decoration">
                        @error('category')
                            <p class="admin-error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="admin-label">Full Description *</label>
                        <textarea name="description" rows="6" class="admin-input"
                            required>{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="admin-error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Pricing -->
            <div class="admin-card">
                <h3 class="text-lg font-semibold text-white mb-4">Pricing</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Regular Price -->
                    <div>
                        <label class="admin-label">Regular Price (EGP) *</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}"
                            class="admin-input" min="0" step="1" required placeholder="e.g., 15000">
                        @error('price')
                            <p class="admin-error-message">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-400 mt-1">The original price of the product</p>
                    </div>

                    <!-- Sale Price -->
                    <div>
                        <label class="admin-label">Sale Price (EGP)</label>
                        <input type="number" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}"
                            class="admin-input" min="0" step="1" placeholder="e.g., 12000">
                        @error('sale_price')
                            <p class="admin-error-message">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-400 mt-1">Optional: Discounted price for special offers</p>
                    </div>
                </div>

                <!-- Stock -->
                <div>
                    <label class="admin-label">Stock Quantity *</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="admin-input"
                        min="0" step="1" required>
                    @error('stock')
                        <p class="admin-error-message">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-400 mt-1">Available inventory</p>
                </div>
            </div>

            <div id="discount-preview" class="hidden mt-4 p-3 bg-red-500/20 border border-red-500 rounded-lg">
                <p class="text-sm text-red-400">
                    <i class="fas fa-tag mr-2"></i>
                    <span id="discount-text"></span>
                </p>
            </div>
        </div>

        <!-- Images & Status layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Images column -->
            <div class="lg:col-span-2">
                <div class="admin-card">
                    <h3 class="text-lg font-semibold text-white mb-4">Product Images</h3>

                    <div class="space-y-8">
                        <!-- Main Image -->
                        <div class="admin-form-group">
                            <label class="admin-label">Main Image</label>

                            @if($product->image)
                                <div class="mb-3">
                                    <div class="admin-preview-container">
                                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->title }}"
                                            class="admin-image-thumb">
                                    </div>
                                    <p class="text-xs text-gray-400 mt-2">Current image</p>
                                </div>
                            @endif

                            <div class="admin-file-upload">
                                <div class="admin-upload-area" onclick="document.getElementById('image').click()">
                                    <div class="admin-upload-content">
                                        <i class="fas fa-cloud-upload-alt admin-upload-icon"></i>
                                        <span class="admin-upload-label">Choose main image</span>
                                        <p class="admin-upload-hint">JPG, PNG, GIF up to 10MB • Recommended 800x1000px</p>
                                    </div>
                                </div>
                                <input type="file" id="image" name="image" accept="image/*" class="hidden admin-file-input">
                                <div id="main-image-preview" class="admin-image-preview hidden">
                                    <div class="admin-preview-container">
                                        <img src="" alt="Preview" class="admin-preview-image">
                                        <button type="button" id="remove-main-image" class="admin-remove-btn">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @error('image')
                                <p class="admin-error-message">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-400 mt-2">Leave empty to keep current image.</p>
                        </div>

                        <!-- Gallery Images -->
                        <div class="admin-form-group">
                            <label class="admin-label">Gallery Images</label>

                            <div class="admin-file-upload">
                                <div class="admin-upload-area" onclick="document.getElementById('gallery').click()">
                                    <div class="admin-upload-content">
                                        <i class="fas fa-images admin-upload-icon"></i>
                                        <span class="admin-upload-label">Add gallery images</span>
                                        <p class="admin-upload-hint">You can select multiple images • Max 20 images • up to 10MB
                                            each</p>
                                    </div>
                                </div>
                                <input type="file" id="gallery" name="gallery[]" accept="image/*" multiple
                                    class="hidden admin-file-input">

                                <div id="gallery-count" class="hidden mt-3 text-sm text-gray-400">
                                    <span id="gallery-count-text"></span>
                                </div>
                                <div id="gallery-preview" class="admin-gallery-grid mt-3"></div>
                            </div>
                            @error('gallery.*')
                                <p class="admin-error-message">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status column -->
            <div>
                <div class="admin-card h-full flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-white mb-4">Status & Actions</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="admin-label">Publication Status *</label>
                                <select name="status" class="admin-input" required>
                                    <option value="draft" {{ old('status', $product->status) === 'draft' ? 'selected' : '' }}>Draft
                                    </option>
                                    <option value="published" {{ old('status', $product->status) === 'published' ? 'selected' : '' }}>
                                        Published</option>
                                </select>
                                @error('status')
                                    <p class="admin-error-message">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-col gap-3">
                        <button type="submit" class="admin-btn-primary w-full justify-center">
                            <i class="fas fa-save mr-2"></i>
                            Update Product
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="admin-btn-secondary w-full justify-center">
                            <i class="fas fa-times mr-2"></i>
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

@endsection
