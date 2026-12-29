export function matchesCatalogFilters(exercise, filters) {
    return (!filters.area || exercise.exerciseArea === filters.area)
        && (!filters.phase || exercise.exercisePhase === filters.phase);
}

function setupCatalog() {
    const cards = document.querySelectorAll('[data-exercise-area]');
    const count = document.querySelector('[data-catalog-count]');
    const empty = document.querySelector('[data-catalog-empty]');
    const area = document.getElementById('area');
    const phase = document.getElementById('phase');
    const form = area?.form;

    if (!form || !phase || !count || !empty) {
        return;
    }

    const currentUrl = new URL(window.location.href);
    for (const select of [area, phase]) {
        const selected = currentUrl.searchParams.get(select.name);
        if (Array.from(select.options).some((option) => option.value === selected)) {
            select.value = selected;
        }
    }

    const applyFilters = () => {
        const filters = { area: area.value, phase: phase.value };
        let visible = 0;

        for (const card of cards) {
            card.hidden = !matchesCatalogFilters(card.dataset, filters);
            visible += Number(!card.hidden);
        }

        count.textContent = String(visible);
        empty.hidden = visible !== 0;
    };

    applyFilters();

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        for (const select of [area, phase]) {
            if (select.value) {
                currentUrl.searchParams.set(select.name, select.value);
            } else {
                currentUrl.searchParams.delete(select.name);
            }
        }
        window.history.replaceState(null, '', currentUrl);
        applyFilters();
    });
}

if (typeof document !== 'undefined') {
    setupCatalog();
}
