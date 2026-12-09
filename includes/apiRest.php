<?php

require_once __DIR__ . '/../clases/usuario.php';

const API_CUERPO_MAXIMO = 5242880;

function metodoNoPermitido(array $permitidos)
{
    header('Allow: ' . implode(', ', $permitidos));
    responderError('Método no permitido.', 405);
}

function responderSinContenido()
{
    header_remove('Content-Type');
    http_response_code(204);
    exit;
}

function parametroEntero($nombre, $porDefecto, $maximo = null)
{
    if (!isset($_GET[$nombre])) {
        return $porDefecto;
    }

    $numero = is_string($_GET[$nombre]) ? enteroPositivo($_GET[$nombre]) : null;

    if ($numero === null) {
        responderError('El parámetro ' . $nombre . ' no es válido.');
    }

    if ($maximo !== null && $numero > $maximo) {
        responderError('El parámetro ' . $nombre . ' no puede superar ' . $maximo . '.');
    }

    return $numero;
}

function formatearPostApi(array $fila, $conTexto)
{
    $post = [
        'idPost' => (int) $fila['idPost'],
        'titulo' => $fila['titulo'],
        'subtitulo' => $fila['subtitulo']
    ];

    if ($conTexto) {
        $post['texto'] = $fila['texto'];
    }

    return $post + [
        'imagenFondo' => $fila['imagenFondo'],
        'fechaCreacion' => $fila['fechaCreacion'],
        'publicado' => (bool) $fila['publicado'],
        'idCategoria' => (int) $fila['idCategoria'],
        'nombreCategoria' => $fila['nombreCategoria'],
        'autor' => $fila['nombreCompleto']
    ];
}

function noAutenticado($mensaje)
{
    header('WWW-Authenticate: Basic realm="API de Bitácora", charset="UTF-8"');
    responderError($mensaje, 401);
}

function credencialesBasic()
{
    if (isset($_SERVER['PHP_AUTH_USER'])) {
        return [$_SERVER['PHP_AUTH_USER'], $_SERVER['PHP_AUTH_PW'] ?? ''];
    }

    $cabecera = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';

    if (!preg_match('/^Basic\s+(\S+)$/i', $cabecera, $coincidencia)) {
        return null;
    }

    $decodificado = base64_decode($coincidencia[1], true);

    if ($decodificado === false || !str_contains($decodificado, ':')) {
        return null;
    }

    return explode(':', $decodificado, 2);
}

function exigirUsuarioApi(array $roles)
{
    $credenciales = credencialesBasic();

    if ($credenciales === null) {
        noAutenticado('Se requiere autenticación.');
    }

    $fila = (new Usuario(null, $credenciales[0], $credenciales[1]))->validar();

    if ($fila === null) {
        usleep(400000);
        noAutenticado('Usuario o contraseña incorrectos.');
    }

    if (!in_array((int) $fila['idRol'], $roles, true)) {
        responderError('No tiene permisos para realizar esta acción.', 403);
    }

    return $fila;
}

function cuerpoJson()
{
    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
        responderError('El contenido debe enviarse como application/json.', 415);
    }

    $texto = file_get_contents('php://input', false, null, 0, API_CUERPO_MAXIMO + 1);

    if ($texto === false || strlen($texto) > API_CUERPO_MAXIMO) {
        responderError('El cuerpo de la petición es demasiado grande.', 413);
    }

    $datos = json_decode($texto, true);

    if (!is_array($datos) || array_is_list($datos)) {
        responderError('El cuerpo debe ser un objeto JSON con los datos del post.');
    }

    return $datos;
}
