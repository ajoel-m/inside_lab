<?php
declare(strict_types=1);
require_once __DIR__ . "/../../src/http/json.php";
require_once __DIR__ . "/../../config/ConnectionFactory.php";
require_once __DIR__ . "/../../config/sesion.php";
require_once __DIR__ . "/../../src/Usuario.php";
require_once __DIR__ . "/../../src/UsuarioRepository.php";
require_once __DIR__ . "/../../src/validation/UsuarioValidation.php";

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    response(400, false, ['error' => 'Método no permitido']);
}

$input = getJsonInput();
$email = UsuarioValidation::validarUsuarioCorreo($input['correo'])?? '';
$clave = UsuarioValidation::validarUsuarioPassw($input['password'])?? '';

if($email ==='' || !$clave || $clave === ''){
    response(400, false, ['error' => 'Error en el usuario o contraseña']);
}

$pdo = ConnectionFactory::crearConn();
$usrRep = new UsuarioRepository($pdo);
$usuario = $usrRep->buscarPorCorreo($email);
if($usuario === null){
    response(400, false, ['error' => 'Usuario no encontrado']);
}

if(!password_verify($clave, $usuario->getClave())){
    response(400, false, ['error' => 'Credenciales inválidas']);
}

iniciarSesionSegura();
loginUsuario($usuario->getId, $usuario->getNombre(), $usuario->rol);
response(200, true, [
    'message' =>'Inicio de sesion exitoso',
    'user' => $_SESSION['usuario_id']]);