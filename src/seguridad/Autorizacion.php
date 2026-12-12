<?php
declare (strict_types=1);
require_once __DIR__ . "/../../config/sesion.php";
require_once __DIR__ . "/../http/json.php";
function requireAuth():array{
    iniciarSesionSegura();
    if(empty($_SESSION['user'])){
        response(401, false, ['error' => 'No autenticado. Inicia sesión primero']);
    }
    return $_SESSION['usuario_id'];
}

function requireAdmin(): array{
    $user = requireAuth();
    if(($user['rol'] ?? '') !== 'admin'){
        response(403, false, ['error' => 'Acceso denegado. Se requiere el rol de administrador']);
    }
    return $user;
}