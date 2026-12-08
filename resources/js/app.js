import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

const toIsoDate = (date) => new Date(date.getTime() - date.getTimezoneOffset() * 60000).toISOString().slice(0, 10);

// Check-out must be after check-in; the submit button shows the number of nights.
document.querySelectorAll('form').forEach((form) => {
    const from = form.querySelector('input[type="date"][name="from"]');
    const to = form.querySelector('input[type="date"][name="to"]');
    if (!from || !to) return;

    const button = form.querySelector('[type="submit"]');
    const label = button.textContent.trim();
    from.min = toIsoDate(new Date());

    const sync = () => {
        const start = new Date(`${from.value || from.min}T00:00:00`);
        start.setDate(start.getDate() + 1);
        to.min = toIsoDate(start);
        if (to.value && to.value < to.min) to.value = '';

        const nights = Math.round((new Date(to.value) - new Date(from.value)) / 86400000);
        button.textContent = nights > 0 ? `${label} · ${nights} malam` : label;
    };

    form.addEventListener('change', sync);
    sync();
});

document.querySelectorAll('input[data-stepper]').forEach((input) => {
    const box = document.createElement('div');
    box.className = 'stepper';
    input.classList.remove('form-control');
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

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

// Slow provider calls: say so and block a second click.
document.querySelectorAll('form[data-loading]').forEach((form) => {
    const button = form.querySelector('[type="submit"]');
    let label;

    form.addEventListener('submit', () => {
        label = button.textContent;
        button.textContent = form.dataset.loading;
        button.disabled = true;
    });
    window.addEventListener('pageshow', (event) => {
        if (!event.persisted || !label) return;
        button.textContent = label;
        button.disabled = false;
    });
});

document.querySelectorAll('[data-print]').forEach((button) => button.addEventListener('click', () => window.print()));

const tabbar = document.querySelector('.tabbar');
if (tabbar) {
    let lastY = window.scrollY;
    window.addEventListener('scroll', () => {
        const y = window.scrollY;
        if (Math.abs(y - lastY) < 8) return;
        tabbar.classList.toggle('is-compact', y > lastY && y > 80);
        lastY = y;
    }, { passive: true });
    tabbar.addEventListener('focusin', () => tabbar.classList.remove('is-compact'));
}
