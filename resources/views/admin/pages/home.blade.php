@extends('admin.layouts.admin')

@section('title', 'Home Page Management')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">
                <i class="fas fa-home mr-3"></i>
                Home Page Management
            </h1>
            <p class="admin-page-description">
                Manage hero section, categories, and features for the furniture store homepage
            </p>
        </div>
        <div class="admin-flex-end">
            <a href="{{ route('home') }}" target="_blank" class="admin-btn-secondary">
                <i class="fas fa-external-link-alt"></i>
                Preview Home Page
            </a>
        </div>
    </div>

    <form action="{{ route('admin.pages.home.update') }}" method="POST" enctype="multipart/form-data" class="space-y-12">
        @csrf
        @method('PUT')

        <!-- Hero Section -->
        <div class="admin-content-container">
            <div class="mb-8">
                <div class="admin-section-title mb-2">
                    <i class="fas fa-star text-yellow-400"></i>
                    Hero Section
                </div>
                <p class="text-gray-400 text-sm">Manage the hero slider. Each slide can have its own image, title, subtitle,
                    and button.</p>
            </div>

            <div class="space-y-12">
                @foreach($homeSettings['hero_slides'] as $index => $slide)
                    <div class="border border-gray-700 rounded-xl p-6 bg-gray-800/40 hover:bg-gray-800/60 transition-colors">
                        <h4 class="text-white font-medium flex items-center border-b border-gray-700 pb-3 mb-6">
                            <span
                                class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-500/20 text-blue-400 text-sm font-bold mr-3">{{ $index + 1 }}</span>
                            Slide {{ $index + 1 }} Configuration
                        </h4>

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                            <!-- Image Upload -->
                            <div class="lg:col-span-1 space-y-6">
                                <!-- Desktop Image -->
                                <div class="admin-form-group">
                                    <label class="admin-label flex items-center gap-2 mb-2">
                                        <i class="fas fa-desktop text-blue-400"></i>
                                        Desktop Image
                                    </label>
                                    <div class="admin-file-upload">
                                        <div class="admin-upload-area"
                                            onclick="document.getElementById('hero_slide_{{ $index }}').click()">
                                            <div class="admin-upload-content">
                                                <i class="fas fa-cloud-upload-alt admin-upload-icon"></i>
                                                <span class="admin-upload-label">Choose Desktop Image</span>
                                                <p class="admin-upload-hint">Recommended: 1920×1080px (16:9)</p>
                                                <p class="admin-upload-hint text-xs">JPG, PNG, WebP up to 5MB</p>
                                            </div>
                                        </div>
                                        <input type="file" id="hero_slide_{{ $index }}" name="hero_slides[{{ $index }}][image]"
                                            accept="image/*" class="hidden"
                                            onchange="previewImage(this, 'slide-{{ $index }}-preview')">
                                        <input type="hidden" id="hero_slide_{{ $index }}_existing"
                                            name="hero_slides[{{ $index }}][existing_image]" value="{{ $slide['image'] }}">

                                        @if(!empty($slide['image']))
                                            <div class="admin-image-preview mt-4">
                                                <div class="admin-preview-container relative">
                                                    <img src="{{ asset('storage/' . $slide['image']) }}"
                                                        alt="Slide {{ $index + 1 }}" class="admin-preview-image">
                                                    <button type="button"
                                                        class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center transition-colors"
                                                        onclick="removeImage(this, 'hero_slide_{{ $index }}_existing')"
                                                        title="Remove Image">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                    <span class="text-sm text-gray-400 mt-2 block">Current Desktop Image</span>
                                                </div>
                                            </div>
                                        @endif
                                        <div id="slide-{{ $index }}-preview" class="admin-image-preview"></div>
                                    </div>
                                </div>

                                <!-- Mobile Image (Optional) -->
                                <div class="admin-form-group">
                                    <label class="admin-label flex items-center gap-2 mb-2">
                                        <i class="fas fa-mobile-alt text-green-400"></i>
                                        Mobile Image <span class="text-xs text-gray-500">(Optional)</span>
                                    </label>
                                    <div class="admin-file-upload">
                                        <div class="admin-upload-area"
                                            onclick="document.getElementById('hero_slide_mobile_{{ $index }}').click()">
                                            <div class="admin-upload-content">
                                                <i class="fas fa-cloud-upload-alt admin-upload-icon"></i>
                                                <span class="admin-upload-label">Choose Mobile Image</span>
                                                <p class="admin-upload-hint">Recommended: 768×1024px (3:4)</p>
                                                <p class="admin-upload-hint text-xs">JPG, PNG, WebP up to 5MB</p>
                                            </div>
                                        </div>
                                        <input type="file" id="hero_slide_mobile_{{ $index }}"
                                            name="hero_slides[{{ $index }}][mobile_image]" accept="image/*" class="hidden"
                                            onchange="previewImage(this, 'slide-mobile-{{ $index }}-preview')">
                                        <input type="hidden" id="hero_slide_mobile_{{ $index }}_existing"
                                            name="hero_slides[{{ $index }}][existing_mobile_image]"
                                            value="{{ $slide['mobile_image'] ?? '' }}">

                                        @if(!empty($slide['mobile_image']))
                                            <div class="admin-image-preview mt-4">
                                                <div class="admin-preview-container relative">
                                                    <img src="{{ asset('storage/' . $slide['mobile_image']) }}"
                                                        alt="Mobile Slide {{ $index + 1 }}" class="admin-preview-image">
                                                    <button type="button"
                                                        class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center transition-colors"
                                                        onclick="removeImage(this, 'hero_slide_mobile_{{ $index }}_existing')"
                                                        title="Remove Image">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                    <span class="text-sm text-gray-400 mt-2 block">Current Mobile Image</span>
                                                </div>
                                            </div>
                                        @endif
                                        <div id="slide-mobile-{{ $index }}-preview" class="admin-image-preview"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Text Content -->
                            <div class="lg:col-span-2 space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="admin-form-group">
                                        <label class="admin-label mb-2">Title</label>
                                        <input type="text" name="hero_slides[{{ $index }}][title]"
                                            value="{{ old("hero_slides.$index.title", $slide['title']) }}" class="admin-input"
                                            placeholder="e.g., Mansour Furniture">
                                    </div>
                                    <div class="admin-form-group">
                                        <label class="admin-label mb-2">Subtitle</label>
                                        <input type="text" name="hero_slides[{{ $index }}][subtitle]"
                                            value="{{ old("hero_slides.$index.subtitle", $slide['subtitle']) }}"
                                            class="admin-input" placeholder="e.g., Premium Furniture">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="admin-form-group">
                                        <label class="admin-label mb-2">Button Text</label>
                                        <input type="text" name="hero_slides[{{ $index }}][button_text]"
                                            value="{{ old("hero_slides.$index.button_text", $slide['button_text']) }}"
                                            class="admin-input" placeholder="e.g., Shop Now">
                                    </div>
                                    <div class="admin-form-group">
                                        <label class="admin-label mb-2">Button Link</label>
                                        <select name="hero_slides[{{ $index }}][button_link]" class="admin-input">
                                            <option value="">-- Select Page --</option>
                                            <optgroup label="Pages">
                                                <option value="{{ route('home') }}" {{ old("hero_slides.$index.button_link", $slide['button_link']) == route('home') ? 'selected' : '' }}>Home Page
                                                </option>
                                                <option value="{{ route('about') }}" {{ old("hero_slides.$index.button_link", $slide['button_link']) == route('about') ? 'selected' : '' }}>About Page
                                                </option>
                                                <option value="{{ route('products.index') }}" {{ old("hero_slides.$index.button_link", $slide['button_link']) == route('products.index') ? 'selected' : '' }}>
                                                    Products
                                                    Page</option>
                                                <option value="{{ route('contact.index') }}" {{ old("hero_slides.$index.button_link", $slide['button_link']) == route('contact.index') ? 'selected' : '' }}>Contact
                                                    Page
                                                </option>
                                            </optgroup>
                                            @if($products->count())
                                                <optgroup label="Products">
                                                    @foreach($products as $product)
                                                        <option value="{{ route('products.show', $product->slug) }}" {{ old("hero_slides.$index.button_link", $slide['button_link']) == route('products.show', $product->slug) ? 'selected' : '' }}>{{ $product->title }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Our Categories -->
        <div class="admin-content-container">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <div class="admin-section-title mb-2">
                        <i class="fas fa-th-large text-amber-400"></i>
                        Our Categories
                    </div>
                    <p class="text-gray-400 text-sm">Manage up to 4 categories shown on home page</p>
                </div>
                <button type="button" class="admin-btn-primary w-full sm:w-auto" id="add-category-btn">
                    <i class="fas fa-plus mr-2"></i>
                    Add Category
                </button>
            </div>
            <div id="categories-container" class="space-y-8">
                @php $existingCats = array_values(array_filter($categories, fn($c) => !empty($c['title']))); @endphp
                @forelse($existingCats as $i => $cat)
                    <div class="category-item border border-gray-700 rounded-xl p-6 bg-gray-800/40 hover:bg-gray-800/60 transition-colors"
                        data-index="{{ $i }}">
                        <div class="flex items-center justify-between mb-6 border-b border-gray-700 pb-4">
                            <h5 class="text-white font-semibold flex items-center">
                                <span
                                    class="category-number inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-500/20 text-amber-400 text-sm font-bold mr-3">{{ $i + 1 }}</span>
                                <span class="category-heading">Category {{ $i + 1 }}</span>
                            </h5>
                            <button type="button" data-remove-category class="admin-btn-danger px-3 py-1 text-sm">
                                <i class="fas fa-trash mr-1"></i>
                                Remove
                            </button>
                        </div>

                        <div class="space-y-8">
                            <!-- Category Info -->
                            <div class="space-y-4">
                                <h6 class="text-white font-medium text-sm flex items-center mb-4">
                                    <i class="fas fa-info-circle text-blue-400 mr-2"></i>
                                    Category Information
                                </h6>

                                <div class="space-y-6">
                                    <div class="admin-form-group">
                                        <label class="admin-label mb-2" for="category_{{ $i }}_title">Title</label>
                                        <input type="text" id="category_{{ $i }}_title" name="categories[{{ $i }}][title]"
                                            value="{{ old("categories.$i.title", $cat['title']) }}" class="admin-input"
                                            placeholder="e.g., Living Rooms">
                                    </div>

                                    <div class="admin-form-group">
                                        <label class="admin-label mb-2" for="category_{{ $i }}_subtitle">Subtitle</label>
                                        <input type="text" id="category_{{ $i }}_subtitle" name="categories[{{ $i }}][subtitle]"
                                            value="{{ old("categories.$i.subtitle", $cat['subtitle']) }}" class="admin-input"
                                            placeholder="e.g., Style & Comfort">
                                    </div>

                                    <div class="admin-form-group">
                                        <label class="admin-label mb-2" for="category_{{ $i }}_link">Link to Page</label>
                                        <select id="category_{{ $i }}_link" name="categories[{{ $i }}][link]"
                                            class="admin-input">
                                            <option value="">-- Select Page --</option>
                                            <optgroup label="Pages">
                                                <option value="{{ route('home') }}" {{ old("categories.$i.link", $cat['link']) == route('home') ? 'selected' : '' }}>Home Page</option>
                                                <option value="{{ route('about') }}" {{ old("categories.$i.link", $cat['link']) == route('about') ? 'selected' : '' }}>About Page</option>
                                                <option value="{{ route('products.index') }}" {{ old("categories.$i.link", $cat['link']) == route('products.index') ? 'selected' : '' }}>Products Page
                                                </option>
                                                <option value="{{ route('contact.index') }}" {{ old("categories.$i.link", $cat['link']) == route('contact.index') ? 'selected' : '' }}>Contact Page
                                                </option>
                                            </optgroup>
                                            @if($products->count())
                                                <optgroup label="Products">
                                                    @foreach($products as $product)
                                                        <option value="{{ route('products.show', $product->slug) }}" {{ old("categories.$i.link", $cat['link']) == route('products.show', $product->slug) ? 'selected' : '' }}>{{ $product->title }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Category Image -->
                            <div class="space-y-4">
                                <h6 class="text-white font-medium text-sm flex items-center mb-4">
                                    <i class="fas fa-image text-purple-400 mr-2"></i>
                                    Category Image
                                </h6>

                                <div class="admin-form-group">
                                    <label class="admin-label mb-2" for="category_{{ $i }}_image">
                                        Upload Category Image
                                        <span class="text-xs text-gray-400 font-normal ml-2">(Required for display)</span>
                                    </label>
                                    <div class="admin-file-upload">
                                        <div class="admin-upload-area"
                                            onclick="document.getElementById('category_{{ $i }}_image').click()">
                                            <div class="admin-upload-content">
                                                <i class="fas fa-cloud-upload-alt admin-upload-icon"></i>
                                                <span class="admin-upload-label">Choose category image</span>
                                                <p class="admin-upload-hint">JPG, PNG, GIF up to 5MB</p>
                                                <p class="text-xs text-amber-400 mt-1">
                                                    <i class="fas fa-info-circle mr-1"></i>
                                                    Recommended: 800x600px for best results
                                                </p>
                                            </div>
                                        </div>
                                        <input type="file" id="category_{{ $i }}_image" name="categories[{{ $i }}][image]"
                                            accept="image/*" class="hidden"
                                            onchange="previewImage(this, 'category-{{ $i }}-preview')">
                                        <input type="hidden" name="categories[{{ $i }}][existing_image]"
                                            value="{{ $cat['image'] }}">
                                        <input type="hidden" name="categories[{{ $i }}][visible]" value="1">
                                        <input type="hidden" name="categories[{{ $i }}][order]" value="{{ $i }}">

                                        @if(!empty($cat['image']))
                                            <div class="admin-image-preview mt-4">
                                                <div class="admin-preview-container relative">
                                                    <img src="{{ asset('storage/' . $cat['image']) }}" alt="Category {{ $i + 1 }}"
                                                        class="admin-preview-image">
                                                    <button type="button"
                                                        class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center transition-colors"
                                                        onclick="removeImage(this, 'categories[{{ $i }}][existing_image]')"
                                                        title="Remove Image">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                    <span class="text-sm text-gray-400 mt-2 block">Current category image</span>
                                                </div>
                                            </div>
                                        @endif
                                        <div id="category-{{ $i }}-preview" class="admin-image-preview"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 text-gray-400">
                        <i class="fas fa-th-large text-4xl mb-3 opacity-50"></i>
                        <p>No categories added yet. Click "Add Category" to get started.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- What We Offer -->
        <div class="admin-content-container">
            <div class="mb-8">
                <div class="admin-section-title mb-2">
                    <i class="fas fa-concierge-bell text-yellow-400"></i>
                    What We Offer (Features)
                </div>
                <p class="text-gray-400 text-sm">Manage up to 6 features/services shown on the home page</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @for($i = 0; $i < 6; $i++)
                    @php $f = $features[$i] ?? ['icon' => 'fas fa-check-circle', 'title' => '', 'description' => '', 'visible' => true, 'order' => $i]; @endphp
                    <div
                        class="border border-gray-700 rounded-lg p-6 bg-gray-800/40 hover:bg-gray-800/60 transition-colors h-full">
                        <h5 class="text-white font-semibold mb-6 flex items-center border-b border-gray-700 pb-3">
                            <span
                                class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-yellow-500/20 text-yellow-400 text-sm mr-2">{{ $i + 1 }}</span>
                            Feature {{ $i + 1 }}
                        </h5>

                        <div class="space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="admin-label mb-2">Icon</label>
                                    <select name="features[{{ $i }}][icon]" class="admin-input"
                                        onchange="updateIconPreview(this, 'icon-preview-{{ $i }}')">
                                        <option value="">-- Select Icon --</option>
                                        <option value="fas fa-truck" {{ old("features.$i.icon", $f['icon']) == 'fas fa-truck' ? 'selected' : '' }}>Free Delivery</option>
                                        <option value="fas fa-shield-alt" {{ old("features.$i.icon", $f['icon']) == 'fas fa-shield-alt' ? 'selected' : '' }}>Warranty</option>
                                        <option value="fas fa-tools" {{ old("features.$i.icon", $f['icon']) == 'fas fa-tools' ? 'selected' : '' }}>Installation</option>
                                        <option value="fas fa-couch" {{ old("features.$i.icon", $f['icon']) == 'fas fa-couch' ? 'selected' : '' }}>Custom Design</option>
                                        <option value="fas fa-paint-roller" {{ old("features.$i.icon", $f['icon']) == 'fas fa-paint-roller' ? 'selected' : '' }}>Customization</option>
                                        <option value="fas fa-headset" {{ old("features.$i.icon", $f['icon']) == 'fas fa-headset' ? 'selected' : '' }}>24/7 Support</option>
                                        <option value="fas fa-box-open" {{ old("features.$i.icon", $f['icon']) == 'fas fa-box-open' ? 'selected' : '' }}>Easy Assembly</option>
                                        <option value="fas fa-certificate" {{ old("features.$i.icon", $f['icon']) == 'fas fa-certificate' ? 'selected' : '' }}>Quality Certified</option>
                                        <option value="fas fa-sync" {{ old("features.$i.icon", $f['icon']) == 'fas fa-sync' ? 'selected' : '' }}>Easy Returns</option>
                                        <option value="fas fa-money-bill-wave" {{ old("features.$i.icon", $f['icon']) == 'fas fa-money-bill-wave' ? 'selected' : '' }}>Best Prices</option>
                                        <option value="fas fa-credit-card" {{ old("features.$i.icon", $f['icon']) == 'fas fa-credit-card' ? 'selected' : '' }}>Flexible Payment</option>
                                        <option value="fas fa-star" {{ old("features.$i.icon", $f['icon']) == 'fas fa-star' ? 'selected' : '' }}>Premium Quality</option>
                                        <option value="fas fa-leaf" {{ old("features.$i.icon", $f['icon']) == 'fas fa-leaf' ? 'selected' : '' }}>Eco Friendly</option>
                                        <option value="fas fa-users" {{ old("features.$i.icon", $f['icon']) == 'fas fa-users' ? 'selected' : '' }}>Expert Team</option>
                                        <option value="fas fa-gift" {{ old("features.$i.icon", $f['icon']) == 'fas fa-gift' ? 'selected' : '' }}>Special Offers</option>
                                        <option value="fas fa-check-circle" {{ old("features.$i.icon", $f['icon']) == 'fas fa-check-circle' ? 'selected' : '' }}>Quality Check</option>
                                    </select>
                                    <div class="mt-3 flex items-center gap-2">
                                        <span class="text-gray-400 text-sm">Preview:</span>
                                        <i id="icon-preview-{{ $i }}"
                                            class="{{ $f['icon'] ?: 'fas fa-check-circle' }} text-2xl text-amber-400"></i>
                                    </div>
                                </div>

                                <div>
                                    <label class="admin-label mb-2">Title</label>
                                    <input type="text" name="features[{{ $i }}][title]"
                                        value="{{ old("features.$i.title", $f['title']) }}" class="admin-input"
                                        placeholder="e.g., Free Delivery">
                                </div>
                            </div>

                            <div>
                                <label class="admin-label mb-2">Description</label>
                                <input type="text" name="features[{{ $i }}][description]"
                                    value="{{ old("features.$i.description", $f['description']) }}" class="admin-input"
                                    placeholder="e.g., Fast delivery to your doorstep">
                            </div>
                        </div>

                        <input type="hidden" name="features[{{ $i }}][visible]" value="1">
                        <input type="hidden" name="features[{{ $i }}][order]" value="{{ $i }}">
                    </div>
                @endfor
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="admin-flex-end py-6">
            <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                <button type="submit" class="admin-btn-primary px-8 py-3 w-full sm:w-auto justify-center">
                    <i class="fas fa-save mr-2"></i>
                    Save Home Page Settings
                </button>
                <button type="button" onclick="location.reload()"
                    class="admin-btn-secondary px-8 py-3 w-full sm:w-auto justify-center">
                    <i class="fas fa-undo mr-2"></i>
                    Reset Form
                </button>
            </div>
        </div>
    </form>

    <script>
        // Pass routes to JavaScript for CategoryManager
        window.homeRoute = '{{ route('home') }}';
        window.aboutRoute = '{{ route('about') }}';
        window.productsRoute = '{{ route('products.index') }}';
        window.contactRoute = '{{ route('contact.index') }}';

        // Pass products list
        window.productsList = @json($products->map(function ($p) {
            return ['title' => $p->title, 'url' => route('products.show', $p->slug)];
        }));

        // Icon preview helper
        function updateIconPreview(select, previewId) {
            const preview = document.getElementById(previewId);
            if (preview && select.value) {
                preview.className = select.value + ' text-2xl text-amber-400';
            }
        }

        // Image removal function
        function removeImage(button, inputId) {
            if (!confirm('Are you sure you want to remove this image?')) {
                return;
            }

            const container = button.closest('.admin-image-preview');
            const hiddenInput = document.getElementById(inputId);

            if (hiddenInput) {
                hiddenInput.value = '';
            }

            if (container) {
                container.remove();
            }
        }
    </script>
@endsection