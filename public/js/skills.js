document.addEventListener('DOMContentLoaded', () => {
    initSkillFilters();
    initSkillCounters();
    initSkillProgressBars();
});

function initSkillFilters() {
    const buttons = document.querySelectorAll('[data-skill-filter]');
    const items = document.querySelectorAll('.skill-item[data-skill-category]');

    if (!buttons.length || !items.length) {
        return;
    }

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.dataset.skillFilter;

            buttons.forEach((btn) => btn.classList.remove('is-active'));
            button.classList.add('is-active');

            items.forEach((item) => {
                const category = item.dataset.skillCategory;
                const visible = filter === 'all' || filter === category;
                item.classList.toggle('is-hidden', !visible);
            });
        });
    });
}

function initSkillCounters() {
    const counters = document.querySelectorAll('.skills-stat-value[data-skill-counter]');
    if (!counters.length) {
        return;
    }

    const observer = new IntersectionObserver((entries, counterObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            const counter = entry.target;
            const target = Number(counter.dataset.skillCounter || 0);
            if (!target) {
                return;
            }

            let current = 0;
            const step = Math.max(1, Math.floor(target / 32));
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

function initSkillProgressBars() {
    const bars = document.querySelectorAll('.skills-progress .progress-bar[data-skill-width]');
    if (!bars.length) {
        return;
    }

    const observer = new IntersectionObserver((entries, barObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            const bar = entry.target;
            const width = Number(bar.dataset.skillWidth || 0);
            bar.style.width = `${Math.min(100, Math.max(0, width))}%`;
            barObserver.unobserve(bar);
        });
    }, { threshold: 0.35 });

    bars.forEach((bar) => observer.observe(bar));
}
