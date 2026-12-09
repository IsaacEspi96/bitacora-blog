<?php

require_once __DIR__ . '/../clases/claseCategoria.php';
require_once __DIR__ . '/apiRest.php';

function apiCategorias($metodo, $parametro)
{
    if ($parametro !== null) {
        responderError('Ruta no encontrada.', 404);
    }

    if ($metodo !== 'GET') {
        metodoNoPermitido(['GET']);
    }

    $filas = (new Categoria())->listar();

    responder(array_map(fn($fila) => [
        'idCategoria' => (int) $fila['idCategoria'],
        'nombreCategoria' => $fila['nombreCategoria']
    ], $filas));
}
