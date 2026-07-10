const filterButtons = document.querySelectorAll('[data-filter]');
const comicCards = document.querySelectorAll('[data-type]');
const searchForm = document.querySelector('.search-panel');
const searchInput = document.querySelector('#q');
const emptyState = document.querySelector('[data-empty-state]');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

let selectedType = 'semua';

const updateCatalog = () => {
    const query = searchInput?.value.trim().toLowerCase() ?? '';
    let visibleCount = 0;

    comicCards.forEach((card) => {
        const title = card.querySelector('.comic-title')?.textContent?.toLowerCase() ?? '';
        const matchesType = selectedType === 'semua' || card.dataset.type === selectedType;
        const matchesQuery = query === '' || title.includes(query);
        const shouldShow = matchesType && matchesQuery;

        card.classList.toggle('is-hidden-by-filter', !shouldShow);

        if (shouldShow) {
            visibleCount += 1;
        }
    });

    emptyState?.toggleAttribute('hidden', visibleCount !== 0);
};

filterButtons.forEach((button) => {
    button.addEventListener('click', () => {
        selectedType = button.dataset.filter ?? 'semua';

        filterButtons.forEach((item) => item.classList.remove('is-active'));
        button.classList.add('is-active');

        updateCatalog();
    });
});

searchInput?.addEventListener('input', updateCatalog);

searchForm?.addEventListener('submit', (event) => {
    event.preventDefault();
    updateCatalog();
    document.querySelector('#katalog')?.scrollIntoView({ behavior: reduceMotion.matches ? 'auto' : 'smooth' });
});

const reader = document.querySelector('.reader-pages');
const readerButtons = document.querySelectorAll('.reader-controls button');

readerButtons.forEach((button, index) => {
    button.addEventListener('click', () => {
        if (!reader) {
            return;
        }

        const direction = index === 0 ? -1 : 1;
        const distance = reader.clientWidth * 0.72 * direction;

        reader.scrollBy({
            left: distance,
            behavior: reduceMotion.matches ? 'auto' : 'smooth',
        });
    });
});

document.addEventListener('keydown', (event) => {
    if (!reader || !document.querySelector('#reader')?.matches(':hover, :focus-within')) {
        return;
    }

    if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') {
        return;
    }

    event.preventDefault();
    const direction = event.key === 'ArrowLeft' ? -1 : 1;

    reader.scrollBy({
        left: reader.clientWidth * 0.72 * direction,
        behavior: reduceMotion.matches ? 'auto' : 'smooth',
    });
});
