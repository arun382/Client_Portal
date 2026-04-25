<?php

declare(strict_types=1);

class AuthController
{
    public function showLogin(): void
    {
        if (is_logged_in()) {
            redirect('dashboard');
        }

        render('auth/login', ['title' => 'Login']);
    }

    public function login(): void
    {
        verify_csrf();
        $email = clean_string($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $user = (new User())->findActiveByEmail($email);

        if (!$user || !verify_password($password, $user['password_hash'])) {
            flash('Invalid login credentials.', 'red darken-2');
            redirect('login');
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['tenant_id'] = (int) $user['tenant_id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        flash('Welcome back, ' . $user['name'] . '.');
        redirect('dashboard');
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
        }
        session_destroy();
        session_start();
        flash('You have been logged out.');
        redirect('login');
    }
}

