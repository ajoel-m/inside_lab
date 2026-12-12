<?php
declare(strict_types=1);

function iniciarSesionSegura():void{
    if(session_status() === PHP_SESSION_NONE){
        session_set_cookie_params([
            'lifetime' => time() + 3600,
            'httponly' => true,
            'path' => '/',
            'secure' => false,
            'samesite' => 'Lax'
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
