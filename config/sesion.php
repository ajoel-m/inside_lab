<?php
declare(strict_types=1);

function iniciarSesionSegura(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => getenv('APP_HTTPS') === '1',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        if (!session_start()) {
            throw new RuntimeException('Session initialization failed');
        }
    }
    enforceSessionExpiry();
}

function enforceSessionExpiry(?int $now = null): void
{
    if (!isset($_SESSION['usuario_id'])) return;
    $now ??= time();
    $started = $_SESSION['authenticated_at'] ?? null;
    $last = $_SESSION['last_activity'] ?? null;
    if (!is_int($started) || !is_int($last) || $started > $now || $last > $now
        || $now - $started >= 7200 || $now - $last >= 600) {
        $_SESSION = [];
        if (!session_regenerate_id(true)) throw new RuntimeException('Session expiry failed');
        return;
    }
    $_SESSION['last_activity'] = $now;
}

function csrfToken(): string
{
    iniciarSesionSegura();
    return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}

function loginUsuario(int $id, string $nombre, string $rol): void
{
    iniciarSesionSegura();
    if ($id < 1 || !in_array($rol, ['usuario', 'soporte', 'administrador'], true)) {
        throw new InvalidArgumentException('Invalid session identity');
    }
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Session regeneration failed');
    }
    $_SESSION = [
        'usuario_id' => $id,
        'nombre' => $nombre,
        'rol' => $rol,
        'csrf_token' => bin2hex(random_bytes(32)),
        'authenticated_at' => time(),
        'last_activity' => time(),
    ];
}
