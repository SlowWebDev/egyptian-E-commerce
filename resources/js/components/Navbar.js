/**
 * Navbar Scroll Effect Component
 */
export default class Navbar {
    constructor() {
        this.navbar = document.getElementById('main-nav');
        this.init();
    }

    init() {
        if (!this.navbar || window.innerWidth < 1024) return;

        window.addEventListener('scroll', () => this.handleScroll());
        this.handleScroll(); // Initial check
    }

    handleScroll() {
        const scrolled = window.scrollY > 50;

        // Background & Shadow
        this.navbar.style.backgroundColor = scrolled ? 'rgba(255, 255, 255, 0.95)' : '';
        this.navbar.style.backdropFilter = scrolled ? 'blur(12px)' : '';
        this.navbar.classList.toggle('shadow-md', scrolled);
        this.navbar.classList.toggle('border-b', scrolled);
        this.navbar.classList.toggle('border-amber-100', scrolled);

        // Link Colors
        this.navbar.querySelectorAll('.nav-link').forEach(link => {
            const isActive = link.classList.contains('nav-link-active');

            if (scrolled) {
                // Scrolled State (White Background)
                if (isActive) {
                    link.classList.remove('text-yellow-500');
                    link.classList.add('text-primary');
                } else {
                    link.classList.remove('text-white', 'hover:text-yellow-400');
                    link.classList.add('text-gray-800', 'hover:text-primary');
                }
            } else {
                // Top State (Transparent Background)
                if (isActive) {
                    link.classList.remove('text-primary');
                    link.classList.add('text-yellow-500');
                } else {
                    link.classList.remove('text-gray-800', 'hover:text-primary');
                    link.classList.add('text-white', 'hover:text-yellow-400');
                }
            }
        });
    }
}
