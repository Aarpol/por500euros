<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\AdminRepository;

final class ContactController
{
    public function index(): void
    {
        view('pages/contact', [
            'title' => 'Contacto — por500euros',
            'meta_description' => 'Escríbenos: dudas sobre una pieza, envíos o devoluciones. Respondemos en menos de 24 h laborables.',
            'body_class' => 'contact-page',
            'canonical' => url('/contacto'),
        ]);
    }

    public function store(): void
    {
        $data = [
            'name' => input('name'),
            'email' => mb_strtolower((string) input('email')),
            'subject' => input('subject'),
            'body' => input('body'),
        ];

        if ((string) input('website') !== '') {
            flash('success', 'Mensaje recibido. Te responderemos muy pronto.');
            redirect('/contacto');
        }

        $errors = [];
        if (mb_strlen($data['name']) < 2) {
            $errors['name'] = 'Escribe tu nombre.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'El email no es válido.';
        }
        if (mb_strlen($data['body']) < 20) {
            $errors['body'] = 'Cuéntanos un poco más (mínimo 20 caracteres).';
        }

        if ($errors !== []) {
            set_errors($errors, $data);
            flash('error', 'Revisa los campos marcados.');
            redirect('/contacto');
        }

        (new AdminRepository())->createMessage($data);
        flash('success', 'Mensaje recibido. Te responderemos en menos de 24 h laborables.');

        redirect('/contacto');
    }
}
