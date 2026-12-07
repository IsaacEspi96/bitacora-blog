<?php

require_once __DIR__ . '/sesion.php';

ini_set('display_errors', '0');
ini_set('log_errors', '1');

header('Content-Type: application/json; charset=utf-8');

set_exception_handler(function ($excepcion) {
    error_log('Bitácora: ' . $excepcion->getMessage() . ' (' . $excepcion->getFile() . ':' . $excepcion->getLine() . ')');
    responder(['error' => 'Ha ocurrido un error inesperado. Inténtelo de nuevo más tarde.'], 500);
});

function responder($datos, $codigo = 200)
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function responderError($mensaje, $codigo = 400)
{
    responder(['error' => $mensaje], $codigo);
}

function enteroPositivo($valor)
{
    $numero = filter_var($valor, FILTER_VALIDATE_INT);

    return ($numero !== false && $numero > 0) ? $numero : null;
}
