import { ToastManager } from '../core/toast.js';

export class CategoryManager {
    constructor() {
        this.container = document.getElementById('categories-container');
        this.addButton = document.getElementById('add-category-btn');
        this.maxCategories = 4;
        this.categoryCounter = 0;
        this.routes = {
            home: window.homeRoute || '/',
            about: window.aboutRoute || '/about',
            products: window.productsRoute || '/products',
            contact: window.contactRoute || '/contact'
        };
        this.productsList = window.productsList || [];
    }

    initialize() {
        if (!this.container || !this.addButton) return;

        this.categoryCounter = this.container.querySelectorAll('.category-item').length;
        this.setupEventListeners();
        this.updateAddButton();
    }

    setupEventListeners() {
        this.addButton.addEventListener('click', () => this.addCategory());

        // Setup remove buttons for existing categories
        this.container.querySelectorAll('.category-item').forEach(item => {
            const removeBtn = item.querySelector('[data-remove-category]');
            if (removeBtn) {
                removeBtn.addEventListener('click', (e) => this.removeCategory(e.target));
            }
        });
    }

    addCategory() {
        const currentCount = this.container.querySelectorAll('.category-item').length;

        if (currentCount >= this.maxCategories) {
            ToastManager.warning(`Maximum ${this.maxCategories} categories allowed`);
            return;
        }

        const index = this.categoryCounter++;
        const categoryHtml = this.createCategoryHtml(index, currentCount + 1);

        // Remove empty state if exists
        const emptyState = this.container.querySelector('.text-center.py-12');
        if (emptyState) emptyState.remove();

        this.container.insertAdjacentHTML('beforeend', categoryHtml);

        // Setup remove button for new category
        const newCategory = this.container.lastElementChild;
        const removeBtn = newCategory.querySelector('[data-remove-category]');
        if (removeBtn) {
            removeBtn.addEventListener('click', (e) => this.removeCategory(e.target));
        }

        this.updateCategoryNumbers();
        this.updateAddButton();
        ToastManager.success('Category added successfully');
    }

    removeCategory(button) {
        const categoryItem = button.closest('.category-item');
        if (!categoryItem) return;

        if (!confirm('Are you sure you want to remove this category?')) return;

        categoryItem.remove();

        const remainingCategories = this.container.querySelectorAll('.category-item');

        // Show empty state if no categories left
        if (remainingCategories.length === 0) {
            this.container.innerHTML = this.getEmptyStateHtml();
        }

        this.updateCategoryNumbers();
        this.updateAddButton();
        ToastManager.warning('Category removed');
    }

    updateCategoryNumbers() {
        const categories = this.container.querySelectorAll('.category-item');
        categories.forEach((cat, index) => {
            const number = index + 1;
            const badge = cat.querySelector('.category-number');
            const heading = cat.querySelector('.category-heading');

            if (badge) badge.textContent = number;
            if (heading) heading.textContent = `Category ${number}`;
        });
    }

    updateAddButton() {
        const currentCount = this.container.querySelectorAll('.category-item').length;

        if (currentCount >= this.maxCategories) {
            this.addButton.disabled = true;
            this.addButton.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            this.addButton.disabled = false;
            this.addButton.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    }

    createCategoryHtml(index, displayNumber) {
        return `
            <div class="category-item border border-gray-700 rounded-xl p-6 bg-gray-800/40 hover:bg-gray-800/60 transition-colors" data-index="${index}">
                <div class="flex items-center justify-between mb-5 border-b border-gray-700 pb-3">
                    <h5 class="text-white font-semibold flex items-center">
                        <span class="category-number inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-500/20 text-amber-400 text-sm font-bold mr-3">${displayNumber}</span>
                        <span class="category-heading">Category ${displayNumber}</span>
                    </h5>
                    <button type="button" data-remove-category class="admin-btn-danger px-3 py-1 text-sm">
                        <i class="fas fa-trash mr-1"></i>
                        Remove
                    </button>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    ${this.createCategoryInfoHtml(index)}
                    ${this.createCategoryImageHtml(index)}
                </div>
            </div>
        `;
    }

    createCategoryInfoHtml(index) {
        return `
            <div class="space-y-4">
                <h6 class="text-white font-medium text-sm flex items-center">
                    <i class="fas fa-info-circle text-blue-400 mr-2"></i>
                    Category Information
                </h6>
                
                <div class="space-y-4">
                    <div class="admin-form-group">
                        <label class="admin-label" for="category_${index}_title">Title</label>
                        <input 
                            type="text" 
                            id="category_${index}_title"
                            name="categories[${index}][title]" 
                            class="admin-input" 
                            placeholder="e.g., Living Rooms"
                            required>
                    </div>
                    
                    <div class="admin-form-group">
                        <label class="admin-label" for="category_${index}_subtitle">Subtitle</label>
                        <input 
                            type="text" 
                            id="category_${index}_subtitle"
                            name="categories[${index}][subtitle]" 
                            class="admin-input" 
                            placeholder="e.g., Style & Comfort">
                    </div>
                    
                    <div class="admin-form-group">
                        <label class="admin-label" for="category_${index}_link">Link to Page</label>
                        <select 
                            id="category_${index}_link"
                            name="categories[${index}][link]" 
                            class="admin-input">
                            <option value="">-- Select Page --</option>
                            <optgroup label="Pages">
                                <option value="${this.routes.home}">Home Page</option>
                                <option value="${this.routes.about}">About Page</option>
                                <option value="${this.routes.products}">Products Page</option>
                                <option value="${this.routes.contact}">Contact Page</option>
                            </optgroup>
                            ${this.getProductsOptionsHtml()}
                        </select>
                    </div>
                </div>
            </div>
        `;
    }

    createCategoryImageHtml(index) {
        return `
            <div class="space-y-4">
                <h6 class="text-white font-medium text-sm flex items-center">
                    <i class="fas fa-image text-purple-400 mr-2"></i>
                    Category Image
                </h6>
                
                <div class="admin-form-group">
                    <label class="admin-label" for="category_${index}_image">
                        Upload Category Image
                        <span class="text-xs text-gray-400 font-normal ml-2">(Required for display)</span>
                    </label>
                    <div class="admin-file-upload">
                        <div class="admin-upload-area" onclick="document.getElementById('category_${index}_image').click()">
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
                        <input 
                            type="file" 
                            id="category_${index}_image" 
                            name="categories[${index}][image]" 
                            accept="image/*" 
                            class="hidden"
                            onchange="previewImage(this, 'category-${index}-preview')">
                        <input type="hidden" name="categories[${index}][existing_image]" value="">
                        <input type="hidden" name="categories[${index}][visible]" value="1">
                        <input type="hidden" name="categories[${index}][order]" value="${index}">
                        <div id="category-${index}-preview" class="admin-image-preview"></div>
                    </div>
                </div>
            </div>
        `;
    }

    getEmptyStateHtml() {
        return `
            <div class="text-center py-12 text-gray-400">
                <i class="fas fa-th-large text-4xl mb-3 opacity-50"></i>
                <p>No categories added yet. Click "Add Category" to get started.</p>
            </div>
        `;
    }

    getProductsOptionsHtml() {
        if (!this.productsList || this.productsList.length === 0) return '';

        let html = '<optgroup label="Products">';
        this.productsList.forEach(product => {
            html += `<option value="${product.url}">${product.title}</option>`;
        });
        html += '</optgroup>';
        return html;
    }
}
