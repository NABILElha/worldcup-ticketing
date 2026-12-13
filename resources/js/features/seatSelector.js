const TIMER_STORAGE_KEY = 'cdm2030_reservation_expires_at';
const RESERVATION_DURATION_MS = 10 * 60 * 1000; // 10 minutes
const MAX_TICKETS_PER_ORDER = 4;

const formatMAD = (amount) =>
    `${new Intl.NumberFormat('fr-MA', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2,
    }).format(amount)} MAD`;

export function initSeatSelector() {
    initZoneSelection();
    initReservationTimer();
}

function initZoneSelection() {
    const app = document.getElementById('seat-selector-app');
    if (!app) return;

    const zoneCards = Array.from(app.querySelectorAll('.zone-card'));
    const hiddenZoneId = document.getElementById('selected-zone-id');
    const summaryZoneName = document.getElementById('summary-zone-name');
    const summaryUnitPrice = document.getElementById('summary-unit-price');
    const summaryAvailableHint = document.getElementById('summary-available-hint');
    const summaryTotalPrice = document.getElementById('summary-total-price');
    const qtyInput = document.getElementById('ticket-quantity');
    const qtyDecrease = document.getElementById('qty-decrease');
    const qtyIncrease = document.getElementById('qty-increase');
    const checkoutBtn = document.getElementById('proceed-checkout-btn');
    const form = document.getElementById('zone-booking-form');

    let selectedZone = null;
    let quantity = 1;

    const updateUI = () => {
        if (!selectedZone) return;

        const maxAllowed = Math.min(MAX_TICKETS_PER_ORDER, selectedZone.available);
        quantity = Math.max(1, Math.min(quantity, maxAllowed));

        if (hiddenZoneId) hiddenZoneId.value = selectedZone.id;
        if (summaryZoneName) summaryZoneName.textContent = selectedZone.name;
        if (summaryUnitPrice) summaryUnitPrice.textContent = formatMAD(selectedZone.price);
        if (summaryAvailableHint) {
            summaryAvailableHint.textContent = `Max ${maxAllowed} pour cette zone`;
        }
        if (qtyInput) {
            qtyInput.max = String(maxAllowed);
            qtyInput.value = String(quantity);
        }
        if (summaryTotalPrice) {
            summaryTotalPrice.textContent = formatMAD(selectedZone.price * quantity);
        }

        if (qtyDecrease) qtyDecrease.disabled = quantity <= 1;
        if (qtyIncrease) qtyIncrease.disabled = quantity >= maxAllowed;
        if (checkoutBtn) checkoutBtn.disabled = false;
    };

    zoneCards.forEach((card) => {
        card.addEventListener('click', () => {
            const available = parseInt(card.dataset.available || '0', 10);
            if (available <= 0) return;

            zoneCards.forEach((c) => {
                c.classList.remove('border-slate-900', 'ring-2', 'ring-slate-900/10', 'bg-slate-50');
                c.classList.add('border-slate-200', 'bg-white');
            });

            card.classList.remove('border-slate-200', 'bg-white');
            card.classList.add('border-slate-900', 'ring-2', 'ring-slate-900/10', 'bg-slate-50');

            selectedZone = {
                id: card.dataset.zoneId,
                name: card.dataset.zoneName,
                price: parseFloat(card.dataset.price || '0'),
                available,
            };

            quantity = 1;
            updateUI();
        });
    });

    qtyDecrease?.addEventListener('click', () => {
        if (!selectedZone || quantity <= 1) return;
        quantity -= 1;
        updateUI();
    });

    qtyIncrease?.addEventListener('click', () => {
        if (!selectedZone) return;
        const maxAllowed = Math.min(MAX_TICKETS_PER_ORDER, selectedZone.available);
        if (quantity >= maxAllowed) return;
        quantity += 1;
        updateUI();
    });

    form?.addEventListener('submit', () => {
        const expiresAt = Date.now() + RESERVATION_DURATION_MS;
        sessionStorage.setItem(TIMER_STORAGE_KEY, String(expiresAt));
    });
}

function initReservationTimer() {
    const timerBox = document.getElementById('reservation-timer');
    const display = document.getElementById('timer-display');
    const expiredBanner = document.getElementById('timer-expired-banner');
    const payBtn = document.getElementById('pay-submit-btn');

    if (!timerBox || !display) return;

    let expiresAt = parseInt(sessionStorage.getItem(TIMER_STORAGE_KEY) || '0', 10);
    if (!expiresAt || expiresAt <= Date.now()) {
        expiresAt = Date.now() + RESERVATION_DURATION_MS;
        sessionStorage.setItem(TIMER_STORAGE_KEY, String(expiresAt));
    }

    const renderTick = () => {
        const remainingMs = expiresAt - Date.now();

        if (remainingMs <= 0) {
            clearInterval(intervalId);
            display.textContent = '00:00';
            timerBox.classList.remove('bg-amber-50', 'border-amber-200', 'text-amber-900');
            timerBox.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-800');
            expiredBanner?.classList.remove('hidden');
            if (payBtn) payBtn.disabled = true;
            sessionStorage.removeItem(TIMER_STORAGE_KEY);
            return;
        }

        const totalSeconds = Math.ceil(remainingMs / 1000);
        const minutes = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
        const seconds = String(totalSeconds % 60).padStart(2, '0');
        display.textContent = `${minutes}:${seconds}`;
    };

    renderTick();
    const intervalId = setInterval(renderTick, 1000);

    document.getElementById('payment-form')?.addEventListener('submit', () => {
        sessionStorage.removeItem(TIMER_STORAGE_KEY);
    });
}