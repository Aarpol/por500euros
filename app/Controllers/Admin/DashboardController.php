<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Repositories\AdminRepository;
use App\Repositories\CatalogRepository;
use App\Repositories\OrderRepository;

final class DashboardController
{
    public function index(): void
    {
        require_admin();

        $orders = new OrderRepository();
        $catalog = new CatalogRepository();
        $admin = new AdminRepository();

        view('admin/dashboard', [
            'title' => 'Resumen — por500euros',
            'stats' => $orders->stats(),
            'recent' => $orders->recent(6),
            'low_stock' => $catalog->lowStock(2),
            'product_count' => $catalog->countActive(),
            'unread' => $admin->unreadMessageCount(),
            'subscribers' => $admin->subscriberCount(),
        ]);
    }
}
