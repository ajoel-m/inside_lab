<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/seguridad/Autorizacion.php';
require_once __DIR__ . '/../../config/ConnectionFactory.php';
require_once __DIR__ . '/../../src/AuditoriaRepository.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        response(405, false, null, 'Método no permitido');
    }
    $user = requireAuth();
    requireCsrf();
    try {
        $pdo = ConnectionFactory::crearConn();
        (new AuditoriaRepository($pdo))->registrar($user['usuario_id'], 'LOGOUT');
    } catch (Throwable $exception) {

        error_log('Logout audit failed: ' . $exception->getMessage());
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'],
        ]);
    }
    if (!session_destroy()) {
        throw new RuntimeException('Session destruction failed');
    }
    response(200, true, ['message' => 'Sesión cerrada con éxito']);
} catch (Throwable $exception) {
    error_log('Logout failed: ' . $exception->getMessage());
    response(500, false, null, 'Error interno del servidor');
}
