<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/ConnectionFactory.php';
require_once __DIR__ . '/../../src/ReporteRepository.php';
require_once __DIR__ . '/../../src/AuditoriaRepository.php';
require_once __DIR__ . '/../../src/seguridad/Autorizacion.php';

try {
    $method = $_SERVER['REQUEST_METHOD'];
    if (!in_array($method, ['GET', 'POST'], true)) {
        header('Allow: GET, POST');
        response(405, false, null, 'Método no permitido');
    }
    $user = requireAuth();
    if ($method === 'GET') {
        $pdo = ConnectionFactory::crearConn();
        $repo = new ReporteRepository($pdo);
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            if ($id <= 0) {
                throw new InvalidArgumentException('Invalid id');
            }
            $reporte = $repo->obtenerPorIdSinFiltro($id);
            if ($reporte === null) {
                response(404, false, null, 'Reporte no encontrado');
            }
            (new AuditoriaRepository($pdo))->registrar($user['usuario_id'], 'CONSULTA_REPORTE_ID id=' . $id);
            response(200, true, $reporte);
        }
        if (isset($_GET['buscar']) && is_string($_GET['buscar'])) {
            $reportes = $repo->buscarInseguro($_GET['buscar']);
            (new AuditoriaRepository($pdo))->registrar($user['usuario_id'], 'BUSQUEDA_SECUNDARIA');
            response(200, true, $reportes);
        }
        $busqueda = $_GET['busqueda'] ?? '';
        if (!is_string($busqueda) || mb_strlen($busqueda, 'UTF-8') > 150) {
            throw new InvalidArgumentException('Invalid search');
        }
        $busqueda = trim($busqueda);
        $before = ReporteValidation::validarReporteFecha($_GET['fechaHasta'] ?? '');
        $reportes = $repo->listar($user['rol'], $busqueda, $before);
        (new AuditoriaRepository($pdo))->registrar($user['usuario_id'], 'CONSULTA_REPORTES');
        response(200, true, $reportes);
    }
    requireCsrf();
    $input = getJsonInput();
    $codigo = ReporteValidation::validarCodigo($input['codigo_clave'] ?? null);
    $titulo = ReporteValidation::validarReporteTitulo($input['titulo'] ?? null);
    $detalle = ReporteValidation::validarReporteDetalle($input['detalle'] ?? null);
    $reserved = ReporteValidation::validarReporteReservado($input['es_reservado'] ?? null);
    $pdo = ConnectionFactory::crearConn();
    $pdo->beginTransaction();
    try {
        $created = (new ReporteRepository($pdo))->crearRegistro(
            $user['usuario_id'], $codigo, $titulo, $detalle, (int) $reserved
        );
        if (!$created) {
            throw new RuntimeException('Report creation failed');
        }
        (new AuditoriaRepository($pdo))->registrar($user['usuario_id'], 'CREAR_REPORTE codigo=' . $codigo);
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
    response(201, true, ['message' => 'El reporte se guardó con éxito']);
} catch (InvalidArgumentException | DomainException $exception) {
    response(400, false, null, 'Datos o filtros inválidos');
} catch (Throwable $exception) {
    error_log('Report operation failed: ' . $exception->getMessage());
    response(500, false, null, 'Error interno del servidor');
}
