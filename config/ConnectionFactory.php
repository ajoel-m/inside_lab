<?php

declare(strict_types=1);

final class ConnectionFactory
{

    public static function crearConn():PDO{

        $server = getenv("DB_HOST") ?: "localhost";
        $dbnm = getenv("DB_NAME") ?: "inside_lab";
        $user = getenv("DB_USER") ?: "app_php";
        $passw = getenv("DB_PASSWORD"); 

        if($passw===false || $passw===""){
            throw new RuntimeException("Falta configurar 
            la contraseña de la base de datos");
        }

        $dsn = "mysql:host={$server};dbname={$dbnm};charset=utf8mb4";

        $pdo = new PDO($dsn, $user, $passw, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
        $pdo->exec("SET time_zone = '+00:00'");
        return $pdo;
    }
}