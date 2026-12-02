<?php

declare(strict_types=1);

namespace App\Controllers;

final class PageController
{
    public function concepto(): void
    {
        view('pages/concept', [
            'title' => 'La idea — por500euros',
            'meta_description' => 'Una tienda pequeña a propósito: seis objetos seleccionados, un único precio de 500 € y nada de ruido.',
            'body_class' => 'concept-page',
            'canonical' => url('/concepto'),
        ]);
    }

    public function avisoLegal(): void
    {
        $this->legal('aviso-legal');
    }

    public function privacidad(): void
    {
        $this->legal('privacidad');
    }

    public function cookies(): void
    {
        $this->legal('cookies');
    }

    public function envios(): void
    {
        $this->legal('envios-devoluciones');
    }

    public function condiciones(): void
    {
        $this->legal('condiciones');
    }

    private function legal(string $slug): void
    {
        $pages = require APP_PATH . '/Content/pages.php';
        $page = $pages[$slug] ?? null;

        if ($page === null) {
            http_response_code(404);
            view('pages/404', ['title' => 'Página no encontrada']);
            return;
        }

        view('pages/legal', [
            'title' => $page['title'] . ' — por500euros',
            'meta_description' => $page['description'],
            'body_class' => 'legal-page',
            'page' => $page,
            'canonical' => url('/' . $slug),
            'noindex' => false,
        ]);
    }
}
