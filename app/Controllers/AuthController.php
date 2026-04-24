<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/AuthModel.php';

class AuthController extends Controller
{
    private AuthModel $authModel;

    public function __construct()
    {
        $this->authModel = new AuthModel();
    }

    /** GET /login */
    public function showLogin(): void
    {
        $this->view('auth/login', [
            'title' => 'Login',
            'error' => isset($_GET['error']),
        ]);
    }

    /** POST /login */
    public function processLogin(): void
    {
        $username = trim((string) filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS));
        $password = trim((string) filter_input(INPUT_POST, 'password', FILTER_DEFAULT));

        if ($this->authModel->attempt($username, $password)) {
            $this->authModel->login($username);

            $redirect = $_SESSION['redirect'] ?? '/';
            unset($_SESSION['redirect']);
            $this->redirect($redirect);
        } else {
            $this->redirect('/login?error=1');
        }
    }

    /** GET /logout */
    public function logout(): void
    {
        $this->authModel->logout();
        $this->redirect('/');
    }
}
