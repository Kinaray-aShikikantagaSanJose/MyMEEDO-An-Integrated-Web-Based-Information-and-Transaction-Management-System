<?php

declare(strict_types=1);

/**
 * Local development router for PHP's built-in server:
 *   php -S 127.0.0.1:8000 router.php
 * Mirrors vercel.json static asset rewrites and routes all dynamic paths to api/index.php.
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

if ($uri !== '/') {
    $publicPath = __DIR__ . '/public' . $uri;
    if (is_file($publicPath)) {
        $ext = strtolower(pathinfo($publicPath, PATHINFO_EXTENSION));
        $mimeTypes = [
            'css' => 'text/css; charset=UTF-8',
            'js' => 'application/javascript; charset=UTF-8',
            'webp' => 'image/webp',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
            'woff2' => 'font/woff2',
        ];
        header('Content-Type: ' . ($mimeTypes[$ext] ?? 'application/octet-stream'));
        readfile($publicPath);
        return true;
    }
}

require __DIR__ . '/api/index.php';
return true;
