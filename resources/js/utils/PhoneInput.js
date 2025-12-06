import intlTelInput from 'intl-tel-input';
import 'intl-tel-input/build/css/intlTelInput.css';

/**
 * Phone Input Utility
 */
export default class PhoneInput {
    constructor() {
        this.init();
    }

    init() {
        const phoneInputs = document.querySelectorAll('.phone-input');
        phoneInputs.forEach(phoneInput => {
            if (phoneInput) {
                intlTelInput(phoneInput, {
                    initialCountry: 'eg',
                    preferredCountries: ['eg', 'sa', 'ae', 'kw', 'qa', 'bh', 'om'],
                    separateDialCode: true,
                    utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js',
                    customPlaceholder: () => 'Phone Number',
                });

                const container = phoneInput.closest('.iti');
                if (container) {
                    container.style.display = 'block';
                    container.style.width = '100%';
                }
            }
        });
    }
}
