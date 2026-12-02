/* ==========================================================================
   alcéntimo — cuenta y sincronización en tiempo real (Firebase)

   Inicio de sesión con Google, Microsoft o GitHub (Firebase Authentication)
   y datos en Firestore, un documento por movimiento y por categoría:

     users/{uid}                     { currency, version, createdAt, updatedAt }
     users/{uid}/txs/{id}            un movimiento
     users/{uid}/categories/{id}     una categoría

   app.js sigue trabajando con su estado en memoria; aquí se compara con lo
   último sincronizado y solo se escriben los documentos que han cambiado.
   Los cambios de otros dispositivos llegan por onSnapshot y se pintan solos.
   ========================================================================== */

const SDK = 'https://www.gstatic.com/firebasejs/13.4.0/';
const COLS = ['txs', 'categories'];
const App = window.alcentimoApp;
window.alcentimoCloudLoaded = true;

const $ = (sel, root = document) => root.querySelector(sel);
const bind = (name) => $(`[data-bind="${name}"]`);
const dialog = $('#authDialog');
const accountBtn = $('#accountBtn');

// La configuración se carga en boot() con import() dinámico: si el archivo tiene un
// error, el botón «Entrar» sigue funcionando y el diálogo explica qué pasa.
let config = null;
let configured = false;
let fb = null;        // módulos del SDK
let auth = null;
let db = null;
let session = null;   // { user, base, unsubs, remote, ready, synced, pending, meta }

// ------------------------------------------------------------------ UI
function openDialog() {
    bind('authError').textContent = '';
    dialog.showModal();
}

function setSync(stateName, text) {
    document.querySelectorAll('.sync-dot').forEach((d) => { d.dataset.sync = stateName; });
    if (text) bind('syncText').textContent = text;
    accountBtn.title = text || '';
}

function initials(user) {
    const src = user.displayName || user.email || '?';
    return src.split(/[\s@.]+/).filter(Boolean).slice(0, 2).map((w) => w[0].toUpperCase()).join('');
}

function paintAvatar(el, user) {
    el.textContent = '';
    if (user.photoURL) {
        const img = document.createElement('img');
        img.src = user.photoURL;
        img.alt = '';
        img.referrerPolicy = 'no-referrer';
        img.onerror = () => { img.remove(); el.textContent = initials(user); };
        el.append(img);
    } else {
        el.textContent = initials(user);
    }
}

function renderAccount() {
    const user = session && session.user;
    $('[data-auth="out"]', dialog).hidden = !!user;
    $('[data-auth="in"]', dialog).hidden = !user;
    accountBtn.classList.toggle('signed-in', !!user);
    const small = $('.account-avatar', accountBtn);
    small.hidden = !user;
    if (user) {
        paintAvatar(small, user);
        paintAvatar($('.account-avatar-lg', dialog), user);
        bind('userName').textContent = user.displayName || 'Tu cuenta';
        bind('userEmail').textContent = user.email || '';
        accountBtn.setAttribute('aria-label', `Cuenta de ${user.displayName || user.email || 'usuario'}`);
    } else {
        accountBtn.setAttribute('aria-label', 'Iniciar sesión');
        setSync('off');
    }
    document.querySelectorAll('[data-provider]').forEach((b) => { b.disabled = !configured || !fb; });
}

document.addEventListener('click', (e) => {
    const t = e.target.closest('[data-action], [data-provider], #accountBtn');
    if (!t) return;
    if (t.id === 'accountBtn' || t.dataset.action === 'open-account') return openDialog();
    if (t.dataset.action === 'close-account') return dialog.close();
    if (t.dataset.action === 'sign-out') return signOutAndClear();
    if (t.dataset.provider) return login(t.dataset.provider);
});

// ----------------------------------------------------------- arranque
function fallbackToLocal(message) {
    try { localStorage.removeItem(App.SESSION_KEY); } catch (e) { /* nada */ }
    App.detachCloud();
    App.setLoading(false);
    renderAccount();
    if (message) bind('authNote').textContent = message;
}

async function boot() {
    try {
        config = (await import('./firebase-config.js')).default;
        configured = !!(config && config.apiKey && config.projectId);
    } catch (e) {
        console.error('assets/js/firebase-config.js no se puede leer:', e);
        fallbackToLocal('La configuración de Firebase (assets/js/firebase-config.js) tiene un error de sintaxis, así que no se puede iniciar sesión. Los datos se guardan en este navegador.');
        return;
    }
    if (!configured) {
        fallbackToLocal('El inicio de sesión aún no está configurado en esta web (falta la configuración de Firebase). Mientras tanto, los datos se guardan en este navegador.');
        return;
    }
    try {
        const [appMod, authMod, fsMod] = await Promise.all([
            import(SDK + 'firebase-app.js'),
            import(SDK + 'firebase-auth.js'),
            import(SDK + 'firebase-firestore.js'),
        ]);
        fb = { ...appMod, ...authMod, ...fsMod };
    } catch (e) {
        console.error(e);
        fallbackToLocal('No se ha podido conectar con el servicio de cuentas. Revisa tu conexión y recarga la página.');
        if (localStorage.getItem(App.SESSION_KEY) === '1') App.toast('Sin conexión con tu cuenta: estás viendo los datos de este navegador.');
        return;
    }

    const app = fb.initializeApp(config);
    auth = fb.getAuth(app);
    auth.languageCode = 'es';
    try {
        // Caché local persistente: funciona sin conexión y entre pestañas.
        db = fb.initializeFirestore(app, {
            localCache: fb.persistentLocalCache({ tabManager: fb.persistentMultipleTabManager() }),
        });
    } catch (e) {
        db = fb.getFirestore(app);
    }

    renderAccount();
    fb.getRedirectResult(auth).catch(showAuthError);
    fb.onAuthStateChanged(auth, (user) => {
        if (user) startSession(user);
        else { endSession(); fallbackToLocal(); }
    });
}

// ---------------------------------------------------------- login
async function login(which) {
    if (!fb) return;
    bind('authError').textContent = '';
    let provider;
    if (which === 'google') {
        provider = new fb.GoogleAuthProvider();
        provider.setCustomParameters({ prompt: 'select_account' });
    } else if (which === 'microsoft') {
        provider = new fb.OAuthProvider('microsoft.com');
        provider.setCustomParameters({ prompt: 'select_account' });
    } else {
        provider = new fb.GithubAuthProvider();
    }
    try {
        await fb.signInWithPopup(auth, provider);
    } catch (e) {
        if (e.code === 'auth/popup-blocked' || e.code === 'auth/operation-not-supported-in-this-environment') {
            return fb.signInWithRedirect(auth, provider).catch(showAuthError);
        }
        showAuthError(e);
    }
}

function showAuthError(e) {
    if (!e || ['auth/popup-closed-by-user', 'auth/cancelled-popup-request', 'auth/user-cancelled'].includes(e.code)) return;
    const messages = {
        'auth/account-exists-with-different-credential': 'Ya existe una cuenta con ese email usando otro servicio. Entra con el que usaste la primera vez.',
        'auth/unauthorized-domain': 'Este dominio no está autorizado para iniciar sesión. Añádelo en Firebase → Authentication → Settings → Authorized domains.',
        'auth/operation-not-allowed': 'Este método de inicio de sesión no está activado en Firebase → Authentication → Sign-in method.',
        'auth/network-request-failed': 'No hay conexión. Inténtalo de nuevo cuando vuelva la red.',
        'auth/too-many-requests': 'Demasiados intentos seguidos. Espera un momento.',
    };
    console.error(e);
    bind('authError').textContent = messages[e.code] || 'No se ha podido iniciar sesión. Inténtalo de nuevo.';
    if (!dialog.open) openDialog();
}

async function signOutAndClear() {
    dialog.close();
    App.setLoading(true);
    try {
        await fb.signOut(auth);
        // Borra la copia en caché de este navegador (importante en equipos compartidos).
        await fb.terminate(db);
        await fb.clearIndexedDbPersistence(db);
    } catch (e) {
        console.warn('No se pudo limpiar la caché local', e);
    }
    try { localStorage.removeItem(App.SESSION_KEY); } catch (e) { /* nada */ }
    location.reload();
}

// ------------------------------------------------------------ sesión
async function startSession(user) {
    if (session && session.user.uid === user.uid) return;
    endSession();
    try { localStorage.setItem(App.SESSION_KEY, '1'); } catch (e) { /* nada */ }
    App.setLoading(true);
    if (dialog.open) dialog.close();

    const base = fb.doc(db, 'users', user.uid);
    session = {
        user,
        base,
        unsubs: [],
        meta: null,
        remote: { txs: new Map(), categories: new Map() },
        ready: { meta: false, txs: false, categories: false },
        pending: { meta: false, txs: false, categories: false },
        synced: { txs: new Map(), categories: new Map(), currency: null },
        fromCache: true,
    };
    const s = session;
    renderAccount();

    try {
        await ensureAccount(s);
    } catch (e) {
        // Sin conexión y sin caché: los listeners cargarán en cuanto vuelva la red.
        console.warn('No se pudo comprobar la cuenta', e);
    }
    if (session !== s) return;

    App.attachCloud({ push, label: () => user.email || user.displayName || 'tu cuenta' });

    s.unsubs.push(fb.onSnapshot(base, { includeMetadataChanges: true }, (snap) => {
        s.meta = snap.data() || {};
        s.ready.meta = true;
        s.pending.meta = snap.metadata.hasPendingWrites;
        s.fromCache = snap.metadata.fromCache;
        apply(s);
    }, (err) => onListenError(err, s)));

    for (const col of COLS) {
        s.unsubs.push(fb.onSnapshot(fb.collection(base, col), { includeMetadataChanges: true }, (snap) => {
            for (const ch of snap.docChanges()) {
                if (ch.type === 'removed') s.remote[col].delete(ch.doc.id);
                else s.remote[col].set(ch.doc.id, { ...ch.doc.data(), id: ch.doc.id });
            }
            s.ready[col] = true;
            s.pending[col] = snap.metadata.hasPendingWrites;
            s.fromCache = snap.metadata.fromCache;
            apply(s);
        }, (err) => onListenError(err, s)));
    }
}

function endSession() {
    if (!session) return;
    session.unsubs.forEach((u) => u());
    session = null;
}

/** Primera vez que entra esta cuenta: crea el perfil y sube los datos locales si el usuario quiere. */
async function ensureAccount(s) {
    const snap = await fb.getDoc(s.base);
    if (snap.exists()) return;

    const local = App.localState();
    let seed = App.freshState();
    if (local.txs.length) {
        App.setLoading(false);
        const ok = confirm(`Tienes ${local.txs.length} movimientos guardados en este navegador. ¿Quieres subirlos a tu cuenta?`);
        App.setLoading(true);
        if (ok) seed = local;
    }
    const ops = [];
    for (const col of COLS) for (const item of seed[col]) ops.push({ set: fb.doc(s.base, col, item.id), data: item });
    ops.push({ set: s.base, data: { currency: seed.currency, version: 1, createdAt: fb.serverTimestamp(), updatedAt: fb.serverTimestamp() } });
    await commit(ops);
    if (seed === local) App.toast(`${local.txs.length} movimientos subidos a tu cuenta.`);
}

function onListenError(err, s) {
    console.error(err);
    if (session !== s) return;
    setSync('error', 'Error de sincronización');
    App.setLoading(false);
    App.toast(err.code === 'permission-denied'
        ? 'Tu cuenta no tiene permiso para leer estos datos. Revisa las reglas de Firestore.'
        : 'Se ha perdido la sincronización con tu cuenta. Recarga la página.');
}

/** Junta lo recibido de la nube y se lo pasa a la app. */
function apply(s) {
    if (session !== s || !s.ready.meta || !s.ready.txs || !s.ready.categories) return;
    const data = {
        version: 1,
        currency: s.meta.currency || 'EUR',
        categories: [...s.remote.categories.values()],
        txs: [...s.remote.txs.values()],
    };
    const normal = App.setState(data);
    if (normal) {
        // Lo que acaba de llegar es, por definición, lo sincronizado.
        for (const col of COLS) s.synced[col] = new Map(normal[col].map((x) => [x.id, JSON.stringify(x)]));
        s.synced.currency = normal.currency;
    }
    App.setLoading(false);
    updateSyncStatus();
}

function updateSyncStatus() {
    if (!session) return setSync('off');
    const p = session.pending;
    if (!navigator.onLine) setSync('offline', 'Sin conexión: se guardará al volver la red');
    else if (p.meta || p.txs || p.categories) setSync('saving', 'Guardando…');
    else setSync('ok', 'Sincronizado');
}
window.addEventListener('online', updateSyncStatus);
window.addEventListener('offline', updateSyncStatus);

// ------------------------------------------------------------ escritura
/** Llamado por app.js en cada save(): escribe solo lo que ha cambiado. */
function push(state) {
    const s = session;
    // Hasta recibir los datos de la cuenta no hay con qué comparar: no se escribe nada.
    if (!s || !s.ready.meta || !s.ready.txs || !s.ready.categories) return;
    const ops = [];
    for (const col of COLS) {
        const next = new Map(state[col].map((x) => [x.id, JSON.stringify(x)]));
        const prev = s.synced[col];
        const byId = new Map(state[col].map((x) => [x.id, x]));
        for (const [id, json] of next) if (prev.get(id) !== json) ops.push({ set: fb.doc(s.base, col, id), data: byId.get(id) });
        for (const id of prev.keys()) if (!next.has(id)) ops.push({ del: fb.doc(s.base, col, id) });
        s.synced[col] = next;
    }
    if (state.currency !== s.synced.currency) {
        ops.push({ set: s.base, data: { currency: state.currency, updatedAt: fb.serverTimestamp() }, merge: true });
        s.synced.currency = state.currency;
    }
    if (!ops.length) return;
    setSync(navigator.onLine ? 'saving' : 'offline', navigator.onLine ? 'Guardando…' : 'Sin conexión: se guardará al volver la red');
    commit(ops).catch((e) => {
        console.error(e);
        setSync('error', 'No se ha podido guardar');
        App.toast(e.code === 'permission-denied'
            ? 'Tu cuenta ha rechazado el cambio (reglas de Firestore). Recarga la página.'
            : 'No se ha podido guardar en tu cuenta. Recarga la página.');
    });
}

/** Escribe en lotes de 450 operaciones (el máximo de Firestore es 500). */
async function commit(ops) {
    for (let i = 0; i < ops.length; i += 450) {
        const batch = fb.writeBatch(db);
        for (const op of ops.slice(i, i + 450)) {
            if (op.del) batch.delete(op.del);
            else if (op.merge) batch.set(op.set, op.data, { merge: true });
            else batch.set(op.set, op.data);
        }
        await batch.commit();
    }
}

boot();
