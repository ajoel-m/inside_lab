<?php
declare(strict_types=1);

function iniciarSesionSegura():void{
    if(session_status() === PHP_SESSION_NONE){
        session_start([
            'cookie_httponly' => true,
            'cookie_secure' => false,
            'cookie_samesite' => 'Lax'
        ]);
    }
}

function loginUsuario(int $id, string $nombre, string $rol): void{
    iniciarSesionSegura();
    session_regenerate_id(true);

    $_SESSION['usuario_id'] = $id;
    $_SESSION['nombre'] = $nombre;
    $_SESSION['rol'] = $rol;

}