export class BulkImportManager {
    static initialize() {
        const container = document.getElementById('bulk-import-container');
        if (!container) return;

        this.setupDropdown(container);
        this.setupFileInputs();
        this.setupFormSubmit();
    }

    static setupDropdown(container) {
        const btn = document.getElementById('bulk-import-btn');
        const dropdown = document.getElementById('bulk-import-dropdown');
        const backdrop = document.getElementById('import-backdrop');
        const closeBtn = document.getElementById('close-import-btn');

        if (!btn || !dropdown || !backdrop) return;

        const toggle = (show) => {
            if (show) {
                dropdown.classList.remove('hidden');
                backdrop.classList.remove('hidden');
                // Small delay for transition
                setTimeout(() => {
                    dropdown.classList.remove('opacity-0', 'scale-95');
                    backdrop.classList.remove('opacity-0');
                }, 10);
            } else {
                dropdown.classList.add('opacity-0', 'scale-95');
                backdrop.classList.add('opacity-0');
                setTimeout(() => {
                    dropdown.classList.add('hidden');
                    backdrop.classList.add('hidden');
                }, 200);
            }
        };

        btn.addEventListener('click', () => toggle(true));
        backdrop.addEventListener('click', () => toggle(false));
        closeBtn?.addEventListener('click', () => toggle(false));
    }

    static setupFileInputs() {
        // CSV
        const csvInput = document.getElementById('import-csv');
        const csvLabel = document.getElementById('csv-filename');
        if (csvInput && csvLabel) {
            csvInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    csvLabel.textContent = file.name;
                    csvLabel.classList.add('text-white');
                    csvLabel.classList.remove('text-gray-400');
                } else {
                    csvLabel.textContent = 'Choose CSV file...';
                    csvLabel.classList.remove('text-white');
                    csvLabel.classList.add('text-gray-400');
                }
            });
        }

        // Images
        const imgInput = document.getElementById('import-images');
        const imgLabel = document.getElementById('images-filename');
        if (imgInput && imgLabel) {
            imgInput.addEventListener('change', (e) => {
                const files = e.target.files;
                if (files && files.length > 0) {
                    imgLabel.textContent = `${files.length} images selected`;
                    imgLabel.classList.add('text-white');
                    imgLabel.classList.remove('text-gray-400');
                } else {
                    imgLabel.textContent = 'Choose images...';
                    imgLabel.classList.remove('text-white');
                    imgLabel.classList.add('text-gray-400');
                }
            });
        }
    }

    static setupFormSubmit() {
        const form = document.getElementById('bulk-import-form');
        const btn = document.getElementById('import-submit-btn');
        const progress = document.getElementById('import-progress');

        if (!form || !btn) return;

        form.addEventListener('submit', () => {
            btn.disabled = true;
            btn.classList.add('cursor-not-allowed', 'opacity-90');

            // Simulate progress
            if (progress) {
                progress.style.width = '0%';
                setTimeout(() => progress.style.width = '40%', 500);
                setTimeout(() => progress.style.width = '70%', 1500);
                setTimeout(() => progress.style.width = '90%', 3000);
            }

            // Change button text
            const span = btn.querySelector('span');
            if (span) span.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
        });
    }
}
