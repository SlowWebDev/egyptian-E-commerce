/**
 * Mobile Menu Component
 */
export default class MobileMenu {
    constructor() {
        this.menu = document.querySelector('.mobile-menu');
        this.overlay = document.querySelector('.mobile-menu-overlay');
        this.toggleBtn = document.querySelector('.mobile-menu-toggle');
        this.closeBtn = document.querySelector('.mobile-menu-close');
        this.isOpen = false;

        this.init();
    }

    init() {
        if (!this.menu || !this.toggleBtn) return;

        this.toggleBtn.addEventListener('click', (e) => { e.stopPropagation(); this.toggle(true); });
        this.closeBtn?.addEventListener('click', (e) => { e.stopPropagation(); this.toggle(false); });
        this.overlay?.addEventListener('click', () => this.toggle(false));

        // Close on outside click
        document.addEventListener('click', (e) => {
            if (!this.isOpen) return;
            if (!this.menu.contains(e.target) && !this.toggleBtn.contains(e.target)) this.toggle(false);
        });

        // Close on Escape
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.isOpen) this.toggle(false);
        });

        // Close on Resize
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024 && this.isOpen) this.toggle(false);
        });

        this.menu.addEventListener('click', (e) => e.stopPropagation());
    }

    toggle(show) {
        if (this.isOpen === show) return;
        this.isOpen = show;
        document.body.style.overflow = show ? 'hidden' : '';
        this.menu.style.transform = `translateX(${show ? '0' : '100%'})`;

        if (this.overlay) {
            this.overlay.style.opacity = show ? '1' : '0';
            this.overlay.style.visibility = show ? 'visible' : 'hidden';
            this.overlay.style.pointerEvents = show ? 'auto' : 'none';
        }
    }
}
