<?php
declare(strict_types=1);

use Reprolog\Helpers\Security;

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return Security::escape($value);
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Security::generateCsrfToken();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        $token = csrf_token();
        return '<input type="hidden" name="_csrf_token" value="' . e($token) . '">';
    }
}

if (!function_exists('app_config')) {
    function app_config(?string $key = null, mixed $default = null): mixed
    {
        static $cfg = null;
        if ($cfg === null) {
            $cfg = require dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'app.php';
        }
        if ($key === null) {
            return $cfg;
        }

        $segments = explode('.', $key);
        $current = $cfg;
        foreach ($segments as $segment) {
            if (!is_array($current) || !array_key_exists($segment, $current)) {
                return $default;
            }
            $current = $current[$segment];
        }
        return $current;
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $base = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
        if ($base === '/' || $base === '.') {
            $base = '';
        }
        $path = '/' . ltrim($path, '/');
        return ($base . $path) === '' ? '/' : ($base . $path);
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('/assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('format_date')) {
    function format_date(?string $isoDate, string $format = 'M j, Y H:i T'): string
    {
        if (empty($isoDate)) {
            return '—';
        }
        try {
            $dt = new DateTimeImmutable($isoDate);
            return $dt->format($format);
        } catch (Exception) {
            return $isoDate;
        }
    }
}

if (!function_exists('truncate_hash')) {
    function truncate_hash(?string $hash, int $prefix = 8, int $suffix = 8): string
    {
        if (empty($hash)) {
            return '—';
        }
        $len = strlen($hash);
        if ($len <= ($prefix + $suffix + 3)) {
            return $hash;
        }
        return substr($hash, 0, $prefix) . '…' . substr($hash, -$suffix);
    }
}

if (!function_exists('json_pretty')) {
    function json_pretty(mixed $data): string
    {
        if (is_string($data)) {
            $decoded = json_decode($data, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: $data;
            }
            return $data;
        }
        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '';
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): never
    {
        $target = (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) ? $path : url($path);
        header('Location: ' . $target);
        exit;
    }
}

if (!function_exists('flash')) {
    function flash(string $type, string $message): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['_flashes'][] = [
            'type' => $type, // 'success', 'warning', 'danger', 'info'
            'message' => $message,
            'time' => time(),
        ];
    }
}

if (!function_exists('get_flashes')) {
    function get_flashes(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $flashes = $_SESSION['_flashes'] ?? [];
        unset($_SESSION['_flashes']);
        return $flashes;
    }
}
