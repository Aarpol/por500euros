<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\AdminRepository;

final class NewsletterController
{
    public function store(): void
    {
        $email = mb_strtolower((string) input('email'));

        if ((string) input('website') !== '') {
            flash('success', 'Gracias. Te avisaremos de la próxima selección.');
            redirect('/');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'El email no es válido.');
            back('/');
        }

        $created = (new AdminRepository())->subscribe($email);
        flash(
            'success',
            $created
                ? 'Dentro. Te avisaremos cuando llegue la próxima selección.'
                : 'Ya estabas en la lista. No te escribiremos dos veces.'
        );

        back('/');
    }
}
