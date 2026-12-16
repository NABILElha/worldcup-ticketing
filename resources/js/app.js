import { initMatchFilter } from './features/matchFilter';
import { initSeatSelector } from './features/seatSelector';
import { initPaymentForm } from './features/paymentForm';

document.addEventListener('DOMContentLoaded', () => {
    initMatchFilter();
    initSeatSelector();
    initPaymentForm();
});