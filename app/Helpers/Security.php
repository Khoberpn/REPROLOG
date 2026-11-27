<?php
declare(strict_types=1);

namespace Reprolog\Helpers;

/**
 * Security helper suite providing CSRF protection, secure sessions,
 * and HTTP response hardening.
 */
class Security
{
    private static ?array $config = null;

    public static function init(array $config): void
    {
        self::$config = $config;

        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.cookie_httponly', '1');
            ini_set('session.cookie_samesite', 'Lax');
            ini_set('session.gc_maxlifetime', (string)($config['security']['session_lifetime'] ?? 86400));
            session_start();
        }
    }

    public static function applySecurityHeaders(): void
    {
        if (!headers_sent()) {
            header('X-Content-Type-Options: nosniff');
            header('X-Frame-Options: SAMEORIGIN');
            header('X-XSS-Protection: 1; mode=block');
            header('Referrer-Policy: strict-origin-when-cross-origin');
            header('Content-Security-Policy: default-src \'self\'; script-src \'self\' \'unsafe-inline\'; style-src \'self\' \'unsafe-inline\'; img-src \'self\' data:; font-src \'self\';');
        }
    }

    public static function generateCsrfToken(): string
    {
        if (empty($_SESSION['_reprolog_csrf_token'])) {
            $_SESSION['_reprolog_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_reprolog_csrf_token'];
    }

    public static function validateCsrfToken(?string $token): bool
    {
        if (empty($token) || empty($_SESSION['_reprolog_csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['_reprolog_csrf_token'], $token);
    }

    public static function escape(?string $value): string
    {
        if ($value === null) {
            return '';
        }
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function sanitizeSlug(string $title): string
    {
        $slug = strtolower(trim($title));
        $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
        return trim($slug ?? '', '-');
    }
}
