<?php
declare(strict_types=1);
require_once __DIR__ . "/../../config/ConnectionFactory.php";
require_once __DIR__ . "/../../config/sesion.php";
require_once __DIR__ . "/../../src/Auditoria.php";
require_once __DIR__ . "/../../src/AuditoriaRepository.php";
require_once __DIR__ . "/../../src/http/json.php";
require_once __DIR__ . "/../../src/seguridad/Autorizacion.php";
require_once __DIR__ . "/../../src/validation/RegistroValidation.php";




$usuario = requireAdmin();
if($_SERVER['REQUEST_METHOE'] !== 'GET'){
    response(400, false, ['error' => 'Metodo no permitido']);
}

$accion = $_GET['accion'];
if(!is_string($accion)){
    response(400, false, ['error' => 'El formato de acción es inválido']);
}
$fecha = $_GET['fechaHasta'];
if(RegistroValidation::registroValidarFecha($fecha) ===false || 
RegistroValidation::registroValidarFecha($fecha) ===null){
    response(400, false, ['error' => 'El formato de fecha es inválido']);
}
$usuario_id = $usuario['usuario_id'];
$pdo = ConnectionFactory::crearConn();
$audRepo = new AuditoriaRepository($pdo);

$registros = $audRepo->listar($accion, $fecha);

response(200, true, $registros);