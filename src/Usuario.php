<?php

declare(strict_types=1);
require_once __DIR__ . '/validation/UsuarioValidation.php';

class Usuario{



    public function __construct( 
        private int $id,
        private string $nombre,
        private string $correo,
        private string $clave,
        private string $rol
        ){
        $this->id = UsuarioValidation::validarUsuarioId($id);
        $this->nombre = UsuarioValidation::validarUsuarioNombre($nombre);
        $this->correo = UsuarioValidation::validarUsuarioCorreo($correo);
        $this->rol = UsuarioValidation::validarUsuarioRol($rol);
        if ($clave === '') {
            throw new DomainException('Password hash required');
        }
    }

    public static function desdeFila(array $fila):self{
        return new self (
            id: (int) $fila['id'],
            nombre: (string) $fila['nombre'],
            correo: (string) $fila['correo'],
            clave: (string) $fila['clave'],
            rol: (string) $fila['rol']
        );
    }

    public function getId(): int{
        return $this->id;
    }
    public function getNombre ():string{
        return $this->nombre;
    }

    public function getCorreo ():string{
        return $this->correo;
    }

    public function getRol():string{
        return $this->rol;
    }

    public function getClave():string{
        return $this->clave;
    }
}