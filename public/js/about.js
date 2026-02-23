document.addEventListener('DOMContentLoaded', () => {
    initAboutTabs();
    initAboutCounters();
});

function initAboutTabs() {
    const tabButtons = document.querySelectorAll('[data-about-tab]');
    const tabPanels = document.querySelectorAll('[data-about-panel]');

    if (!tabButtons.length || !tabPanels.length) {
        return;
    }

    tabButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const target = button.dataset.aboutTab;

            tabButtons.forEach((item) => item.classList.remove('is-active'));
            tabPanels.forEach((panel) => {
                panel.classList.toggle('is-active', panel.dataset.aboutPanel === target);
            });

            button.classList.add('is-active');
        });
    });
}

function initAboutCounters() {
    const counters = document.querySelectorAll('.about-metric-value[data-counter]');
    if (!counters.length) {
        return;
    }

    const observer = new IntersectionObserver((entries, counterObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            const counter = entry.target;
            const target = Number(counter.dataset.counter || 0);
            if (!target) {
                return;
            }

            let current = 0;
            const step = Math.max(1, Math.floor(target / 36));
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    counter.textContent = `${target}${target === 98 ? '%' : '+'}`;
                    clearInterval(timer);
                    return;
                }

                counter.textContent = `${current}${target === 98 ? '%' : '+'}`;
            }, 20);

            counterObserver.unobserve(counter);
        });
    }, { threshold: 0.45 });

    counters.forEach((counter) => observer.observe(counter));
}
