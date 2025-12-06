export class BulkProductManager {
    initialize() {
        const selectAllTop = document.getElementById('select-all-products');
        const selectAllHeader = document.getElementById('select-all-products-header');
        const checkboxes = () => Array.from(document.querySelectorAll('.product-select-checkbox'));

        function setAll(checked) {
            checkboxes().forEach(cb => cb.checked = checked);
        }

        if (selectAllTop) {
            selectAllTop.addEventListener('change', function () {
                setAll(this.checked);
                if (selectAllHeader) selectAllHeader.checked = this.checked;
            });
        }

        if (selectAllHeader) {
            selectAllHeader.addEventListener('change', function () {
                setAll(this.checked);
                if (selectAllTop) selectAllTop.checked = this.checked;
            });
        }
    }
}
