<?php

require_once __DIR__ . '/../../../vendor/autoload.php';

Dotenv\Dotenv::createImmutable(__DIR__ . '/../../../', 'Bitacora.env')->load();

function conexionBD()
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    try {
        $dsn = 'mysql:host=' . $_ENV['bDatosServer'] . ';dbname=' . $_ENV['bDatos'] . ';charset=utf8mb4';
        $pdo = new PDO($dsn, $_ENV['bDatosUser'], $_ENV['bDatosPass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        $pdo->exec("SET time_zone = '" . date('P') . "'");
    } catch (PDOException $e) {
        return ['error' => 'Error Temporal: No se puede conectar con la base de datos.'];
    }

    return $pdo;
}
