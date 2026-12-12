<?php

declare(strict_types=1);

require_once __DIR__ . "../../src/http/json.php";
require_once __DIR__ . "../../config/sesion.php";

if($_SERVER['REQUEST_METHOD'] !== 'GET'){
    response(400, false, ['error' => 'Metodo no permitdo']);
}
iniciarSesionSegura();
$_SESSION = [];

if(ini_get('session.use_cookies')){
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',

        time() - 47000,
        $params['httponly'],
        $params['path'],
        $params['secure'],
        $params['samesite']
    );
}
session_destroy();
response(200, ['message' => 'Sesión cerrada con éxito']);