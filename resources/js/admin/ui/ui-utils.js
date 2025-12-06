import { CONFIG } from '../core/config.js';
import { SidebarManager } from './sidebar.js';

export class UIManager {
    static initialize() {
        this.initDropdowns();
        this.initFileInputLabels();
        this.initMobileSidebar();
    }

    static initMobileSidebar() {
        window.sidebarManager = new SidebarManager();
        window.sidebarManager.initialize();
    }

    static initDropdowns() {
        document.querySelectorAll(CONFIG.SELECTORS.DROPDOWN_TOGGLE).forEach(dropdown => {
            dropdown.addEventListener('click', (e) => {
                e.preventDefault();
                dropdown.nextElementSibling?.classList.toggle('hidden');
            });
        });
    }

    static initFileInputLabels() {
        document.querySelectorAll(CONFIG.SELECTORS.FILE_INPUT).forEach(input => {
            input.addEventListener('change', () => {
                const label = input.nextElementSibling;
                if (label?.classList.contains('admin-file-label')) {
                    const span = label.querySelector('span');
                    if (span) span.textContent = input.files[0]?.name || 'Choose an image';
                }
            });
        });
    }
}

export class FooterManager {
    static toggleSettings() {
        const content = document.getElementById('footer-settings-content');
        const icon = document.getElementById('footer-toggle-icon');

        if (content && icon) {
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            } else {
                content.classList.add('hidden');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        }
    }
}

export class MessageUtils {
    static toggleMessage(contactId) {
        const fullMessage = document.getElementById(`full-message-${contactId}`);
        const toggleText = document.getElementById(`toggle-text-${contactId}`);

        if (fullMessage && toggleText) {
            if (fullMessage.classList.contains('hidden')) {
                fullMessage.classList.remove('hidden');
                toggleText.textContent = 'Show less';
            } else {
                fullMessage.classList.add('hidden');
                toggleText.textContent = 'Show more';
            }
        }
    }
}
