# alcéntimo

Gestor de finanzas personales en español. Es una sola página estática (HTML, CSS y JavaScript sin dependencias ni paso de compilación), sin servidor propio.

- **Sin sesión**, los datos se guardan en el `localStorage` del navegador.
- **Con sesión** (Google, Microsoft o GitHub), se guardan en la cuenta del usuario y se sincronizan **en tiempo real** entre todos sus dispositivos. Para eso se usa [Firebase](https://firebase.google.com/) (Authentication + Firestore), un servicio gestionado: no hay que instalar ni mantener ningún servidor o base de datos, y el plan gratuito sobra para uso personal.

## Qué hace

- **Resumen mensual**: saldo acumulado (y el saldo previsto si se liquida todo lo pendiente), ingresos y gastos del mes, ahorro y tasa de ahorro frente al mes anterior. Incluye un gráfico de los últimos seis meses (con tooltip y vista de tabla), el gasto por categoría con su presupuesto y los últimos movimientos. Se cambia de mes con los botones o con las flechas ← →.
- **Movimientos**: alta, edición y borrado de ingresos y gastos con importe, fecha, concepto, categoría, contraparte, método de pago, estado y notas.
  - Estado *cobrado/pagado* o *pendiente* con fecha de vencimiento; lo pendiente que ya ha vencido se marca como **vencido**.
  - Un clic en el estado lo cambia. **↻** copia el movimiento al mes siguiente como pendiente (para recibos o nóminas fijas).
  - Filtros por texto, mes, tipo, estado y categoría, con totales del conjunto filtrado.
  - Se puede deshacer un borrado.
- **Categorías** de gasto y de ingreso, con color y presupuesto mensual opcional. Se empieza con 11 categorías habituales.
- **Datos**: copia de seguridad en JSON (descargar y restaurar), exportación a CSV compatible con Excel (`;`, UTF‑8 con BOM, protegido contra inyección de fórmulas), moneda, datos de ejemplo y borrado total.
- **Cuenta**: inicio de sesión con Google, Microsoft o GitHub. Cada cambio se guarda al momento y aparece solo en los demás dispositivos abiertos; sin conexión se sigue trabajando y se sube al volver la red. La primera vez que se entra, la app ofrece subir los movimientos que ya hubiera en ese navegador. Al cerrar sesión se borra la copia local de la cuenta.
- Tema claro y oscuro, diseño adaptable a móvil y atajo **N** para un movimiento nuevo.

Los importes se guardan como **céntimos enteros**, así que no hay errores de redondeo. Se aceptan formatos como `49,90`, `1.234,56` o `49.90`.

## Estructura

```
index.html            Página única con todas las vistas y los diálogos
assets/css/app.css    Estilos (variables de tema claro/oscuro)
assets/js/app.js      Lógica: estado, cálculos, render y eventos
assets/js/cloud.js    Inicio de sesión y sincronización con Firebase
assets/js/firebase-config.js   Configuración pública del proyecto de Firebase
firestore.rules       Reglas de seguridad de Firestore (cada usuario solo ve lo suyo)
assets/fonts/         Instrument Sans e Instrument Serif (OFL, autoalojadas)
favicon.svg
```

## Activar el inicio de sesión (Firebase)

Mientras `assets/js/firebase-config.js` esté vacío, la app funciona solo en modo local y el diálogo de cuenta lo indica.

1. Crea un proyecto en la [consola de Firebase](https://console.firebase.google.com/) (Analytics no hace falta).
2. **Authentication → Sign-in method**: activa los proveedores que quieras.
   - **Google**: basta con activarlo.
   - **Microsoft**: registra una app en [Azure / Entra ID](https://portal.azure.com/) (cuentas personales y de organización), con la *redirect URI* que te muestra Firebase, y copia el *Application ID* y el *secret*.
   - **GitHub**: crea una OAuth App en GitHub → Settings → Developer settings, con la *callback URL* que te muestra Firebase, y copia el *Client ID* y el *secret*.
3. **Authentication → Settings → Authorized domains**: añade el dominio donde publiques la web (por ejemplo `aarpol.github.io` o tu dominio propio). `localhost` ya viene incluido.
4. **Firestore Database → Crear base de datos** (modo producción, la región más cercana). En la pestaña **Reglas** pega el contenido de `firestore.rules` y publica.
5. **Configuración del proyecto → Tus apps → Web (`</>`)**: registra una app y copia `apiKey`, `authDomain`, `projectId` y `appId` en `assets/js/firebase-config.js`.

Estos valores no son secretos (Firebase los diseña para ir en el código del navegador); lo que protege los datos son las reglas de Firestore, que solo dejan a cada usuario leer y escribir en `users/{su uid}`, y la lista de dominios autorizados.

Datos en Firestore: `users/{uid}` (moneda), `users/{uid}/txs/{id}` (un documento por movimiento) y `users/{uid}/categories/{id}`. Al ser un documento por movimiento, dos dispositivos pueden editar a la vez sin pisarse, salvo que cambien el mismo movimiento (gana el último).

## Uso

Publícalo en cualquier hosting estático (GitHub Pages, Netlify, IONOS…). Para probarlo en local hace falta un servidor (los módulos de JavaScript no cargan desde `file://`):

```sh
python3 -m http.server 8000
# http://localhost:8000
```

> Sin sesión, los datos se quedan en el navegador y en el dominio donde abras la app: si borras los datos del navegador se pierden. Inicia sesión o descarga una copia desde **Datos** de vez en cuando.
