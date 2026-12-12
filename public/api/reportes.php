<?php
declare(strict_types= 1);

require_once __DIR__ . "/../../config/ConnectionFactory.php";
require_once __DIR__ . "/../../config/sesion.php";
require_once __DIR__ . "/../../src/Reporte.php";
require_once __DIR__ . "/../../src/ReporteRepository.php";
require_once __DIR__ . "/../../src/validation/ReporteValidation.php";
require_once __DIR__ . "/../../src/http/json.php";
require_once __DIR__ . "/../../src/seguridad/Autorizacion.php";

$user = requireAuth();
$pdo = ConnectionFactory::crearConn();
$rprRepo = new ReporteRepository($pdo);
$method = $_SERVER['REQUEST_METHOD'];

if($method === 'GET'){
    $filtros = [
        'busqueda' => $_GET['busqueda']??'',
        'fechaHasta' => $_GET['fechaHasta'] ?? ''
    ];
    
    if(!is_string(ReporteValidation::validarReporteDetalle($filtros['busqueda']))){
        response(400, false, ['error' => 'La búsqueda es inválida']);
    }

    if(!is_string($filtros['fechaHasta']) || ReporteValidation::validarReporteFecha($filtros['fechaHasta'])===null){
        response(400, false, ['error' => 'El filtro de fecha es inválido']);
    }

    $reportes = [];
    $reportes = $rprRepo->listar($filtros['busqueda'], $filtros['fechaHasta']);


    response(200, true, $reportes);
}

if($method='POST'){
    $input = getJsonInput();
    $titulo = $input['titulo'];
    if(!is_string(ReporteValidation::validarReporteTitulo($titulo))){
        response(400, false, ['error' => 'El formato del título es inválido']);
    }
    $detalle = $input['detalle'];
    if(!is_string(ReporteValidation::validarReporteDetalle($detalle))){
        response(400, false, ['error' => 'El formato del detalle es inválido']);
    }
    $codigo_clave = $input['codigo_clave'];
    if(!is_string($codigo_clave)){
        response(400, false, ['error' => 'El código no puede estar vacío']);
    }
    $es_reservado = $input['es_reservado'];
    if(!is_bool(ReporteValidation::validarReporteReservado($input['es_reservado']))){
        response(400, false, ['error' => 'El formato del campo de la reserva es inválido']);
    }

    $flag = $rprRepo->crearRegistro(
        (int) $user['usuario_id'], $codigo_clave, $titulo, $detalle, $es_reservado
        );
    if(!$flag){
        response(400, false, ['error' => 'No se pudo guardar el reporte']);
    }
    response(200, true, ['message' => 'El reporte se guardó con éxito']);
}

header('Allow: GET or POST');
response(400, false, ['error' => 'Metodos permitidos: GET o POST']);
