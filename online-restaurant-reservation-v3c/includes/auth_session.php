<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db_connection.php';

$applicationTimezone = getenv('APP_TIMEZONE') ?: 'Africa/Kigali';
try {
    date_default_timezone_set($applicationTimezone);
} catch (Throwable $exception) {
    error_log('FoodReserve timezone configuration is invalid; using Africa/Kigali.');
    date_default_timezone_set('Africa/Kigali');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    $scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $sessionPath = dirname($scriptPath);
    if (basename(rtrim($sessionPath, '/')) === 'public') {
        $sessionPath = dirname($sessionPath);
    }
    $sessionPath = rtrim($sessionPath, '/') . '/';
    if ($sessionPath === '//') {
        $sessionPath = '/';
    }

    session_name('FOODRESERVESESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $sessionPath,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function currentUser(): ?array
{
    $user = $_SESSION['user'] ?? null;
    return is_array($user) ? $user : null;
}

function isLoggedIn(): bool
{
    return currentUser() !== null;
}

function createCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $submittedToken): bool
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    return is_string($submittedToken)
        && is_string($sessionToken)
        && $sessionToken !== ''
        && hash_equals($sessionToken, $submittedToken);
}

/** Authenticate against users.email and users.password_hash. */
function loginUser(string $email, string $password): bool
{
    require_once __DIR__ . '/../app/models/UserModel.php';
    $user = (new UserModel(getPDOConnection()))->authenticate($email, $password);
    if (!$user) return false;

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'user_id' => (int) $user['user_id'],
        'username' => $user['username'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    return true;
}

function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $cookie['path'],
            'domain' => $cookie['domain'],
            'secure' => $cookie['secure'],
            'httponly' => $cookie['httponly'],
            'samesite' => $cookie['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}

function requireLogin(string $redirectUrl): void
{
    if (!isLoggedIn()) {
        header('Location: ' . $redirectUrl);
        exit;
    }
}

function hasRole(array $roles): bool
{
    $user = currentUser();
    return $user !== null && in_array($user['role'] ?? '', $roles, true);
}

function requireRole(array $roles, string $redirectUrl): void
{
    if (!isLoggedIn()) {
        header('Location: ' . $redirectUrl);
        exit;
    }
    if (!hasRole($roles)) {
        http_response_code(403);
        exit('You are not authorized to access this page.');
    }
}
