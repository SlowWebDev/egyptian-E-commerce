export class SidebarManager {
    constructor() {
        this.sidebar = document.getElementById('sidebar');
        this.overlay = document.getElementById('sidebar-overlay');
        this.menuButton = document.getElementById('mobile-menu-button');
        this.closeButton = document.getElementById('close-sidebar');
        this.menuIcon = document.getElementById('menu-icon');
        this.isOpen = false;
    }

    initialize() {
        if (!this.sidebar || !this.overlay || !this.menuButton) {
            // console.warn('Mobile sidebar elements not found');
            return;
        }

        this.setupEventListeners();
        this.setupKeyboardNavigation();
        this.setupClickOutside();
    }

    setupEventListeners() {
        // Menu button click
        this.menuButton.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.toggle();
        });

        // Close button click
        this.closeButton?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.close();
        });

        // Overlay click
        this.overlay.addEventListener('click', () => {
            this.close();
        });

        // Navigation links click (auto close on mobile)
        this.sidebar.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    setTimeout(() => this.close(), 150);
                }
            });
        });

        // Window resize handler
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024 && this.isOpen) {
                this.close();
            }
        });
    }

    setupKeyboardNavigation() {
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.isOpen) {
                this.close();
            }
        });
    }

    setupClickOutside() {
        document.addEventListener('click', (e) => {
            if (this.isOpen &&
                !this.sidebar.contains(e.target) &&
                !this.menuButton.contains(e.target)) {
                this.close();
            }
        });
    }

    toggle() {
        this.isOpen ? this.close() : this.open();
    }

    open() {
        this.isOpen = true;
        this.sidebar.classList.remove('translate-x-full');
        this.overlay.classList.remove('hidden');
        this.menuIcon.classList.remove('fa-bars');
        this.menuIcon.classList.add('fa-times');
        document.body.style.overflow = 'hidden';

        // Focus first menu item for accessibility
        const firstLink = this.sidebar.querySelector('nav a');
        firstLink?.focus();
    }

    close() {
        this.isOpen = false;
        this.sidebar.classList.add('translate-x-full');
        this.overlay.classList.add('hidden');
        this.menuIcon.classList.remove('fa-times');
        this.menuIcon.classList.add('fa-bars');
        document.body.style.overflow = '';
    }
}
