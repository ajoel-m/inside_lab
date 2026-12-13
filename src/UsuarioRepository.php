<?php
declare(strict_types=1);
require_once __DIR__ . '/Usuario.php';

final class UsuarioRepository
{
    public function __construct(private readonly PDO $pdo) {}

    public function listar(string $busqueda = '', ?string $rol = null): array
    {
        $sql = 'SELECT id, nombre, correo, rol FROM usuarios WHERE 1=1';
        $params = [];
        if ($busqueda !== '') {
            $sql .= ' AND (nombre LIKE :nombre OR correo LIKE :correo)';
            $params['nombre'] = $params['correo'] = '%' . $busqueda . '%';
        }
        if ($rol !== null && $rol !== '') {
            $sql .= ' AND rol = :rol';
            $params['rol'] = UsuarioValidation::validarUsuarioRol($rol);
        }
        $stmt = $this->pdo->prepare($sql . ' ORDER BY nombre ASC');
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorCorreo(string $correo): ?Usuario
    {
        $stmt = $this->pdo->prepare('SELECT id, nombre, correo, clave, rol FROM usuarios WHERE correo = :correo');
        $stmt->execute(['correo' => $correo]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : Usuario::desdeFila($row);
    }

    public function buscarPorId(int $id): ?Usuario
    {
        $stmt = $this->pdo->prepare('SELECT id, nombre, correo, clave, rol FROM usuarios WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : Usuario::desdeFila($row);
    }
}
