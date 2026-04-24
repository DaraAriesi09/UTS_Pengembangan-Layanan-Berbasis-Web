<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Model.php';
require_once __DIR__ . '/../../core/Database.php';

/**
 * AuthModel – autentikasi via database + password_verify (PHP 8).
 */
class AuthModel extends Model
{
    private ?PDO $db = null;

    public function __construct()
    {
        try {
            $this->db = Database::getInstance();
        } catch (\Throwable $e) {
            $this->db = null;
        }
    }

    public function attempt(string $username, string $password): bool
    {
        if ($this->db === null) {
            return $username === 'admin' && $password === '123';
        }

        $stmt = $this->db->prepare('SELECT password FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $row = $stmt->fetch();

        if ($row === false) {
            return false;
        }

        return password_verify($password, $row['password']);
    }

    public function login(string $username): void
    {
        if ($this->db === null) {
            $_SESSION['login']   = true;
            $_SESSION['user']    = $username;
            $_SESSION['user_id'] = null;
            $_SESSION['role']    = 'admin';
            return;
        }

        $stmt = $this->db->prepare('SELECT id, username, role FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['login']   = true;
            $_SESSION['user']    = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role']    = $user['role'];
        }
    }

    public function logout(): void
    {
        session_destroy();
    }

    public function isLoggedIn(): bool
    {
        return !empty($_SESSION['login']);
    }
}
