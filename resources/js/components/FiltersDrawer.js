/**
 * Filters Drawer Component (Mobile)
 */
export default class FiltersDrawer {
    constructor() {
        this.drawer = document.querySelector('.filters-drawer');
        this.overlay = document.querySelector('.filters-overlay');
        this.openBtns = document.querySelectorAll('.filters-open');
        this.closeBtns = document.querySelectorAll('.filters-close');
        this.open = false;

        this.init();
    }

    init() {
        if (!this.drawer) return;

        this.openBtns.forEach(btn => btn.addEventListener('click', (e) => { e.stopPropagation(); this.toggle(true); }));
        this.closeBtns.forEach(btn => btn.addEventListener('click', (e) => { e.stopPropagation(); this.toggle(false); }));
        this.overlay?.addEventListener('click', () => this.toggle(false));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && this.open) this.toggle(false); });
    }

    toggle(show) {
        if (this.open === show) return;
        this.open = show;
        document.body.style.overflow = show ? 'hidden' : '';
        this.drawer.style.transform = `translateX(${show ? '0' : '-100%'})`;

        if (this.overlay) {
            this.overlay.style.opacity = show ? '1' : '0';
            this.overlay.style.visibility = show ? 'visible' : 'hidden';
            this.overlay.style.pointerEvents = show ? 'auto' : 'none';
        }
    }
}
