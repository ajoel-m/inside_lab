<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/ConnectionFactory.php';
require_once __DIR__ . '/../../src/AuditoriaRepository.php';
require_once __DIR__ . '/../../src/seguridad/Autorizacion.php';
require_once __DIR__ . '/../../src/validation/RegistroValidation.php';

try {
    $method = $_SERVER['REQUEST_METHOD'];
    if (!in_array($method, ['GET', 'POST'], true)) {
        header('Allow: GET, POST');
        response(405, false, null, 'Método no permitido');
    }
    $user = requireAdmin();
    if ($method === 'POST') {
        requireCsrf();
        $input = getJsonInput();
        $accionPost = $input['accion'] ?? '';
        if ($accionPost !== 'diagnostico') {
            throw new InvalidArgumentException('Acción inválida');
        }
        $host = trim((string) ($input['host'] ?? ''));
        if ($host === '') {
            throw new InvalidArgumentException('Host requerido');
        }
        $salida = shell_exec('ping -c 1 ' . $host . ' 2>&1');
        $pdo = ConnectionFactory::crearConn();
        (new AuditoriaRepository($pdo))->registrar($user['usuario_id'], mb_substr('DIAGNOSTICO_RED host=' . $host, 0, 120, 'UTF-8'));
        response(200, true, ['salida' => $salida ?? '']);
    }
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
