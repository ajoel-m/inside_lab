<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/ConnectionFactory.php';
require_once __DIR__ . '/../../src/AuditoriaRepository.php';
require_once __DIR__ . '/../../src/seguridad/Autorizacion.php';
require_once __DIR__ . '/../../src/validation/RegistroValidation.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        header('Allow: GET');
        response(405, false, null, 'Método no permitido');
    }
    $user = requireAdmin();
    $accion = $_GET['accion'] ?? '';
    if (!is_string($accion) || mb_strlen($accion, 'UTF-8') > 120) {
        throw new InvalidArgumentException('Invalid action');
    }
    $before = RegistroValidation::registroValidarFecha($_GET['fechaHasta'] ?? '');
    $pdo = ConnectionFactory::crearConn();
    $audit = new AuditoriaRepository($pdo);
    $registros = $audit->listar(trim($accion), $before);
    $audit->registrar($user['usuario_id'], 'VER_AUDITORIA_COMPLETA');
    response(200, true, $registros);
} catch (InvalidArgumentException | DomainException $exception) {
    response(400, false, null, 'Filtros inválidos');
} catch (Throwable $exception) {
    error_log('Audit operation failed: ' . $exception->getMessage());
    response(500, false, null, 'Error interno del servidor');
}
