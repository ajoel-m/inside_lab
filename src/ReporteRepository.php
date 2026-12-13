<?php
declare(strict_types=1);
require_once __DIR__ . '/Reporte.php';

final class ReporteRepository
{
    public function __construct(private readonly PDO $pdo) {}

    public function listar(string $rol, string $busqueda = '', ?DateTimeImmutable $fechaHasta = null): array
    {
        $sql = 'SELECT r.*, u.nombre AS usuario FROM reportes r JOIN usuarios u ON u.id = r.usuario_id WHERE 1=1';
        $params = [];
        if ($rol !== 'administrador') {
            $sql .= ' AND r.es_reservado = 0';
        }
        if ($busqueda !== '') {
            $sql .= ' AND (r.titulo LIKE :titulo OR r.codigo_clave LIKE :codigo_clave)';
            $params['titulo'] = $params['codigo_clave'] = '%' . $busqueda . '%';
        }
        if ($fechaHasta !== null) {
            $sql .= ' AND r.creado_en < :before';
            $params['before'] = $fechaHasta->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
        }
        $stmt = $this->pdo->prepare($sql . ' ORDER BY r.creado_en DESC, r.id DESC');
        $stmt->execute($params);
        $reportes = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $reporte = Reporte::desdeFila($fila);
            $reportes[] = [
                'id' => $reporte->getId(),
                'usuario_id' => $reporte->getUsuarioId(),
                'usuario' => (string) $fila['usuario'],
                'codigo_clave' => $reporte->getCodigoClave(),
                'titulo' => $reporte->getTitulo(),
                'detalle' => $reporte->getDetalle(),
                'es_reservado' => $reporte->getEsReservado(),
                'creado_en' => $reporte->getCreadoEn()->format('Y-m-d H:i:s'),
            ];
        }
        return $reportes;
    }

    public function crearRegistro(int $usuario_id, string $codigo_clave, string $titulo, string $detalle, int $es_reservado): bool
    {
        ReporteValidation::validarUsuarioId($usuario_id);
        $codigo_clave = ReporteValidation::validarCodigo($codigo_clave);
        $titulo = ReporteValidation::validarReporteTitulo($titulo);
        $detalle = ReporteValidation::validarReporteDetalle($detalle);
        $reserved = ReporteValidation::validarReporteReservado($es_reservado);
        $stmt = $this->pdo->prepare('INSERT INTO reportes (usuario_id, codigo_clave, titulo, detalle, es_reservado) VALUES (:usuario_id, :codigo_clave, :titulo, :detalle, :es_reservado)');
        return $stmt->execute([
            'usuario_id' => $usuario_id, 'codigo_clave' => $codigo_clave,
            'titulo' => $titulo, 'detalle' => $detalle, 'es_reservado' => (int) $reserved,
        ]);
    }
}
