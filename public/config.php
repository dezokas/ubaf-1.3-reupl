<?php
// Stateless login: a signed cookie replaces PHP file sessions, because
// serverless/container instances on Vercel don't share session files.
// Pages keep reading $_SESSION['logged_in'] and $_SESSION['username'] as before.

// List of allowed accounts: 'username' => 'password_hash'
$USERS = [
    'Account'  => '$2y$10$OX78NpWL.BShUr9k7D/tfut1Ah/1ezfZzk5m0CqZD9odj43iJ/hOq',
];

const AUTH_COOKIE = 'ubaf_auth';
const AUTH_TTL = 60 * 60 * 24 * 7; // 7 days

function auth_secret(): string {
    $s = getenv('AUTH_SECRET');
    if ($s === false || strlen($s) < 16) {
        http_response_code(500);
        exit('Server misconfigured: set the AUTH_SECRET environment variable (16+ random characters).');
    }
    return $s;
}

function auth_is_https(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function auth_sign(string $payload): string {
    return hash_hmac('sha256', $payload, auth_secret());
}

function auth_login(string $username): void {
    $payload = $username . '|' . (time() + AUTH_TTL);
    $value = base64_encode($payload) . '.' . auth_sign($payload);
    setcookie(AUTH_COOKIE, $value, [
        'expires'  => time() + AUTH_TTL,
        'path'     => '/',
        'secure'   => auth_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function auth_logout(): void {
    setcookie(AUTH_COOKIE, '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'secure'   => auth_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function auth_current_user(array $users): ?string {
    $cookie = $_COOKIE[AUTH_COOKIE] ?? '';
    if ($cookie === '' || strpos($cookie, '.') === false) return null;
    [$b64, $sig] = explode('.', $cookie, 2);
    $payload = base64_decode($b64, true);
    if ($payload === false || !hash_equals(auth_sign($payload), $sig)) return null;
    $parts = explode('|', $payload);
    if (count($parts) !== 2) return null;
    [$username, $expires] = $parts;
    if ((int)$expires < time() || !isset($users[$username])) return null;
    return $username;
}

// Populate $_SESSION from the cookie so the existing pages keep working.
$_SESSION = [];
if (getenv('AUTH_SECRET') !== false) {
    $__u = auth_current_user($USERS);
    if ($__u !== null) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $__u;
    }
}
?>
