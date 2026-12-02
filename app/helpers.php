<?php

declare(strict_types=1);

use App\Database;

/**
 * Carga un fichero .env sencillo (KEY=value) sin dependencias externas.
 */
function load_env(string $file, bool $override = false): void
{
    if (!is_file($file)) {
        return;
    }

    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        if (strlen($value) >= 2
            && (($value[0] === '"' && str_ends_with($value, '"'))
                || ($value[0] === "'" && str_ends_with($value, "'")))) {
            $value = substr($value, 1, -1);
        }

        if (!$override && (getenv($key) !== false || isset($_ENV[$key]))) {
            continue;
        }

        putenv($key . '=' . $value);
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

function env(string $key, mixed $default = null): mixed
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }

    return match (strtolower($value)) {
        'true', '(true)' => true,
        'false', '(false)' => false,
        'null', '(null)' => null,
        default => $value,
    };
}

function config(string $key, mixed $default = null): mixed
{
    static $config = null;

    if ($config === null) {
        $config = [
            'name' => env('APP_NAME', 'por500euros'),
            'url' => rtrim((string) env('APP_URL', 'https://por500euros.com'), '/'),
            'env' => env('APP_ENV', 'production'),
            'contact_email' => env('CONTACT_EMAIL', 'hola@por500euros.com'),
            'free_shipping' => env('FREE_SHIPPING', true),
            'currency' => 'EUR',
            'company_name' => env('COMPANY_NAME', '[Nombre o razón social]'),
            'company_nif' => env('COMPANY_NIF', '[NIF]'),
            'company_address' => env('COMPANY_ADDRESS', '[Dirección completa]'),
            'company_phone' => env('COMPANY_PHONE', ''),
            'bank_iban' => env('BANK_IBAN', ''),
            'bank_holder' => env('BANK_HOLDER', env('COMPANY_NAME', 'por500euros')),
        ];
    }

    return $config[$key] ?? $default;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = '/'): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }

    return '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $path = '/' . ltrim($path, '/');
    $file = PUBLIC_PATH . $path;
    $version = is_file($file) ? '?v=' . filemtime($file) : '';

    return $path . $version;
}

function redirect(string $location, int $status = 302): never
{
    header('Location: ' . $location, true, $status);
    exit;
}

function back(string $fallback = '/'): never
{
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $host = $_SERVER['HTTP_HOST'] ?? '';

    if ($referer !== '' && $host !== '') {
        $refererHost = parse_url($referer, PHP_URL_HOST);
        $ownHost = parse_url('http://' . $host, PHP_URL_HOST);
        if (is_string($refererHost) && is_string($ownHost) && strcasecmp($refererHost, $ownHost) === 0) {
            redirect($referer);
        }
    }

    redirect($fallback);
}

function money(int $cents): string
{
    $amount = $cents / 100;
    $decimals = $cents % 100 === 0 ? 0 : 2;

    return number_format($amount, $decimals, ',', '.') . ' €';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(?string $token): bool
{
    return is_string($token) && $token !== '' && hash_equals(csrf_token(), $token);
}

function flash(string $type, string $message): void
{
    $_SESSION['flashes'][] = ['type' => $type, 'message' => $message];
}

function flashes(): array
{
    $items = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);

    return $items;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['old'][$key] ?? $default;
}

function store_old(array $data): void
{
    unset($data['_token'], $data['password'], $data['password_confirm']);
    $_SESSION['old'] = $data;
}

function clear_old(): void
{
    unset($_SESSION['old']);
}

function errors(): array
{
    return $_SESSION['errors'] ?? [];
}

function set_errors(array $errors, array $old = []): void
{
    $_SESSION['errors'] = $errors;
    if ($old !== []) {
        store_old($old);
    }
}

function clear_errors(): void
{
    unset($_SESSION['errors'], $_SESSION['old']);
}

function view(string $template, array $data = [], string $layout = 'layout'): void
{
    $data['flashes'] = flashes();
    $data['errors'] = errors();
    $data['old'] = $_SESSION['old'] ?? [];
    clear_errors();

    extract($data, EXTR_SKIP);

    ob_start();
    require VIEW_PATH . '/' . $template . '.php';
    $content = (string) ob_get_clean();

    if ($layout === '') {
        echo $content;
        return;
    }

    require VIEW_PATH . '/' . $layout . '.php';
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function input(string $key, mixed $default = ''): mixed
{
    $value = $_POST[$key] ?? $default;

    return is_string($value) ? trim($value) : $value;
}

function q(string $key, mixed $default = ''): mixed
{
    $value = $_GET[$key] ?? $default;

    return is_string($value) ? trim($value) : $value;
}

function wants_json(): bool
{
    return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
        || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
}

function slugify(string $text): string
{
    $text = trim($text);
    if (function_exists('iconv')) {
        $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        if ($converted !== false) {
            $text = $converted;
        }
    } else {
        $text = strtr($text, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'ä' => 'a', 'ë' => 'e', 'ï' => 'i', 'ö' => 'o', 'ü' => 'u',
            'ñ' => 'n', 'ç' => 'c', 'Á' => 'a', 'É' => 'e', 'Í' => 'i',
            'Ó' => 'o', 'Ú' => 'u', 'Ñ' => 'n', 'Ç' => 'c', '€' => 'euro',
        ]);
    }
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';

    return trim($text, '-') ?: 'producto';
}

function db(): PDO
{
    return Database::connection();
}

function setting(string $key, mixed $default = null): mixed
{
    return config($key, $default);
}

function is_admin(): bool
{
    return !empty($_SESSION['admin_id']);
}

function current_admin(): ?array
{
    static $admin = null;
    if ($admin !== null || !is_admin()) {
        return $admin;
    }

    $stmt = db()->prepare('SELECT * FROM admin_users WHERE id = ? LIMIT 1');
    $stmt->execute([(int) $_SESSION['admin_id']]);
    $admin = $stmt->fetch() ?: null;

    return $admin;
}

function require_admin(): void
{
    if (!is_admin()) {
        flash('error', 'Inicia sesión para acceder al panel.');
        redirect('/admin');
    }

    $admin = current_admin();
    if ($admin !== null && (int) $admin['must_change_password'] === 1 && current_path() !== '/admin/cuenta') {
        flash('info', 'Cambia la contraseña inicial antes de continuar.');
        redirect('/admin/cuenta');
    }
}

function fecha_larga(?DateTimeInterface $date = null): string
{
    $date ??= new DateTimeImmutable('now');
    $dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
    $meses = [
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
        5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
        9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre',
    ];

    return sprintf(
        '%s, %d de %s de %d',
        $dias[(int) $date->format('w')],
        (int) $date->format('j'),
        $meses[(int) $date->format('n')],
        (int) $date->format('Y')
    );
}

function order_statuses(): array
{
    return [
        'pendiente' => 'Pendiente de pago',
        'pagado' => 'Pagado',
        'preparando' => 'Preparando',
        'enviado' => 'Enviado',
        'entregado' => 'Entregado',
        'cancelado' => 'Cancelado',
    ];
}

function order_status_label(string $status): string
{
    return order_statuses()[$status] ?? ucfirst($status);
}

function order_status_class(string $status): string
{
    return match ($status) {
        'pagado' => 'is-paid',
        'enviado' => 'is-shipped',
        'entregado' => 'is-done',
        'cancelado' => 'is-cancelled',
        default => 'is-pending',
    };
}

function safe_image(?string $path): string
{
    $path = trim((string) $path);
    if ($path === '') {
        return '/assets/img/placeholder.svg';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }

    return '/' . ltrim($path, '/');
}

function excerpt(string $text, int $limit = 120): string
{
    $text = trim(strip_tags($text));
    if (mb_strlen($text) <= $limit) {
        return $text;
    }

    return rtrim(mb_substr($text, 0, $limit - 1)) . '…';
}

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    return rtrim($path, '/') ?: '/';
}

function nav_active(string $path): string
{
    $current = current_path();

    return $current === $path || ($path !== '/' && str_starts_with($current, $path)) ? 'is-active' : '';
}

function csrf_from_request(): ?string
{
    return $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
}

/**
 * Iconos SVG inline (trazo, 24×24) sin dependencias externas.
 */
function icon(string $name, int $size = 20, string $class = ''): string
{
    $paths = [
        'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
        'arrow-left' => '<path d="M19 12H5m6 6-6-6 6-6"/>',
        'cart' => '<path d="M6 8h12l1 12H5L6 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'menu' => '<path d="M3 7h18M3 12h18M3 17h18"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        'moon' => '<path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5a8.5 8.5 0 1 0 11 11Z"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'minus' => '<path d="M5 12h14"/>',
        'trash' => '<path d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/>',
        'check' => '<path d="m4 12 5 5L20 6"/>',
        'truck' => '<path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="17.5" cy="18" r="2"/>',
        'shield' => '<path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>',
        'return' => '<path d="M3 9h11a5 5 0 0 1 0 10H8"/><path d="m7 5-4 4 4 4"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m16 16 5 5"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
        'lock' => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        'box' => '<path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5M12 21v-9"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        'chevron-right' => '<path d="m9 6 6 6-6 6"/>',
        'external' => '<path d="M14 4h6v6M20 4 10 14"/><path d="M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>',
        'spark' => '<path d="M12 2v20M2 12h20M5 5l14 14M19 5 5 19"/>',
        'pin' => '<path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
        'phone' => '<path d="M5 3h4l2 5-2.5 1.5a13 13 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2Z"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    ];

    $path = $paths[$name] ?? $paths['spark'];

    return '<svg class="icon ' . e($class) . '" width="' . $size . '" height="' . $size
        . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" '
        . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
        . $path . '</svg>';
}
