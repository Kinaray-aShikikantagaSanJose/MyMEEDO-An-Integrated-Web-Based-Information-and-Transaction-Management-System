<?php

declare(strict_types=1);

namespace MyMEEDO\Config;

final class Env
{
    private static bool $loaded = false;

    public static function load(?string $basePath = null): void
    {
        if (self::$loaded) {
            return;
        }
        self::$loaded = true;

        $root = $basePath ?? dirname(__DIR__, 2);
        $envFile = $root . DIRECTORY_SEPARATOR . '.env';

        if (!is_file($envFile) || !is_readable($envFile)) {
            return;
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }
            $pos = strpos($trimmed, '=');
            if ($pos === false) {
                continue;
            }

            $key = trim(substr($trimmed, 0, $pos));
            $val = trim(substr($trimmed, $pos + 1));

            if ($key === '') {
                continue;
            }

            if (
                (str_starts_with($val, '"') && str_ends_with($val, '"')) ||
                (str_starts_with($val, "'") && str_ends_with($val, "'"))
            ) {
                $val = substr($val, 1, -1);
            }

            if (getenv($key) === false && !array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $val;
                $_SERVER[$key] = $val;
                putenv("{$key}={$val}");
            }
        }
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        self::load();

        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($value === false || $value === null || $value === '') {
            return $default;
        }

        return (string) $value;
    }

    public static function bool(string $key, bool $default = false): bool
    {
        $val = self::get($key);
        if ($val === null) {
            return $default;
        }

        return in_array(strtolower(trim($val)), ['1', 'true', 'yes', 'on'], true);
    }

    public static function appKey(): string
    {
        $key = self::get('APP_KEY');
        if ($key !== null && strlen($key) >= 16) {
            return $key;
        }
        // Fallback deterministic key for local development only if APP_KEY is unset
        return hash('sha256', 'mymeedo-dev-fallback-key-' . __DIR__);
    }
}
