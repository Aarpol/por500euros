<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Repositories\AdminRepository;

final class AuthController
{
    public function loginForm(): void
    {
        if (is_admin()) {
            redirect('/admin/panel');
        }

        view('admin/login', [
            'title' => 'Acceso — por500euros',
        ], '');
    }

    public function login(): void
    {
        $email = mb_strtolower((string) input('email'));
        $password = (string) input('password');

        $attempts = array_values(array_filter(
            $_SESSION['login_attempts'] ?? [],
            static fn (int $time): bool => $time > time() - 900
        ));

        if (count($attempts) >= 6) {
            flash('error', 'Demasiados intentos. Espera unos minutos antes de volver a probar.');
            redirect('/admin');
        }

        $repo = new AdminRepository();
        $admin = $repo->findByEmail($email);

        if ($admin === null || !password_verify($password, (string) $admin['password_hash'])) {
            $attempts[] = time();
            $_SESSION['login_attempts'] = $attempts;
            flash('error', 'Email o contraseña incorrectos.');
            redirect('/admin');
        }

        unset($_SESSION['login_attempts']);
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        csrf_token();
        $_SESSION['created_at'] = time();
        $repo->touchLogin((int) $admin['id']);

        if ((int) $admin['must_change_password'] === 1) {
            flash('info', 'Por seguridad, cambia la contraseña inicial antes de continuar.');
            redirect('/admin/cuenta');
        }

        flash('success', 'Bienvenido de nuevo.');
        redirect('/admin/panel');
    }

    public function logout(): void
    {
        unset($_SESSION['admin_id']);
        session_regenerate_id(true);
        flash('success', 'Sesión cerrada.');
        redirect('/admin');
    }

    public function account(): void
    {
        require_admin();
        $admin = current_admin();

        view('admin/account', [
            'title' => 'Mi cuenta — por500euros',
            'admin' => $admin,
        ]);
    }

    public function updatePassword(): void
    {
        require_admin();
        $admin = current_admin();
        $current = (string) input('current_password');
        $new = (string) input('new_password');
        $confirm = (string) input('new_password_confirm');

        $errors = [];
        if (!password_verify($current, (string) $admin['password_hash'])) {
            $errors['current_password'] = 'La contraseña actual no es correcta.';
        }
        if (mb_strlen($new) < 10) {
            $errors['new_password'] = 'La nueva contraseña debe tener al menos 10 caracteres.';
        }
        if ($new !== $confirm) {
            $errors['new_password_confirm'] = 'Las contraseñas no coinciden.';
        }

        if ($errors !== []) {
            set_errors($errors);
            flash('error', 'Revisa los campos de contraseña.');
            redirect('/admin/cuenta');
        }

        (new AdminRepository())->updatePassword((int) $admin['id'], password_hash($new, PASSWORD_DEFAULT));
        flash('success', 'Contraseña actualizada.');
        redirect('/admin/panel');
    }
}
