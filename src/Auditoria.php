<?php
declare(strict_types= 1);

class Auditoria{

    function __construct(
        private readonly int $id,
        private readonly int $usuario_id,
        private readonly string $accion,
        private readonly DateTimeImmutable $fecha
    ){
        if ($id < 1 || $usuario_id < 1 || trim($accion) === '' || mb_strlen($accion, 'UTF-8') > 120) {
            throw new DomainException('Invalid audit entry');
        }
    }

    public static function desdeFila(array $fila): self{
        return new self(
            id: (int) $fila['id'],
            usuario_id: (int) $fila['usuario_id'],
            accion: (string) $fila['accion'],
            fecha: new DateTimeImmutable((string) $fila['fecha'], new DateTimeZone('UTC'))
        );
    }

    public function getId(): int{return $this->id;}
    public function getUsuarioId(): int{return $this->usuario_id;}
    public function getAccion(): string{return $this->accion;}
    public function getFecha(): DateTimeImmutable{return $this->fecha;}

}