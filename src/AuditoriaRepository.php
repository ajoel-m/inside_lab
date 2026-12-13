<?php
declare(strict_types=1);
require_once __DIR__ . '/Auditoria.php';

final class AuditoriaRepository
{
    public function __construct(private readonly PDO $pdo) {}

    public function listar(string $accion = '', ?DateTimeImmutable $fechaHasta = null): array
    {
        $sql = 'SELECT r.*, u.nombre AS usuario FROM registros r JOIN usuarios u ON u.id = r.usuario_id WHERE 1=1';
        $params = [];
        if ($accion !== '') {
            $sql .= ' AND r.accion = :accion';
            $params['accion'] = $accion;
        }
        if ($fechaHasta !== null) {
            $sql .= ' AND r.fecha < :before';
            $params['before'] = $fechaHasta->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
        }
        $stmt = $this->pdo->prepare($sql . ' ORDER BY r.fecha DESC, r.id DESC');
        $stmt->execute($params);
        $logs = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $registro = Auditoria::desdeFila($fila);
            $logs[] = [
                'id' => $registro->getId(),
                'usuario_id' => $registro->getUsuarioId(),
                'usuario' => (string) $fila['usuario'],
                'accion' => $registro->getAccion(),
                'fecha' => $registro->getFecha()->format('Y-m-d H:i:s'),
            ];
        }
        return $logs;
    }

    public function registrar(int $usuario_id, string $accion): void
    {
        $accion = trim($accion);
        if ($usuario_id < 1 || $accion === '' || mb_strlen($accion, 'UTF-8') > 120) {
            throw new InvalidArgumentException('Invalid audit entry');
        }
        $stmt = $this->pdo->prepare('INSERT INTO registros (usuario_id, accion) VALUES (:usuario_id, :accion)');
        $stmt->execute(['usuario_id' => $usuario_id, 'accion' => $accion]);
    }
}
