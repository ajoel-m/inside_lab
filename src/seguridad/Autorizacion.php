<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/sesion.php';
require_once __DIR__ . '/../http/json.php';

function requireAuth(): array
{
    iniciarSesionSegura();
    $id = $_SESSION['usuario_id'] ?? null;
    $nombre = $_SESSION['nombre'] ?? null;
    $rol = $_SESSION['rol'] ?? null;
    if (!is_int($id) || $id < 1 || !is_string($nombre)
        || !in_array($rol, ['usuario', 'soporte', 'administrador'], true)) {
        response(401, false, null, 'No autenticado. Inicia sesión primero');
    }
    return ['usuario_id' => $id, 'nombre' => $nombre, 'rol' => $rol];
}

function requireAdmin(): array
{
    $user = requireAuth();
    if ($user['rol'] !== 'administrador') {
        response(403, false, null, 'Acceso denegado. Se requiere el rol de administrador');
    }
    return $user;
}

function requireCsrf(): void
{
    iniciarSesionSegura();
    $expected = $_SESSION['csrf_token'] ?? null;
    $received = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
    if (!is_string($expected) || !is_string($received)
        || !hash_equals($expected, $received)) {
        response(403, false, null, 'Token CSRF inválido. Recarga la página');
    }
}
