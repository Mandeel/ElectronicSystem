<?php

namespace App\Core;

class Auth
{
    public static function userCount(): int
    {
        $stmt = Database::conn()->query('SELECT COUNT(*) FROM users');
        return (int) $stmt->fetchColumn();
    }

    public static function createFirstUser(string $username, string $password): void
    {
        $stmt = Database::conn()->prepare(
            'INSERT INTO users (username, password_hash) VALUES (?, ?)'
        );
        $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
    }

    public static function attempt(string $username, string $password): bool
    {
        $stmt = Database::conn()->prepare('SELECT id, password_hash FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $username;

        return true;
    }

    public static function username(): ?string
    {
        return $_SESSION['username'] ?? null;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    /** Sends the visitor to /setup.php or /login.php when needed, otherwise returns silently. */
    public static function requireLogin(): void
    {
        $base = Config::get('base_url');

        if (self::userCount() === 0) {
            header('Location: ' . $base . '/setup.php');
            exit;
        }

        if (empty($_SESSION['user_id'])) {
            header('Location: ' . $base . '/login.php');
            exit;
        }
    }
}
