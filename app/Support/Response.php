<?php

declare(strict_types=1);

namespace MyMEEDO\Support;

use MyMEEDO\Config\Env;

final class Response
{
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        header('X-Content-Type-Options: nosniff');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function redirect(string $location, int $status = 302): never
    {
        http_response_code($status);
        header('Location: ' . $location);
        exit;
    }

    public static function isHttps(): bool
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if (strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https') {
            return true;
        }
        return false;
    }

    public static function setFlash(string $type, string $message): void
    {
        $payload = json_encode(['type' => $type, 'message' => $message], JSON_UNESCAPED_UNICODE);
        if ($payload === false) {
            return;
        }
        $b64 = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
        $sig = hash_hmac('sha256', $b64, Env::appKey());
        $value = $b64 . '.' . $sig;

        setcookie('mymeedo_flash', $value, [
            'expires' => time() + 120,
            'path' => '/',
            'secure' => self::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $_COOKIE['mymeedo_flash'] = $value;
    }

    /**
     * @return array{type: string, message: string}|null
     */
    public static function consumeFlash(): ?array
    {
        $raw = $_COOKIE['mymeedo_flash'] ?? null;
        if (!is_string($raw) || !str_contains($raw, '.')) {
            return null;
        }

        setcookie('mymeedo_flash', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => self::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE['mymeedo_flash']);

        [$b64, $sig] = explode('.', $raw, 2);
        $expected = hash_hmac('sha256', $b64, Env::appKey());
        if (!hash_equals($expected, $sig)) {
            return null;
        }

        $decoded = base64_decode(strtr($b64, '-_', '+/'), true);
        if ($decoded === false) {
            return null;
        }

        $data = json_decode($decoded, true);
        if (!is_array($data) || empty($data['message'])) {
            return null;
        }

        return [
            'type' => (string) ($data['type'] ?? 'info'),
            'message' => (string) $data['message'],
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function view(string $viewPath, array $data = [], int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=UTF-8');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');

        $fullPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . $viewPath . '.php';
        if (!is_file($fullPath)) {
            http_response_code(500);
            echo 'View not found: ' . self::e($viewPath);
            exit;
        }

        extract($data, EXTR_SKIP);
        require $fullPath;
        exit;
    }
}
