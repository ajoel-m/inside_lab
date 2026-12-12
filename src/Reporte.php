<?php
declare(strict_types= 1);

class Reporte{
    
    function __construct(
        private readonly int $id,
        private readonly int $usuario_id,
        private readonly string $codigo_clave, 
        private readonly string $titulo,
        private readonly string $detalle,
        private readonly bool $es_reservado,
        private readonly DateTimeImmutable $fecha_creado
    ){
    }

    public static function desdeFila(array $fila): self{
        return new self(
            id: (int) $fila['id'],
            usuario_id: (int) $fila['usuario_id'],
            codigo_clave: (string) $fila['codigo_clave'],
            titulo: (string) $fila['titulo'],
            detalle: (string) $fila['detalle'],
            es_reservado: (bool) $fila['es_reservado'],
            fecha_creado: new DateTimeImmutable((string) $fila['fecha_creado'])
        );
    }
    public function getId(): int {return $this->id;}
    public function getUsuarioId(): int {return $this->usuario_id;}
    public function getTitulo(): string {return $this->titulo;}
    public function getDetalle(): string {return $this->detalle;}
    public function getEsReservado(): bool {return $this->es_reservado;}
    public function getCreadoEn(): DateTimeImmutable {return $this->fecha_creado;}
    public function getCodigoClave(): string {return $this->codigo_clave;}

}