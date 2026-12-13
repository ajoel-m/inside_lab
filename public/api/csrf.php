<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/sesion.php';
require_once __DIR__ . '/../../src/http/json.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        header('Allow: GET');
        response(405, false, null, 'Método no permitido');
    }
    response(200, true, ['csrf_token' => csrfToken()]);
} catch (Throwable $exception) {
    error_log('CSRF session initialization failed: ' . $exception->getMessage());
    response(500, false, null, 'Error interno del servidor');
}
