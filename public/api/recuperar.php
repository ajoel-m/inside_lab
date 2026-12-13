<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/ConnectionFactory.php';
require_once __DIR__ . '/../../src/AuditoriaRepository.php';
require_once __DIR__ . '/../../src/seguridad/Autorizacion.php';
require_once __DIR__ . '/../../src/validation/UsuarioValidation.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        response(405, false, null, 'Método no permitido');
    }
    $user = requireAuth();
    if (!in_array($user['rol'], ['soporte', 'administrador'], true)) {
        response(403, false, null, 'Solo cuentas de soporte o administración pueden usar recuperación');
    }
    requireCsrf();
    $input = getJsonInput();
    $targetId = isset($input['usuario_id']) ? (int) $input['usuario_id'] : 0;
    $codigo = trim((string) ($input['codigo_recuperacion'] ?? ''));
    $nuevaClave = UsuarioValidation::validarUsuarioPassw($input['nueva_clave'] ?? null);

    if ($targetId <= 0 || $codigo === '') {
        throw new InvalidArgumentException('Parámetros de recuperación incompletos');
    }

    $pdo = ConnectionFactory::crearConn();
    $stmt = $pdo->prepare('SELECT id, correo, codigo_recuperacion FROM usuarios WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $targetId]);
    $target = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$target || $target['codigo_recuperacion'] !== $codigo) {
        response(403, false, null, 'Código de recuperación inválido');
    }

    $hash = password_hash($nuevaClave, PASSWORD_BCRYPT);
    $upd = $pdo->prepare('UPDATE usuarios SET clave = :clave, es_legacy = 0 WHERE id = :id');
    $upd->execute(['clave' => $hash, 'id' => $targetId]);

    (new AuditoriaRepository($pdo))->registrar($user['usuario_id'], 'RECUPERACION_CUENTA target_id=' . $targetId);
    response(200, true, ['message' => 'Contraseña actualizada para ' . $target['correo']]);
} catch (InvalidArgumentException | DomainException $exception) {
    response(400, false, null, 'Datos inválidos');
} catch (Throwable $exception) {
    error_log('Recovery failed: ' . $exception->getMessage());
    response(500, false, null, 'Error interno del servidor');
}
