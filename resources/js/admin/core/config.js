export const CONFIG = {
    TOAST_DURATION: 3000,
    MAX_FILE_SIZE: 10 * 1024 * 1024,
    MAX_PDF_SIZE: 10 * 1024 * 1024,
    MAX_HERO_IMAGE_SIZE: 5 * 1024 * 1024,
    ALLOWED_IMAGE_TYPES: ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
    ALLOWED_PDF_TYPES: ['application/pdf'],
    API_ENDPOINTS: {
        UPLOAD_LOGO: '/admin/settings/logo'
    },
    SELECTORS: {
        DROPDOWN_TOGGLE: '.dropdown-toggle',
        FILE_INPUT: 'input[type="file"]',
        RICH_EDITOR: '.rich-editor',
        ADMIN_FILE_INPUT: '.admin-file-input'
    },
    ANIMATION: {
        DURATION: 300,
        EASING: 'ease-in-out'
    }
};
