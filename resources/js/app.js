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

// Every tap on an internal link answers at once: a bar runs along the top, and
// pages that wait on the hotel provider also get the logo after a short moment.
const bar = document.createElement('div');
bar.className = 'nav-progress';
bar.hidden = true;
document.body.append(bar);
let slowTimer;

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');
    if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    if (link.target && link.target !== '_self') return;
    if (link.hasAttribute('download')) return;

    const url = new URL(link.href, location.href);
    if (url.origin !== location.origin || url.pathname === '/logout') return;
    if (url.pathname === location.pathname && url.search === location.search) return;

    bar.hidden = false;
    bar.classList.remove('is-running');
    void bar.offsetWidth;
    bar.classList.add('is-running');

    clearTimeout(slowTimer);
    if (loading && /^\/hotels(\/|$)/.test(url.pathname) && url.searchParams.has('from')) {
        loading.querySelector('span').textContent = url.pathname === '/hotels' ? 'Mencari kamar terbaik…' : 'Membuka hotel…';
        slowTimer = setTimeout(() => { loading.hidden = false; }, 350);
    }
});

window.addEventListener('pageshow', () => {
    clearTimeout(slowTimer);
    bar.hidden = true;
    bar.classList.remove('is-running');
    if (loading) loading.hidden = true;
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

// Directory map: one pin per lodging on the current page. Leaflet loads only on that page.
const lodgeMap = document.querySelector('#lodge-map');
if (lodgeMap && window.L) {
    const points = JSON.parse(lodgeMap.dataset.points || '[]');
    const map = window.L.map(lodgeMap, { scrollWheelZoom: false, tap: true });
    window.L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);

    const pin = window.L.divIcon({ className: 'pin', html: '<span></span>', iconSize: [26, 26], iconAnchor: [13, 26], popupAnchor: [0, -24] });
    const bounds = [];
    points.forEach(([lat, lon, name, kind, url]) => {
        // Built with text nodes: names come from OpenStreetMap and are not trusted as HTML.
        const card = document.createElement('div');
        const title = document.createElement('strong');
        title.textContent = name;
        const meta = document.createElement('small');
        meta.textContent = kind;
        const link = document.createElement('a');
        link.href = url;
        link.target = '_blank';
        link.rel = 'noopener';
        link.textContent = 'Buka di OpenStreetMap';
        card.append(title, meta, link);
        window.L.marker([lat, lon], { icon: pin, title: name }).bindPopup(card).addTo(map);
        bounds.push([lat, lon]);
    });

    if (bounds.length) map.fitBounds(bounds, { padding: [28, 28], maxZoom: 15 });
    else map.setView([-2.5, 118], 4);
}

// ---------------------------------------------------------------------------
// Splash, introduction, saved hotels, recently viewed, sharing.
// Everything personal stays in this browser (localStorage), nothing is sent.
// ---------------------------------------------------------------------------

const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const store = {
    read(key) {
        try {
            const value = JSON.parse(localStorage.getItem(key) || '[]');
            return Array.isArray(value) ? value : [];
        } catch {
            return [];
        }
    },
    write(key, list) {
        try { localStorage.setItem(key, JSON.stringify(list)); } catch { /* private mode: keep going without saving */ }
    },
};

// Only same-site paths are followed: entries live in storage anyone with the device can edit.
const safePath = (url) => (typeof url === 'string' && url.startsWith('/') && !url.startsWith('//') ? url : '/hotels');
const safeImage = (url) => (typeof url === 'string' && /^https:\/\//.test(url) ? url : null);
const readHotel = (element, attribute) => {
    try { return JSON.parse(element.getAttribute(attribute)); } catch { return null; }
};

const toastBox = document.querySelector('#toast');
let toastTimer;
const toast = (text) => {
    if (!toastBox) return;
    toastBox.textContent = text;
    toastBox.hidden = false;
    toastBox.classList.remove('is-out');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toastBox.classList.add('is-out');
        setTimeout(() => { toastBox.hidden = true; }, 250);
    }, 1800);
};

// Splash: the inline script in the layout decides whether to show it.
const splash = document.querySelector('#splash');
if (splash && !splash.hidden) {
    setTimeout(() => {
        splash.classList.add('is-out');
        splash.addEventListener('animationend', () => splash.remove(), { once: true });
        setTimeout(() => splash.remove(), 600);
    }, 900);
}

// Introduction: once per browser on the home page, or again with ?intro=1.
const intro = document.querySelector('#intro');
if (intro) {
    const slides = intro.querySelector('#intro-slides');
    const dots = intro.querySelectorAll('#intro-dots span');
    const next = intro.querySelector('#intro-next');
    const count = slides.children.length;
    let index = 0;

    const mark = () => {
        index = Math.round(slides.scrollLeft / slides.clientWidth);
        dots.forEach((dot, i) => dot.classList.toggle('is-on', i === index));
        next.textContent = index === count - 1 ? 'Mulai jelajah' : 'Lanjut';
    };
    const close = () => {
        try { localStorage.setItem('ba.intro', '1'); } catch { /* ignore */ }
        intro.classList.add('is-out');
        setTimeout(() => { intro.hidden = true; document.documentElement.classList.remove('intro-open'); }, 250);
        if (new URLSearchParams(location.search).has('intro')) history.replaceState(null, '', '/');
    };

    slides.addEventListener('scroll', () => requestAnimationFrame(mark), { passive: true });
    next.addEventListener('click', () => {
        if (index >= count - 1) close();
        else slides.scrollTo({ left: (index + 1) * slides.clientWidth, behavior: calm ? 'auto' : 'smooth' });
    });
    intro.querySelectorAll('[data-intro-close]').forEach((button) => button.addEventListener('click', close));
    intro.addEventListener('keydown', (event) => { if (event.key === 'Escape') close(); });

    let seen = false;
    try { seen = localStorage.getItem('ba.intro') === '1'; } catch { /* ignore */ }
    if (!seen || new URLSearchParams(location.search).has('intro')) {
        // Wait for the splash so the two do not stack.
        setTimeout(() => {
            intro.hidden = false;
            document.documentElement.classList.add('intro-open');
            mark();
            next.focus({ preventScroll: true });
        }, splash && splash.isConnected && !splash.hidden ? 1100 : 250);
    }
}

// Saved hotels (heart).
const SAVED = 'ba.saved';
const savedIds = () => new Set(store.read(SAVED).map((hotel) => hotel.id));
const paintHearts = () => {
    const ids = savedIds();
    document.querySelectorAll('[data-fav]').forEach((button) => {
        const hotel = readHotel(button, 'data-fav');
        const on = Boolean(hotel && ids.has(hotel.id));
        button.setAttribute('aria-pressed', String(on));
        const icon = button.querySelector('i');
        if (icon) icon.className = `bi bi-heart${on ? '-fill' : ''}`;
        const label = button.querySelector('span');
        if (label) label.textContent = on ? 'Disimpan' : 'Simpan';
    });
};
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-fav]');
    if (!button) return;
    event.preventDefault();
    const hotel = readHotel(button, 'data-fav');
    if (!hotel || !hotel.id) return;

    const list = store.read(SAVED);
    const exists = list.some((item) => item.id === hotel.id);
    store.write(SAVED, exists ? list.filter((item) => item.id !== hotel.id) : [hotel, ...list].slice(0, 50));
    paintHearts();
    button.classList.remove('is-pop');
    void button.offsetWidth; // restart the animation
    button.classList.add('is-pop');
    toast(exists ? 'Dihapus dari Disimpan' : 'Disimpan. Lihat di tab Disimpan');
    if (document.querySelector('#saved-list')) renderSaved();
});
paintHearts();
// The home rail is loaded later: paint its hearts when it arrives.
if (picks) new MutationObserver(paintHearts).observe(picks, { childList: true });

// Small card for saved and recent hotels, built from text nodes only.
const miniCard = (hotel, withHeart) => {
    const item = document.createElement('div');
    item.className = 'hotel-item';
    const link = document.createElement('a');
    link.className = 'hotel';
    link.href = safePath(hotel.url);

    const photo = document.createElement('span');
    photo.className = 'hotel__photo';
    const image = safeImage(hotel.photo);
    if (image) {
        const img = document.createElement('img');
        img.src = image;
        img.alt = '';
        img.loading = 'lazy';
        photo.append(img);
    } else {
        photo.innerHTML = '<i class="bi bi-building" aria-hidden="true"></i>';
    }
    if (hotel.rating) {
        const score = document.createElement('span');
        score.className = 'hotel__score';
        score.innerHTML = '<i class="bi bi-star-fill" aria-hidden="true"></i> ';
        score.append(String(hotel.rating));
        photo.append(score);
    }

    const body = document.createElement('span');
    body.className = 'hotel__body';
    const name = document.createElement('h2');
    name.textContent = hotel.name || 'Hotel';
    body.append(name);
    if (hotel.place) {
        const place = document.createElement('span');
        place.className = 'hotel__address';
        place.textContent = hotel.place;
        body.append(place);
    }
    link.append(photo, body);
    item.append(link);

    if (withHeart) {
        const heart = document.createElement('button');
        heart.type = 'button';
        heart.className = 'fav';
        heart.setAttribute('aria-label', `Hapus ${hotel.name || 'hotel'} dari Disimpan`);
        heart.setAttribute('data-fav', JSON.stringify(hotel));
        heart.innerHTML = '<i class="bi bi-heart-fill" aria-hidden="true"></i>';
        item.append(heart);
    }
    return item;
};

const savedList = document.querySelector('#saved-list');
function renderSaved() {
    const list = store.read(SAVED);
    savedList.replaceChildren(...list.map((hotel) => miniCard(hotel, true)));
    document.querySelector('#saved-empty').hidden = list.length > 0;
    paintHearts();
}
if (savedList) renderSaved();

// Recently viewed: remembered on a hotel page, shown on the home page.
const RECENT = 'ba.recent';
const seenBox = document.querySelector('[data-seen]');
if (seenBox) {
    const hotel = readHotel(seenBox, 'data-seen');
    if (hotel && hotel.id) store.write(RECENT, [hotel, ...store.read(RECENT).filter((item) => item.id !== hotel.id)].slice(0, 10));
}
const recent = document.querySelector('#recent');
if (recent) {
    const list = store.read(RECENT);
    if (list.length) {
        recent.querySelector('#recent-list').replaceChildren(...list.map((hotel) => miniCard(hotel, false)));
        recent.hidden = false;
    }
    recent.querySelector('[data-clear-recent]').addEventListener('click', () => {
        store.write(RECENT, []);
        recent.hidden = true;
        toast('Riwayat dilihat dihapus');
    });
}

// Share: the phone's share sheet, or copy the link.
document.querySelectorAll('[data-share]').forEach((button) => {
    button.addEventListener('click', async () => {
        const data = { title: button.dataset.share, text: `${button.dataset.share} di Booking Aja`, url: location.href };
        if (navigator.share) {
            try { await navigator.share(data); } catch { /* closed by the user */ }
            return;
        }
        try {
            await navigator.clipboard.writeText(location.href);
            toast('Tautan disalin');
        } catch {
            toast('Salin tautan dari bilah alamat');
        }
    });
});

// Numbers count up once when they appear.
const counters = document.querySelectorAll('.stats-band strong');
if (counters.length && !calm && 'IntersectionObserver' in window) {
    const format = new Intl.NumberFormat('id-ID');
    const counter = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        counter.unobserve(entry.target);
        const element = entry.target;
        const target = Number(element.textContent.replace(/\D/g, ''));
        if (!target) return;
        const start = performance.now();
        const step = (now) => {
            const t = Math.min(1, (now - start) / 900);
            element.textContent = format.format(Math.round(target * (1 - (1 - t) ** 3)));
            if (t < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    }), { threshold: 0.6 });
    counters.forEach((element) => counter.observe(element));
}

// Browsers without speculation rules (Safari, Firefox): warm the next page on touch or hover.
if (!(HTMLScriptElement.supports && HTMLScriptElement.supports('speculationrules'))) {
    const warmed = new Set();
    const warm = (event) => {
        const link = event.target.closest && event.target.closest('a[href^="/"]');
        if (!link || link.target || warmed.has(link.href) || /\/(logout|dashboard|picks)/.test(link.pathname)) return;
        warmed.add(link.href);
        const hint = document.createElement('link');
        hint.rel = 'prefetch';
        hint.href = link.href;
        document.head.append(hint);
    };
    document.addEventListener('touchstart', warm, { passive: true });
    document.addEventListener('mouseover', warm, { passive: true });
}

// iOS large title: once the page heading scrolls under the bar, the bar shows it small.
(() => {
    const top = document.querySelector('.top');
    const slot = top?.querySelector('.top__title');
    const heading = document.querySelector('main h1:not(.hero__title)');
    if (!slot || !heading || !('IntersectionObserver' in window)) return;

    slot.textContent = heading.textContent.replace(/\s+/g, ' ').trim();
    new IntersectionObserver(([entry]) => {
        top.classList.toggle('is-titled', !entry.isIntersecting && entry.boundingClientRect.top < 0);
    }, { rootMargin: '-64px 0px 0px 0px' }).observe(heading);
})();
