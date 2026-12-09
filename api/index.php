<?php

define('API_SIN_SESION', true);

require_once __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../includes/apiRest.php';
require_once __DIR__ . '/../includes/apiPosts.php';
require_once __DIR__ . '/../includes/apiCategorias.php';

header('X-Content-Type-Options: nosniff');

$metodo = $_SERVER['REQUEST_METHOD'] === 'HEAD' ? 'GET' : $_SERVER['REQUEST_METHOD'];
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
define('API_BASE', $base);
$camino = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
$ruta = trim(substr($camino, strlen($base)), '/');
$segmentos = $ruta === '' ? [] : explode('/', $ruta);

if (count($segmentos) > 2) {
    responderError('Ruta no encontrada.', 404);
}

$recurso = $segmentos[0] ?? '';
$parametro = $segmentos[1] ?? null;

switch ($recurso) {

    case '':
        if ($metodo !== 'GET') {
            metodoNoPermitido(['GET']);
        }

        responder([
            'nombre' => 'API de Bitácora',
            'version' => '1.0.0',
            'recursos' => [
                'posts' => $base . '/posts',
                'categorias' => $base . '/categorias'
            ],
            'documentacion' => $base . '/openapi.yaml'
        ]);

    case 'posts':
        apiPosts($metodo, $parametro);

    case 'categorias':
        apiCategorias($metodo, $parametro);

    default:
        responderError('Ruta no encontrada.', 404);
}
