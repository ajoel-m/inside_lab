<?php

declare(strict_types=1);
require_once __DIR__ . "/Reporte.php";

final class ReporteRepository{
    public function __construct(
        private readonly PDO $pdo
    ){
    }

    public function listar(string $busqueda='', ?DateTimeImmutable $fechaHasta= null): array{
        $sql = 'SELECT id, usuario_id, codigo_clave, titulo, detalle, es_reservado, creado_en FROM reportes WHERE 1=1';
        $params = [];

        if($busqueda!==''){
            $sql .= ' AND (titulo LIKE :titulo OR codigo_clave LIKE :codigo_clave)';
            $params['titulo'] = '%' . $busqueda . '%'; 
            $params['codigo_clave'] = '%' . $busqueda . '%'; 
        }

        if($fechaHasta !== null){
            $sql .= ' AND creado_en <= :fechaHasta';
            $params['fechaHasta'] = $fechaHasta->format('Y-m-d H:i:s');
        }

        $sql .= ' ORDER BY creado_en DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $reportes = [];

        while($fila = $stmt->fetch()){
            $reportes[] = Reporte::desdeFila($fila);
        }
        return $reportes;
    }

    public function crearRegistro(int $usuario_id, string $codigo_clave,
        string $titulo, string $detalle, int $es_reservado 
    ): bool{
        $sql = 'INSERT INTO reportes (usuario_id, codigo_clave, titulo, detalle, es_reservado) values (';
        $sql .= ':usuario_id, :codigo_clave, :titulo, :detalle, :es_reservado)';

        $params= [];
        $params['usuario_id'] = $usuario_id;
        $params['codigo_clave'] = $codigo_clave;
        $params['titulo'] = $titulo;
        $params['detalle'] = $detalle;
        $params['es_reservado'] = $es_reservado;
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute($params); 

    }
}