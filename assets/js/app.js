/* ==========================================================================
   alcéntimo — gestor de finanzas
   App estática: todos los datos viven en localStorage. Importes en céntimos.
   ========================================================================== */
(function () {
    'use strict';

    const STORE_KEY = 'alcentimo:v1';
    const THEME_KEY = 'alcentimo:theme';
    const PAGE_SIZE = 50;

    // Paleta categórica validada (orden fijo). Se guarda el índice, no el color.
    const PALETTE = {
        light: ['#257de0', '#f47230', '#00b894', '#f2a600', '#ee7fac', '#008a17', '#6a4ce2', '#ec4647'],
        dark: ['#338ced', '#e76624', '#00a888', '#d28e05', '#e24d8b', '#0aac23', '#9887ef', '#eb6263'],
    };
    const METHODS = { card: 'Tarjeta', transfer: 'Transferencia', cash: 'Efectivo', direct: 'Domiciliación', other: 'Otro' };

    const DEFAULT_CATEGORIES = [
        ['Vivienda', 'expense', 0, 80000],
        ['Supermercado', 'expense', 1, 35000],
        ['Transporte', 'expense', 2, 12000],
        ['Suministros', 'expense', 3, 15000],
        ['Ocio', 'expense', 4, 15000],
        ['Salud', 'expense', 5, null],
        ['Suscripciones', 'expense', 6, 4000],
        ['Otros gastos', 'expense', 7, null],
        ['Nómina', 'income', 0, null],
        ['Trabajos extra', 'income', 2, null],
        ['Otros ingresos', 'income', 6, null],
    ];

    // ------------------------------------------------------------------ util
    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
    const bind = (name) => $(`[data-bind="${name}"]`);
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const uid = () => (crypto.randomUUID ? crypto.randomUUID() : Date.now().toString(36) + Math.random().toString(36).slice(2));
    const pad = (n) => String(n).padStart(2, '0');
    const toISO = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    const today = () => toISO(new Date());
    const monthOf = (iso) => iso.slice(0, 7);
    const addMonths = (ym, n) => {
        const [y, m] = ym.split('-').map(Number);
        const d = new Date(y, m - 1 + n, 1);
        return `${d.getFullYear()}-${pad(d.getMonth() + 1)}`;
    };
    const shiftDate = (iso, months) => {
        const [y, m, d] = iso.split('-').map(Number);
        const last = new Date(y, m - 1 + months + 1, 0).getDate();
        return toISO(new Date(y, m - 1 + months, Math.min(d, last)));
    };
    const parseYM = (ym) => { const [y, m] = ym.split('-').map(Number); return new Date(y, m - 1, 1); };
    const monthLabel = (ym) => parseYM(ym).toLocaleDateString('es-ES', { month: 'long', year: 'numeric' });
    const monthShort = (ym) => parseYM(ym).toLocaleDateString('es-ES', { month: 'short' }).replace('.', '');
    const dateShort = (iso) => new Date(iso + 'T00:00').toLocaleDateString('es-ES', { day: 'numeric', month: 'short' }).replace('.', '');
    const dateLong = (iso) => new Date(iso + 'T00:00').toLocaleDateString('es-ES', { day: 'numeric', month: 'long', year: 'numeric' });

    /** "49,90" · "1.234,56" · "49.90" · "1,234.56" · "12 €" → céntimos (entero) o NaN */
    function parseAmount(input) {
        let s = String(input ?? '').trim().replace(/[\s€$£]/g, '');
        if (!s) return NaN;
        const lastComma = s.lastIndexOf(',');
        const lastDot = s.lastIndexOf('.');
        if (lastComma > -1 && lastDot > -1) {
            const dec = lastComma > lastDot ? ',' : '.';
            const thou = dec === ',' ? '.' : ',';
            s = s.split(thou).join('').replace(dec, '.');
        } else if (lastComma > -1) {
            s = s.replace(',', '.');
        } else if (lastDot > -1 && /^\d{1,3}(\.\d{3})+$/.test(s)) {
            s = s.split('.').join('');
        }
        if (!/^\d+(\.\d{1,2})?$/.test(s)) return NaN;
        return Math.round(parseFloat(s) * 100);
    }
    const centsToInput = (c) => (c / 100).toFixed(2).replace('.', ',');

    let fmtCache = {};
    function money(cents, opts = {}) {
        const key = state.currency + (opts.sign ? 's' : '') + (opts.compact ? 'c' : '');
        if (!fmtCache[key]) {
            fmtCache[key] = new Intl.NumberFormat('es-ES', {
                style: 'currency',
                currency: state.currency,
                signDisplay: opts.sign ? 'exceptZero' : 'auto',
                notation: opts.compact ? 'compact' : 'standard',
                useGrouping: 'always', // es-ES no agrupa 4 cifras por defecto (1713 → 1.713)
                maximumFractionDigits: opts.compact ? 1 : 2,
                minimumFractionDigits: opts.compact ? 0 : 2,
            });
        }
        return fmtCache[key].format(cents / 100);
    }
    const theme = () => (document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light');
    const colorOf = (idx) => PALETTE[theme()][((idx % 8) + 8) % 8];

    // ----------------------------------------------------------------- state
    // Si la última vez había sesión iniciada, no se pintan los datos locales:
    // se espera a que cloud.js cargue los de la cuenta (evita ver datos ajenos un instante).
    const SESSION_KEY = 'alcentimo:cloud';
    const startsInCloud = (() => { try { return localStorage.getItem(SESSION_KEY) === '1'; } catch (e) { return false; } })();
    let cloud = null; // adaptador de sincronización (cloud.js) cuando hay sesión
    let state = startsInCloud ? freshState() : load();
    if (startsInCloud) document.documentElement.classList.add('is-loading');
    const ui = {
        month: monthOf(today()),
        filters: { q: '', month: '', type: '', status: '', category: '' },
        page: 1,
        editingTx: null,
        editingCat: null,
    };

    function freshState() {
        return {
            version: 1,
            currency: 'EUR',
            categories: DEFAULT_CATEGORIES.map(([name, type, color, budget]) => ({ id: uid(), name, type, color, budget })),
            txs: [],
        };
    }

    function load() {
        try {
            const raw = localStorage.getItem(STORE_KEY);
            if (raw) {
                const data = validate(JSON.parse(raw));
                if (data) return data;
            }
        } catch (e) { console.warn('No se pudieron leer los datos guardados', e); }
        return freshState();
    }

    function save() {
        if (cloud) { cloud.push(state); return; }
        try {
            localStorage.setItem(STORE_KEY, JSON.stringify(state));
        } catch (e) {
            toast('No se ha podido guardar: el almacenamiento del navegador está lleno o bloqueado.');
        }
    }

    /** Valida y normaliza datos importados. Devuelve null si no sirven. */
    function validate(d) {
        if (!d || typeof d !== 'object' || !Array.isArray(d.categories) || !Array.isArray(d.txs)) return null;
        const str = (v, max) => String(v ?? '').slice(0, max);
        const isDate = (v) => typeof v === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(v);
        const categories = d.categories
            .filter((c) => c && c.id && c.name && (c.type === 'income' || c.type === 'expense'))
            .map((c) => ({
                id: str(c.id, 64),
                name: str(c.name, 40),
                type: c.type,
                color: Number.isInteger(c.color) ? c.color % 8 : 0,
                budget: Number.isInteger(c.budget) && c.budget > 0 ? c.budget : null,
            }));
        const catIds = new Set(categories.map((c) => c.id));
        const txs = d.txs
            .filter((t) => t && t.id && (t.type === 'income' || t.type === 'expense') && Number.isInteger(t.amount) && t.amount > 0 && isDate(t.date))
            .map((t) => ({
                id: str(t.id, 64),
                type: t.type,
                amount: t.amount,
                date: t.date,
                concept: str(t.concept, 120) || '(sin concepto)',
                categoryId: catIds.has(t.categoryId) ? t.categoryId : null,
                party: str(t.party, 80),
                method: METHODS[t.method] ? t.method : 'other',
                status: t.status === 'pending' ? 'pending' : 'paid',
                due: isDate(t.due) ? t.due : '',
                notes: str(t.notes, 500),
                createdAt: Number(t.createdAt) || Date.now(),
            }));
        const currency = ['EUR', 'USD', 'GBP', 'MXN'].includes(d.currency) ? d.currency : 'EUR';
        return { version: 1, currency, categories, txs };
    }

    const catById = (id) => state.categories.find((c) => c.id === id) || null;
    const isOverdue = (t) => t.status === 'pending' && (t.due || t.date) < today();
    const statusOf = (t) => (t.status === 'paid' ? 'paid' : isOverdue(t) ? 'overdue' : 'pending');
    const STATUS_LABEL = {
        paid: { income: 'Cobrado', expense: 'Pagado' },
        pending: { income: 'Por cobrar', expense: 'Por pagar' },
        overdue: { income: 'Vencido', expense: 'Vencido' },
    };
    const sortTx = (a, b) => (b.date === a.date ? b.createdAt - a.createdAt : b.date < a.date ? -1 : 1);

    // ------------------------------------------------------------ cálculos
    function monthTotals(ym) {
        const r = { inPaid: 0, outPaid: 0, inPending: 0, outPending: 0 };
        for (const t of state.txs) {
            if (monthOf(t.date) !== ym) continue;
            const k = (t.type === 'income' ? 'in' : 'out') + (t.status === 'paid' ? 'Paid' : 'Pending');
            r[k] += t.amount;
        }
        return r;
    }

    function balanceUntil(ym) {
        let b = 0;
        for (const t of state.txs) {
            if (t.status !== 'paid' || monthOf(t.date) > ym) continue;
            b += t.type === 'income' ? t.amount : -t.amount;
        }
        return b;
    }

    function pendingTotals() {
        const r = { owedToMe: 0, iOwe: 0, overdue: 0 };
        for (const t of state.txs) {
            if (t.status !== 'pending') continue;
            if (t.type === 'income') r.owedToMe += t.amount; else r.iOwe += t.amount;
            if (isOverdue(t)) r.overdue++;
        }
        return r;
    }

    // ---------------------------------------------------------------- vistas
    function render() {
        const route = currentRoute();
        $$('.view').forEach((v) => { v.hidden = v.dataset.view !== route; });
        $$('.tabs a').forEach((a) => { if (a.dataset.route === route) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current'); });
        if (route === 'resumen') renderSummary();
        if (route === 'movimientos') renderMovements();
        if (route === 'categorias') renderCategories();
        if (route === 'ajustes') renderSettings();
    }

    function currentRoute() {
        const r = location.hash.replace(/^#\/?/, '');
        return ['resumen', 'movimientos', 'categorias', 'ajustes'].includes(r) ? r : 'resumen';
    }

    // ---- Resumen
    function renderSummary() {
        const ym = ui.month;
        bind('monthLabel').textContent = monthLabel(ym);
        bind('emptyHero').hidden = state.txs.length > 0;

        const cur = monthTotals(ym);
        const prev = monthTotals(addMonths(ym, -1));
        const net = cur.inPaid - cur.outPaid;
        const prevNet = prev.inPaid - prev.outPaid;
        const diff = net - prevNet;
        const rate = cur.inPaid > 0 ? Math.round((net / cur.inPaid) * 100) : null;
        const pend = pendingTotals();
        const balance = balanceUntil(ym);

        bind('kpis').innerHTML = `
            <div class="kpi kpi-hero">
                <span class="kpi-label">Saldo acumulado</span>
                <span class="kpi-value">${money(balance)}</span>
                <span class="kpi-sub">Si se liquida todo: ${money(balance + pend.owedToMe - pend.iOwe)}</span>
            </div>
            <div class="kpi">
                <span class="kpi-label">Ingresos del mes</span>
                <span class="kpi-value">${money(cur.inPaid)}</span>
                <span class="kpi-sub">${cur.inPending ? `${money(cur.inPending)} por cobrar` : 'Nada pendiente'}</span>
            </div>
            <div class="kpi">
                <span class="kpi-label">Gastos del mes</span>
                <span class="kpi-value">${money(cur.outPaid)}</span>
                <span class="kpi-sub">${cur.outPending ? `${money(cur.outPending)} por pagar` : 'Nada pendiente'}</span>
            </div>
            <div class="kpi">
                <span class="kpi-label">Ahorro del mes${rate !== null ? ` · ${rate} %` : ''}</span>
                <span class="kpi-value ${net < 0 ? 'neg' : ''}">${money(net)}</span>
                <span class="kpi-sub"><span class="${diff >= 0 ? 'pos' : 'neg'}">${diff >= 0 ? '▲' : '▼'} ${money(Math.abs(diff))}</span> frente a ${esc(monthShort(addMonths(ym, -1)))}</span>
            </div>`;

        renderChart(ym);
        renderByCategory(ym);

        const list = state.txs.filter((t) => monthOf(t.date) === ym).sort(sortTx).slice(0, 8);
        bind('recent').innerHTML = list.length
            ? `<ul class="mini-list">${list.map(miniRow).join('')}</ul>`
            : `<p class="empty">No hay movimientos en ${esc(monthLabel(ym))}.</p>`;

        if (pend.overdue && !ui.warnedOverdue) {
            ui.warnedOverdue = true;
            toast(`Tienes ${pend.overdue} ${pend.overdue === 1 ? 'movimiento vencido' : 'movimientos vencidos'}.`, {
                label: 'Ver', fn: () => { ui.filters = { ...ui.filters, status: 'overdue', month: '' }; location.hash = '#/movimientos'; },
            });
        }
    }

    function miniRow(t) {
        const c = catById(t.categoryId);
        const st = statusOf(t);
        return `<li data-tx="${esc(t.id)}" tabindex="0">
            <span class="mini-date">${esc(dateShort(t.date))}</span>
            <span>
                <span class="tx-concept">${esc(t.concept)}</span>
                <span class="tx-meta"> · ${c ? esc(c.name) : 'Sin categoría'}${st !== 'paid' ? ` · <span class="${st === 'overdue' ? 'neg' : ''}">${STATUS_LABEL[st][t.type]}</span>` : ''}</span>
            </span>
            <span class="tx-amount ${t.type === 'income' ? 'pos' : ''}">${t.type === 'income' ? '+' : '−'}${money(t.amount)}</span>
        </li>`;
    }

    function niceCeil(v) {
        if (v <= 0) return 10000;
        const raw = v / 4;
        const p = Math.pow(10, Math.floor(Math.log10(raw)));
        const step = [1, 2, 2.5, 5, 10].map((m) => m * p).find((s) => s >= raw);
        return step * 4;
    }

    function barPath(x, y, w, h, r = 4) {
        if (h <= 0) return '';
        r = Math.min(r, h, w / 2);
        return `M${x},${y + h}V${y + r}Q${x},${y} ${x + r},${y}H${x + w - r}Q${x + w},${y} ${x + w},${y + r}V${y + h}Z`;
    }

    function renderChart(ym) {
        const months = Array.from({ length: 6 }, (_, i) => addMonths(ym, i - 5));
        const data = months.map((m) => { const t = monthTotals(m); return { m, inc: t.inPaid, out: t.outPaid }; });
        const max = niceCeil(Math.max(...data.map((d) => Math.max(d.inc, d.out))));
        const W = 560, H = 230, L = 58, R = 6, T = 10, B = 28;
        const pw = W - L - R, ph = H - T - B;
        const gw = pw / data.length;
        const bw = Math.min(24, gw * 0.3);
        const y = (v) => T + ph - (v / max) * ph;

        let grid = '', axis = '', bars = '', hits = '';
        for (let i = 0; i <= 4; i++) {
            const v = (max / 4) * i;
            const yy = y(v);
            grid += `<line x1="${L}" x2="${W - R}" y1="${yy}" y2="${yy}" />`;
            axis += `<text x="${L - 8}" y="${yy + 4}" text-anchor="end">${esc(money(v, { compact: true }))}</text>`;
        }
        data.forEach((d, i) => {
            const cx = L + gw * i + gw / 2;
            const hIn = ph - (y(d.inc) - T), hOut = ph - (y(d.out) - T);
            bars += `<path class="bar-in" d="${barPath(cx - bw - 1, y(d.inc), bw, hIn)}" />`;
            bars += `<path class="bar-out" d="${barPath(cx + 1, y(d.out), bw, hOut)}" />`;
            axis += `<text x="${cx}" y="${H - 8}" text-anchor="middle" class="${d.m === ym ? 'cur' : ''}">${esc(monthShort(d.m))}</text>`;
            hits += `<rect class="hit" data-i="${i}" x="${L + gw * i}" y="${T}" width="${gw}" height="${ph}" rx="6" />`;
        });

        const el = bind('chart');
        el.innerHTML = `<svg viewBox="0 0 ${W} ${H}" role="img" aria-label="Ingresos y gastos liquidados de los últimos seis meses">
            <g class="grid">${grid}</g>
            <g class="hits">${hits}</g>
            <g class="bars" pointer-events="none">${bars}</g>
            <line class="zero" x1="${L}" x2="${W - R}" y1="${T + ph}" y2="${T + ph}" />
            <g class="axis">${axis}</g>
        </svg>`;

        $$('.hit', el).forEach((r) => {
            const d = data[Number(r.dataset.i)];
            const html = `<b>${esc(monthLabel(d.m))}</b>
                <div class="tt-row"><span><i style="background:var(--series-in)"></i>Ingresos</span><span>${money(d.inc)}</span></div>
                <div class="tt-row"><span><i style="background:var(--series-out)"></i>Gastos</span><span>${money(d.out)}</span></div>
                <div class="tt-row"><span>Ahorro</span><span>${money(d.inc - d.out, { sign: true })}</span></div>`;
            r.addEventListener('pointerenter', (e) => showTip(html, e));
            r.addEventListener('pointermove', (e) => moveTip(e));
            r.addEventListener('pointerleave', hideTip);
            r.addEventListener('click', () => { ui.month = d.m; renderSummary(); });
        });

        bind('chartTable').innerHTML = `<table>
            <thead><tr><th>Mes</th><th>Ingresos</th><th>Gastos</th><th>Ahorro</th></tr></thead>
            <tbody>${data.map((d) => `<tr><td>${esc(monthLabel(d.m))}</td><td class="num">${money(d.inc)}</td><td class="num">${money(d.out)}</td><td class="num">${money(d.inc - d.out, { sign: true })}</td></tr>`).join('')}</tbody>
        </table>`;
    }

    function renderByCategory(ym) {
        const sums = new Map();
        for (const t of state.txs) {
            if (t.type !== 'expense' || monthOf(t.date) !== ym) continue;
            sums.set(t.categoryId, (sums.get(t.categoryId) || 0) + t.amount);
        }
        const budgeted = state.categories.filter((c) => c.type === 'expense' && c.budget);
        for (const c of budgeted) if (!sums.has(c.id)) sums.set(c.id, 0);

        const rows = [...sums.entries()]
            .map(([id, total]) => ({ cat: catById(id), total }))
            .sort((a, b) => b.total - a.total || (a.cat?.name || '').localeCompare(b.cat?.name || ''));
        const max = Math.max(1, ...rows.map((r) => r.total));

        bind('byCategory').innerHTML = rows.length ? `<ul class="cat-list">${rows.map(({ cat, total }) => {
            const budget = cat?.budget || 0;
            const pct = budget ? Math.min(100, (total / budget) * 100) : (total / max) * 100;
            const over = budget && total > budget;
            const color = over ? 'var(--bad)' : cat ? colorOf(cat.color) : 'var(--muted)';
            const note = budget
                ? (over ? `Te pasas ${money(total - budget)} del presupuesto de ${money(budget)}` : `${Math.round((total / budget) * 100)} % de ${money(budget)} · quedan ${money(budget - total)}`)
                : 'Sin presupuesto';
            return `<li class="cat-item">
                <span class="cat-name"><span class="dot" style="background:${cat ? colorOf(cat.color) : 'var(--muted)'}"></span><span>${cat ? esc(cat.name) : 'Sin categoría'}</span></span>
                <span class="num">${money(total)}</span>
                <span class="meter" role="meter" aria-valuemin="0" aria-valuemax="100" aria-valuenow="${Math.round(pct)}" aria-label="${cat ? esc(cat.name) : 'Sin categoría'}"><i style="width:${pct.toFixed(1)}%;background:${color}"></i></span>
                <span class="cat-note ${over ? 'over' : ''}">${note}</span>
            </li>`;
        }).join('')}</ul>` : '<p class="empty">Sin gastos este mes.</p>';
    }

    // ---- Movimientos
    function filteredTxs() {
        const f = ui.filters;
        const q = f.q.trim().toLocaleLowerCase('es');
        return state.txs.filter((t) => {
            if (f.month && monthOf(t.date) !== f.month) return false;
            if (f.type && t.type !== f.type) return false;
            if (f.status && statusOf(t) !== f.status && !(f.status === 'pending' && statusOf(t) === 'overdue')) return false;
            if (f.category && (f.category === '__none' ? t.categoryId : t.categoryId !== f.category)) return false;
            if (q && !`${t.concept} ${t.party} ${t.notes}`.toLocaleLowerCase('es').includes(q)) return false;
            return true;
        }).sort(sortTx);
    }

    function renderMovements() {
        const form = $('#filters');
        fillCategorySelect(form.category, '', true);
        for (const [k, v] of Object.entries(ui.filters)) if (form[k] && form[k].value !== v) form[k].value = v;

        const list = filteredTxs();
        const inc = list.filter((t) => t.type === 'income').reduce((s, t) => s + t.amount, 0);
        const out = list.filter((t) => t.type === 'expense').reduce((s, t) => s + t.amount, 0);
        bind('filterTotals').innerHTML = `
            <span><b>${list.length}</b> ${list.length === 1 ? 'movimiento' : 'movimientos'}</span>
            <span>Ingresos <b class="num">${money(inc)}</b></span>
            <span>Gastos <b class="num">${money(out)}</b></span>
            <span>Neto <b class="num ${inc - out < 0 ? 'neg' : ''}">${money(inc - out, { sign: true })}</b></span>`;

        const pages = Math.max(1, Math.ceil(list.length / PAGE_SIZE));
        ui.page = Math.min(ui.page, pages);
        const slice = list.slice((ui.page - 1) * PAGE_SIZE, ui.page * PAGE_SIZE);

        bind('txList').innerHTML = slice.length ? `<table class="tx-table">
            <thead><tr><th>Fecha</th><th>Concepto</th><th>Categoría</th><th>Estado</th><th class="r">Importe</th><th aria-label="Acciones"></th></tr></thead>
            <tbody>${slice.map(txRow).join('')}</tbody>
        </table>` : `<p class="empty">${state.txs.length ? 'Ningún movimiento coincide con los filtros.' : 'Todavía no hay movimientos.'}</p>`;

        bind('pager').innerHTML = pages > 1 ? `
            <button class="btn btn-ghost btn-sm" type="button" data-page="${ui.page - 1}" ${ui.page === 1 ? 'disabled' : ''}>‹ Anteriores</button>
            <span>Página ${ui.page} de ${pages}</span>
            <button class="btn btn-ghost btn-sm" type="button" data-page="${ui.page + 1}" ${ui.page === pages ? 'disabled' : ''}>Siguientes ›</button>` : '';
    }

    function txRow(t) {
        const c = catById(t.categoryId);
        const st = statusOf(t);
        const meta = [t.party, METHODS[t.method], t.status === 'pending' && t.due ? `vence ${dateShort(t.due)}` : ''].filter(Boolean).join(' · ');
        return `<tr data-tx="${esc(t.id)}">
            <td class="c-date num muted">${esc(dateShort(t.date))}</td>
            <td><div class="tx-concept">${esc(t.concept)}</div><div class="tx-meta">${esc(meta)}</div></td>
            <td class="c-cat"><span class="cat-name"><span class="dot" style="background:${c ? colorOf(c.color) : 'var(--muted)'}"></span><span>${c ? esc(c.name) : 'Sin categoría'}</span></span></td>
            <td><button class="chip chip-${st}" type="button" data-action="toggle-status" title="${st === 'paid' ? 'Marcar como pendiente' : 'Marcar como liquidado'}">${STATUS_LABEL[st][t.type]}</button></td>
            <td class="r tx-amount ${t.type === 'income' ? 'pos' : ''}">${t.type === 'income' ? '+' : '−'}${money(t.amount)}</td>
            <td class="c-actions"><div class="row-actions">
                <button class="icon-btn" type="button" data-action="repeat-tx" title="Repetir el mes siguiente" aria-label="Repetir ${esc(t.concept)} el mes siguiente">↻</button>
                <button class="icon-btn" type="button" data-action="remove-tx" title="Borrar" aria-label="Borrar ${esc(t.concept)}">×</button>
            </div></td>
        </tr>`;
    }

    function fillCategorySelect(select, type, forFilter) {
        const cats = state.categories.filter((c) => !type || c.type === type).sort((a, b) => a.name.localeCompare(b.name, 'es'));
        const groups = type ? [[type, cats]] : [['expense', cats.filter((c) => c.type === 'expense')], ['income', cats.filter((c) => c.type === 'income')]];
        const current = select.value;
        select.innerHTML = (forFilter ? '<option value="">Todas</option><option value="__none">Sin categoría</option>' : '<option value="">Sin categoría</option>')
            + groups.map(([g, list]) => `<optgroup label="${g === 'income' ? 'Ingresos' : 'Gastos'}">${list.map((c) => `<option value="${esc(c.id)}">${esc(c.name)}</option>`).join('')}</optgroup>`).join('');
        select.value = current;
        if (select.value !== current) select.value = '';
    }

    // ---- Categorías
    function renderCategories() {
        const counts = new Map();
        for (const t of state.txs) counts.set(t.categoryId, (counts.get(t.categoryId) || 0) + 1);
        const block = (type) => {
            const cats = state.categories.filter((c) => c.type === type).sort((a, b) => a.name.localeCompare(b.name, 'es'));
            if (!cats.length) return '<p class="empty">No hay categorías.</p>';
            return `<ul class="cat-rows">${cats.map((c) => `<li>
                <span class="cat-name"><span class="dot" style="background:${colorOf(c.color)}"></span><span>${esc(c.name)}</span></span>
                <span class="muted num">${type === 'expense' ? (c.budget ? `${money(c.budget)}/mes` : 'Sin límite') : ''} · ${counts.get(c.id) || 0} mov.</span>
                <button class="btn btn-ghost btn-sm" type="button" data-action="edit-cat" data-cat="${esc(c.id)}">Editar</button>
            </li>`).join('')}</ul>`;
        };
        bind('catExpense').innerHTML = block('expense');
        bind('catIncome').innerHTML = block('income');
    }

    // ---- Datos
    function renderSettings() {
        $('#currency').value = state.currency;
        const first = state.txs.reduce((m, t) => (!m || t.date < m ? t.date : m), '');
        bind('storageLocal').hidden = !!cloud;
        bind('storageCloud').hidden = !cloud;
        if (cloud) bind('cloudWho').textContent = cloud.label();
        bind('storageInfo').textContent = state.txs.length
            ? `${state.txs.length} movimientos y ${state.categories.length} categorías, desde el ${dateLong(first)}.`
            : 'Todavía no hay movimientos guardados.';
    }

    // --------------------------------------------------- diálogo movimiento
    const txDialog = $('#txDialog');
    const txForm = $('#txForm');

    function openTx(tx, preset = {}) {
        ui.editingTx = tx ? tx.id : null;
        const t = tx || {
            type: 'expense', amount: 0, date: ui.month === monthOf(today()) ? today() : `${ui.month}-01`,
            concept: '', categoryId: '', party: '', method: 'card', status: 'paid', due: '', notes: '', ...preset,
        };
        $('#txTitle').textContent = tx ? 'Editar movimiento' : 'Nuevo movimiento';
        txForm.type.value = t.type;
        fillCategorySelect(txForm.categoryId, t.type, false);
        txForm.categoryId.value = t.categoryId || '';
        txForm.amount.value = t.amount ? centsToInput(t.amount) : '';
        txForm.date.value = t.date;
        txForm.concept.value = t.concept;
        txForm.party.value = t.party;
        txForm.method.value = t.method;
        txForm.status.value = t.status;
        txForm.due.value = t.due;
        txForm.notes.value = t.notes;
        $('[data-action="delete-tx"]', txForm).hidden = !tx;
        $('#partyList').innerHTML = [...new Set(state.txs.map((x) => x.party).filter(Boolean))].sort().map((p) => `<option value="${esc(p)}">`).join('');
        clearErrors(txForm);
        syncTxForm();
        txDialog.showModal();
        setTimeout(() => (tx ? txForm.concept : txForm.amount).focus(), 30);
    }

    function syncTxForm() {
        $('[data-show="pending"]', txForm).hidden = txForm.status.value !== 'pending';
        const paid = txForm.status.options[0];
        paid.textContent = txForm.type.value === 'income' ? 'Cobrado' : 'Pagado';
        txForm.status.options[1].textContent = txForm.type.value === 'income' ? 'Por cobrar' : 'Por pagar';
    }

    txForm.addEventListener('change', (e) => {
        if (e.target.name === 'type') {
            fillCategorySelect(txForm.categoryId, txForm.type.value, false);
        }
        syncTxForm();
    });

    txForm.addEventListener('submit', (e) => {
        e.preventDefault();
        if (e.submitter && e.submitter.value === 'cancel') { txDialog.close(); return; }
        clearErrors(txForm);
        const amount = parseAmount(txForm.amount.value);
        let ok = true;
        if (!(amount > 0)) { setError(txForm, 'amount', 'Escribe un importe mayor que cero, por ejemplo 49,90.'); ok = false; }
        if (amount > 99999999999) { setError(txForm, 'amount', 'El importe es demasiado grande.'); ok = false; }
        if (!txForm.concept.value.trim()) { setError(txForm, 'concept', 'Pon un concepto para reconocerlo luego.'); ok = false; }
        if (!txForm.date.value) { txForm.date.focus(); ok = false; }
        if (!ok) return;

        const data = {
            type: txForm.type.value,
            amount,
            date: txForm.date.value,
            concept: txForm.concept.value.trim(),
            categoryId: txForm.categoryId.value || null,
            party: txForm.party.value.trim(),
            method: txForm.method.value,
            status: txForm.status.value,
            due: txForm.status.value === 'pending' ? txForm.due.value : '',
            notes: txForm.notes.value.trim(),
        };
        // Puede haberse borrado desde otro dispositivo mientras el diálogo estaba abierto.
        const existing = ui.editingTx && state.txs.find((t) => t.id === ui.editingTx);
        if (existing) {
            Object.assign(existing, data);
            toast('Movimiento actualizado.');
        } else {
            state.txs.push({ id: uid(), createdAt: Date.now(), ...data });
            toast(`${data.type === 'income' ? 'Ingreso' : 'Gasto'} de ${money(amount)} guardado.`);
        }
        save();
        txDialog.close();
        if (currentRoute() === 'resumen' && monthOf(data.date) !== ui.month) ui.month = monthOf(data.date);
        render();
    });

    function removeTx(id) {
        const idx = state.txs.findIndex((t) => t.id === id);
        if (idx < 0) return;
        const [removed] = state.txs.splice(idx, 1);
        save();
        render();
        toast(`«${removed.concept}» borrado.`, { label: 'Deshacer', fn: () => { state.txs.push(removed); save(); render(); } });
    }

    function repeatTx(id) {
        const t = state.txs.find((x) => x.id === id);
        if (!t) return;
        const copy = { ...t, id: uid(), createdAt: Date.now(), date: shiftDate(t.date, 1), status: 'pending', due: t.due ? shiftDate(t.due, 1) : '' };
        state.txs.push(copy);
        save();
        render();
        toast(`Copiado como pendiente el ${dateLong(copy.date)}.`, { label: 'Deshacer', fn: () => { state.txs = state.txs.filter((x) => x.id !== copy.id); save(); render(); } });
    }

    function toggleStatus(id) {
        const t = state.txs.find((x) => x.id === id);
        if (!t) return;
        t.status = t.status === 'paid' ? 'pending' : 'paid';
        save();
        render();
    }

    // ---------------------------------------------------- diálogo categoría
    const catDialog = $('#catDialog');
    const catForm = $('#catForm');

    function openCat(cat) {
        ui.editingCat = cat ? cat.id : null;
        const used = new Set(state.categories.map((c) => c.color));
        const color = cat ? cat.color : [0, 1, 2, 3, 4, 5, 6, 7].find((i) => !used.has(i)) ?? 0;
        $('#catTitle').textContent = cat ? 'Editar categoría' : 'Nueva categoría';
        catForm.type.value = cat ? cat.type : 'expense';
        $$('input[name="type"]', catForm).forEach((r) => { r.disabled = !!cat && state.txs.some((t) => t.categoryId === cat.id); });
        catForm.name.value = cat ? cat.name : '';
        catForm.budget.value = cat && cat.budget ? centsToInput(cat.budget) : '';
        bind('swatches').innerHTML = PALETTE[theme()].map((hex, i) => `<label><input type="radio" name="color" value="${i}" ${i === color ? 'checked' : ''} aria-label="Color ${i + 1}"><span style="background:${hex}"></span></label>`).join('');
        $('[data-action="delete-cat"]', catForm).hidden = !cat;
        clearErrors(catForm);
        syncCatForm();
        catDialog.showModal();
        setTimeout(() => catForm.name.focus(), 30);
    }
    const syncCatForm = () => { $('[data-show="expense"]', catForm).hidden = catForm.type.value !== 'expense'; };
    catForm.addEventListener('change', syncCatForm);

    catForm.addEventListener('submit', (e) => {
        e.preventDefault();
        if (e.submitter && e.submitter.value === 'cancel') { catDialog.close(); return; }
        clearErrors(catForm);
        const name = catForm.name.value.trim();
        const type = catForm.type.value;
        const budgetRaw = catForm.budget.value.trim();
        const budget = type === 'expense' && budgetRaw ? parseAmount(budgetRaw) : null;
        let ok = true;
        if (!name) { setError(catForm, 'name', 'Ponle un nombre.'); ok = false; }
        else if (state.categories.some((c) => c.id !== ui.editingCat && c.type === type && c.name.toLocaleLowerCase('es') === name.toLocaleLowerCase('es'))) {
            setError(catForm, 'name', 'Ya tienes una categoría con ese nombre.'); ok = false;
        }
        if (budget !== null && !(budget > 0)) { setError(catForm, 'budget', 'Escribe un importe válido o déjalo vacío.'); ok = false; }
        if (!ok) return;
        const data = { name, type, color: Number(catForm.color.value) || 0, budget };
        const existingCat = ui.editingCat && catById(ui.editingCat);
        if (existingCat) Object.assign(existingCat, data);
        else state.categories.push({ id: uid(), ...data });
        save();
        catDialog.close();
        render();
        toast('Categoría guardada.');
    });

    function deleteCat(id) {
        const cat = catById(id);
        if (!cat) return;
        const n = state.txs.filter((t) => t.categoryId === id).length;
        if (!confirm(n ? `¿Borrar «${cat.name}»? Sus ${n} movimientos quedarán como «Sin categoría».` : `¿Borrar «${cat.name}»?`)) return;
        state.categories = state.categories.filter((c) => c.id !== id);
        state.txs.forEach((t) => { if (t.categoryId === id) t.categoryId = null; });
        if (ui.filters.category === id) ui.filters.category = '';
        save();
        catDialog.close();
        render();
        toast('Categoría borrada.');
    }

    // ---------------------------------------------------------- formularios
    function setError(form, name, msg) {
        const el = $(`[data-err="${name}"]`, form);
        if (el) { el.textContent = msg; el.closest('.field').setAttribute('aria-invalid', 'true'); }
        const input = form.elements[name];
        if (input && !form.querySelector('[aria-invalid="true"] input:focus')) input.focus();
    }
    function clearErrors(form) {
        $$('[data-err]', form).forEach((el) => { el.textContent = ''; el.closest('.field').removeAttribute('aria-invalid'); });
    }

    // ------------------------------------------------- importar / exportar
    function download(name, content, type) {
        const url = URL.createObjectURL(new Blob([content], { type }));
        const a = Object.assign(document.createElement('a'), { href: url, download: name });
        document.body.append(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    function exportJSON() {
        download(`alcentimo-copia-${today()}.json`, JSON.stringify(state, null, 2), 'application/json');
        toast('Copia descargada.');
    }

    function importJSON(file) {
        const reader = new FileReader();
        reader.onload = () => {
            let data = null;
            try { data = validate(JSON.parse(reader.result)); } catch (e) { data = null; }
            if (!data) { toast('Ese archivo no es una copia válida de alcéntimo.'); return; }
            if (state.txs.length && !confirm(`Se sustituirán tus ${state.txs.length} movimientos actuales por los ${data.txs.length} de la copia. ¿Continuar?`)) return;
            state = data;
            fmtCache = {};
            save();
            render();
            toast(`Copia restaurada: ${data.txs.length} movimientos.`);
        };
        reader.readAsText(file);
    }

    function exportCSV() {
        const list = currentRoute() === 'movimientos' ? filteredTxs() : [...state.txs].sort(sortTx);
        if (!list.length) { toast('No hay movimientos que exportar.'); return; }
        const cell = (v) => {
            let s = String(v ?? '');
            if (/^[=+\-@\t\r]/.test(s)) s = "'" + s; // evita inyección de fórmulas
            return /[";\n\r]/.test(s) ? `"${s.replace(/"/g, '""')}"` : s;
        };
        const head = ['Fecha', 'Tipo', 'Concepto', 'Categoría', 'Contraparte', 'Método', 'Estado', 'Vencimiento', 'Importe', 'Notas'];
        const rows = list.map((t) => [
            t.date, t.type === 'income' ? 'Ingreso' : 'Gasto', t.concept, catById(t.categoryId)?.name || '', t.party,
            METHODS[t.method], STATUS_LABEL[statusOf(t)][t.type], t.due,
            ((t.type === 'income' ? 1 : -1) * t.amount / 100).toFixed(2).replace('.', ','), t.notes,
        ].map(cell).join(';'));
        download(`alcentimo-movimientos-${today()}.csv`, '﻿' + [head.join(';'), ...rows].join('\r\n'), 'text/csv;charset=utf-8');
        toast(`${list.length} movimientos exportados.`);
    }

    // ------------------------------------------------------ datos de ejemplo
    function sampleData() {
        const s = freshState();
        const cat = (name) => s.categories.find((c) => c.name === name).id;
        const now = new Date();
        const t0 = today();
        let seed = 7;
        const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
        const between = (a, b) => Math.round((a + rnd() * (b - a)) * 100);
        // Fijos (recibos, nómina): si aún no han llegado quedan como pendientes.
        // Variables (compras, ocio…): solo hasta hoy.
        const FIXED = ['Alquiler', 'Luz', 'Fibra y móvil', 'Streaming', 'Música', 'Nómina'];
        const add = (date, type, amount, concept, category, party, method, extra = {}) => {
            if (date > t0 && !FIXED.includes(concept) && !extra.status) return;
            s.txs.push({
                id: uid(), createdAt: Date.now() + s.txs.length, type, amount, date, concept, categoryId: cat(category),
                party, method, status: date <= t0 ? 'paid' : 'pending', due: '', notes: '', ...extra,
            });
        };
        for (let back = 5; back >= 0; back--) {
            const ym = addMonths(monthOf(t0), -back);
            const last = new Date(now.getFullYear(), now.getMonth() - back + 1, 0).getDate();
            const day = (d) => `${ym}-${pad(Math.min(d, last))}`;
            add(day(1), 'expense', 75000, 'Alquiler', 'Vivienda', 'Inmobiliaria Sol', 'transfer');
            add(day(5), 'expense', between(48, 92), 'Luz', 'Suministros', 'Eléctrica', 'direct');
            add(day(8), 'expense', 3500, 'Fibra y móvil', 'Suministros', 'Operadora', 'direct');
            add(day(10), 'expense', 1299, 'Streaming', 'Suscripciones', 'Plataforma de vídeo', 'card');
            add(day(12), 'expense', 999, 'Música', 'Suscripciones', 'Plataforma de música', 'card');
            [3, 10, 17, 24].forEach((d) => add(day(d), 'expense', between(42, 108), 'Compra semanal', 'Supermercado', 'Supermercado del barrio', 'card'));
            [6, 20].forEach((d) => add(day(d), 'expense', between(25, 55), 'Abono y gasolina', 'Transporte', '', 'card'));
            [9, 15, 26].forEach((d) => add(day(d), 'expense', between(14, 70), ['Cena fuera', 'Cine', 'Concierto', 'Libros'][Math.floor(rnd() * 4)], 'Ocio', '', 'card'));
            if (rnd() > 0.55) add(day(14), 'expense', between(20, 90), 'Farmacia', 'Salud', 'Farmacia', 'card');
            add(day(28), 'income', 185000, 'Nómina', 'Nómina', 'Empresa', 'transfer');
            if (rnd() > 0.45) add(day(18), 'income', between(180, 520), 'Proyecto freelance', 'Trabajos extra', 'Cliente', 'transfer');
        }
        const lastMonth = addMonths(monthOf(t0), -1);
        add(`${lastMonth}-20`, 'income', 42000, 'Factura diseño de cartel', 'Trabajos extra', 'Estudio Norte', 'transfer', { status: 'pending', due: `${lastMonth}-28` });
        add(shiftDate(t0, 1), 'expense', 31800, 'Seguro del coche', 'Transporte', 'Aseguradora', 'direct', { status: 'pending', due: shiftDate(t0, 1) });
        return s;
    }

    function loadSample() {
        if (state.txs.length && !confirm('Se sustituirán tus movimientos actuales por datos de ejemplo. ¿Continuar?')) return;
        const cur = state.currency;
        state = sampleData();
        state.currency = cur;
        ui.month = monthOf(today());
        save();
        location.hash = '#/resumen';
        render();
        toast('Datos de ejemplo cargados. Bórralos desde «Datos» cuando quieras.');
    }

    function resetAll() {
        if (!confirm('¿Borrar todos los movimientos y categorías? No se puede deshacer (descarga antes una copia si la necesitas).')) return;
        const cur = state.currency;
        state = freshState();
        state.currency = cur;
        save();
        render();
        toast('Datos borrados.');
    }

    // --------------------------------------------------------- toast / tip
    let toastTimer;
    function toast(msg, action) {
        const el = $('#toast');
        el.innerHTML = `<span>${esc(msg)}</span>`;
        if (action) {
            const b = document.createElement('button');
            b.type = 'button';
            b.textContent = action.label;
            b.addEventListener('click', () => { el.classList.remove('show'); action.fn(); });
            el.append(b);
        }
        el.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => el.classList.remove('show'), action ? 6000 : 3200);
    }

    const tip = $('#tooltip');
    function showTip(html, e) { tip.innerHTML = html; tip.hidden = false; moveTip(e); }
    function moveTip(e) {
        const r = tip.getBoundingClientRect();
        let x = e.clientX + 14, y = e.clientY + 14;
        if (x + r.width > innerWidth - 8) x = e.clientX - r.width - 14;
        if (y + r.height > innerHeight - 8) y = e.clientY - r.height - 14;
        tip.style.left = `${x}px`;
        tip.style.top = `${y}px`;
    }
    function hideTip() { tip.hidden = true; }

    // -------------------------------------------------------------- eventos
    document.addEventListener('click', (e) => {
        // Si cloud.js no ha cargado (p. ej. abierto como file:// o error de red), avisar.
        if (!window.alcentimoCloudLoaded && e.target.closest('#accountBtn, [data-action="open-account"]')) {
            toast(location.protocol === 'file:'
                ? 'Para iniciar sesión abre la web desde un servidor (http://), no como archivo.'
                : 'No se ha podido cargar el inicio de sesión. Recarga la página.');
            return;
        }
        const act = e.target.closest('[data-action]');
        const row = e.target.closest('[data-tx]');
        const id = row?.dataset.tx;
        if (act) {
            switch (act.dataset.action) {
                case 'new-tx': return openTx(null);
                case 'month-prev': ui.month = addMonths(ui.month, -1); return renderSummary();
                case 'month-next': ui.month = addMonths(ui.month, 1); return renderSummary();
                case 'month-today': ui.month = monthOf(today()); return renderSummary();
                case 'toggle-status': return toggleStatus(id);
                case 'repeat-tx': return repeatTx(id);
                case 'remove-tx': return removeTx(id);
                case 'delete-tx': { const tid = ui.editingTx; txDialog.close(); return removeTx(tid); }
                case 'new-cat': return openCat(null);
                case 'edit-cat': return openCat(catById(act.dataset.cat));
                case 'delete-cat': return deleteCat(ui.editingCat);
                case 'export-json': return exportJSON();
                case 'export-csv': return exportCSV();
                case 'load-sample': return loadSample();
                case 'reset': return resetAll();
            }
            return;
        }
        if (row) return openTx(state.txs.find((t) => t.id === id));
        const pg = e.target.closest('[data-page]');
        if (pg) { ui.page = Number(pg.dataset.page); renderMovements(); scrollTo({ top: 0, behavior: 'smooth' }); }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && e.target.matches('li[data-tx]')) { e.target.click(); return; }
        const typing = e.target.closest('input, textarea, select, [contenteditable]') || document.querySelector('dialog[open]');
        if (typing || e.metaKey || e.ctrlKey || e.altKey) return;
        if (e.key === 'n') { e.preventDefault(); openTx(null); }
        if (currentRoute() === 'resumen' && e.key === 'ArrowLeft') { ui.month = addMonths(ui.month, -1); renderSummary(); }
        if (currentRoute() === 'resumen' && e.key === 'ArrowRight') { ui.month = addMonths(ui.month, 1); renderSummary(); }
    });

    $('[data-action="import-json"]').addEventListener('change', (e) => {
        const f = e.target.files[0];
        if (f) importJSON(f);
        e.target.value = '';
    });

    const filters = $('#filters');
    let searchTimer;
    filters.addEventListener('input', (e) => {
        const apply = () => {
            ui.filters = { q: filters.q.value, month: filters.month.value, type: filters.type.value, status: filters.status.value, category: filters.category.value };
            ui.page = 1;
            renderMovements();
        };
        clearTimeout(searchTimer);
        if (e.target.name === 'q') searchTimer = setTimeout(apply, 150); else apply();
    });
    filters.addEventListener('submit', (e) => e.preventDefault());
    filters.addEventListener('reset', () => setTimeout(() => {
        ui.filters = { q: '', month: '', type: '', status: '', category: '' };
        ui.page = 1;
        renderMovements();
    }));

    $('#currency').addEventListener('change', (e) => {
        state.currency = e.target.value;
        fmtCache = {};
        save();
        toast('Moneda cambiada. Los importes no se convierten, solo cambia el símbolo.');
    });

    $('#themeToggle').addEventListener('click', () => {
        const next = theme() === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = next;
        try { localStorage.setItem(THEME_KEY, next); } catch (e) { /* sin almacenamiento */ }
        $('meta[name="theme-color"]').content = next === 'dark' ? '#12110e' : '#f3f0e9';
        render();
    });

    // Otra pestaña cambia los datos → recargar
    window.addEventListener('storage', (e) => {
        if (e.key === STORE_KEY && !cloud && !startsInCloud) { state = load(); fmtCache = {}; render(); }
    });

    window.addEventListener('hashchange', () => { hideTip(); render(); $('#main').focus({ preventScroll: true }); });

    if (theme() === 'dark') $('meta[name="theme-color"]').content = '#12110e';
    // ------------------------------------------------ puente con cloud.js
    window.alcentimoApp = {
        SESSION_KEY,
        validate,
        freshState,
        toast,
        /** Datos guardados en este navegador sin sesión (para subirlos a la cuenta). */
        localState: load,
        /** Activa la sincronización: a partir de aquí save() escribe en la nube. */
        attachCloud(adapter) { cloud = adapter; },
        /** Sustituye el estado por el de la nube. Devuelve el estado normalizado. */
        setState(data) {
            const v = validate(data);
            if (!v) return null;
            state = v;
            fmtCache = {};
            render();
            return state;
        },
        /** Sin sesión: vuelve a los datos locales del navegador. */
        detachCloud() {
            const had = !!cloud || document.documentElement.classList.contains('is-loading');
            cloud = null;
            if (had) { state = load(); fmtCache = {}; render(); }
        },
        setLoading(on) { document.documentElement.classList.toggle('is-loading', !!on); },
        rerender: () => render(),
    };

    render();
})();
