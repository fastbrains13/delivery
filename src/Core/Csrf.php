<?php
declare(strict_types=1);
namespace App\Core;

final class Csrf
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
        }
        if (!isset($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(16));
        }
    }

    public static function token(): string
    {
        self::start();
        return $_SESSION['_csrf_token'];
    }

    public static function input(): string
    {
        return '<input type="hidden" name="_csrf" value="'.htmlspecialchars(self::token(), ENT_QUOTES).'">';
    }

    public static function check(?string $token): bool
    {
        self::start();
        return hash_equals($_SESSION['_csrf_token'] ?? '', (string)$token);
    }
}
