/**
 * Global Toast Notification Utility
 */
export const showToast = (message, type = 'success') => {
    const wrap = document.createElement('div');
    wrap.className = 'fixed top-4 right-4 z-[100] max-w-sm w-full';

    const colors = {
        success: { border: 'border-emerald-200', bg: 'bg-emerald-500', text: 'text-emerald-700', icon: 'M5 13l4 4L19 7' },
        error: { border: 'border-red-200', bg: 'bg-red-500', text: 'text-red-700', icon: 'M6 18L18 6M6 6l12 12' },
        info: { border: 'border-blue-200', bg: 'bg-blue-500', text: 'text-blue-700', icon: 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z' }
    };

    const color = colors[type] || colors.success;

    wrap.innerHTML = `
        <div class="relative overflow-hidden rounded-xl shadow-xl border ${color.border} bg-white transform transition-all duration-300 translate-x-2 opacity-0">
            <div class="absolute inset-y-0 left-0 w-1 ${color.bg}"></div>
            <div class="p-4 pl-5 pr-10 flex items-start gap-3">
                <svg class="w-5 h-5 ${color.text}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${color.icon}"/>
                </svg>
                <div class="text-sm">
                    <div class="font-semibold ${color.text}">${type === 'success' ? 'تم بنجاح' : (type === 'error' ? 'خطأ' : 'تنبيه')}</div>
                    <div class="mt-0.5 text-gray-700">${message}</div>
                </div>
            </div>
            <button class="absolute top-2.5 right-2.5 p-1 rounded hover:bg-gray-100 text-gray-500 hover:text-gray-700" onclick="this.closest('.relative').parentElement.remove()">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>`;

    document.body.appendChild(wrap);
    const card = wrap.firstElementChild;

    requestAnimationFrame(() => card.classList.remove('translate-x-2', 'opacity-0'));

    setTimeout(() => {
        try {
            if (wrap.parentNode) wrap.remove();
        } catch (e) { }
    }, 6000);
};

// Expose globally
window.showToast = showToast;
