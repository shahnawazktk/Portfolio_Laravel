document.addEventListener('DOMContentLoaded', () => {
    syncHeroWithNavbar();

    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 750,
            once: true,
            offset: 60,
            easing: 'ease-out-cubic',
        });
    }

    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            const counter = entry.target;
            const target = Number(counter.dataset.counter || 0);
            let current = 0;
            const increment = Math.max(1, Math.floor(target / 40));
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    counter.textContent = target + (target === 98 ? '%' : '+');
                    clearInterval(timer);
                    return;
                }

                counter.textContent = current;
            }, 22);

            observer.unobserve(counter);
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('.hero-stat-value[data-counter]').forEach((counter) => {
        counterObserver.observe(counter);
    });

    const filterButtons = document.querySelectorAll('.btn-filter');
    const projectItems = document.querySelectorAll('.project-item');

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            filterButtons.forEach((item) => item.classList.remove('active'));
            button.classList.add('active');

            const filter = button.dataset.filter;
            projectItems.forEach((card) => {
                const matches = filter === 'all' || card.dataset.category === filter;
                card.classList.toggle('is-hidden', !matches);
            });
        });
    });

    const contactForm = document.getElementById('contactForm');
    if (!contactForm) {
        return;
    }

    const alertBox = document.getElementById('formAlert');
    const submitBtn = contactForm.querySelector('.submit-btn');
    const spinner = submitBtn.querySelector('.spinner-border');
    const label = submitBtn.querySelector('.btn-label');
    const originalLabel = label.textContent;

    contactForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        alertBox.className = 'alert d-none';
        alertBox.textContent = '';
        submitBtn.disabled = true;
        spinner.classList.remove('d-none');
        label.textContent = 'Sending...';

        try {
            const response = await fetch(contactForm.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: new FormData(contactForm),
            });

            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Unable to send message right now.');
            }

            alertBox.className = 'alert alert-success';
            alertBox.textContent = data.message || 'Message sent successfully.';
            contactForm.reset();
        } catch (error) {
            alertBox.className = 'alert alert-danger';
            alertBox.textContent = error.message || 'An unexpected error occurred.';
        } finally {
            submitBtn.disabled = false;
            spinner.classList.add('d-none');
            label.textContent = originalLabel;
        }
    });
});

function syncHeroWithNavbar() {
    const homeRoot = document.querySelector('.home-page');
    const navbar = document.querySelector('.navbar.fixed-top');

    if (!homeRoot || !navbar) {
        return;
    }

    const updateNavbarOffset = () => {
        const navbarHeight = Math.ceil(navbar.getBoundingClientRect().height || 84);
        homeRoot.style.setProperty('--navbar-offset', `${navbarHeight}px`);
    };

    updateNavbarOffset();
    window.addEventListener('resize', updateNavbarOffset);
    window.addEventListener('orientationchange', updateNavbarOffset);

    const navMenu = document.getElementById('navMenu');
    if (navMenu) {
        navMenu.addEventListener('shown.bs.collapse', updateNavbarOffset);
        navMenu.addEventListener('hidden.bs.collapse', updateNavbarOffset);
    }
}
