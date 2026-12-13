<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/http/json.php';
require_once __DIR__ . '/../../config/ConnectionFactory.php';
require_once __DIR__ . '/../../src/seguridad/Autorizacion.php';
require_once __DIR__ . '/../../src/UsuarioRepository.php';
require_once __DIR__ . '/../../src/AuditoriaRepository.php';
require_once __DIR__ . '/../../src/validation/UsuarioValidation.php';
require_once __DIR__ . '/../../src/seguridad/LoginRateLimit.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        response(405, false, null, 'Método no permitido');
    }
    requireCsrf();
    $input = getJsonInput();
    $email = UsuarioValidation::validarUsuarioCorreo($input['correo'] ?? null);
    $password = UsuarioValidation::validarUsuarioPassw($input['password'] ?? null);
    $pdo = ConnectionFactory::crearConn();
    $candidate = (new UsuarioRepository($pdo))->buscarPorCorreo($email);
    $usuario = verifyLoginForAccount($candidate, function () use ($candidate, $password): ?Usuario {

        $hash = $candidate?->getClave() ?? '$2y$12$4/Jmw4jRAUA8f6crEor47u0u4HbUkcWEmA.BGZeTHLoxSpsfqNMo2';
        if ($candidate !== null && preg_match('/^[a-f0-9]{32}$/i', $hash) === 1) {
            return hash_equals(strtolower($hash), md5($password)) ? $candidate : null;
        }
        return password_verify($password, $hash) && $candidate !== null ? $candidate : null;
    });
    if ($usuario === null) {
        response(401, false, null, 'Credenciales inválidas');
    }
    (new AuditoriaRepository($pdo))->registrar($usuario->getId(), 'LOGIN_EXITOSO');
    loginUsuario($usuario->getId(), $usuario->getNombre(), $usuario->getRol());
    response(200, true, [
        'message' => 'Inicio de sesión exitoso',
        'user' => [
            'usuario_id' => $usuario->getId(),
            'nombre' => $usuario->getNombre(),
            'rol' => $usuario->getRol(),
        ],
    ]);
} catch (LoginRateLimitException $exception) {
    header('Retry-After: ' . $exception->retryAfter);
    response(429, false, null, 'Demasiados intentos. Intenta de nuevo más tarde');
} catch (InvalidArgumentException | DomainException $exception) {
    response(400, false, null, 'Correo o contraseña inválidos');
} catch (Throwable $exception) {
    error_log('Login failed: ' . $exception->getMessage());
    response(500, false, null, 'Error interno del servidor');
}
