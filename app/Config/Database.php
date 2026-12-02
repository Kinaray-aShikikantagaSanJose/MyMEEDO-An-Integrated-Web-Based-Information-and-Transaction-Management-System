<?php

declare(strict_types=1);

namespace MyMEEDO\Config;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $pdo = null;
    private static string $driver = 'pgsql';

    public static function connection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $connectionType = strtolower((string) Env::get('DB_CONNECTION', 'pgsql'));

        if ($connectionType === 'sqlite') {
            self::$driver = 'sqlite';
            $sqlitePath = Env::get('DB_SQLITE_PATH', sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'mymeedo_test.sqlite');
            $pdo = new PDO('sqlite:' . $sqlitePath, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            $pdo->exec('PRAGMA foreign_keys = ON;');
            self::$pdo = $pdo;
            return self::$pdo;
        }

        self::$driver = 'pgsql';

        if (!in_array('pgsql', PDO::getAvailableDrivers(), true)) {
            throw new RuntimeException(
                'The PHP PostgreSQL PDO driver (pdo_pgsql) is not enabled in this PHP runtime. ' .
                'On Vercel (vercel-php@0.7.4), pdo_pgsql is enabled by default. Locally, enable extension=pdo_pgsql in php.ini.'
            );
        }

        $databaseUrl = Env::get('DATABASE_URL') ?? Env::get('SUPABASE_DB_URL');
        if ($databaseUrl !== null) {
            [$dsn, $user, $pass] = self::parseDatabaseUrl($databaseUrl);
        } else {
            $host = Env::get('DB_HOST');
            $port = Env::get('DB_PORT', '6543');
            $dbname = Env::get('DB_DATABASE', 'postgres');
            $user = Env::get('DB_USERNAME');
            $pass = Env::get('DB_PASSWORD');
            $sslmode = Env::get('DB_SSLMODE', 'require');

            if (!$host || !$user || $pass === null) {
                throw new RuntimeException(
                    'Supabase PostgreSQL credentials are not configured. Set DATABASE_URL or DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, and DB_PASSWORD.'
                );
            }

            $dsn = sprintf(
                'pgsql:host=%s;port=%s;dbname=%s;sslmode=%s',
                $host,
                $port,
                $dbname,
                $sslmode
            );
        }

        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 10,
            ]);
            $pdo->exec("SET TIME ZONE 'Asia/Manila'");
            self::$pdo = $pdo;
            return self::$pdo;
        } catch (PDOException $e) {
            error_log('[MyMEEDO DB Error] ' . $e->getMessage());
            throw new RuntimeException('Unable to connect to the Supabase PostgreSQL database. Please verify database configuration.', 0, $e);
        }
    }

    public static function driver(): string
    {
        self::connection();
        return self::$driver;
    }

    /**
     * Propagate authenticated user ID to PostgreSQL session/transaction context
     * so Supabase Row Level Security policies evaluate mymeedo_current_user_id().
     */
    public static function setRlsUserContext(?int $userId): void
    {
        if (self::driver() !== 'pgsql') {
            return;
        }

        $pdo = self::connection();
        $stmt = $pdo->prepare("SELECT set_config('app.current_user_id', :uid, false)");
        $stmt->execute([':uid' => $userId !== null ? (string) $userId : '']);
    }

    public static function reset(): void
    {
        self::$pdo = null;
    }

    /**
     * @return array{0: string, 1: string, 2: string}
     */
    private static function parseDatabaseUrl(string $url): array
    {
        $parts = parse_url($url);
        if ($parts === false || empty($parts['host'])) {
            throw new RuntimeException('Invalid DATABASE_URL format.');
        }

        $host = $parts['host'];
        $port = $parts['port'] ?? 5432;
        $dbname = ltrim($parts['path'] ?? '/postgres', '/');
        $user = rawurldecode($parts['user'] ?? '');
        $pass = rawurldecode($parts['pass'] ?? '');

        $queryParams = [];
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $queryParams);
        }
        $sslmode = $queryParams['sslmode'] ?? Env::get('DB_SSLMODE', 'require');

        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s;sslmode=%s',
            $host,
            (int) $port,
            $dbname,
            $sslmode
        );

        return [$dsn, $user, $pass];
    }
}
