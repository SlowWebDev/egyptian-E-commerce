import Toastify from 'toastify-js';
import 'toastify-js/src/toastify.css';
import { CONFIG } from './config.js';

export class ToastManager {
    static config = {
        duration: CONFIG.TOAST_DURATION,
        gravity: "top",
        position: "left",
        style: {
            borderRadius: "8px",
            fontFamily: "system-ui, -apple-system, sans-serif"
        }
    };

    static show(message, type = 'success') {
        const typeColors = {
            success: 'var(--admin-success)',
            error: 'var(--admin-danger)',
            warning: 'var(--admin-warning)'
        };

        Toastify({
            ...this.config,
            text: message,
            className: `toast-${type}`,
            style: {
                ...this.config.style,
                background: typeColors[type] || typeColors.success
            }
        }).showToast();
    }

    static success(message) { this.show(message, 'success'); }
    static error(message) { this.show(message, 'error'); }
    static warning(message) { this.show(message, 'warning'); }
}
