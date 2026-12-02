/* alcéntimo — comportamiento común de todas las páginas */
(() => {
    'use strict';

    const $ = (selector, scope = document) => scope.querySelector(selector);
    const $$ = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------------------------------------------------------------------
       Iconos SVG (trazo, 24×24). Uso: <span data-icon="arrow-right" data-size="18"></span>
    --------------------------------------------------------------------- */
    const ICONS = {
        'arrow-right': '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-up-right': '<path d="M7 17 17 7M8 7h9v9"/>',
        'arrow-left': '<path d="M19 12H5m6 6-6-6 6-6"/>',
        close: '<path d="m6 6 12 12M18 6 6 18"/>',
        menu: '<path d="M3 7h18M3 12h18M3 17h18"/>',
        sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        moon: '<path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5a8.5 8.5 0 1 0 11 11Z"/>',
        plus: '<path d="M12 5v14M5 12h14"/>',
        trash: '<path d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/>',
        check: '<path d="m4 12 5 5L20 6"/>',
        shield: '<path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>',
        search: '<circle cx="11" cy="11" r="7"/><path d="m16 16 5 5"/>',
        lock: '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        external: '<path d="M14 4h6v6M20 4 10 14"/><path d="M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>',
        clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        wallet: '<path d="M4 7a2 2 0 0 1 2-2h12v4"/><path d="M4 7v11a2 2 0 0 0 2 2h14V9H6a2 2 0 0 1-2-2Z"/><path d="M16 14.5h.01"/>',
        list: '<path d="M9 6h11M9 12h11M9 18h11"/><path d="M4.5 6h.01M4.5 12h.01M4.5 18h.01"/>',
        tag: '<path d="M3 12V4h8l10 10-8 8L3 12Z"/><circle cx="7.5" cy="8.5" r="1.5"/>',
        chart: '<path d="M4 20V10m6 10V4m6 16v-7m4 7H3"/>',
        download: '<path d="M12 4v11m-5-5 5 5 5-5"/><path d="M5 20h14"/>',
        upload: '<path d="M12 20V9m-5 5 5-5 5 5"/><path d="M5 4h14"/>',
        repeat: '<path d="M4 11V9a3 3 0 0 1 3-3h12l-3-3m3 3-3 3"/><path d="M20 13v2a3 3 0 0 1-3 3H5l3 3m-3-3 3-3"/>',
        user: '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        settings: '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"/>',
        'trend-up': '<path d="m3 17 6-6 4 4 8-8"/><path d="M15 7h6v6"/>',
        'trend-down': '<path d="m3 7 6 6 4-4 8 8"/><path d="M15 17h6v-6"/>',
        spark: '<path d="M12 2v20M2 12h20M5 5l14 14M19 5 5 19"/>',
    };

    const icon = (name, size = 20) => `<svg class="icon" width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">${ICONS[name] || ICONS.spark}</svg>`;

    const renderIcons = (scope = document) => {
        $$('[data-icon]', scope).forEach((el) => {
            el.outerHTML = icon(el.dataset.icon, Number(el.dataset.size || 20));
        });
    };

    window.alcentimo = { icon, renderIcons };
    renderIcons();

    /* ---------------------------------------------------------------------
       Tema claro / oscuro
    --------------------------------------------------------------------- */
    $$('[data-theme-toggle]').forEach((toggle) => {
        const syncLabel = () => {
            const dark = document.documentElement.dataset.theme === 'dark';
            toggle.setAttribute('aria-label', dark ? 'Cambiar a tema claro' : 'Cambiar a tema oscuro');
            toggle.setAttribute('aria-pressed', String(dark));
        };
        toggle.addEventListener('click', () => {
            const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = next;
            try { localStorage.setItem('alcentimo-theme', next); } catch (e) {}
            syncLabel();
        });
        syncLabel();
    });

    /* ---------------------------------------------------------------------
       Cabecera y menú móvil
    --------------------------------------------------------------------- */
    const header = $('#site-header');
    if (header) {
        const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 12);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    const mobileMenu = $('#mobile-menu');
    const menuOpen = $('[data-menu-open]');
    const closeMenu = () => {
        if (!mobileMenu) return;
        mobileMenu.classList.remove('is-open');
        menuOpen?.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('is-locked');
        setTimeout(() => { mobileMenu.hidden = true; }, 220);
    };
    menuOpen?.addEventListener('click', () => {
        if (!mobileMenu) return;
        mobileMenu.hidden = false;
        requestAnimationFrame(() => mobileMenu.classList.add('is-open'));
        menuOpen.setAttribute('aria-expanded', 'true');
        document.body.classList.add('is-locked');
        $('[data-menu-close]', mobileMenu)?.focus();
    });
    $$('[data-menu-close]').forEach((el) => el.addEventListener('click', closeMenu));
    $$('#mobile-menu a').forEach((el) => el.addEventListener('click', closeMenu));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobileMenu?.classList.contains('is-open')) closeMenu();
    });

    /* ---------------------------------------------------------------------
       Animaciones de entrada
    --------------------------------------------------------------------- */
    const revealItems = $$('[data-reveal]');
    if (revealItems.length) {
        if (reduceMotion || !('IntersectionObserver' in window)) {
            revealItems.forEach((item) => item.classList.add('is-visible'));
        } else {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
            revealItems.forEach((item) => observer.observe(item));
        }
    }

    /* ---------------------------------------------------------------------
       Aviso de almacenamiento local
    --------------------------------------------------------------------- */
    const cookieBanner = $('#cookie-banner');
    if (cookieBanner) {
        let accepted = false;
        try { accepted = localStorage.getItem('alcentimo-cookies') === '1'; } catch (e) {}
        if (!accepted) {
            setTimeout(() => { cookieBanner.hidden = false; }, 900);
            $('[data-cookie-accept]', cookieBanner)?.addEventListener('click', () => {
                cookieBanner.hidden = true;
                try { localStorage.setItem('alcentimo-cookies', '1'); } catch (e) {}
            });
        }
    }

    // Año actual en el pie.
    $$('[data-year]').forEach((el) => { el.textContent = String(new Date().getFullYear()); });
})();
