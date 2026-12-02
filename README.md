# alcéntimo

Gestor de finanzas personales en español. Es una sola página estática (HTML, CSS y JavaScript sin dependencias ni paso de compilación) que guarda todos los datos en el `localStorage` del navegador: no hay servidor, cuentas ni base de datos.

## Qué hace

- **Resumen mensual**: saldo acumulado (y el saldo previsto si se liquida todo lo pendiente), ingresos y gastos del mes, ahorro y tasa de ahorro frente al mes anterior. Incluye un gráfico de los últimos seis meses (con tooltip y vista de tabla), el gasto por categoría con su presupuesto y los últimos movimientos. Se cambia de mes con los botones o con las flechas ← →.
- **Movimientos**: alta, edición y borrado de ingresos y gastos con importe, fecha, concepto, categoría, contraparte, método de pago, estado y notas.
  - Estado *cobrado/pagado* o *pendiente* con fecha de vencimiento; lo pendiente que ya ha vencido se marca como **vencido**.
  - Un clic en el estado lo cambia. **↻** copia el movimiento al mes siguiente como pendiente (para recibos o nóminas fijas).
  - Filtros por texto, mes, tipo, estado y categoría, con totales del conjunto filtrado.
  - Se puede deshacer un borrado.
- **Categorías** de gasto y de ingreso, con color y presupuesto mensual opcional. Se empieza con 11 categorías habituales.
- **Datos**: copia de seguridad en JSON (descargar y restaurar), exportación a CSV compatible con Excel (`;`, UTF‑8 con BOM, protegido contra inyección de fórmulas), moneda, datos de ejemplo y borrado total.
- Tema claro y oscuro, diseño adaptable a móvil y atajo **N** para un movimiento nuevo.

Los importes se guardan como **céntimos enteros**, así que no hay errores de redondeo. Se aceptan formatos como `49,90`, `1.234,56` o `49.90`.

## Estructura

```
index.html            Página única con todas las vistas y los diálogos
assets/css/app.css    Estilos (variables de tema claro/oscuro)
assets/js/app.js      Lógica: estado, cálculos, render y eventos
assets/fonts/         Instrument Sans e Instrument Serif (OFL, autoalojadas)
favicon.svg
```

## Uso

Abre `index.html` en el navegador o publícalo en cualquier hosting estático (GitHub Pages, Netlify, IONOS…). Para probarlo en local con un servidor:

```sh
python3 -m http.server 8000
# http://localhost:8000
```

> Los datos se quedan en el navegador y en el dominio donde abras la app. Si borras los datos del navegador se pierden, así que descarga una copia desde **Datos** de vez en cuando.
