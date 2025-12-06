import { CONFIG } from '../core/config.js';
import { ToastManager } from '../core/toast.js';

export class ImagePreviewManager {
    constructor() {
        this.selectedGalleryFiles = [];
        this.maxGalleryImages = 20;
        this.allowedTypes = CONFIG.ALLOWED_IMAGE_TYPES;
        this.maxFileSize = CONFIG.MAX_FILE_SIZE;
    }

    initialize() {
        this.setupMainImagePreview();
        this.setupGalleryPreview();
    }

    /* === MAIN IMAGE PREVIEW === */
    setupMainImagePreview() {
        const mainImageInput = document.getElementById('image');
        const previewContainer = document.getElementById('main-image-preview');
        const previewImg = previewContainer?.querySelector('img');
        const removeBtn = document.getElementById('remove-main-image');

        if (!mainImageInput) return;

        mainImageInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return this.hideMainImagePreview();

            if (!this.validateFile(file)) {
                mainImageInput.value = '';
                return this.hideMainImagePreview();
            }

            this.showMainImagePreview(file, previewImg, previewContainer);
        });

        removeBtn?.addEventListener('click', () => {
            mainImageInput.value = '';
            this.hideMainImagePreview();
            ToastManager.warning('Main image removed');
        });
    }

    showMainImagePreview(file, imgElement, container) {
        const reader = new FileReader();
        reader.onload = (e) => {
            if (imgElement && container) {
                imgElement.src = e.target.result;
                imgElement.alt = file.name;
                container.classList.remove('hidden');

                imgElement.classList.add('opacity-0');
                imgElement.onload = () => {
                    imgElement.classList.remove('opacity-0');
                    imgElement.classList.add('transition-opacity', 'duration-300');
                };
            }
        };
        reader.onerror = () => ToastManager.error('Failed to load image preview');
        reader.readAsDataURL(file);
    }

    hideMainImagePreview() {
        const previewContainer = document.getElementById('main-image-preview');
        const previewImg = previewContainer?.querySelector('img');
        previewContainer?.classList.add('hidden');
        if (previewImg) { previewImg.src = ''; previewImg.alt = ''; }
    }

    /* === GALLERY PREVIEW === */
    setupGalleryPreview() {
        const galleryInput = document.getElementById('gallery');
        if (!galleryInput) return;

        galleryInput.addEventListener('change', (e) => {
            const newFiles = Array.from(e.target.files);
            const validFiles = newFiles.filter(file => this.validateFile(file));

            if (validFiles.length !== newFiles.length) {
                galleryInput.value = '';
                return;
            }

            if (this.selectedGalleryFiles.length + validFiles.length > this.maxGalleryImages) {
                ToastManager.warning(`Maximum ${this.maxGalleryImages} images allowed`);
                galleryInput.value = '';
                return;
            }

            this.selectedGalleryFiles.push(...validFiles);
            this.updateGalleryPreview();
            this.updateGalleryInput();
        });
    }

    updateGalleryPreview() {
        const previewContainer = document.getElementById('gallery-preview');
        const countContainer = document.getElementById('gallery-count');
        const countText = document.getElementById('gallery-count-text');

        if (!previewContainer) return;
        previewContainer.innerHTML = '';

        this.selectedGalleryFiles.forEach((file, index) => {
            this.createGalleryPreviewItem(file, index, previewContainer);
        });

        if (countContainer && countText) {
            countContainer.classList.toggle('hidden', this.selectedGalleryFiles.length === 0);
            countText.textContent = `${this.selectedGalleryFiles.length} images selected`;
        }
    }

    createGalleryPreviewItem(file, index, container) {
        const reader = new FileReader();
        reader.onload = (e) => {
            const item = document.createElement('div');
            item.className = 'relative group bg-gray-700 rounded-lg overflow-hidden';
            item.innerHTML = `
                <img src="${e.target.result}" alt="Gallery ${index + 1}" 
                     class="w-full h-24 object-cover transition-transform duration-300 group-hover:scale-110">
                <button type="button" class="absolute top-1 right-1 bg-red-600 hover:bg-red-700 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100" 
                        title="Remove" data-index="${index}">
                    <i class="fas fa-times text-xs"></i>
                </button>
            `;
            container.appendChild(item);

            item.querySelector('button').addEventListener('click', () => this.removeGalleryImage(index));
        };
        reader.readAsDataURL(file);
    }

    removeGalleryImage(index) {
        const removed = this.selectedGalleryFiles.splice(index, 1);
        this.updateGalleryPreview();
        this.updateGalleryInput();
        if (removed[0]) ToastManager.warning(`Removed: ${removed[0].name}`);
    }

    updateGalleryInput() {
        const galleryInput = document.getElementById('gallery');
        if (!galleryInput) return;
        const dt = new DataTransfer();
        this.selectedGalleryFiles.forEach(file => dt.items.add(file));
        galleryInput.files = dt.files;
    }

    validateFile(file) {
        if (!this.allowedTypes.includes(file.type)) {
            ToastManager.error(`Invalid file type: ${file.name}`);
            return false;
        }
        if (file.size > this.maxFileSize) {
            ToastManager.error(`File too large: ${file.name} (${(file.size / 1024 / 1024).toFixed(1)}MB). Max 10MB`);
            return false;
        }
        return true;
    }

    resetPreviews() {
        this.hideMainImagePreview();
        this.selectedGalleryFiles = [];
        this.updateGalleryPreview();
        ['image', 'gallery'].forEach(id => { const el = document.getElementById(id); if (el) el.value = ''; });
    }
}
