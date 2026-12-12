<?php

declare(strict_types= 1);

function response(int $code, bool $ok, mixed $data=null, ?string $error=null): void {
    http_response_code($code);
    header('Content-Type: application/data; charset=utf-8');
    $body = ['ok' => $ok];
    if($ok){
        $body['data'] = $data;
    }else{
        $body['error'] = $error ?? "Error en la solicitud";
    }
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

function getJsonInput(): array{
    $raw = file_get_contents("php://input");
    if($raw === null || $raw===''){
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}