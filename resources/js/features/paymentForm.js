export function initPaymentForm() {
    const form = document.getElementById('payment-form');
    if (!form) return;

    const nameInput = document.getElementById('cardholder_name');
    const numberInput = document.getElementById('card_number');
    const expiryInput = document.getElementById('card_expiry');
    const cvvInput = document.getElementById('card_cvv');
    const submitBtn = document.getElementById('pay-submit-btn');
    const spinner = document.getElementById('pay-btn-spinner');
    const btnText = document.getElementById('pay-btn-text');

    const patterns = {
        name: /^[A-Za-zÀ-ÖØ-öø-ÿ\s'-]{3,100}$/,
        cardNumber: /^\d{4}\s\d{4}\s\d{4}\s\d{4}$/,
        expiry: /^(0[1-9]|1[0-2])\/\d{2}$/,
        cvv: /^\d{3}$/,
    };

    const setFieldError = (input, errorId, message) => {
        const errorEl = document.getElementById(errorId);
        if (!input || !errorEl) return;

        if (message) {
            errorEl.textContent = message;
            errorEl.classList.remove('hidden');
            input.classList.add('border-rose-500', 'focus:border-rose-500', 'focus:ring-rose-500');
            input.classList.remove('border-slate-300');
        } else {
            errorEl.textContent = '';
            errorEl.classList.add('hidden');
            input.classList.remove('border-rose-500', 'focus:border-rose-500', 'focus:ring-rose-500');
            input.classList.add('border-slate-300');
        }
    };

    const validateName = () => {
        const value = (nameInput?.value || '').trim();
        const valid = patterns.name.test(value);
        setFieldError(nameInput, 'error-cardholder_name', valid ? '' : 'Veuillez saisir un nom complet valide (min. 3 caractères).');
        return valid;
    };

    const validateCardNumber = () => {
        const value = (numberInput?.value || '').trim();
        const valid = patterns.cardNumber.test(value);
        setFieldError(numberInput, 'error-card_number', valid ? '' : 'Le numéro de carte doit contenir exactement 16 chiffres.');
        return valid;
    };

    const validateExpiry = () => {
        const value = (expiryInput?.value || '').trim();
        if (!patterns.expiry.test(value)) {
            setFieldError(expiryInput, 'error-card_expiry', 'Format attendu : MM/AA (ex : 08/29).');
            return false;
        }

        const [mm, yy] = value.split('/').map((n) => parseInt(n, 10));
        const now = new Date();
        const currentYear = now.getFullYear() % 100;
        const currentMonth = now.getMonth() + 1;

        const isExpired = yy < currentYear || (yy === currentYear && mm < currentMonth);
        setFieldError(expiryInput, 'error-card_expiry', isExpired ? 'Cette carte est expirée.' : '');
        return !isExpired;
    };

    const validateCvv = () => {
        const value = (cvvInput?.value || '').trim();
        const valid = patterns.cvv.test(value);
        setFieldError(cvvInput, 'error-card_cvv', valid ? '' : 'Le code CVV doit contenir 3 chiffres.');
        return valid;
    };

    // Auto-format 16-digit card number with spaces (XXXX XXXX XXXX XXXX)
    numberInput?.addEventListener('input', () => {
        const digits = numberInput.value.replace(/\D/g, '').slice(0, 16);
        numberInput.value = digits.replace(/(\d{4})(?=\d)/g, '$1 ');
        validateCardNumber();
    });

    // Auto-format expiry as MM/YY
    expiryInput?.addEventListener('input', () => {
        const digits = expiryInput.value.replace(/\D/g, '').slice(0, 4);
        expiryInput.value = digits.length > 2 ? `${digits.slice(0, 2)}/${digits.slice(2)}` : digits;
        validateExpiry();
    });

    // Keep CVV strictly 3 digits
    cvvInput?.addEventListener('input', () => {
        cvvInput.value = cvvInput.value.replace(/\D/g, '').slice(0, 3);
        validateCvv();
    });

    nameInput?.addEventListener('input', validateName);

    form.addEventListener('submit', (event) => {
        const isValid = [
            validateName(),
            validateCardNumber(),
            validateExpiry(),
            validateCvv(),
        ].every(Boolean);

        if (!isValid) {
            event.preventDefault();
            return;
        }

        if (submitBtn) submitBtn.disabled = true;
        spinner?.classList.remove('hidden');
        if (btnText) btnText.textContent = 'Traitement du paiement...';
    });
}