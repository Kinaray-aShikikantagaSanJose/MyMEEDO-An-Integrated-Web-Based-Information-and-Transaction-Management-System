<?php

declare(strict_types=1);

/**
 * MyMEEDO: An Integrated Web-Based Information and Transaction Management System
 * Serverless PHP Front Controller for Vercel (vercel-php@0.7.4) & Local PHP Dev Server.
 */

require_once dirname(__DIR__) . '/vendor/autoload.php';

use MyMEEDO\Admin\AdminService;
use MyMEEDO\Auth\AuthService;
use MyMEEDO\Auth\SessionManager;
use MyMEEDO\Config\Database;
use MyMEEDO\Config\Env;
use MyMEEDO\Support\Response;
use MyMEEDO\Support\Validator;
use MyMEEDO\Transactions\TransactionCatalog;
use MyMEEDO\Transactions\TransactionService;

Env::load(dirname(__DIR__));
date_default_timezone_set('Asia/Manila');

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$rawUri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
$path = parse_url($rawUri, PHP_URL_PATH) ?: '/';
$path = '/' . trim($path, '/');
if ($path === '//') {
    $path = '/';
}

// Helper to parse JSON or form-encoded POST payload
$readRequestData = static function (): array {
    $contentType = strtolower((string) ($_SERVER['CONTENT_TYPE'] ?? ''));
    if (str_contains($contentType, 'application/json')) {
        $raw = file_get_contents('php://input');
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        return is_array($decoded) ? $decoded : [];
    }
    return $_POST;
};

$wantsJson = static function (): bool {
    $accept = strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? ''));
    $xhr = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));
    return str_contains($accept, 'application/json') || $xhr === 'xmlhttprequest';
};

// Health check endpoint (does not expose secrets)
if ($path === '/api/health') {
    $dbOk = false;
    $dbDriver = 'pgsql';
    try {
        Database::connection()->query('SELECT 1');
        $dbOk = true;
        $dbDriver = Database::driver();
    } catch (\Throwable $e) {
        $dbOk = false;
    }

    Response::json([
        'status' => $dbOk ? 'ok' : 'degraded',
        'app' => 'MyMEEDO',
        'php_version' => PHP_VERSION,
        'database_connected' => $dbOk,
        'database_driver' => $dbDriver,
    ], $dbOk ? 200 : 503);
}

try {
    $user = AuthService::user();
} catch (\Throwable $e) {
    error_log('[MyMEEDO Bootstrap Error] ' . $e->getMessage());
    if ($wantsJson() || str_starts_with($path, '/api/')) {
        Response::json([
            'ok' => false,
            'message' => 'Service temporarily unavailable. Please verify database configuration.',
        ], 503);
    }
    http_response_code(503);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Configuration Required | MyMEEDO</title><script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script></head><body class="bg-gray-50 min-h-screen flex items-center justify-center p-6 font-sans"><div class="max-w-lg w-full bg-white border border-gray-200 rounded-3xl p-8 shadow-sm text-center"><div class="text-5xl mb-4">⚙️</div><h1 class="text-2xl font-bold text-blue-900 mb-2">Database Configuration Required</h1><p class="text-gray-600 text-sm leading-relaxed mb-6">MyMEEDO could not connect to Supabase PostgreSQL. Please verify your environment variables (<code>DATABASE_URL</code> or <code>DB_HOST</code>, <code>DB_USERNAME</code>, <code>DB_PASSWORD</code>) and ensure SQL migrations have been applied.</p><a href="/api/health" class="inline-block px-5 py-2.5 bg-blue-700 text-white rounded-xl text-sm font-semibold hover:bg-blue-800">Check Health Status</a></div></body></html>';
    exit;
}

$csrfToken = SessionManager::csrfToken();
$flash = Response::consumeFlash();

// -----------------------------------------------------------------------------
// Guest / Authentication Routes
// -----------------------------------------------------------------------------
if ($path === '/login') {
    if ($user !== null) {
        $requested = (string) ($_GET['redirect'] ?? '');
        if ($requested !== '' && str_starts_with($requested, '/') && !str_starts_with($requested, '//')) {
            Response::redirect($requested);
        }
        Response::redirect(($user['role'] ?? '') === 'admin' ? '/admin' : '/home');
    }

    $errors = [];
    $old = [];
    $redirectTarget = (string) ($_GET['redirect'] ?? $_POST['redirect'] ?? '');
    if ($redirectTarget !== '' && (!str_starts_with($redirectTarget, '/') || str_starts_with($redirectTarget, '//'))) {
        $redirectTarget = '';
    }

    if ($method === 'POST') {
        $input = $readRequestData();
        if (!SessionManager::verifyCsrf($input['csrf_token'] ?? null)) {
            $errors['csrf'] = 'Your security token expired. Please refresh and try again.';
        } else {
            $res = AuthService::login($input);
            if ($res['ok']) {
                $destination = $redirectTarget !== ''
                    ? $redirectTarget
                    : (($res['user']['role'] ?? '') === 'admin' ? '/admin' : '/home');
                if ($wantsJson()) {
                    Response::json(['ok' => true, 'redirect' => $destination]);
                }
                Response::setFlash('success', 'Welcome back to MyMEEDO San Jose!');
                Response::redirect($destination);
            }
            $errors = $res['errors'] ?? ['credentials' => 'Login failed.'];
            $old = ['email' => (string) ($input['email'] ?? '')];
        }

        if ($wantsJson()) {
            Response::json(['ok' => false, 'errors' => $errors], 422);
        }
    }

    Response::view('auth/login', [
        'csrfToken' => $csrfToken,
        'errors' => $errors,
        'old' => $old,
        'flash' => $flash,
        'redirect' => $redirectTarget,
    ]);
}

if ($path === '/register') {
    if ($user !== null) {
        Response::redirect('/home');
    }

    $errors = [];
    $old = [];

    if ($method === 'POST') {
        $input = $readRequestData();
        if (!SessionManager::verifyCsrf($input['csrf_token'] ?? null)) {
            $errors['csrf'] = 'Your security token expired. Please refresh and try again.';
        } else {
            $res = AuthService::register($input);
            if ($res['ok']) {
                if ($wantsJson()) {
                    Response::json(['ok' => true, 'redirect' => '/home']);
                }
                Response::setFlash('success', 'Account created! Welcome to MyMEEDO San Jose.');
                Response::redirect('/home');
            }
            $errors = $res['errors'] ?? ['form' => 'Registration failed.'];
            $old = [
                'full_name' => (string) ($input['full_name'] ?? ''),
                'email' => (string) ($input['email'] ?? ''),
                'contact_number' => (string) ($input['contact_number'] ?? ''),
                'barangay' => (string) ($input['barangay'] ?? ''),
            ];
        }

        if ($wantsJson()) {
            Response::json(['ok' => false, 'errors' => $errors], 422);
        }
    }

    Response::view('auth/register', [
        'csrfToken' => $csrfToken,
        'errors' => $errors,
        'old' => $old,
        'flash' => $flash,
    ]);
}

if ($path === '/logout' && $method === 'POST') {
    $input = $readRequestData();
    if (!SessionManager::verifyCsrf($input['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null))) {
        Response::setFlash('error', 'Invalid logout request.');
        Response::redirect('/home');
    }
    AuthService::logout();
    // Do not create a success flash here: the login page should open cleanly after sign-out.
    Response::redirect('/login');
}

// -----------------------------------------------------------------------------
// Require Authentication for All Application Pages & API Endpoints
// -----------------------------------------------------------------------------
if ($user === null) {
    if ($wantsJson() || str_starts_with($path, '/api/')) {
        Response::json(['ok' => false, 'message' => 'Authentication required.'], 401);
    }
    $target = ($path !== '/' && $path !== '') ? '?redirect=' . rawurlencode($path) : '';
    Response::redirect('/login' . $target);
}

$sharedViewData = [
    'user' => $user,
    'csrfToken' => $csrfToken,
    'flash' => $flash,
    'catalog' => TransactionCatalog::all(),
];

// -----------------------------------------------------------------------------
// Administrator Portal (restricted to active admin accounts)
// The user ID is propagated to PostgreSQL so migration 003 RLS policies apply.
// -----------------------------------------------------------------------------
if (str_starts_with($path, '/admin')) {
    if (($user['role'] ?? '') !== 'admin') {
        Response::view('pages/forbidden', $sharedViewData + [
            'pageTitle' => 'Access Denied | MyMEEDO',
        ], 403);
    }

    $adminId = (int) $user['id'];
    Database::setRlsUserContext($adminId);

    if (($path === '/admin' || $path === '/admin/dashboard') && $method === 'GET') {
        $summary = AdminService::dashboardSummary($adminId);
        $recent = AdminService::listTransactions($adminId, '', '', '', 1, 8);
        Response::view('admin/dashboard', $sharedViewData + [
            'pageTitle' => 'Administration Overview | MyMEEDO',
            'summary' => $summary,
            'recentTransactions' => $recent['items'],
            'activeAdminNav' => 'dashboard',
        ]);
    }

    if ($path === '/admin/transactions' && $method === 'GET') {
        $search = substr(trim((string) ($_GET['q'] ?? '')), 0, 150);
        $requestedStatus = trim((string) ($_GET['status'] ?? ''));
        $status = in_array($requestedStatus, AdminService::STATUSES, true) ? $requestedStatus : '';
        $requestedType = trim((string) ($_GET['type'] ?? ''));
        $type = array_key_exists($requestedType, $sharedViewData['catalog']) ? $requestedType : '';
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = AdminService::listTransactions($adminId, $search, $status, $type, $page, 20);
        Response::view('admin/transactions', $sharedViewData + [
            'pageTitle' => 'Transaction Management | MyMEEDO',
            'result' => $result,
            'filters' => ['q' => $search, 'status' => $status, 'type' => $type],
            'statuses' => AdminService::STATUSES,
            'activeAdminNav' => 'transactions',
        ]);
    }

    if (preg_match('#^/admin/transactions/([0-9]+)/status$#', $path, $matches) && $method === 'POST') {
        $input = $readRequestData();
        $submittedCsrf = $input['csrf_token'] ?? null;
        if (!is_string($submittedCsrf) || !SessionManager::verifyCsrf($submittedCsrf)) {
            Response::setFlash('error', 'Your security token expired. Please refresh and try again.');
            Response::redirect('/admin/transactions');
        }

        $status = is_string($input['status'] ?? null) ? $input['status'] : '';
        $remarks = is_string($input['remarks'] ?? null) ? $input['remarks'] : '';
        $result = AdminService::updateTransactionStatus($adminId, (int) $matches[1], $status, $remarks);
        $updated = $result['updated'];
        $emailResult = $result['email'] ?? null;

        if (!$updated) {
            Response::setFlash('error', 'The transaction could not be updated. Check its current status and selected value.');
        } elseif (($emailResult['status'] ?? '') === 'sent') {
            Response::setFlash('success', 'Transaction status updated. Customer notification sent to ' . $emailResult['recipient'] . '.');
        } else {
            $deliveryState = ($emailResult['status'] ?? '') === 'skipped' ? 'skipped because SMTP is not configured' : 'failed';
            Response::setFlash('error', 'Transaction status updated, but the customer email was ' . $deliveryState . '. Check the SMTP configuration and email notification log.');
        }
        Response::redirect('/admin/transactions');
    }

    if (preg_match('#^/admin/transactions/([0-9]+)/delete$#', $path, $matches) && $method === 'POST') {
        $input = $readRequestData();
        if (!SessionManager::verifyCsrf($input['csrf_token'] ?? null)) {
            Response::setFlash('error', 'Your security token expired. Please refresh and try again.');
            Response::redirect('/admin/transactions');
        }

        $deleted = AdminService::deleteTransaction($adminId, (int) $matches[1]);
        Response::setFlash(
            $deleted ? 'success' : 'error',
            $deleted
                ? 'Transaction removed from the active queue. Its audit record has been retained.'
                : 'The transaction could not be removed. It may already be deleted or unavailable.'
        );
        Response::redirect('/admin/transactions');
    }

    if ($path === '/admin/users' && $method === 'GET') {
        $search = substr(trim((string) ($_GET['q'] ?? '')), 0, 150);
        $requestedRole = trim((string) ($_GET['role'] ?? ''));
        $role = in_array($requestedRole, ['citizen', 'staff'], true) ? $requestedRole : '';
        $accounts = AdminService::listUsers($adminId, $search, $role);
        Response::view('admin/users', $sharedViewData + [
            'pageTitle' => 'User Account Management | MyMEEDO',
            'accounts' => $accounts,
            'filters' => ['q' => $search, 'role' => $role],
            'activeAdminNav' => 'users',
        ]);
    }

    if (preg_match('#^/admin/users/([0-9]+)/update$#', $path, $matches) && $method === 'POST') {
        $input = $readRequestData();
        $submittedCsrf = $input['csrf_token'] ?? null;
        if (!is_string($submittedCsrf) || !SessionManager::verifyCsrf($submittedCsrf)) {
            Response::setFlash('error', 'Your security token expired. Please refresh and try again.');
            Response::redirect('/admin/users');
        }

        $role = is_string($input['role'] ?? null) ? $input['role'] : '';
        $isActive = isset($input['is_active']) && (string) $input['is_active'] === '1';
        $updated = AdminService::updateUserAccount($adminId, (int) $matches[1], $role, $isActive);
        Response::setFlash(
            $updated ? 'success' : 'error',
            $updated ? 'User access settings saved.' : 'The user account could not be updated. Administrator accounts cannot be changed here.'
        );
        Response::redirect('/admin/users');
    }

    Response::view('pages/not-found', $sharedViewData + [
        'activeNav' => '',
        'pageTitle' => 'Admin Page Not Found | MyMEEDO',
        'errorMessage' => 'The administration page you requested does not exist.',
    ], 404);
}

// -----------------------------------------------------------------------------
// Authenticated Portal Pages (Preserving Cabañero_WS101FinalProject Structure)
// -----------------------------------------------------------------------------
if ($path === '/' || $path === '/home') {
    $recentTransactions = TransactionService::listForUser((int) $user['id']);
    Response::view('pages/home', $sharedViewData + [
        'activeNav' => 'home',
        'pageTitle' => 'MyMEEDO: An Integrated Web-Based Information and Transaction Management System',
        'recentCount' => count($recentTransactions),
    ]);
}

if ($path === '/about') {
    Response::view('pages/about', $sharedViewData + [
        'activeNav' => 'about',
        'pageTitle' => 'About Us | MyMEEDO San Jose',
    ]);
}

if ($path === '/services') {
    Response::view('pages/services', $sharedViewData + [
        'activeNav' => 'services',
        'pageTitle' => 'Services | MyMEEDO San Jose',
    ]);
}

if ($path === '/gallery') {
    Response::view('pages/gallery', $sharedViewData + [
        'activeNav' => 'gallery',
        'pageTitle' => 'Gallery | MyMEEDO San Jose',
    ]);
}

if ($path === '/contact') {
    Response::view('pages/contact', $sharedViewData + [
        'activeNav' => 'contact',
        'pageTitle' => 'Contact Us | MyMEEDO San Jose',
    ]);
}

if ($path === '/api/contact' && $method === 'POST') {
    $input = $readRequestData();
    if (!SessionManager::verifyCsrf($input['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null))) {
        Response::json(['ok' => false, 'errors' => ['csrf' => 'Invalid security token. Please reload the page.']], 419);
    }

    $validation = Validator::validate($input, [
        'full_name' => ['label' => 'Full Name', 'required' => true, 'min_len' => 2, 'max_len' => 150],
        'email' => ['label' => 'Email Address', 'required' => true, 'type' => 'email', 'max_len' => 180],
        'subject' => ['label' => 'Subject', 'required' => true, 'min_len' => 3, 'max_len' => 200],
        'message' => ['label' => 'Message', 'required' => true, 'min_len' => 10, 'max_len' => 2000],
    ]);

    if (!empty($validation['errors'])) {
        Response::json(['ok' => false, 'errors' => $validation['errors']], 422);
    }

    $pdo = Database::connection();
    Database::setRlsUserContext((int) $user['id']);
    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (user_id, full_name, email, subject, message)
         VALUES (:uid, :name, :email, :subject, :msg)'
    );
    $stmt->execute([
        ':uid' => (int) $user['id'],
        ':name' => $validation['data']['full_name'],
        ':email' => $validation['data']['email'],
        ':subject' => $validation['data']['subject'],
        ':msg' => $validation['data']['message'],
    ]);

    Response::json([
        'ok' => true,
        'message' => 'Thank you! Your message has been received by MEEDO San Jose.',
    ]);
}

// -----------------------------------------------------------------------------
// The Six Specified Transaction Form Pages
// -----------------------------------------------------------------------------
$serviceRoutes = [
    '/services/office-rental' => 'office_workspace_rental',
    '/services/conference-rooms' => 'conference_room_booking',
    '/services/atrium-hall' => 'atrium_hall_reservation',
    '/services/tradetown-market' => 'tradetown_market_stall',
    '/services/business-permit' => 'business_permit_assistance',
    '/services/economic-programs' => 'economic_program_registration',
];

if (isset($serviceRoutes[$path]) && $method === 'GET') {
    $service = TransactionCatalog::find($serviceRoutes[$path]);
    Response::view((string) $service['view'], $sharedViewData + [
        'activeNav' => 'services',
        'pageTitle' => $service['name'] . ' | MyMEEDO San Jose',
        'service' => $service,
    ]);
}

// -----------------------------------------------------------------------------
// Transaction Submission API Endpoint (All 6 Transactions)
// -----------------------------------------------------------------------------
if (preg_match('#^/api/transactions/([a-z0-9_-]+)$#', $path, $matches) && $method === 'POST') {
    $input = $readRequestData();
    $submittedCsrf = $input['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
    if (!SessionManager::verifyCsrf(is_string($submittedCsrf) ? $submittedCsrf : null)) {
        Response::json([
            'ok' => false,
            'errors' => ['csrf' => 'Your session security token expired. Please refresh the page and try again.'],
        ], 419);
    }

    $result = TransactionService::submit($user, $matches[1], $input);
    if (!$result['ok']) {
        Response::json($result, 422);
    }

    Response::json([
        'ok' => true,
        'transaction' => $result['transaction'],
        'email' => $result['email'],
        'redirect' => '/my-transactions/' . rawurlencode((string) $result['transaction']['reference_number']),
    ], 201);
}

// -----------------------------------------------------------------------------
// Authenticated User's Own Transactions (Strict Ownership Isolation)
// -----------------------------------------------------------------------------
if ($path === '/my-transactions' && $method === 'GET') {
    $filterCode = isset($_GET['type']) ? trim((string) $_GET['type']) : null;
    $filterStatus = isset($_GET['status']) ? trim((string) $_GET['status']) : null;
    $transactions = TransactionService::listForUser((int) $user['id'], $filterCode, $filterStatus);

    Response::view('transactions/index', $sharedViewData + [
        'activeNav' => 'transactions',
        'pageTitle' => 'My Transactions | MyMEEDO San Jose',
        'transactions' => $transactions,
        'filterCode' => $filterCode ?? '',
        'filterStatus' => $filterStatus ?? '',
    ]);
}

if (preg_match('#^/my-transactions/([A-Za-z0-9-]+)$#', $path, $matches) && $method === 'GET') {
    $tx = TransactionService::findOwnedByReference((int) $user['id'], $matches[1]);
    if ($tx === null) {
        Response::view('pages/not-found', $sharedViewData + [
            'activeNav' => 'transactions',
            'pageTitle' => 'Transaction Not Found | MyMEEDO San Jose',
            'errorMessage' => 'We could not find that transaction in your account, or you do not have permission to view it.',
        ], 404);
    }

    $serviceMeta = TransactionCatalog::find((string) $tx['transaction_code']);
    Response::view('transactions/show', $sharedViewData + [
        'activeNav' => 'transactions',
        'pageTitle' => $tx['reference_number'] . ' | MyMEEDO San Jose',
        'transaction' => $tx,
        'serviceMeta' => $serviceMeta,
    ]);
}

if (preg_match('#^/my-transactions/([A-Za-z0-9-]+)/delete$#', $path, $matches) && $method === 'POST') {
    $input = $readRequestData();
    if (!SessionManager::verifyCsrf($input['csrf_token'] ?? null)) {
        Response::setFlash('error', 'Invalid security token. Please refresh and try again.');
        Response::redirect('/my-transactions');
    }

    $deleted = TransactionService::deleteOwnedByReference((int) $user['id'], $matches[1]);
    Response::setFlash(
        $deleted ? 'success' : 'error',
        $deleted
            ? 'Your unreviewed request was removed from your active transaction list.'
            : 'Only your own unreviewed submitted requests can be removed. Requests already under review or processed must remain visible.'
    );
    Response::redirect('/my-transactions');
}

if (preg_match('#^/my-transactions/([A-Za-z0-9-]+)/cancel$#', $path, $matches) && $method === 'POST') {
    $input = $readRequestData();
    if (!SessionManager::verifyCsrf($input['csrf_token'] ?? null)) {
        Response::setFlash('error', 'Invalid security token.');
        Response::redirect('/my-transactions/' . rawurlencode($matches[1]));
    }

    $cancelled = TransactionService::cancelOwned((int) $user['id'], $matches[1]);
    if ($cancelled) {
        Response::setFlash('success', 'Transaction ' . $matches[1] . ' has been cancelled.');
    } else {
        Response::setFlash('error', 'This transaction cannot be cancelled.');
    }
    Response::redirect('/my-transactions/' . rawurlencode($matches[1]));
}

// 404 Not Found
if ($wantsJson() || str_starts_with($path, '/api/')) {
    Response::json(['ok' => false, 'message' => 'Endpoint not found.'], 404);
}

Response::view('pages/not-found', $sharedViewData + [
    'activeNav' => '',
    'pageTitle' => 'Page Not Found | MyMEEDO San Jose',
    'errorMessage' => 'The page you are looking for does not exist.',
], 404);
