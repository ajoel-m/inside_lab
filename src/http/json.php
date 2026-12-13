<?php
declare(strict_types=1);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
require_once __DIR__ . '/../../config/logs.php';

function response(int $code, bool $ok, mixed $data = null, ?string $error = null): never
{
    $body = $ok ? ['ok' => true, 'data' => $data]
        : ['ok' => false, 'error' => $error ?? 'Error en la solicitud'];
    try {
        $json = json_encode($body, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        error_log('JSON encoding failed');
        $code = 500;
        $json = '{"ok":false,"error":"Error interno del servidor"}';
    }
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo $json;
    exit;
}

function getJsonInput(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        throw new InvalidArgumentException('JSON body required');
    }
    try {
        $input = json_decode($raw, false, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw new InvalidArgumentException('Invalid JSON', 0, $exception);
    }
    if (!$input instanceof stdClass) {
        throw new InvalidArgumentException('JSON object required');
    }
    return get_object_vars($input);
}
