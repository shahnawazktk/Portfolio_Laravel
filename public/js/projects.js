document.addEventListener('DOMContentLoaded', () => {
    initProjectFilters();
    initProjectCounters();
    initProjectPreviewModal();
});

function initProjectFilters() {
    const cards = Array.from(document.querySelectorAll('.project-item-card'));
    const filterButtons = document.querySelectorAll('[data-project-filter]');
    const searchInput = document.getElementById('projectSearch');
    const sortSelect = document.getElementById('projectSort');

    if (!cards.length) {
        return;
    }

    let activeFilter = 'all';
    let searchQuery = '';
    let sortMode = 'default';

    const applyState = () => {
        cards.forEach((card) => {
            const category = card.dataset.projectCategory || '';
            const title = card.dataset.projectTitle || '';
            const stack = card.dataset.projectStack || '';
            const matchesFilter = activeFilter === 'all' || category === activeFilter;
            const matchesSearch = !searchQuery || title.includes(searchQuery) || stack.includes(searchQuery);
            card.classList.toggle('is-hidden', !(matchesFilter && matchesSearch));
        });

        const parent = cards[0].parentElement;
        if (!parent) {
            return;
        }

        const sorted = [...cards].sort((a, b) => {
            if (sortMode === 'high-level') {
                return Number(b.dataset.projectComplexity || 0) - Number(a.dataset.projectComplexity || 0);
            }
            if (sortMode === 'category') {
                return (a.dataset.projectCategory || '').localeCompare(b.dataset.projectCategory || '');
            }
            return Number(a.dataset.projectIndex || 0) - Number(b.dataset.projectIndex || 0);
        });

        sorted.forEach((card) => parent.appendChild(card));
    };

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activeFilter = button.dataset.projectFilter || 'all';
            filterButtons.forEach((item) => item.classList.remove('is-active'));
            button.classList.add('is-active');
            applyState();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            searchQuery = searchInput.value.trim().toLowerCase();
            applyState();
        });
    }

    if (sortSelect) {
        sortSelect.addEventListener('change', () => {
            sortMode = sortSelect.value;
            applyState();
        });
    }
}

function initProjectCounters() {
    const counters = document.querySelectorAll('.projects-stat-value[data-project-counter]');
    if (!counters.length) {
        return;
    }

    const observer = new IntersectionObserver((entries, counterObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            const counter = entry.target;
            const target = Number(counter.dataset.projectCounter || 0);
            if (!target) {
                return;
            }

            let current = 0;
            const step = Math.max(1, Math.floor(target / 30));
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    counter.textContent = `${target}${target === 98 ? '%' : '+'}`;
                    clearInterval(timer);
                    return;
                }

                counter.textContent = `${current}${target === 98 ? '%' : '+'}`;
            }, 24);

            counterObserver.unobserve(counter);
        });
    }, { threshold: 0.45 });

    counters.forEach((counter) => observer.observe(counter));
}

function initProjectPreviewModal() {
    const previewButtons = document.querySelectorAll('.project-preview-btn');
    if (!previewButtons.length) {
        return;
    }

    const titleNode = document.getElementById('projectPreviewTitle');
    const categoryNode = document.getElementById('projectPreviewCategory');
    const descriptionNode = document.getElementById('projectPreviewDescription');
    const stackNode = document.getElementById('projectPreviewStack');
    const imageNode = document.getElementById('projectPreviewImage');

    previewButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const title = button.dataset.projectTitle || 'Project Preview';
            const description = button.dataset.projectDescription || '';
            const category = button.dataset.projectCategory || '';
            const stack = button.dataset.projectStack || '';
            const image = button.dataset.projectImage || '';

            if (titleNode) {
                titleNode.textContent = title;
            }
            if (categoryNode) {
                categoryNode.textContent = category;
            }
            if (descriptionNode) {
                descriptionNode.textContent = description;
            }
            if (stackNode) {
                stackNode.textContent = stack;
            }
            if (imageNode) {
                imageNode.src = image;
                imageNode.alt = title;
            }
        });
    });
}
