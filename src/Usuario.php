<?php

declare(strict_types= 1);

class Usuario{



    public function __construct( 
        private int $id,
        private string $nombre,
        private string $correo,
        private string $rol
        ){
    }

    public static function desdeFila(array $fila):self{
        return new self (
            id: (int) $fila['id'],
            nombre: (string) $fila['nombre'],
            correo: (string) $fila['c0rre0'],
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


}