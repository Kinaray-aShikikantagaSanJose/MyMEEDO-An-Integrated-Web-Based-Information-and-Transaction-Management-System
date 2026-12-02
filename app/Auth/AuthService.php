<?php

declare(strict_types=1);

namespace MyMEEDO\Auth;

use MyMEEDO\Config\Database;
use MyMEEDO\Support\Validator;
use PDO;

final class AuthService
{
    /**
     * @return array<string, mixed>|null
     */
    public static function user(): ?array
    {
        return SessionManager::current();
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    /**
     * @param array<string, mixed> $input
     * @return array{ok: bool, user?: array<string, mixed>, errors?: array<string, string>}
     */
    public static function register(array $input): array
    {
        $result = Validator::validate($input, [
            'full_name' => ['label' => 'Full Name', 'required' => true, 'min_len' => 2, 'max_len' => 150],
            'email' => ['label' => 'Email Address', 'required' => true, 'type' => 'email', 'max_len' => 180],
            'contact_number' => ['label' => 'Contact Number', 'required' => true, 'type' => 'phone', 'max_len' => 40],
            'barangay' => ['label' => 'Barangay / Address', 'required' => true, 'min_len' => 2, 'max_len' => 120],
            'password' => ['label' => 'Password', 'required' => true, 'min_len' => 8, 'max_len' => 128],
            'password_confirmation' => ['label' => 'Confirm Password', 'required' => true, 'max_len' => 128],
        ]);

        $errors = $result['errors'];
        $data = $result['data'];

        if (empty($errors['password']) && empty($errors['password_confirmation'])) {
            if ($data['password'] !== $data['password_confirmation']) {
                $errors['password_confirmation'] = 'Passwords do not match.';
            }
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        $email = strtolower($data['email']);
        $pdo = Database::connection();

        $checkStmt = $pdo->prepare('SELECT id FROM users WHERE LOWER(email) = :email LIMIT 1');
        $checkStmt->execute([':email' => $email]);
        if ($checkStmt->fetch()) {
            return [
                'ok' => false,
                'errors' => ['email' => 'An account with this email address already exists. Please sign in instead.'],
            ];
        }

        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $now = (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:sP');

        if (Database::driver() === 'pgsql') {
            $stmt = $pdo->prepare(
                'INSERT INTO users (full_name, email, contact_number, barangay, password_hash, role, is_active, last_login_at)
                 VALUES (:name, :email, :contact, :barangay, :hash, :role, TRUE, :login_at)
                 RETURNING id'
            );
            $stmt->execute([
                ':name' => $data['full_name'],
                ':email' => $email,
                ':contact' => $data['contact_number'],
                ':barangay' => $data['barangay'],
                ':hash' => $hash,
                ':role' => 'citizen',
                ':login_at' => $now,
            ]);
            $userId = (int) $stmt->fetchColumn();
        } else {
            $uuid = sprintf(
                '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                random_int(0, 0xffff), random_int(0, 0xffff),
                random_int(0, 0xffff),
                random_int(0, 0x0fff) | 0x4000,
                random_int(0, 0x3fff) | 0x8000,
                random_int(0, 0xffff), random_int(0, 0xffff), random_int(0, 0xffff)
            );
            $stmt = $pdo->prepare(
                'INSERT INTO users (uuid, full_name, email, contact_number, barangay, password_hash, role, is_active, last_login_at)
                 VALUES (:uuid, :name, :email, :contact, :barangay, :hash, :role, 1, :login_at)'
            );
            $stmt->execute([
                ':uuid' => $uuid,
                ':name' => $data['full_name'],
                ':email' => $email,
                ':contact' => $data['contact_number'],
                ':barangay' => $data['barangay'],
                ':hash' => $hash,
                ':role' => 'citizen',
                ':login_at' => $now,
            ]);
            $userId = (int) $pdo->lastInsertId();
        }

        SessionManager::createForUser($userId);

        return ['ok' => true, 'user' => SessionManager::current() ?? ['id' => $userId]];
    }

    /**
     * @param array<string, mixed> $input
     * @return array{ok: bool, user?: array<string, mixed>, errors?: array<string, string>}
     */
    public static function login(array $input): array
    {
        $result = Validator::validate($input, [
            'email' => ['label' => 'Email Address', 'required' => true, 'type' => 'email', 'max_len' => 180],
            'password' => ['label' => 'Password', 'required' => true, 'max_len' => 128],
        ]);

        if (!empty($result['errors'])) {
            return ['ok' => false, 'errors' => $result['errors']];
        }

        $email = strtolower($result['data']['email']);
        $password = (string) $result['data']['password'];

        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT id, full_name, email, password_hash, is_active
             FROM users
             WHERE LOWER(email) = :email
             LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, (string) $user['password_hash'])) {
            return [
                'ok' => false,
                'errors' => ['credentials' => 'Invalid email address or password. Please try again.'],
            ];
        }

        if (empty($user['is_active'])) {
            return [
                'ok' => false,
                'errors' => ['credentials' => 'Your account is currently inactive. Please contact MEEDO San Jose.'],
            ];
        }

        $userId = (int) $user['id'];
        $now = (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:sP');
        $upd = $pdo->prepare('UPDATE users SET last_login_at = :now WHERE id = :id');
        $upd->execute([':now' => $now, ':id' => $userId]);

        SessionManager::createForUser($userId);

        return ['ok' => true, 'user' => SessionManager::current() ?? ['id' => $userId]];
    }

    public static function logout(): void
    {
        SessionManager::destroy();
    }
}
