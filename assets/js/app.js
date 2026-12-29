// Confirm prompts (used in admin & cart)
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
        if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
});

// Mobile navigation drawer
const menuBtn = document.querySelector('[data-menu-toggle]');
const primaryNav = document.getElementById('primaryNav');
if (menuBtn && primaryNav) {
    menuBtn.addEventListener('click', () => {
        const open = primaryNav.classList.toggle('open');
        menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
}

// Header dropdowns
const dropdowns = Array.from(document.querySelectorAll('[data-dropdown]'));
dropdowns.forEach(dd => {
    const btn = dd.querySelector('button');
    if (!btn) return;
    btn.addEventListener('click', e => {
        e.stopPropagation();
        const willOpen = !dd.classList.contains('is-open');
        dropdowns.forEach(other => {
            other.classList.remove('is-open');
            other.querySelector('button')?.setAttribute('aria-expanded', 'false');
        });
        if (willOpen) {
            dd.classList.add('is-open');
            btn.setAttribute('aria-expanded', 'true');
        }
    });
});
document.addEventListener('click', () => {
    dropdowns.forEach(dd => {
        dd.classList.remove('is-open');
        dd.querySelector('button')?.setAttribute('aria-expanded', 'false');
    });
});

// Search drawer toggle
const searchToggle = document.querySelector('[data-search-toggle]');
const searchClose = document.querySelector('[data-search-close]');
const searchDrawer = document.getElementById('searchDrawer');
if (searchToggle && searchDrawer) {
    searchToggle.addEventListener('click', () => {
        const hidden = searchDrawer.hasAttribute('hidden');
        if (hidden) {
            searchDrawer.removeAttribute('hidden');
            searchToggle.setAttribute('aria-expanded', 'true');
            searchDrawer.querySelector('input')?.focus();
        } else {
            searchDrawer.setAttribute('hidden', '');
            searchToggle.setAttribute('aria-expanded', 'false');
        }
    });
    searchClose?.addEventListener('click', () => {
        searchDrawer.setAttribute('hidden', '');
        searchToggle.setAttribute('aria-expanded', 'false');
    });
}

// Hero Slideshow
document.querySelectorAll('[data-slider]').forEach(slider => {
    const slides = Array.from(slider.querySelectorAll('.hero-slide'));
    const dots = Array.from(slider.querySelectorAll('[data-slide-to]'));
    const prevBtn = slider.querySelector('[data-prev]');
    const nextBtn = slider.querySelector('[data-next]');
    const pauseBtn = slider.querySelector('[data-pause]');
    if (!slides.length) return;

    let idx = 0;
    let paused = false;
    let timer = null;

    const show = (nextIdx) => {
        idx = (nextIdx + slides.length) % slides.length;
        slides.forEach((s, i) => s.classList.toggle('is-active', i === idx));
        dots.forEach((d, i) => d.classList.toggle('is-active', i === idx));
    };

    const startAuto = () => {
        clearInterval(timer);
        if (!paused) timer = setInterval(() => show(idx + 1), 5500);
    };

    prevBtn?.addEventListener('click', () => { show(idx - 1); startAuto(); });
    nextBtn?.addEventListener('click', () => { show(idx + 1); startAuto(); });
    dots.forEach(dot => dot.addEventListener('click', () => {
        show(Number(dot.dataset.slideTo || 0));
        startAuto();
    }));
    pauseBtn?.addEventListener('click', () => {
        paused = !paused;
        pauseBtn.textContent = paused ? '▶' : '||';
        pauseBtn.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
        startAuto();
    });

    startAuto();
});

// Collection category tabs
const tabWrap = document.querySelector('[data-collection-tabs]');
const collectionGrid = document.querySelector('[data-collection-grid]');
if (tabWrap && collectionGrid) {
    const cards = Array.from(collectionGrid.querySelectorAll('.product-card'));
    tabWrap.querySelectorAll('[data-filter]').forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter || 'all';
            tabWrap.querySelectorAll('[data-filter]').forEach(b => b.classList.toggle('is-active', b === btn));
            cards.forEach(card => {
                const match = filter === 'all' || card.dataset.category === filter;
                card.classList.toggle('is-hidden', !match);
            });
        });
    });
}

// FAQ accordion
document.querySelectorAll('[data-faq-list] .faq-trigger').forEach(trigger => {
    trigger.addEventListener('click', () => {
        const item = trigger.closest('.faq-item');
        const ans = item?.querySelector('.faq-answer');
        if (!item || !ans) return;
        const willOpen = !item.classList.contains('is-open');
        item.classList.toggle('is-open', willOpen);
        trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (willOpen) ans.removeAttribute('hidden');
        else ans.setAttribute('hidden', '');
    });
});

// Reviews carousel
document.querySelectorAll('[data-reviews-carousel]').forEach(carousel => {
    const track = carousel.querySelector('[data-rev-track]');
    const cards = track ? Array.from(track.children) : [];
    const prev = carousel.querySelector('[data-rev-prev]');
    const next = carousel.querySelector('[data-rev-next]');
    if (!track || !cards.length) return;
    let offset = 0;

    const visibleCount = () => window.innerWidth <= 860 ? 1 : (window.innerWidth <= 1024 ? 2 : 3);
    const update = () => {
        const maxOffset = Math.max(0, cards.length - visibleCount());
        offset = Math.min(Math.max(0, offset), maxOffset);
        const cardWidth = cards[0].getBoundingClientRect().width + 16;
        track.style.transform = `translateX(-${offset * cardWidth}px)`;
    };
    prev?.addEventListener('click', () => { offset--; update(); });
    next?.addEventListener('click', () => { offset++; update(); });
    window.addEventListener('resize', update);
});

// Product detail quantity stepper
document.querySelectorAll('[data-qty-stepper]').forEach(stepper => {
    const input = stepper.querySelector('input');
    const dec = stepper.querySelector('[data-qty-dec]');
    const inc = stepper.querySelector('[data-qty-inc]');
    if (!input) return;
    const min = Number(input.min || 1);
    const max = Number(input.max || 20);
    dec?.addEventListener('click', () => {
        input.value = String(Math.max(min, Number(input.value || 1) - 1));
    });
    inc?.addEventListener('click', () => {
        input.value = String(Math.min(max, Number(input.value || 1) + 1));
    });
});

// Footer newsletter form feedback
const nlForm = document.querySelector('[data-newsletter-form]');
const nlMsg = document.querySelector('[data-newsletter-msg]');
if (nlForm && nlMsg) {
    nlForm.addEventListener('submit', e => {
        e.preventDefault();
        const email = nlForm.querySelector('input[type="email"]')?.value.trim();
        if (email) {
            nlMsg.textContent = `Thanks! ${email} is subscribed for store updates & offers.`;
            nlForm.reset();
        }
    });
}

// Scroll to top button
const scrollBtn = document.getElementById('scrollTopBtn');
if (scrollBtn) {
    window.addEventListener('scroll', () => {
        if (window.scrollY > 360) scrollBtn.removeAttribute('hidden');
        else scrollBtn.setAttribute('hidden', '');
    }, { passive: true });
    scrollBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}
