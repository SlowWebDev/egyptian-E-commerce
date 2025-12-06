/**
 * Admin Panel JavaScript 
 * @author SlowWebDev
 * @version 4.0 (Modular)
 */

import '@fortawesome/fontawesome-free/css/all.css';

// Core
import { CONFIG } from './admin/core/config.js';
import { ToastManager } from './admin/core/toast.js';

// UI
import { DropdownManager } from './admin/ui/dropdown.js';
import { SidebarManager } from './admin/ui/sidebar.js';
import { UIManager, FooterManager, MessageUtils } from './admin/ui/ui-utils.js';

// Managers
import { ImagePreviewManager } from './admin/managers/image-preview.js';
import { FileUploadManager } from './admin/managers/file-upload.js';
import { EditorManager } from './admin/managers/editor.js';
import { ContactManager } from './admin/managers/contact.js';
import { SeoManager } from './admin/managers/seo.js';
import { CategoryManager } from './admin/managers/category.js';

// Products
import { BulkProductManager } from './admin/products/bulk-product.js';
import { BulkImportManager } from './admin/products/bulk-import.js';
import { ProductPricing } from './admin/products/pricing.js';

/* ===== MAIN ADMIN PANEL ===== */
class AdminPanel {
    static initialize() {
        try {
            UIManager.initialize();

            // Initialize dropdown manager
            window.dropdownManager = new DropdownManager();
            window.dropdownManager.initialize();

            // Initialize category manager (for home page)
            if (document.getElementById('categories-container')) {
                window.categoryManager = new CategoryManager();
                window.categoryManager.initialize();
            }

            EditorManager.initialize();
            FileUploadManager.initialize();

            if (document.getElementById('image') || document.getElementById('gallery')) {
                window.imagePreviewManager = new ImagePreviewManager();
                window.imagePreviewManager.initialize();
            }

            ProductPricing.initialize();

            // Initialize Bulk Import Manager
            BulkImportManager.initialize();

            // Initialize Bulk Product Manager
            const bulkProductManager = new BulkProductManager();
            bulkProductManager.initialize();

            // console.log('Admin Panel ready');
        } catch (err) {
            console.error(err);
            ToastManager.error('Error loading admin panel');
        }
    }
}

/* ===== GLOBAL ERROR HANDLER ===== */
window.addEventListener('error', e => {
    console.error('Global error:', e.error);
    ToastManager.error('حدث خطأ غير متوقع');
});
window.addEventListener('unhandledrejection', e => {
    console.error('Promise rejection:', e.reason);
    ToastManager.error('فشلت العملية');
});

/* ===== INITIALIZATION ===== */
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', AdminPanel.initialize);
} else {
    AdminPanel.initialize();
}

/* ===== EXPORT FOR EXTERNAL USE ===== */
window.AdminPanel = {
    toast: ToastManager,
    fileUpload: FileUploadManager,
    imagePreview: ImagePreviewManager,
    contact: ContactManager,
    message: MessageUtils,
    footer: FooterManager,
    seo: SeoManager
};

// Global functions for backward compatibility
window.toggleMessage = MessageUtils.toggleMessage;
window.toggleFooterSettings = FooterManager.toggleSettings;
window.showPage = SeoManager.showPage;

// ===== UNIVERSAL FILE HANDLERS =====
window.previewImage = function (input, previewId) {
    if (!input.files || !input.files[0]) return;

    const file = input.files[0];
    const previewContainer = document.getElementById(previewId);
    if (!previewContainer) return;

    // Validate file using existing system
    if (!FileUploadManager.validateFile(file)) {
        input.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function (e) {
        previewContainer.innerHTML = `
            <div class="admin-preview-container mt-4">
                <img src="${e.target.result}" alt="Preview" class="admin-preview-image opacity-0 transition-opacity duration-300">
                <button type="button" class="admin-remove-btn" onclick="clearPreview('${input.id}', '${previewId}')">
                    <i class="fas fa-times"></i>
                </button>
                <div class="mt-2">
                    <span class="text-sm text-gray-400 block">New image preview</span>
                    <span class="text-xs text-gray-500">${file.name} • ${(file.size / 1024 / 1024).toFixed(1)}MB</span>
                </div>
            </div>
        `;

        // Fade in effect
        const img = previewContainer.querySelector('img');
        setTimeout(() => img.classList.remove('opacity-0'), 50);
    };

    reader.onerror = () => ToastManager.error('Error reading file');
    reader.readAsDataURL(file);
};

window.clearPreview = function (inputId, previewId) {
    const input = document.getElementById(inputId);
    const previewContainer = document.getElementById(previewId);

    if (input) input.value = '';
    if (previewContainer) previewContainer.innerHTML = '';

    ToastManager.warning('Image removed');
};

window.previewFile = function (input, previewId) {
    if (!input.files || !input.files[0]) return;

    const file = input.files[0];
    const container = document.getElementById(previewId);
    if (!container) return;

    // PDF validation
    if (file.type !== 'application/pdf') {
        ToastManager.error('Please select a valid PDF file');
        input.value = '';
        return;
    }

    if (file.size > CONFIG.MAX_PDF_SIZE) {
        ToastManager.error(`PDF size must be less than ${(CONFIG.MAX_PDF_SIZE / 1024 / 1024).toFixed(1)}MB`);
        input.value = '';
        return;
    }

    container.innerHTML = `
        <div class="mt-4 p-4 bg-gray-700 rounded-lg border border-gray-600 transform transition-all duration-200">
            <div class="flex items-center space-x-3">
                <i class="fas fa-file-pdf text-red-400 text-2xl"></i>
                <div class="flex-1">
                    <p class="text-white font-medium">${file.name}</p>
                    <p class="text-gray-400 text-sm">${(file.size / 1024 / 1024).toFixed(1)}MB • ${new Date().toLocaleDateString()}</p>
                </div>
                <button type="button" onclick="clearFilePreview('${input.id}', '${previewId}')" 
                        class="text-red-400 hover:text-red-300 transition-colors p-2 hover:bg-red-900/20 rounded">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `;
};

window.clearFilePreview = function (inputId, previewId) {
    const input = document.getElementById(inputId);
    const container = document.getElementById(previewId);

    if (input) input.value = '';
    if (container) container.innerHTML = '';

    ToastManager.warning('File removed');
};

// ===== UNIVERSAL FORM HELPERS =====
window.resetForm = function () {
    if (confirm('Are you sure you want to reset all changes? This cannot be undone.')) {
        location.reload();
    }
};

window.scrollToSection = function (selector) {
    const element = document.querySelector(selector);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
};
