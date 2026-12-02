<?php

declare(strict_types=1);

namespace MyMEEDO\Auth;

use MyMEEDO\Config\Database;
use MyMEEDO\Config\Env;
use MyMEEDO\Support\Response;
use PDO;

final class SessionManager
{
    public const COOKIE_NAME = 'mymeedo_session';
    public const GUEST_CSRF_COOKIE = 'mymeedo_csrf';

    /** @var array<string, mixed>|null */
    private static ?array $cachedSession = null;
    private static bool $resolved = false;

    public static function createForUser(int $userId): string
    {
        $pdo = Database::connection();
        $rawToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);
        $csrfToken = bin2hex(random_bytes(32));
        $ttlMinutes = max(30, (int) Env::get('SESSION_LIFETIME_MINUTES', '1440'));
        $expiresAt = (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))
            ->modify("+{$ttlMinutes} minutes")
            ->format('Y-m-d H:i:sP');

        $ip = substr((string) ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? ''), 0, 64);
        if (str_contains($ip, ',')) {
            $ip = trim(explode(',', $ip)[0]);
        }
        $ua = substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 300);

        Database::setRlsUserContext($userId);

        $stmt = $pdo->prepare(
            'INSERT INTO user_sessions (session_token_hash, user_id, csrf_token, ip_address, user_agent, expires_at)
             VALUES (:hash, :uid, :csrf, :ip, :ua, :exp)'
        );
        $stmt->execute([
            ':hash' => $tokenHash,
            ':uid' => $userId,
            ':csrf' => $csrfToken,
            ':ip' => $ip,
            ':ua' => $ua,
            ':exp' => $expiresAt,
        ]);

        setcookie(self::COOKIE_NAME, $rawToken, [
            'expires' => time() + ($ttlMinutes * 60),
            'path' => '/',
            'secure' => Response::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $_COOKIE[self::COOKIE_NAME] = $rawToken;

        self::$resolved = false;
        self::$cachedSession = null;

        return $rawToken;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function current(): ?array
    {
        if (self::$resolved) {
            return self::$cachedSession;
        }
        self::$resolved = true;

        $rawToken = $_COOKIE[self::COOKIE_NAME] ?? null;
        if (!is_string($rawToken) || !preg_match('/^[a-f0-9]{64}$/', $rawToken)) {
            self::$cachedSession = null;
            return null;
        }

        $tokenHash = hash('sha256', $rawToken);
        $pdo = Database::connection();

        $nowIso = (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:sP');
        $stmt = $pdo->prepare(
            'SELECT s.id AS session_id, s.user_id, s.csrf_token, s.expires_at,
                    u.id, u.uuid, u.full_name, u.email, u.contact_number, u.barangay, u.role, u.is_active
             FROM user_sessions s
             INNER JOIN users u ON u.id = s.user_id
             WHERE s.session_token_hash = :hash
               AND s.expires_at > :now
               AND u.is_active = :active
             LIMIT 1'
        );
        $stmt->execute([
            ':hash' => $tokenHash,
            ':now' => $nowIso,
            ':active' => Database::driver() === 'pgsql' ? true : 1,
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            self::clearCookie();
            self::$cachedSession = null;
            return null;
        }

        $row['user_id'] = (int) $row['user_id'];
        $row['id'] = (int) $row['id'];
        Database::setRlsUserContext($row['user_id']);

        self::$cachedSession = $row;
        return self::$cachedSession;
    }

    public static function destroy(): void
    {
        $rawToken = $_COOKIE[self::COOKIE_NAME] ?? null;
        if (is_string($rawToken) && preg_match('/^[a-f0-9]{64}$/', $rawToken)) {
            try {
                $pdo = Database::connection();
                $stmt = $pdo->prepare('DELETE FROM user_sessions WHERE session_token_hash = :hash');
                $stmt->execute([':hash' => hash('sha256', $rawToken)]);
            } catch (\Throwable $e) {
                error_log('[MyMEEDO Session Destroy] ' . $e->getMessage());
            }
        }

        self::clearCookie();
        self::$cachedSession = null;
        self::$resolved = true;
    }

    public static function csrfToken(): string
    {
        $session = self::current();
        if ($session !== null && !empty($session['csrf_token'])) {
            return (string) $session['csrf_token'];
        }

        $cookieVal = $_COOKIE[self::GUEST_CSRF_COOKIE] ?? null;
        if (is_string($cookieVal) && self::verifySignedGuestCsrf($cookieVal)) {
            return explode('.', $cookieVal, 2)[0];
        }

        $token = bin2hex(random_bytes(32));
        $sig = hash_hmac('sha256', $token, Env::appKey());
        $signed = $token . '.' . $sig;

        setcookie(self::GUEST_CSRF_COOKIE, $signed, [
            'expires' => time() + 7200,
            'path' => '/',
            'secure' => Response::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $_COOKIE[self::GUEST_CSRF_COOKIE] = $signed;

        return $token;
    }

    public static function verifyCsrf(?string $submittedToken): bool
    {
        if (!is_string($submittedToken) || $submittedToken === '') {
            return false;
        }

        $session = self::current();
        if ($session !== null && !empty($session['csrf_token'])) {
            return hash_equals((string) $session['csrf_token'], $submittedToken);
        }

        $cookieVal = $_COOKIE[self::GUEST_CSRF_COOKIE] ?? null;
        if (!is_string($cookieVal) || !self::verifySignedGuestCsrf($cookieVal)) {
            return false;
        }

        $expected = explode('.', $cookieVal, 2)[0];
        return hash_equals($expected, $submittedToken);
    }

    public static function resetCache(): void
    {
        self::$cachedSession = null;
        self::$resolved = false;
    }

    private static function verifySignedGuestCsrf(string $cookieVal): bool
    {
        if (!str_contains($cookieVal, '.')) {
            return false;
        }
        [$token, $sig] = explode('.', $cookieVal, 2);
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return false;
        }
        return hash_equals(hash_hmac('sha256', $token, Env::appKey()), $sig);
    }

    private static function clearCookie(): void
    {
        setcookie(self::COOKIE_NAME, '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => Response::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE[self::COOKIE_NAME]);
    }
}
