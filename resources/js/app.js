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

// Landing page room rail arrows.
const rail = document.querySelector('.rail');
document.querySelectorAll('[data-rail]').forEach((button) => {
    button.addEventListener('click', () => {
        const card = rail.querySelector('li');
        rail.scrollBy({ left: Number(button.dataset.rail) * (card.offsetWidth + 16), behavior: reduceMotion ? 'auto' : 'smooth' });
    });
});

// Gallery: thumbnails swap the large photo.
const photo = document.querySelector('#viewer-photo');
document.querySelectorAll('[data-photo]').forEach((button, _, all) => {
    button.addEventListener('click', () => {
        const swap = () => {
            photo.src = button.dataset.photo;
            photo.alt = button.dataset.caption;
            document.querySelector('#viewer-caption').textContent = button.dataset.caption;
            all.forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
        };
        if (document.startViewTransition && !reduceMotion) document.startViewTransition(swap);
        else swap();
    });
});

// Search buttons show how many nights are selected.
document.querySelectorAll('.booking-bar').forEach((form) => {
    const button = form.querySelector('[type="submit"]');
    const label = button.textContent.trim();
    const update = () => {
        const nights = Math.round((new Date(form.elements.to.value) - new Date(form.elements.from.value)) / 86400000);
        button.textContent = nights > 0 ? `${label} · ${nights} malam` : label;
    };
    form.addEventListener('change', update);
    update();
});

// Guest count as a stepper, like iOS. The number input stays the source of truth.
document.querySelectorAll('.booking-bar input[type="number"]').forEach((input) => {
    const box = document.createElement('div');
    box.className = 'stepper';
    input.before(box);
    const button = (step, label, text) => {
        const element = document.createElement('button');
        element.type = 'button';
        element.textContent = text;
        element.setAttribute('aria-label', label);
        element.addEventListener('click', () => {
            if (step > 0) input.stepUp();
            else input.stepDown();
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
        return element;
    };
    box.append(button(-1, 'Kurangi tamu', '−'), input, button(1, 'Tambah tamu', '+'));
});

// Provider searches take a few seconds: show progress and block double submits.
document.querySelectorAll('form[data-loading]').forEach((form) => {
    const button = form.querySelector('[type="submit"]');
    let label;
    form.addEventListener('submit', () => {
        label = button.textContent;
        button.textContent = form.dataset.loading;
        button.disabled = true;
    });
    // Restore the button when the page comes back from the back/forward cache.
    window.addEventListener('pageshow', (event) => {
        if (!event.persisted || !label) return;
        button.textContent = label;
        button.disabled = false;
    });
});
