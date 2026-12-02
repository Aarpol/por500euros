<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Repositories\AdminRepository;

final class MessageController
{
    public function index(): void
    {
        require_admin();
        $repo = new AdminRepository();

        view('admin/messages', [
            'title' => 'Mensajes — por500euros',
            'messages' => $repo->messages(),
            'subscribers' => $repo->subscribers(),
            'unread' => $repo->unreadMessageCount(),
        ]);
    }

    public function toggleRead(string $id): void
    {
        require_admin();
        $read = (string) input('read', '1') === '1';
        (new AdminRepository())->markMessageRead((int) $id, $read);
        redirect('/admin/mensajes');
    }

    public function delete(string $id): void
    {
        require_admin();
        (new AdminRepository())->deleteMessage((int) $id);
        flash('success', 'Mensaje eliminado.');
        redirect('/admin/mensajes');
    }
}
