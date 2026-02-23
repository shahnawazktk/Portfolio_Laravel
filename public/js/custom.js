const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (!navbar) return;
    navbar.classList.toggle('scrolled', window.scrollY > 50);
});

document.addEventListener('DOMContentLoaded', () => {
    initSmoothScroll();
    initTooltips();
    initPageTransition();
    initTiltCards();
    initHeroParallax();
    initCursorGlow();
    initStaggerReveal();
    initFooterActions();

    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100,
        });
    }
});

function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (event) => {
            const targetId = anchor.getAttribute('href');
            if (!targetId || targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (!targetElement) return;

            event.preventDefault();
            window.scrollTo({
                top: targetElement.offsetTop - 80,
                behavior: 'smooth',
            });

            const navbarCollapse = document.querySelector('.navbar-collapse');
            if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                const navbarToggler = document.querySelector('.navbar-toggler');
                if (navbarToggler) navbarToggler.click();
            }
        });
    });
}

function initFooterActions() {
    const copyBtn = document.getElementById('copyFooterEmail');
    const feedback = document.getElementById('footerCopyFeedback');
    if (!copyBtn) return;

    copyBtn.addEventListener('click', async () => {
        const email = copyBtn.dataset.email || '';
        if (!email) return;

        try {
            await navigator.clipboard.writeText(email);
            if (feedback) feedback.textContent = 'Email copied';
        } catch (error) {
            if (feedback) feedback.textContent = 'Could not copy email';
        }

        setTimeout(() => {
            if (feedback) feedback.textContent = '';
        }, 1500);
    });
}

function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach((tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl));
}

function initPageTransition() {
    const body = document.body;
    body.classList.add('page-transition');

    requestAnimationFrame(() => {
        body.classList.add('page-ready');
    });

    document.querySelectorAll('a[href]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const href = link.getAttribute('href');
            if (!href || href.startsWith('#')) return;
            if (link.target === '_blank' || link.hasAttribute('download')) return;
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

            const url = new URL(link.href, window.location.origin);
            if (url.origin !== window.location.origin) return;

            event.preventDefault();
            body.classList.add('page-exit');
            setTimeout(() => {
                window.location.href = url.href;
            }, 230);
        });
    });
}

function initTiltCards() {
    if (prefersReducedMotion) return;
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    const cards = document.querySelectorAll('.skill-card, .project-box, .inner-card, .contact-page-info, .contact-page-form, .glass-card');

    cards.forEach((card) => {
        card.classList.add('tilt-enabled');

        card.addEventListener('mousemove', (event) => {
            const rect = card.getBoundingClientRect();
            const x = event.clientX - rect.left;
            const y = event.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = ((y - centerY) / centerY) * -4;
            const rotateY = ((x - centerX) / centerX) * 4;

            card.style.transform = `perspective(900px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-4px)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });
}

function initHeroParallax() {
    if (prefersReducedMotion) return;
    const orbs = document.querySelectorAll('.hero-bg-shape');
    if (!orbs.length) return;

    let ticking = false;

    const update = () => {
        const y = window.scrollY;
        orbs.forEach((orb, index) => {
            const speed = 0.12 + index * 0.06;
            orb.style.transform = `translate3d(0, ${y * speed}px, 0)`;
        });
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(update);
    });
}

function initCursorGlow() {
    if (prefersReducedMotion) return;
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    const glow = document.createElement('div');
    glow.className = 'cursor-glow';
    document.body.appendChild(glow);

    let rafId = null;
    let targetX = window.innerWidth / 2;
    let targetY = window.innerHeight / 2;
    let x = targetX;
    let y = targetY;

    const animate = () => {
        x += (targetX - x) * 0.16;
        y += (targetY - y) * 0.16;
        glow.style.transform = `translate(${x}px, ${y}px)`;
        rafId = requestAnimationFrame(animate);
    };

    document.addEventListener('mousemove', (event) => {
        targetX = event.clientX;
        targetY = event.clientY;
        glow.classList.add('active');
        if (!rafId) animate();
    });

    document.addEventListener('mouseleave', () => {
        glow.classList.remove('active');
    });
}

function initStaggerReveal() {
    if (prefersReducedMotion) return;

    const targets = document.querySelectorAll(
        '.skill-card, .project-box, .inner-card, .workflow-box, .contact-page-info, .contact-page-form'
    );
    if (!targets.length) return;

    targets.forEach((el, index) => {
        el.classList.add('reveal-stagger');
        el.style.transitionDelay = `${(index % 8) * 70}ms`;
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.16 });

    targets.forEach((el) => observer.observe(el));
}
