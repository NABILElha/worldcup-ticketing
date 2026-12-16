export function initMatchFilter() {
    const catalog = document.getElementById('match-catalog');
    if (!catalog) return;

    const searchInput = document.getElementById('filter-search');
    const citySelect = document.getElementById('filter-city');
    const stageSelect = document.getElementById('filter-stage');
    const resetBtn = document.getElementById('filter-reset');
    const countEl = document.getElementById('match-count');
    const grid = document.getElementById('matches-grid');
    const emptyState = document.getElementById('no-matches-state');
    const cards = Array.from(catalog.querySelectorAll('.match-card'));

    const normalize = (value) =>
        (value || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();

    const applyFilters = () => {
        const query = normalize(searchInput?.value);
        const city = normalize(citySelect?.value);
        const stage = normalize(stageSelect?.value);

        let visibleCount = 0;

        cards.forEach((card) => {
            const teams = normalize(card.dataset.teams);
            const cardCity = normalize(card.dataset.city);
            const cardStage = normalize(card.dataset.stage);

            const matchesSearch = !query || teams.includes(query);
            const matchesCity = !city || cardCity === city;
            const matchesStage = !stage || cardStage === stage;

            const isVisible = matchesSearch && matchesCity && matchesStage;
            card.classList.toggle('hidden', !isVisible);
            card.setAttribute('aria-hidden', String(!isVisible));

            if (isVisible) visibleCount += 1;
        });

        if (countEl) countEl.textContent = String(visibleCount);

        const hasActiveFilter = Boolean(query || city || stage);
        resetBtn?.classList.toggle('hidden', !hasActiveFilter);

        if (grid && emptyState) {
            grid.classList.toggle('hidden', visibleCount === 0);
            emptyState.classList.toggle('hidden', visibleCount > 0);
            grid.setAttribute('aria-hidden', String(visibleCount === 0));
            emptyState.setAttribute('aria-hidden', String(visibleCount > 0));
        }
    };

    searchInput?.addEventListener('input', applyFilters);
    citySelect?.addEventListener('change', applyFilters);
    stageSelect?.addEventListener('change', applyFilters);

    resetBtn?.addEventListener('click', () => {
        if (searchInput) searchInput.value = '';
        if (citySelect) citySelect.value = '';
        if (stageSelect) stageSelect.value = '';
        applyFilters();
    });
}