import { CONFIG } from '../core/config.js';
import { ToastManager } from '../core/toast.js';

export class FileUploadManager {
    static initialize() {
        this.initPreviewUploads();
        this.initLogoUploads();
    }

    static initPreviewUploads() {
        document.querySelectorAll(CONFIG.SELECTORS.ADMIN_FILE_INPUT).forEach(input => {
            input.addEventListener('change', function () {
                const preview = document.getElementById(this.dataset.preview);
                if (preview && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = e => preview.src = e.target.result;
                    reader.readAsDataURL(this.files[0]);
                }
            });
        });
    }

    static initLogoUploads() {
        document.querySelectorAll('input[type="file"][data-type]').forEach(input => {
            const newInput = input.cloneNode(true);
            input.parentNode.replaceChild(newInput, input);
            newInput.addEventListener('change', this.handleLogoUpload.bind(this));
        });
    }

    static async handleLogoUpload(e) {
        const input = e.target;
        const file = input.files[0];
        if (!file || !this.validateFile(file)) return;

        const type = input.dataset.type;
        const img = document.getElementById(type === 'logo' ? 'mainLogo' : 'footerLogo');

        this.setLoadingState(input, img, true);
        try {
            await this.uploadLogo(file, type, img);
        } catch (err) {
            ToastManager.error(err.message || 'Upload error');
        } finally {
            this.setLoadingState(input, img, false);
        }
    }

    static validateFile(file) {
        if (!CONFIG.ALLOWED_IMAGE_TYPES.includes(file.type)) {
            ToastManager.error('Invalid image type'); return false;
        }
        if (file.size > CONFIG.MAX_FILE_SIZE) {
            ToastManager.error('Max size 10MB'); return false;
        }
        return true;
    }

    static setLoadingState(input, img, state) {
        input.disabled = state;
        if (img) img.style.opacity = state ? '0.5' : '1';
        if (!state) input.value = '';
    }

    static async uploadLogo(file, type, img) {
        const token = document.querySelector('meta[name="csrf-token"]');
        if (!token) throw new Error('CSRF token missing');

        const fd = new FormData();
        fd.append('logo', file);
        fd.append('type', type);

        const res = await fetch(CONFIG.API_ENDPOINTS.UPLOAD_LOGO, {
            method: 'POST',
            body: fd,
            headers: {
                'X-CSRF-TOKEN': token.content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        if (!res.ok) throw new Error(`Upload failed (${res.status})`);
        const data = await res.json();
        if (!data.success) throw new Error(data.message || 'Upload failed');

        this.updateLogoElements(data.logo_url, type, img);
        ToastManager.success('Logo updated');
    }

    static updateLogoElements(url, type, img) {
        // URL already contains cache-buster from server; avoid duplicating params
        if (img) img.src = url;
        document.querySelectorAll(`.site-logo[data-type="${type}"]`).forEach(el => { el.src = url; });
    }
}
