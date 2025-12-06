export class DropdownManager {
    constructor() {
        this.dropdowns = document.querySelectorAll('.admin-dropdown');
    }

    initialize() {
        this.setupEventListeners();
    }

    setupEventListeners() {
        this.dropdowns.forEach(dropdown => {
            const trigger = dropdown.querySelector('.admin-dropdown-trigger');
            const content = dropdown.querySelector('.admin-dropdown-content');

            if (trigger && content) {
                trigger.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.toggleDropdown(trigger, content);
                });
            }
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.admin-dropdown')) {
                this.closeAllDropdowns();
            }
        });
    }

    toggleDropdown(trigger, content) {
        const isOpen = content.classList.contains('open');

        // Close all other dropdowns first
        this.closeAllDropdowns();

        if (!isOpen) {
            this.openDropdown(trigger, content);
        }
    }

    openDropdown(trigger, content) {
        trigger.classList.add('active');
        content.classList.add('open');
    }

    closeDropdown(trigger, content) {
        trigger.classList.remove('active');
        content.classList.remove('open');
    }

    closeAllDropdowns() {
        this.dropdowns.forEach(dropdown => {
            const trigger = dropdown.querySelector('.admin-dropdown-trigger');
            const content = dropdown.querySelector('.admin-dropdown-content');

            if (trigger && content) {
                this.closeDropdown(trigger, content);
            }
        });
    }
}
