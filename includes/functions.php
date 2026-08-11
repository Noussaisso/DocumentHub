<?php

declare(strict_types=1);

function currentLanguage(): string
{
    $allowed = ['ar', 'fr', 'en'];

    if (isset($_GET['lang']) && in_array($_GET['lang'], $allowed, true)) {
        $_SESSION['lang'] = $_GET['lang'];

        setcookie(
            'lang',
            $_GET['lang'],
            [
                'expires' => time() + (86400 * 30),
                'path' => '/',
                'secure' => !empty($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax'
            ]
        );
    }

    if (
        isset($_SESSION['lang']) &&
        in_array($_SESSION['lang'], $allowed, true)
    ) {
        return $_SESSION['lang'];
    }

    if (
        isset($_COOKIE['lang']) &&
        in_array($_COOKIE['lang'], $allowed, true)
    ) {
        $_SESSION['lang'] = $_COOKIE['lang'];
        return $_COOKIE['lang'];
    }

    return 'ar';
}


function loadLanguage(): array
{
    $lang = currentLanguage();

    $file = __DIR__ . '/../languages/' . $lang . '.php';

    if (!file_exists($file)) {
        $file = __DIR__ . '/../languages/ar.php';
    }

    return require $file;
}


function __t(string $key, array $translations = []): string
{
    return $translations[$key] ?? $key;
}


function clean(mixed $value): string
{
    return htmlspecialchars(
        trim((string)$value),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}


function baseUrl(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}


function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf_token'];
}


function verifyCsrf(?string $token): bool
{
    if (
        empty($token) ||
        empty($_SESSION['csrf_token'])
    ) {
        return false;
    }

    return hash_equals(
        $_SESSION['csrf_token'],
        $token
    );
}


function old(string $key): string
{
    return clean($_SESSION['old'][$key] ?? '');
}


function setOld(array $data): void
{
    $_SESSION['old'] = $data;
}


function clearOld(): void
{
    unset($_SESSION['old']);
}


function flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}


function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;

    unset($_SESSION['flash']);

    return $flash;
}


function generateSecureFilename(string $extension): string
{
    return bin2hex(random_bytes(24))
        . '_'
        . time()
        . '.'
        . strtolower($extension);
}

/**
 * Verify CSRF token.
 */
function verifyCsrfToken(
    ?string $token
): bool {

    if (
        empty($token) ||
        empty($_SESSION['csrf_token'])
    ) {
        return false;
    }

    return hash_equals(
        $_SESSION['csrf_token'],
        $token
    );
}


/**
 * Destroy authentication session.
 */
function logoutUser(): void
{
    $_SESSION = [];


    if (
        ini_get('session.use_cookies')
    ) {

        $params =
            session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }


    session_destroy();
}


/**
 * Login user into session.
 */
function loginUser(
    array $user
): void {

    /*
     * Prevent session fixation.
     */
    session_regenerate_id(true);


    $_SESSION['user'] = [
        'id' =>
            (int)$user['id'],

        'name' =>
            $user['name'],

        'email' =>
            $user['email'],

        'role' =>
            $user['role'],

        'language' =>
            $user['language']
                ?? 'ar'
    ];


    $_SESSION['logged_in'] =
        true;
}


/**
 * Check admin.
 */
function isAdmin(): bool
{
    $user =
        currentUser();

    return
        $user !== null &&
        ($user['role'] ?? '') === 'admin';
}

