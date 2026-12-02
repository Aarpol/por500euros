# alcéntimo

Aplicación web en español para gestionar **gastos y cobros** personales o de autónomo. PHP 8 sin framework ni dependencias de Composer. Conserva el diseño editorial original (Instrument Sans/Serif, papel y tinta, acento naranja, modo claro/oscuro).

Funciona con **MySQL/MariaDB en producción** (IONOS) y con **SQLite en local**, sin cambiar el código.

---

## 1. Qué incluye

**Web pública**

- Portada con hero, funciones, idea, cómo funciona, preguntas frecuentes y llamada a crear cuenta.
- Registro y acceso con sesión, CSRF, honeypot antispam y límite de intentos (6 / 15 min).
- Aviso legal, privacidad y cookies adaptados al servicio. `sitemap.xml` y `robots.txt`.

**Aplicación** (`/app`, requiere sesión; cada usuario solo ve sus datos)

- **Resumen mensual**: cobrado, pagado, ahorro del mes (con comparación frente al mes anterior), saldo acumulado, lo que te deben y lo que debes, previsión si todo se liquida, gráfico de seis meses, reparto por categoría con presupuestos y movimientos del mes. Se navega mes a mes.
- **Movimientos**: alta, edición y borrado de gastos y cobros con importe, concepto, fecha, categoría, contraparte, método de pago y notas.
  - Estado *pagado/cobrado* o *pendiente* con fecha de vencimiento; los pendientes pasados aparecen como **vencidos**.
  - Un clic en el estado lo marca como liquidado (o lo devuelve a pendiente).
  - **Repetir el mes siguiente**: copia recibos o nóminas fijas como pendiente.
  - Filtros por tipo, estado, mes, categoría y búsqueda de texto, con totales del conjunto filtrado y paginación.
  - **Exportación CSV** (separador `;`, compatible con Excel) de lo que tengas filtrado.
- **Categorías** propias de gasto y de cobro, con color y presupuesto mensual opcional (el resumen avisa al superarlo). Cada cuenta nueva empieza con 13 categorías habituales.
- **Mi cuenta**: cambiar nombre, email y contraseña, y borrar la cuenta con todos sus datos.

**Detalles técnicos**

- Importes guardados en **céntimos** (enteros): no hay errores de redondeo. Acepta `49,90`, `1.234,56` o `49.90`.
- Consultas preparadas, escapado de salida, cookies `HttpOnly`/`SameSite=Lax`, contraseñas con `password_hash`.
- El CSV neutraliza celdas que empiezan por `=`, `+`, `-` o `@` (inyección de fórmulas).
- Sin JavaScript obligatorio: el JS solo mejora (tipo de movimiento, categorías filtradas, tema, menú).

---

## 2. Estructura

```
app/
├── Controllers/
│   ├── AuthController.php        Registro, acceso y salida
│   ├── HomeController.php        Portada
│   ├── PageController.php        Páginas legales
│   ├── SitemapController.php
│   └── Finance/                  Resumen, movimientos, categorías y cuenta
├── Repositories/                 UserRepository, CategoryRepository, TransactionRepository
├── Views/
│   ├── layout.php, partials/     Web pública (cabecera, pie, logotipo, avisos)
│   ├── pages/                    Portada, legales, 404
│   ├── auth/                     Entrar y crear cuenta
│   └── finance/                  Layout de la app y sus pantallas
├── Content/pages.php             Textos legales
├── bootstrap.php, helpers.php, Database.php, Router.php
database/
├── schema_mysql.sql              Producción
└── schema_sqlite.sql             Desarrollo
public/                           ← carpeta que debe servir el dominio
storage/                          Base SQLite local y logs (no se suben)
```

---

## 3. Instalación local (SQLite)

Requisitos: PHP 8.1+ con `pdo_sqlite`, `mbstring` y `session`.

```bash
cp .env.example .env
# En .env:  APP_URL="http://localhost:8000"  APP_ENV="local"  APP_DEBUG="true"
#           DB_DRIVER="sqlite"  DB_SQLITE_PATH="storage/database.sqlite"

sqlite3 storage/database.sqlite < database/schema_sqlite.sql

php -S 127.0.0.1:8000 -t public public/router.php
```

Abre `http://localhost:8000`, pulsa **Crear cuenta** y empieza a apuntar.

> La base de datos de la antigua tienda se ha guardado como `storage/database.tienda-backup.sqlite` (no se sube al repositorio).

---

## 4. Publicación en IONOS

1. Crea una base de datos MySQL/MariaDB y anota host, nombre, usuario y contraseña.
2. En **phpMyAdmin**, importa `database/schema_mysql.sql`. No hay seed: cada usuario recibe sus categorías al registrarse.
3. Sube el proyecto y apunta el dominio a la carpeta `public/` (si no es posible, el `.htaccess` de la raíz redirige a `public/` y bloquea `app/`, `database/`, `storage/` y `.env`).
4. Crea `.env` en el servidor a partir de `.env.example`:

```dotenv
APP_NAME="alcéntimo"
APP_URL="https://tudominio.com"
APP_ENV="production"
APP_DEBUG="false"
DB_DRIVER="mysql"
DB_HOST="dbXXXXXX.hosting-data.io"
DB_NAME="dbsXXXXXX"
DB_USER="dbuXXXXXX"
DB_PASS="TU_CONTRASEÑA"
ALLOW_REGISTRATION="true"
CONTACT_EMAIL="hola@tudominio.com"
COMPANY_NAME="Tu nombre o razón social"
COMPANY_NIF="..."
COMPANY_ADDRESS="..."
```

5. Da permiso de escritura a `storage/logs/`.
6. Activa el SSL de IONOS y descomenta la redirección HTTPS de `public/.htaccess`.
7. Actualiza la URL del sitemap en `public/robots.txt`.

**¿Uso solo personal?** Crea tu cuenta y después pon `ALLOW_REGISTRATION="false"`: nadie más podrá registrarse.

> GitHub Pages solo sirve archivos estáticos: esta aplicación necesita PHP y base de datos, así que debe alojarse en un hosting con PHP (IONOS u otro).

---

## 5. Rutas

| Ruta | Descripción |
| --- | --- |
| `/` | Portada |
| `/registro`, `/entrar`, `/salir` (POST) | Cuenta y sesión |
| `/app` | Resumen (`?mes=AAAA-MM`) |
| `/app/movimientos` | Lista con filtros `tipo`, `estado` (`pendiente`, `liquidado`, `vencido`), `mes`, `categoria`, `q`, `pagina` |
| `/app/movimientos/nuevo?tipo=gasto\|cobro` | Nuevo movimiento |
| `/app/movimientos/{id}/editar` | Editar |
| `/app/movimientos/exportar` | CSV con los mismos filtros |
| `/app/categorias` | Categorías y presupuestos |
| `/app/cuenta` | Datos, contraseña y borrado de cuenta |
| `/aviso-legal`, `/privacidad`, `/cookies` | Legales |

---

## 6. Personalización

- **Nombre y logotipo**: `APP_NAME` en `.env` y el logotipo tipográfico en `app/Views/partials/brand.php` (y en `app/Views/finance/layout.php` para la barra lateral).
- **Colores y tipografía**: variables CSS al inicio de `public/assets/css/app.css`. Los componentes de la app están al final del archivo, en la sección «FINANZAS».
- **Categorías iniciales**: `UserRepository::DEFAULT_CATEGORIES`.
- **Métodos de pago y paleta de colores**: `payment_methods()` y `category_palette()` en `app/helpers.php`.
- **Textos legales**: `app/Content/pages.php` (revísalos con un profesional antes de abrir el servicio al público).

---

## 7. Problemas frecuentes

- **Error 500**: activa `APP_DEBUG="true"` temporalmente y revisa `storage/logs/app.log` (versión de PHP, extensión o credenciales).
- **Error 419 «Sesión caducada»**: la cookie de sesión no se guarda. Revisa que `APP_URL` coincida con el dominio y no mezcles HTTP y HTTPS.
- **«No such table: users»**: falta importar el esquema de `database/`.

---

## 8. Créditos

- Tipografías **Instrument Sans** e **Instrument Serif**, SIL Open Font License.
- Fotografía `concepto.jpg`: Pexels, licencia de uso comercial.
