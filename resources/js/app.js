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

// Cards slide in as they reach the screen.
const revealer = 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ? new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        revealer.unobserve(entry.target);
    }), { rootMargin: '0px 0px 15% 0px' })
    : null;
const reveal = (root) => {
    if (!revealer) return;
    document.documentElement.classList.add('reveal-ready');
    root.querySelectorAll('.reveal').forEach((element) => revealer.observe(element));
};
reveal(document);

// Home rail: real hotels, fetched after the page is shown.
const picks = document.querySelector('#picks');
if (picks) {
    const tabs = document.querySelectorAll('[data-picks]');
    const placeholder = picks.innerHTML;
    // One request per city: repeated taps reuse the answer instead of asking the server again.
    const answers = new Map();
    let latest;

    const fetchPicks = (url) => {
        if (!answers.has(url)) {
            const answer = fetch(url)
                .then((response) => (response.ok ? response.text() : Promise.reject(response.status)))
                .catch(() => {
                    answers.delete(url);
                    return '<p class="muted">Pilihan hotel belum bisa dimuat.</p>';
                });
            answers.set(url, answer);
        }
        return answers.get(url);
    };

    const load = async (tab) => {
        if (latest === tab) return;
        latest = tab;
        tabs.forEach((other) => other.setAttribute('aria-pressed', String(other === tab)));
        picks.innerHTML = placeholder;
        const html = await fetchPicks(tab.dataset.picks);
        if (latest !== tab) return;
        // Same-origin HTML rendered and escaped by Blade.
        picks.innerHTML = html;
        picks.scrollLeft = 0;
        reveal(picks);
    };

    tabs.forEach((tab) => tab.addEventListener('click', () => load(tab)));
    load(tabs[0]);
}

const viewer = document.querySelector('#viewer-photo');
document.querySelectorAll('[data-photo]').forEach((button) => {
    button.addEventListener('click', () => {
        viewer.src = button.dataset.photo;
        viewer.alt = button.querySelector('img').alt;
    });
});

// Searching takes a few seconds: show the animated logo meanwhile.
const loading = document.querySelector('#loading');
document.querySelectorAll('form.search').forEach((form) => {
    form.addEventListener('submit', () => { loading.hidden = false; });
});
window.addEventListener('pageshow', () => { if (loading) loading.hidden = true; });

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
