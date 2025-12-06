/**
 * Form Handling Module
 * Handles AJAX submissions, cooldowns, and button states.
 */
export default class Forms {
    constructor() {
        this.init();
    }

    init() {
        this.initFormHandler();
        this.initOrderCooldown();
        this.initContactFormAjax();
    }

    /**
     * General AJAX Form Handler
     */
    initFormHandler() {
        const forms = document.querySelectorAll('form:not(.no-ajax)');
        const submittedForms = new Set();

        forms.forEach(form => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();

                const formData = new FormData(form);
                const email = formData.get('email')?.toLowerCase().trim();
                const submitBtn = form.querySelector('button[type="submit"]');

                if (!email || !submitBtn) return;

                const formKey = `${form.action.split('/').pop()}_${email}${formData.get('job_id') ? '_' + formData.get('job_id') : ''}`;

                if (localStorage.getItem(formKey) || submittedForms.has(formKey)) return;

                submittedForms.add(formKey);
                const originalText = submitBtn.textContent;
                const originalClasses = submitBtn.className;

                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>جاري الإرسال...';

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        localStorage.setItem(formKey, Date.now());
                        this.updateButtonToSuccess(submitBtn);
                        form.reset();
                    } else {
                        throw new Error(data.message);
                    }
                } catch (error) {
                    submittedForms.delete(formKey);
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                    submitBtn.className = originalClasses;
                    window.showToast?.('حدث خطأ. حاول مرة أخرى.', 'error');
                }
            });
        });
    }

    updateButtonToSuccess(btn, message = 'تم الإرسال بنجاح!') {
        btn.className = btn.className
            .replace(/bg-orange-\d+/g, 'bg-green-500')
            .replace(/hover:bg-orange-\d+/g, '')
            .replace('hover:bg-orange-600', '')
            .replace('transition-colors', '');
        btn.innerHTML = `<i class="fas fa-check mr-2"></i>${message}`;
        btn.style.cursor = 'default';
        btn.style.backgroundColor = '#10b981';
        btn.disabled = true;
    }

    /**
     * Order Cooldown System
     */
    initOrderCooldown() {
        const setupCooldown = (formId) => {
            const form = document.getElementById(formId);
            if (!form) return;

            const submitBtn = form.querySelector('button[type="submit"],#open-confirm');
            const getEmail = () => (form.querySelector('input[name="email"]')?.value || '').toLowerCase().trim();
            const keyBase = form.getAttribute('action') || formId;
            const mins = parseInt(form.getAttribute('data-cooldown-min') || '5', 10);
            const keyFor = email => `cd:order:${keyBase}:${email || 'anon'}`;

            const checkAndLock = (e) => {
                const email = getEmail();
                const key = keyFor(email);
                const now = Date.now();
                const until = parseInt(localStorage.getItem(key) || '0', 10);

                if (until && now < until) {
                    e?.preventDefault();
                    const remain = Math.ceil((until - now) / 60000);
                    window.showToast ?
                        window.showToast(`You recently placed an order. Try again in ${remain} minute(s).`, 'error') :
                        alert(`Please wait ${remain} minute(s).`);
                    return true;
                }
                return false;
            };

            form.addEventListener('submit', e => {
                if (checkAndLock(e)) return;
                const email = getEmail();
                localStorage.setItem(keyFor(email), String(Date.now() + mins * 60000));
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                }
            });

            if (submitBtn && submitBtn.id === 'open-confirm') {
                submitBtn.addEventListener('click', checkAndLock);
            }
        };

        setupCooldown('checkout-form');
        setupCooldown('buy-form');
    }

    /**
     * Contact Form AJAX
     */
    initContactFormAjax() {
        const form = document.getElementById('contact-form');
        if (!form) return;

        const submitBtn = form.querySelector('button[type="submit"]');
        const submitText = submitBtn?.querySelector('span') || submitBtn;
        const originalText = submitText?.textContent || 'إرسال الرسالة';

        form.addEventListener('submit', async e => {
            e.preventDefault();

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                if (submitText) submitText.textContent = 'جاري الإرسال...';
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'X-Requested-With': 'XMLHttpRequest',
                        Accept: 'application/json',
                    },
                    body: new FormData(form),
                });

                const data = await response.json();

                if (data.success) {
                    window.showToast?.(data.message || 'تم إرسال رسالتك بنجاح!', 'success');
                    form.reset();
                    setTimeout(() => {
                        if (!submitBtn) return;
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                        if (submitText) submitText.textContent = originalText;
                    }, 120000); // 2 min cooldown
                } else {
                    throw new Error(data.message);
                }
            } catch (error) {
                let msg = error.message || 'حدث خطأ. حاول مرة أخرى.';
                if (msg === 'Too Many Requests') {
                    msg = 'انتظر بعض من الوقت وحاول مجددا';
                }
                window.showToast?.(msg, 'error');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    if (submitText) submitText.textContent = originalText;
                }
            }
        });
    }
}
