<?php

declare(strict_types=1);

use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\MessageController;
use App\Controllers\Admin\OrderController as AdminOrderController;
use App\Controllers\Admin\ProductController as AdminProductController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\ContactController;
use App\Controllers\HomeController;
use App\Controllers\NewsletterController;
use App\Controllers\OrderController;
use App\Controllers\PageController;
use App\Controllers\ProductController;
use App\Controllers\ShopController;
use App\Controllers\SitemapController;
use App\Router;

require dirname(__DIR__) . '/app/bootstrap.php';

$router = new Router();

// Protección CSRF global para cualquier POST.
if (is_post() && !csrf_valid(csrf_from_request())) {
    http_response_code(419);
    view('pages/404', [
        'title' => 'Sesión caducada',
        'message' => 'Tu sesión ha caducado por seguridad. Vuelve atrás, recarga la página e inténtalo de nuevo.',
        'code' => '419',
    ]);
    exit;
}

// Tienda
$router->get('/', [HomeController::class, 'index']);
$router->get('/tienda', [ShopController::class, 'index']);
$router->get('/producto/{slug}', [ProductController::class, 'show']);

// Carrito
$router->get('/carrito', [CartController::class, 'index']);
$router->post('/carrito/anadir', [CartController::class, 'add']);
$router->post('/carrito/actualizar', [CartController::class, 'update']);
$router->post('/carrito/eliminar', [CartController::class, 'remove']);
$router->get('/api/carrito', [CartController::class, 'api']);

// Compra
$router->get('/checkout', [CheckoutController::class, 'index']);
$router->post('/checkout', [CheckoutController::class, 'store']);
$router->get('/pedido/{number}', [OrderController::class, 'show']);

// Contenido
$router->get('/concepto', [PageController::class, 'concepto']);
$router->get('/contacto', [ContactController::class, 'index']);
$router->post('/contacto', [ContactController::class, 'store']);
$router->post('/newsletter', [NewsletterController::class, 'store']);
$router->get('/aviso-legal', [PageController::class, 'avisoLegal']);
$router->get('/privacidad', [PageController::class, 'privacidad']);
$router->get('/cookies', [PageController::class, 'cookies']);
$router->get('/envios-devoluciones', [PageController::class, 'envios']);
$router->get('/condiciones', [PageController::class, 'condiciones']);
$router->get('/sitemap.xml', [SitemapController::class, 'index']);

// Panel de administración
$router->get('/admin', [AuthController::class, 'loginForm']);
$router->post('/admin/login', [AuthController::class, 'login']);
$router->post('/admin/logout', [AuthController::class, 'logout']);
$router->get('/admin/cuenta', [AuthController::class, 'account']);
$router->post('/admin/cuenta', [AuthController::class, 'updatePassword']);
$router->get('/admin/panel', [DashboardController::class, 'index']);
$router->get('/admin/productos', [AdminProductController::class, 'index']);
$router->get('/admin/productos/nuevo', [AdminProductController::class, 'create']);
$router->get('/admin/productos/{id}/editar', [AdminProductController::class, 'edit']);
$router->post('/admin/productos/guardar', [AdminProductController::class, 'save']);
$router->post('/admin/productos/{id}/eliminar', [AdminProductController::class, 'delete']);
$router->get('/admin/pedidos', [AdminOrderController::class, 'index']);
$router->get('/admin/pedidos/{id}', [AdminOrderController::class, 'show']);
$router->post('/admin/pedidos/{id}/estado', [AdminOrderController::class, 'updateStatus']);
$router->get('/admin/mensajes', [MessageController::class, 'index']);
$router->post('/admin/mensajes/{id}/leido', [MessageController::class, 'toggleRead']);
$router->post('/admin/mensajes/{id}/eliminar', [MessageController::class, 'delete']);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
