export class ProductPricing {
    static initialize() {
        const priceInput = document.querySelector('input[name="price"]');
        const salePriceInput = document.querySelector('input[name="sale_price"]');
        const discountPreview = document.getElementById('discount-preview');
        const discountText = document.getElementById('discount-text');

        if (!priceInput || !salePriceInput) return;

        const updateDiscountPreview = () => {
            const price = parseFloat(priceInput.value) || 0;
            const salePrice = parseFloat(salePriceInput.value) || 0;

            if (salePrice > 0 && salePrice < price) {
                const discount = Math.round(((price - salePrice) / price) * 100);
                discountText.textContent = `خصم: ${discount}% - وفر ${(price - salePrice).toLocaleString()} جنيه`;
                discountPreview.classList.remove('hidden');
            } else {
                discountPreview.classList.add('hidden');
            }
        };

        priceInput.addEventListener('input', updateDiscountPreview);
        salePriceInput.addEventListener('input', updateDiscountPreview);
        updateDiscountPreview();
    }
}
