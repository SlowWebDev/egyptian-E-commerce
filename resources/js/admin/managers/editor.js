import { CONFIG } from '../core/config.js';
import { ToastManager } from '../core/toast.js';

export class EditorManager {
    static initialize() {
        if (typeof ClassicEditor === 'undefined') return;
        document.querySelectorAll(CONFIG.SELECTORS.RICH_EDITOR).forEach(editor => {
            ClassicEditor.create(editor, {
                toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'mediaEmbed', '|', 'undo', 'redo'],
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3' }
                    ]
                }
            }).catch(err => {
                console.error(err);
                ToastManager.error('Failed to load editor');
            });
        });
    }
}
