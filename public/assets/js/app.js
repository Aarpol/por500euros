(() => {
    'use strict';

    const $ = (selector, scope = document) => scope.querySelector(selector);
    const $$ = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));
    const csrfToken = $('meta[name="csrf-token"]')?.content || '';
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const escapeHtml = (value) => String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');

    /* ---------------------------------------------------------------------
       Tema claro / oscuro
    --------------------------------------------------------------------- */
    const themeToggle = $('[data-theme-toggle]');
    if (themeToggle) {
        const syncLabel = () => {
            const dark = document.documentElement.dataset.theme === 'dark';
            themeToggle.setAttribute('aria-label', dark ? 'Cambiar a tema claro' : 'Cambiar a tema oscuro');
            themeToggle.setAttribute('aria-pressed', String(dark));
        };
        themeToggle.addEventListener('click', () => {
            const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = next;
            try { localStorage.setItem('por500-theme', next); } catch (e) {}
            syncLabel();
        });
        syncLabel();
    }

    /* ---------------------------------------------------------------------
       Toasts
    --------------------------------------------------------------------- */
    const toastRegion = $('#toast-region');
    const toast = (message, type = 'success') => {
        if (!toastRegion) return;
        const item = document.createElement('div');
        item.className = `toast toast--${type}`;
        item.setAttribute('role', 'status');
        item.innerHTML = `<span class="toast__dot"></span><p>${escapeHtml(message)}</p><button type="button" class="toast__close" aria-label="Cerrar">×</button>`;
        toastRegion.appendChild(item);
        const remove = () => {
            item.classList.add('is-leaving');
            setTimeout(() => item.remove(), 250);
        };
        item.querySelector('.toast__close').addEventListener('click', remove);
        setTimeout(remove, 4500);
    };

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

    /* ---------------------------------------------------------------------
       Carrito: drawer + AJAX progresivo
    --------------------------------------------------------------------- */
    const drawer = $('#cart-drawer');
    const overlay = $('.drawer-overlay');
    const cartBody = $('[data-cart-body]');
    const cartFoot = $('[data-cart-foot]');
    const drawerLoading = $('[data-cart-loading]');
    let lastCartTrigger = null;
    let cartLoaded = false;

    const renderCart = (cart) => {
        $$('[data-cart-count]').forEach((el) => { el.textContent = String(cart.count); });
        if (!cartBody || !cartFoot) return;

        if (!cart.items.length) {
            cartBody.innerHTML = `
                <div class="drawer-empty">
                    <p class="eyebrow">Sin piezas</p>
                    <h3>Tu carrito está<br><em>vacío.</em></h3>
                    <p>Todavía no has elegido nada. Solo hay seis opciones, así que no será difícil.</p>
                    <a class="btn btn--ink" href="/tienda">Ver la colección</a>
                </div>`;
            cartFoot.hidden = true;
            return;
        }

        cartBody.innerHTML = `
            <ul class="drawer-items">
                ${cart.items.map((item) => `
                    <li class="drawer-item" data-drawer-item="${item.product_id}">
                        <a href="${escapeHtml(item.url)}" class="drawer-item__media">
                            <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}" width="90" height="112">
                        </a>
                        <div class="drawer-item__info">
                            <p class="drawer-item__cat">${escapeHtml(item.category_name || 'Selección')}</p>
                            <a class="drawer-item__name" href="${escapeHtml(item.url)}">${escapeHtml(item.name)}</a>
                            <p class="drawer-item__price">${escapeHtml(item.price)}</p>
                            <div class="drawer-qty">
                                <button type="button" data-drawer-qty data-id="${item.product_id}" data-delta="-1" aria-label="Quitar una unidad de ${escapeHtml(item.name)}">−</button>
                                <span>${item.quantity}</span>
                                <button type="button" data-drawer-qty data-id="${item.product_id}" data-delta="1" aria-label="Añadir una unidad de ${escapeHtml(item.name)}" ${item.quantity >= item.stock ? 'disabled' : ''}>+</button>
                            </div>
                        </div>
                        <div class="drawer-item__right">
                            <strong>${escapeHtml(item.line_total)}</strong>
                            <button type="button" class="drawer-item__remove" data-drawer-remove data-id="${item.product_id}">Eliminar</button>
                        </div>
                    </li>`).join('')}
            </ul>
            <p class="drawer-shipping">Envío gratuito · IVA incluido</p>`;
        cartFoot.hidden = false;
        const subtotal = $('[data-cart-subtotal]');
        if (subtotal) subtotal.textContent = cart.subtotal;
    };

    const fetchCart = async () => {
        try {
            const response = await fetch('/api/carrito', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            const data = await response.json();
            renderCart(data.cart);
            cartLoaded = true;
            return data.cart;
        } catch (error) {
            if (cartBody) {
                cartBody.innerHTML = '<div class="drawer-empty"><p>No hemos podido cargar el carrito. <a href="/carrito">Abre la página del carrito</a>.</p></div>';
            }
            return null;
        }
    };

    const openCart = (refresh = true, trigger = null) => {
        if (!drawer) return;
        lastCartTrigger = trigger || document.activeElement;
        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        if (overlay) overlay.hidden = false;
        document.body.classList.add('is-locked');
        $('[data-cart-close]', drawer)?.focus();
        if (refresh || !cartLoaded) {
            if (cartBody) {
                cartBody.innerHTML = '<div class="cart-drawer__loading"><span class="spinner"></span><p>Cargando tu selección…</p></div>';
            }
            fetchCart();
        }
    };

    const closeCart = () => {
        if (!drawer) return;
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        if (overlay) overlay.hidden = true;
        document.body.classList.remove('is-locked');
        lastCartTrigger?.focus?.();
    };

    $$('[data-cart-open]').forEach((btn) => btn.addEventListener('click', (event) => {
        event.preventDefault();
        openCart(true, btn);
    }));
    $$('[data-cart-close]').forEach((el) => el.addEventListener('click', closeCart));

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        if (drawer?.classList.contains('is-open')) closeCart();
        if (mobileMenu?.classList.contains('is-open')) closeMenu();
    });

    const postCart = async (url, body) => {
        const form = new URLSearchParams(body);
        form.set('_token', csrfToken);
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-Token': csrfToken,
                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
            },
            credentials: 'same-origin',
            body: form.toString(),
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(data.message || 'No se pudo actualizar el carrito.');
        renderCart(data.cart);
        if (data.message) toast(data.message);
        return data.cart;
    };

    cartBody?.addEventListener('click', async (event) => {
        const qtyButton = event.target.closest('[data-drawer-qty]');
        const removeButton = event.target.closest('[data-drawer-remove]');

        try {
            if (qtyButton) {
                const id = qtyButton.dataset.id;
                const item = qtyButton.closest('[data-drawer-item]');
                const current = Number(item?.querySelector('.drawer-qty span')?.textContent || 1);
                const next = current + Number(qtyButton.dataset.delta);
                if (next < 1) {
                    await postCart('/carrito/eliminar', { product_id: id });
                } else {
                    await postCart('/carrito/actualizar', { ['quantity[' + id + ']']: String(next) });
                }
            }
            if (removeButton) {
                await postCart('/carrito/eliminar', { product_id: removeButton.dataset.id });
            }
        } catch (error) {
            toast(error.message, 'error');
        }
    });

    $$('.js-add-to-cart').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const button = form.querySelector('button[type="submit"]');
            button?.classList.add('is-loading');
            button?.setAttribute('disabled', 'disabled');
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    body: new FormData(form),
                });
                const data = await response.json().catch(() => ({}));
                if (!response.ok || data.ok === false) {
                    throw new Error(data.message || 'No se pudo añadir al carrito.');
                }
                renderCart(data.cart);
                cartLoaded = true;
                toast(data.message || 'Añadido al carrito.');
                openCart(false);
            } catch (error) {
                toast(error.message, 'error');
            } finally {
                button?.classList.remove('is-loading');
                button?.removeAttribute('disabled');
            }
        });
    });

    // Cantidades en la página del carrito: actualización automática.
    $$('[data-cart-qty]').forEach((input) => {
        input.addEventListener('change', () => {
            $('#cart-update')?.requestSubmit();
        });
    });

    /* ---------------------------------------------------------------------
       Selectores de cantidad en la ficha de producto
    --------------------------------------------------------------------- */
    $$('[data-qty]').forEach((stepper) => {
        const input = stepper.querySelector('input');
        if (!input) return;
        const min = Number(input.min || 1);
        const max = Number(input.max || 99);
        stepper.querySelector('[data-qty-minus]')?.addEventListener('click', () => {
            input.value = String(Math.max(min, Number(input.value) - 1));
        });
        stepper.querySelector('[data-qty-plus]')?.addEventListener('click', () => {
            input.value = String(Math.min(max, Number(input.value) + 1));
        });
    });

    /* ---------------------------------------------------------------------
       Avisos, acordeones, formularios y detalles
    --------------------------------------------------------------------- */
    $$('[data-dismiss-flash]').forEach((button) => {
        button.addEventListener('click', () => {
            const flash = button.closest('.flash');
            flash?.classList.add('is-leaving');
            setTimeout(() => flash?.remove(), 250);
        });
    });
    setTimeout(() => {
        $$('.flash-stack .flash').forEach((flash) => {
            flash.classList.add('is-leaving');
            setTimeout(() => flash.remove(), 300);
        });
    }, 7000);

    $$('[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm || '¿Seguro?')) event.preventDefault();
        });
    });

    $$('[data-auto-submit]').forEach((select) => {
        select.addEventListener('change', () => select.form?.requestSubmit());
    });

    $('[data-print]')?.addEventListener('click', () => window.print());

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
       Cookies técnicas
    --------------------------------------------------------------------- */
    const cookieBanner = $('#cookie-banner');
    if (cookieBanner) {
        let accepted = false;
        try { accepted = localStorage.getItem('por500-cookies') === '1'; } catch (e) {}
        if (!accepted) {
            setTimeout(() => { cookieBanner.hidden = false; }, 900);
            $('[data-cookie-accept]', cookieBanner)?.addEventListener('click', () => {
                cookieBanner.hidden = true;
                try { localStorage.setItem('por500-cookies', '1'); } catch (e) {}
            });
        }
    }

    // Al llegar desde la lupa de la cabecera, enfoca el buscador.
    if (location.hash === '#buscador') {
        setTimeout(() => $('#search')?.focus({ preventScroll: true }), 200);
    }
})();
