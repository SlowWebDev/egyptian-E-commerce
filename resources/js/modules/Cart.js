/**
 * Shopping Cart Module
 */
import { API } from '../utils/api.js';

export default class Cart {
    constructor() {
        this.$ = s => document.querySelector(s);

        this.els = {
            overlay: this.$('#cart-overlay'),
            drawer: this.$('#cart-drawer'),
            fab: this.$('#cart-fab'),
            closeBtn: this.$('#cart-close'),
            items: this.$('#cart-items'),
            total: this.$('#cart-total'),
            badge: this.$('#cart-count-badge'),
            fabBadge: this.$('#cart-fab-badge'),
            clearBtn: document.getElementById('cart-clear')
        };

        this.init();
    }

    init() {
        // Event Listeners
        this.els.overlay?.addEventListener('click', () => this.close());
        this.els.closeBtn?.addEventListener('click', () => this.close());
        this.els.fab?.addEventListener('click', () => this.open());
        this.els.clearBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            API.delete('/cart/clear').then(() => this.refresh());
        });

        this.els.items?.addEventListener('click', e => {
            const inc = e.target.closest('.cart-inc');
            const dec = e.target.closest('.cart-dec');
            const rem = e.target.closest('[data-cart-remove]');

            if (inc) this.update(inc.dataset.slug, Math.max(1, (parseInt(inc.parentElement.querySelector('span')?.textContent || '1') || 1) + 1));
            if (dec) this.update(dec.dataset.slug, Math.max(1, (parseInt(dec.parentElement.querySelector('span')?.textContent || '1') || 1) - 1));
            if (rem) this.remove(rem.dataset.slug);
        });

        // Add to Cart Buttons
        document.addEventListener('click', e => {
            const btn = e.target.closest('[data-add-to-cart]');
            if (!btn) return;
            e.preventDefault();

            const slug = btn.getAttribute('data-slug');
            const qty = parseInt(btn.getAttribute('data-qty') || '1');
            const redirectTo = btn.getAttribute('data-redirect-to');

            btn.disabled = true;
            btn.classList.add('opacity-50', 'cursor-not-allowed');

            API.post('/cart/add', { slug, qty }).then(() => {
                this.refresh();
                window.showToast('تمت إضافة المنتج إلى السلة', 'success');
                if (redirectTo) window.location.href = redirectTo;
                setTimeout(() => { btn.disabled = false; btn.classList.remove('opacity-50', 'cursor-not-allowed'); }, 1000);
            });
        });

        // Initial Refresh
        this.refresh();
    }

    fmt(n) {
        return 'EGP ' + new Intl.NumberFormat('en-EG').format(Math.round(n || 0));
    }

    open() {
        if (!this.els.drawer || !this.els.overlay) return;
        this.els.overlay.classList.remove('invisible', 'opacity-0');
        this.els.drawer.classList.remove('translate-x-full');
        this.refresh();
    }

    close() {
        if (!this.els.drawer || !this.els.overlay) return;
        this.els.overlay.classList.add('opacity-0');
        this.els.drawer.classList.add('translate-x-full');
        setTimeout(() => this.els.overlay.classList.add('invisible'), 200);
    }

    async refresh() {
        const data = await API.get('/cart/summary');
        this.render(data.items || []);
        if (this.els.total) this.els.total.textContent = this.fmt(data.total || 0);
        if (this.els.badge) this.els.badge.textContent = data.count || 0;
        if (this.els.fabBadge) this.els.fabBadge.textContent = data.count || 0;
    }

    render(items) {
        if (!this.els.items) return;
        this.els.items.innerHTML = (items || []).map(it => {
            const img = it.image ? window.location.origin + '/storage/' + it.image : '';
            return `
                <div class="flex gap-3 items-center border rounded-lg p-2">
                    <img src="${img}" alt="${it.title}" class="w-14 h-14 object-cover rounded bg-gray-100" onerror="this.src='${window.location.origin}/assets/images/home/hero/1-img.jpg'">
                    <div class="flex-1 min-w-0">
                        <div class="font-medium truncate">${it.title}</div>
                        <div class="text-sm text-gray-600">${this.fmt(it.price)} × 
                            <button class="px-2 border rounded ml-1 cart-dec" data-slug="${it.slug}">-</button>
                            <span class="mx-1 align-middle">${it.qty}</span>
                            <button class="px-2 border rounded cart-inc" data-slug="${it.slug}">+</button>
                        </div>
                    </div>
                    <button class="p-2 text-gray-500 hover:text-red-600" data-slug="${it.slug}" data-cart-remove>&times;</button>
                </div>`;
        }).join('') || '<div class="text-center text-gray-500">سلة التسوق فارغة</div>';
    }

    async update(slug, qty) {
        await API.patch('/cart/update', { slug, qty });
        this.refresh();
    }

    async remove(slug) {
        await API.delete('/cart/remove', { slug });
        this.refresh();
    }
}
