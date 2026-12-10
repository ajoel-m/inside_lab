<?php
declare(strict_types= 1);
require_once __DIR__ ."/Usuario.php";
final class UsuarioRepository{
    public function __construct(
        private readonly PDO $pdo
    ){
    }

    public function listar(string $busqueda='', ?string $rol = null) : array{
        $sql = 'SELECT id, nombre, correo, rol FROM usuarios WHERE 1 = 1';
        $params = [];

        if($busqueda !== ''){
            $sql .= ' AND (nombre LIKE :busqueda OR correo LIKE :busqueda)';
            $params['busqueda'] = '%' . $busqueda . '%';
        }

        if($rol !== null && $rol !== ''){
            $sql .= ' AND (rol LIKE :rol';
            $params['rol'] = $rol;
        }

        $sql .= ' ORDER BY nombre ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $usuarios = [];
        while($fila = $stmt->fetch()){
            $usuarios[] = Usuario::desdeFila($fila);
        }
        return $usuarios;
    }
    
}