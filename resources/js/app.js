// Single Bootstrap copy for guest pages; importing it also wires the data-bs-* attributes.
import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

const header = document.querySelector('.site-header');
if (header) {
    const sync = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
    window.addEventListener('scroll', sync, { passive: true });
    sync();
}

// Date inputs: no past check-in, check-out at least one night later.
const toIsoDate = (date) => {
    const local = new Date(date.getTime() - date.getTimezoneOffset() * 60000);
    return local.toISOString().slice(0, 10);
};

document.querySelectorAll('form').forEach((form) => {
    const from = form.querySelector('input[type="date"][name="from"]');
    const to = form.querySelector('input[type="date"][name="to"]');
    if (!from || !to) return;

    from.min = toIsoDate(new Date());

    const syncCheckout = () => {
        const start = new Date(`${from.value || from.min}T00:00:00`);
        start.setDate(start.getDate() + 1);
        to.min = toIsoDate(start);
        if (to.value && to.value < to.min) to.value = '';
    };

    from.addEventListener('change', syncCheckout);
    syncCheckout();
});

const reveals = document.querySelectorAll('.reveal');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
if (reveals.length && !reduceMotion && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -10% 0px' });

    document.documentElement.classList.add('reveal-ready');
    reveals.forEach((element) => observer.observe(element));
}

// Tab bar shrinks while scrolling down and returns on the way up.
const tabbar = document.querySelector('.tabbar');
if (tabbar) {
    let lastY = window.scrollY;
    window.addEventListener('scroll', () => {
        const y = window.scrollY;
        if (Math.abs(y - lastY) < 8) return;
        tabbar.classList.toggle('is-compact', y > lastY && y > 80);
        lastY = y;
    }, { passive: true });
    // Keyboard users always see the labels.
    tabbar.addEventListener('focusin', () => tabbar.classList.remove('is-compact'));
}
