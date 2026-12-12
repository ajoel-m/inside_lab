<?php

declare(strict_types= 1);
require_once __DIR__ ."/Auditoria.php";

class AuditoriaRepository{
    public function __construct(
        private readonly PDO $pdo){
    }

    public function listar(string $accion ='', ?DateTimeImmutable $fechaHasta = null): ?array{
        $sql = 'SELECT r.id as id, r.usuario_id as usuario_id, u.nombre as usuario, r.accion as accion, r.fecha as fecha FROM registros r INNER JOIN usuarios u ON u.id = r.usuario_id WHERE 1=1';
        $params=[];

        if($accion !==''){
            $sql .= ' AND r.accion = :accion';
            $params['accion'] = $accion;
        }

        if($fechaHasta !== null){
            $sql .= ' AND r.fecha <= :fecha_hasta';
            $params['fecha'] = $fechaHasta->format('Y-m-d H:i:s');
        }

        $sql .= ' ORDER BY fecha DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);


        $logs = [];
        while($fila = $stmt->fetch()){
            $logs[] = Auditoria::desdeFila($fila);
        }

        return $logs;
    }
}

/*

$fechaInput = $_GET['fecha'] ?? '';
$fechaHasta = null;

if ($fechaInput !== '') {
    $parsed = DateTimeImmutable::createFromFormat('Y-m-d', $fechaInput);
    if ($parsed !== false) {
        $fechaHasta = $parsed;
    }
}

$logs = $repo->listar(accion: $_GET['accion'] ?? '', fechaHasta: $fechaHasta);
*/