import './bootstrap';

const prefersReducedMotion = () =>
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function initNav() {
    const header = document.querySelector('[data-site-header]');
    const toggle = document.querySelector('[data-mobile-toggle]');
    const panel = document.querySelector('[data-mobile-panel]');

    if (!header) return;

    const onScroll = () => {
        if (window.scrollY > 24) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    if (toggle && panel) {
        toggle.addEventListener('click', () => {
            const open = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!open));
            panel.classList.toggle('hidden', open);
            document.body.classList.toggle('overflow-hidden', !open);
        });

        panel.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                toggle.setAttribute('aria-expanded', 'false');
                panel.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            });
        });
    }
}

function initReveal() {
    if (prefersReducedMotion()) {
        document.querySelectorAll('.reveal').forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const els = document.querySelectorAll('.reveal');
    if (!els.length) return;

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
    );

    els.forEach((el) => io.observe(el));
}

function animateCount(el, target, duration = 1600) {
    const start = performance.now();
    const from = 0;

    const step = (now) => {
        const t = Math.min(1, (now - start) / duration);
        const eased = 1 - (1 - t) ** 3;
        const value = Math.floor(from + (target - from) * eased);
        el.textContent = value.toLocaleString();
        if (t < 1) requestAnimationFrame(step);
        else el.textContent = target.toLocaleString();
    };

    requestAnimationFrame(step);
}

function initCounters() {
    if (prefersReducedMotion()) {
        document.querySelectorAll('[data-counter]').forEach((el) => {
            const target = Number(el.getAttribute('data-counter'));
            if (!Number.isNaN(target)) el.textContent = target.toLocaleString();
        });
        return;
    }

    const nodes = document.querySelectorAll('[data-counter]');
    if (!nodes.length) return;

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = Number(el.getAttribute('data-counter'));
                if (!Number.isNaN(target)) animateCount(el, target);
                io.unobserve(el);
            });
        },
        { threshold: 0.35 }
    );

    nodes.forEach((n) => io.observe(n));
}

function initLangToggle() {
    const btn = document.querySelector('[data-lang-toggle]');
    const menu = document.querySelector('[data-lang-menu]');
    if (!btn || !menu) return;

    btn.addEventListener('click', () => {
        const open = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', String(!open));
        menu.classList.toggle('hidden', open);
    });

    document.addEventListener('click', (e) => {
        if (!menu.contains(e.target) && !btn.contains(e.target)) {
            btn.setAttribute('aria-expanded', 'false');
            menu.classList.add('hidden');
        }
    });
}

function initSearchToggle() {
    const btn = document.querySelector('[data-search-toggle]');
    const panel = document.querySelector('[data-search-panel]');
    const input = document.querySelector('[data-search-input]');
    if (!btn || !panel) return;

    btn.addEventListener('click', () => {
        const open = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', String(!open));
        panel.classList.toggle('hidden', open);
        if (!open && input) setTimeout(() => input.focus(), 50);
    });
}

function initBarCharts() {
    if (prefersReducedMotion()) {
        document.querySelectorAll('[data-bar]').forEach((bar) => {
            const w = bar.getAttribute('data-bar');
            if (w) bar.style.width = `${w}%`;
        });
        return;
    }

    const bars = document.querySelectorAll('[data-bar]');
    if (!bars.length) return;

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const bar = entry.target;
                const w = bar.getAttribute('data-bar');
                if (w) bar.style.width = `${w}%`;
                io.unobserve(bar);
            });
        },
        { threshold: 0.2 }
    );

    bars.forEach((b) => io.observe(b));
}

function initProductFilters() {
    const root = document.querySelector('[data-product-grid]');
    if (!root) return;

    const buttons = root.querySelectorAll('[data-filter]');
    const cards = root.querySelectorAll('[data-product-card]');

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-filter') || 'all';
            buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
            cards.forEach((card) => {
                const cat = card.getAttribute('data-category') || '';
                const show = filter === 'all' || cat === filter;
                card.classList.toggle('hidden', !show);
            });
        });
    });
}

const DEFAULT_QV_DESC =
    'PRF Fashion provides quality garment manufacturing and wholesale supply services tailored to fashion brands, retailers, and bulk apparel buyers. Contact us for production details, custom manufacturing support, and wholesale inquiries.';

function initQuickView() {
    const dialog = document.querySelector('[data-quick-dialog]');
    if (!dialog || !(dialog instanceof HTMLDialogElement)) return;

    const title = dialog.querySelector('[data-qv-title]');
    const cat   = dialog.querySelector('[data-qv-cat]');
    const desc  = dialog.querySelector('[data-qv-desc]');

    document.querySelectorAll('[data-quick-view]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const raw = btn.getAttribute('data-quick-view') || '';
            const [name, category, description] = raw.split('|');
            if (title) title.textContent = name || 'Program';
            if (cat)   cat.textContent   = category || 'Category';
            if (desc)  desc.textContent  = description?.trim() || DEFAULT_QV_DESC;
            dialog.showModal();
        });
    });

    dialog.querySelector('[data-close-qv]')?.addEventListener('click', () => dialog.close());

dialog.addEventListener('click', (e) => {
        if (e.target === dialog) dialog.close();
    });
}

function initAutoplayVideos() {
    const videos = document.querySelectorAll('[data-autoplay-video]');
    if (!videos.length) return;

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                const video = entry.target;
                if (entry.isIntersecting) {
                    video.play().catch(() => {});
                } else {
                    video.pause();
                }
            });
        },
        { threshold: 0.25 }
    );

    videos.forEach((v) => io.observe(v));
}

document.addEventListener('DOMContentLoaded', () => {
    initNav();
    initReveal();
    initCounters();
    initLangToggle();
    initSearchToggle();
    initBarCharts();
    initProductFilters();
    initQuickView();
    initAutoplayVideos();
});
