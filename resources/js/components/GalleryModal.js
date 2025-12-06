/**
 * Gallery Modal Component
 */
export default class GalleryModal {
    constructor() {
        this.el = document.getElementById('gallery-modal');
        this.img = document.getElementById('modal-image');
        this.images = [];
        this.currentIndex = 0;

        this.init();
    }

    init() {
        document.addEventListener('keydown', e => {
            if (!this.el || this.el.classList.contains('hidden')) return;
            if (e.key === 'Escape') this.close();
            if (e.key === 'ArrowLeft') this.navigate(-1);
            if (e.key === 'ArrowRight') this.navigate(1);
        });

        // Expose to window for inline calls
        window.openGalleryModal = (src, index) => this.open(src, index);
        window.closeGalleryModal = () => this.close();
        window.changeImage = (dir) => this.navigate(dir);
    }

    open(src, index) {
        this.images = [...document.querySelectorAll('#gallery-grid img')].map(img => img.src);
        this.currentIndex = index;
        if (!this.img || !this.el) return;
        this.img.src = src;
        this.el.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        // Preload adjacent images
        [-1, 1].forEach(offset => {
            const img = new Image();
            img.src = this.images[(index + offset + this.images.length) % this.images.length];
        });
    }

    close() {
        this.fade(() => {
            if (!this.el) return;
            this.el.classList.add('hidden');
            document.body.style.overflow = '';
        });
    }

    navigate(dir) {
        this.fade(() => {
            if (!this.images.length || !this.img) return;
            this.currentIndex = (this.currentIndex + dir + this.images.length) % this.images.length;
            this.img.src = this.images[this.currentIndex];
        });
    }

    fade(cb) {
        if (!this.img) { cb(); return; }
        this.img.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            cb();
            if (this.img) this.img.classList.remove('scale-95', 'opacity-0');
        }, 200);
    }
}
