# por500euros.com

Tienda online en español construida en PHP 8 sin framework ni dependencias de Composer. Seis objetos seleccionados, un único precio de 500 €, diseño editorial, modo claro/oscuro y panel de administración propio.

La aplicación funciona con **MySQL/MariaDB en producción** (IONOS) y con **SQLite en local**, sin cambiar el código. Incluye catálogo, carrito, checkout, pedidos, mensajes de contacto, newsletter, páginas legales, sitemap y panel de administración.

---

## 1. Qué incluye

**Tienda pública**

- Home editorial con hero, selección, manifiesto, categorías, proceso y newsletter.
- Tienda con filtros por categoría, búsqueda y ordenación.
- Ficha de producto con galería, stock, detalles y productos relacionados.
- Carrito de sesión con drawer AJAX y alternativa sin JavaScript.
- Checkout con validación, protección CSRF, honeypot antispam y creación de pedido.
- Pago por **transferencia bancaria** o **contra reembolso** (sin pasarela de tarjeta).
- Confirmación de pedido con referencia `P5-…`, datos de envío e instrucciones de pago.
- Contacto, newsletter, aviso legal, privacidad, cookies, envíos/devoluciones y condiciones.
- SEO básico: títulos, metadescripciones, Open Graph, JSON-LD, canonical, `sitemap.xml` y `robots.txt`.
- Diseño responsive, accesible y con `prefers-reduced-motion`.

**Panel de administración** (`/admin`)

- Login con sesión, CSRF y límite de intentos.
- Cambio obligatorio de la contraseña inicial.
- Resumen con ingresos, pedidos, stock bajo, mensajes y suscriptores.
- CRUD de productos con subida de imagen o URL, stock, precio, destacado y visibilidad.
- Pedidos con filtros por estado, detalle, cambio de estado y devolución automática de stock al cancelar.
- Mensajes de contacto (leer, responder por email, eliminar).
- Lista de suscriptores de la newsletter.

**Stack**

- PHP 8.1+ (probado con PHP 8.5), PDO, sesiones nativas.
- MySQL 8 / MariaDB 10.6+ en producción; SQLite 3 en desarrollo.
- Apache con `mod_rewrite` y `.htaccess` (IONOS).
- CSS y JavaScript propios, sin frameworks. Tipografías Instrument Sans/Serif autoalojadas.

---

## 2. Estructura del proyecto

```
.
├── app/
│   ├── Controllers/           Controladores públicos y de administración
│   ├── Repositories/          Acceso a datos (catálogo, pedidos, admin)
│   ├── Views/                 Plantillas PHP
│   ├── Content/pages.php      Contenido de páginas legales
│   ├── bootstrap.php          Entorno, sesión, autoload y seguridad
│   ├── helpers.php            Utilidades, CSRF, vistas, formato
│   ├── Database.php           Conexión PDO (MySQL/SQLite)
│   ├── Router.php             Enrutador
│   └── Cart.php               Carrito de sesión
├── database/
│   ├── schema_mysql.sql       Esquema para producción
│   ├── schema_sqlite.sql      Esquema para desarrollo
│   └── seed.sql               Categorías, 6 productos y admin inicial
├── public/                    ← carpeta que debe servir el dominio
│   ├── assets/                CSS, JS, fuentes e imágenes
│   ├── uploads/               Imágenes subidas desde el panel
│   ├── index.php              Front controller
│   ├── router.php             Router para el servidor embebido de PHP
│   ├── .htaccess              Rewrites, caché y cabeceras
│   ├── favicon.svg
│   └── robots.txt
├── storage/
│   ├── database.sqlite        Base de datos local (no se sube)
│   └── logs/                  Errores de PHP
├── .env                       Configuración local (no se sube)
├── .env.example               Plantilla de configuración
├── .htaccess                  Fallback si el dominio apunta a la raíz
└── README.md
```

---

## 3. Requisitos

- PHP **8.1 o superior** con extensiones: `pdo`, `pdo_mysql`, `mbstring`, `json`, `fileinfo` y `session`.
- Para subir imágenes: permiso de escritura en `public/uploads/products`.
- MySQL 8 / MariaDB 10.6+ (IONOS) o SQLite 3 para local.
- Apache con `mod_rewrite`, `mod_headers` y `mod_deflate` (IONOS los incluye).

Comprueba la versión de PHP y las extensiones en el panel de IONOS antes de publicar.

---

## 4. Instalación local (SQLite)

Requisitos: PHP instalado en el sistema.

```bash
# 1. Configura el entorno local
cp .env.example .env
# Edita .env y usa:
#   APP_URL="http://localhost:8000"
#   APP_ENV="local"
#   APP_DEBUG="true"
#   DB_DRIVER="sqlite"
#   DB_SQLITE_PATH="storage/database.sqlite"

# 2. Crea la base de datos e importa el esquema y los datos iniciales
php -r '
$pdo = new PDO("sqlite:storage/database.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents("database/schema_sqlite.sql"));
$pdo->exec(file_get_contents("database/seed.sql"));
echo "Base de datos creada\n";
'

# 3. Arranca el servidor embebido
php -S 127.0.0.1:8000 -t public public/router.php
```

Abre `http://localhost:8000`.

También puedes importar el esquema con `sqlite3`:

```bash
sqlite3 storage/database.sqlite < database/schema_sqlite.sql
sqlite3 storage/database.sqlite < database/seed.sql
```

### Acceso inicial al panel

- URL: `http://localhost:8000/admin`
- Email: `admin@por500euros.com`
- Contraseña: `Por500-Inicial-2026`

El panel obliga a cambiar la contraseña en el primer acceso. **No publiques la tienda sin cambiarla.**

---

## 5. Publicación en IONOS

### 5.1. Crear la base de datos

1. Entra en el panel de IONOS.
2. Crea una base de datos MySQL/MariaDB y anota:
   - Host (a veces no es `localhost`, por ejemplo `db123456.hosting-data.io`).
   - Nombre de la base de datos.
   - Usuario y contraseña.
3. Abre **phpMyAdmin** desde IONOS.
4. Importa `database/schema_mysql.sql`.
5. Importa después `database/seed.sql`.

> El `seed.sql` crea las 3 categorías, los 6 productos y el usuario administrador inicial. No lo importes dos veces: las claves primarias chocarían.

### 5.2. Subir los archivos

**Opción recomendada: el dominio apunta a `/public`.**

1. Sube todo el proyecto por FTP/SFTP, fuera de la carpeta pública o a la carpeta del dominio.
2. En IONOS, configura el dominio `por500euros.com` para que su carpeta de destino sea la carpeta `public`.
3. Comprueba que `https://por500euros.com/` carga la tienda y que `https://por500euros.com/assets/css/app.css` responde.

**Opción alternativa: el hosting obliga a usar la raíz del dominio.**

1. Sube todo el proyecto a la raíz del dominio.
2. El archivo `.htaccess` de la raíz redirige las peticiones a `public/` y bloquea el acceso directo a `app/`, `database/`, `storage/` y `.env`.
3. Verifica que `https://por500euros.com/app/bootstrap.php` devuelve **403**, no el código.

### 5.3. Configurar `.env`

Copia `.env.example` a `.env` en el servidor y rellena los valores reales:

```dotenv
APP_NAME="por500euros"
APP_URL="https://por500euros.com"
APP_ENV="production"
APP_DEBUG="false"
APP_TIMEZONE="Europe/Madrid"

DB_DRIVER="mysql"
DB_HOST="dbXXXXXX.hosting-data.io"
DB_PORT="3306"
DB_NAME="dbsXXXXXX"
DB_USER="dbuXXXXXX"
DB_PASS="TU_CONTRASEÑA"

CONTACT_EMAIL="hola@por500euros.com"
FREE_SHIPPING="true"

COMPANY_NAME="Tu nombre o razón social"
COMPANY_NIF="B12345678"
COMPANY_ADDRESS="Calle, número, CP, ciudad"
COMPANY_PHONE="+34 ..."
BANK_IBAN="ES00 0000 0000 0000 0000 0000"
BANK_HOLDER="Titular de la cuenta"

MAIL_ENABLED="false"
MAIL_HOST=""
MAIL_PORT="587"
MAIL_USER=""
MAIL_PASS=""
MAIL_FROM="hola@por500euros.com"

STRIPE_SECRET_KEY=""
STRIPE_PUBLIC_KEY=""
```

Notas importantes:

- `APP_URL` debe ser la URL pública **sin barra final**.
- `APP_DEBUG="false"` en producción.
- Los datos `COMPANY_*` y `BANK_*` aparecen en las páginas legales y en la confirmación del pedido. **Rellénalos antes de abrir la tienda.**
- No subas el `.env` local. Crea uno nuevo en el servidor.
- Si cambias de configuración, guarda el archivo y recarga; no requiere reiniciar nada en hosting compartido.

### 5.4. Permisos

Da permiso de escritura a:

```text
storage/logs/
public/uploads/
public/uploads/products/
```

En IONOS suele bastar con permisos `755` para carpetas y `644` para archivos; si la subida de imágenes falla, usa `775` en `public/uploads/products`.

### 5.5. HTTPS

1. Activa el certificado SSL gratuito en IONOS.
2. Espera a que el certificado esté emitido.
3. Descomenta las reglas HTTPS de `public/.htaccess` si quieres forzar la redirección:

```apache
RewriteCond %{HTTPS} !=on
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

4. Comprueba que `https://por500euros.com/admin` carga sin avisos de certificado.

### 5.6. Primer acceso en producción

1. Abre `https://por500euros.com/admin`.
2. Entra con `admin@por500euros.com` / `Por500-Inicial-2026`.
3. El panel te llevará a **Mi cuenta**. Cambia la contraseña por una única de al menos 10 caracteres.
4. Revisa **Productos**, **Pedidos**, **Mensajes** y la tienda pública.
5. Haz una compra de prueba real (puedes cancelarla después desde el panel; el stock se devuelve automáticamente).

---

## 6. Cómo usar el panel

### Productos

- **Nuevo producto**: nombre, URL amigable, SKU, frase corta, descripción, detalles (uno por línea), galería (una URL por línea).
- **Publicación**: categoría, precio en euros (acepta `500` o `500,00`), precio anterior opcional, stock, destacado y visible.
- **Imagen principal**: sube JPG/PNG/WebP/AVIF (máx. 5 MB) o indica una URL/ruta. También puedes quitar la imagen actual.
- Los productos ocultos no aparecen en la tienda pero conservan su historial de pedidos.

### Pedidos

- Filtra por estado: pendiente, pagado, preparando, enviado, entregado, cancelado.
- Al cambiar a **cancelado**, el stock de los productos se devuelve automáticamente.
- El botón **Ver como cliente** abre la confirmación pública con su token de acceso.

### Mensajes y newsletter

- Los mensajes del formulario de contacto se guardan en la base de datos.
- Puedes marcarlos como leídos, responder por email o eliminarlos.
- Los suscriptores de la newsletter se listan en el mismo panel.

---

## 7. Pagos y correo

### Estado actual

La tienda **no cobra con tarjeta**. Al confirmar un pedido:

- se crea un pedido con estado `pendiente`,
- se descuenta el stock,
- se muestra una confirmación con instrucciones,
- el pedido aparece en el panel de administración.

Métodos disponibles:

1. **Transferencia bancaria**: se muestran IBAN, beneficiario, concepto e importe.
2. **Contra reembolso**: el cliente paga al repartidor.

### Correo

La aplicación **no envía emails automáticos** en esta versión. La confirmación se muestra en pantalla y el pedido queda guardado en el panel. Las variables `MAIL_*` están reservadas para conectar un SMTP (IONOS o externo) y añadir el envío de confirmaciones.

### Añadir una pasarela (Stripe, Redsys…)

Los puntos de extensión están preparados:

1. Crea la cuenta y configura las claves en `.env`.
2. En `app/Controllers/CheckoutController.php`, tras crear el pedido, redirige al checkout del proveedor.
3. Añade una ruta de webhook en `public/index.php` que actualice el pedido a `pagado`.
4. Guarda el identificador del pago en una columna nueva de `orders` si necesitas conciliación.
5. Nunca guardes datos de tarjeta en la base de datos.

---

## 8. Seguridad y mantenimiento

- Sesiones con cookies `HttpOnly`, `SameSite=Lax` y `Secure` automático bajo HTTPS.
- Token CSRF global en todos los formularios POST.
- Escapado de salida con `htmlspecialchars` en plantillas.
- Consultas preparadas en todos los repositorios.
- Honeypot antispam en checkout, contacto y newsletter.
- Límite de intentos de login (6 intentos / 15 minutos).
- Cabeceras `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` y `Permissions-Policy`.
- Acceso directo a `app/`, `database/`, `storage/` y `.env` bloqueado por `.htaccess`.

**Checklist antes de abrir**

- [ ] Contraseña de administración cambiada.
- [ ] `APP_DEBUG="false"` y `APP_ENV="production"`.
- [ ] Datos fiscales (`COMPANY_*`) y bancarios (`BANK_*`) completados.
- [ ] HTTPS activo y probado.
- [ ] Compra de prueba realizada y pedido visible en el panel.
- [ ] stock y precios revisados.
- [ ] Copia de seguridad inicial de la base de datos descargada.
- [ ] Imágenes propias o con licencia revisadas.
- [ ] Textos legales adaptados a la actividad real.

**Copias de seguridad**

- Exporta la base de datos desde phpMyAdmin al menos una vez por semana.
- Descarga periódicamente `public/uploads/products` (imágenes subidas).
- Guarda una copia de `.env` en un lugar seguro, nunca en el repositorio.

---

## 9. Rutas principales

| Ruta | Descripción |
| --- | --- |
| `/` | Home |
| `/tienda` | Catálogo con filtros, búsqueda y ordenación |
| `/producto/{slug}` | Ficha de producto |
| `/carrito` | Carrito |
| `/checkout` | Finalizar compra |
| `/pedido/{numero}?token=…` | Confirmación de pedido |
| `/concepto` | Manifiesto de la marca |
| `/contacto` | Formulario de contacto |
| `/aviso-legal`, `/privacidad`, `/cookies` | Páginas legales |
| `/envios-devoluciones`, `/condiciones` | Información comercial |
| `/sitemap.xml` | Sitemap dinámico |
| `/admin` | Acceso al panel |
| `/admin/panel` | Resumen |
| `/admin/productos` | Productos |
| `/admin/pedidos` | Pedidos |
| `/admin/mensajes` | Mensajes y suscriptores |
| `/admin/cuenta` | Cuenta y contraseña |

---

## 10. Personalización rápida

- **Colores y tipografía**: variables CSS al inicio de `public/assets/css/app.css`.
- **Contenido legal**: `app/Content/pages.php` y variables `COMPANY_*` / `BANK_*` del `.env`.
- **Textos de la home y páginas**: `app/Views/pages/`.
- **Productos**: desde el panel o editando `database/seed.sql` antes de la primera importación.
- **Imágenes**: `public/assets/img/products/`. Las actuales son fotografías de Pexels con licencia comercial; sustitúyelas por fotos propias cuando puedas.
- **Analítica**: añade el script antes de `</head>` en `app/Views/layout.php` y actualiza la política de cookies.

---

## 11. Problemas frecuentes

**La web carga sin estilos o las imágenes dan 404**

El dominio no está apuntando a `public/`. Revisa la carpeta de destino en IONOS o el `.htaccess` de la raíz.

**Error 500 al abrir la tienda**

Activa temporalmente `APP_DEBUG="true"` y revisa `storage/logs/app.log`. Suele ser la versión de PHP, una extensión que falta o credenciales de base de datos incorrectas.

**“No se pudo conectar con MySQL”**

Revisa `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS`. En IONOS el host no siempre es `localhost`.

**Error 419 “Sesión caducada”**

La cookie de sesión no se está guardando. Comprueba que la URL coincide con el dominio, que no hay mezcla HTTP/HTTPS y que el navegador acepta cookies.

**No se pueden subir imágenes**

Faltan permisos de escritura en `public/uploads/products` o el archivo supera 5 MB.

**El login redirige en bucle**

Comprueba que `APP_URL` no tenga barra final y que las cookies estén activas. Si el problema persiste, borra la cookie `por500_sid` y vuelve a entrar.

---

## 12. Licencia y créditos

- Código: uso privado del proyecto por500euros.com.
- Tipografías: **Instrument Sans** e **Instrument Serif**, SIL Open Font License.
- Fotografías de producto y concepto: Pexels, licencia de uso comercial sin atribución obligatoria. Sustitúyelas por material propio para la tienda definitiva.

Antes de publicar, revisa los textos legales con un profesional y adapta la información fiscal, de cookies y de protección de datos a la actividad real.
