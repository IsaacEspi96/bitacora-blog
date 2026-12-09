<?php

require_once __DIR__ . '/../clases/clasePost.php';
require_once __DIR__ . '/apiRest.php';
require_once __DIR__ . '/validacionPost.php';

const API_TAMANO_DEFECTO = 10;
const API_TAMANO_MAXIMO = 50;
const API_PAGINA_MAXIMA = 100000;

function apiPosts($metodo, $parametro)
{
    if ($parametro === null) {
        switch ($metodo) {
            case 'GET':
                apiListarPosts();
            case 'POST':
                apiCrearPost();
            default:
                metodoNoPermitido(['GET', 'POST']);
        }
    }

    $idPost = enteroPositivo($parametro);

    if ($idPost === null) {
        responderError('Identificador de post no válido.');
    }

    switch ($metodo) {
        case 'GET':
            apiVerPost($idPost);
        case 'PUT':
            apiEditarPost($idPost);
        case 'DELETE':
            apiBorrarPost($idPost);
        default:
            metodoNoPermitido(['GET', 'PUT', 'DELETE']);
    }
}

function apiListarPosts()
{
    $pagina = parametroEntero('pagina', 1, API_PAGINA_MAXIMA);
    $tamano = parametroEntero('tamano', API_TAMANO_DEFECTO, API_TAMANO_MAXIMO);
    $idCategoria = parametroEntero('categoria', null);

    $post = new Post();
    $total = $post->contar($idCategoria);
    $filas = $post->listarBloque($pagina, $tamano, $idCategoria);

    responder([
        'posts' => array_map(fn($fila) => formatearPostApi($fila, false), $filas),
        'pagina' => $pagina,
        'tamano' => $tamano,
        'totalPosts' => $total,
        'totalPaginas' => (int) ceil($total / $tamano)
    ]);
}

function apiVerPost($idPost)
{
    $fila = (new Post($idPost))->buscarPublicado();

    if ($fila === null) {
        responderError('El post no existe.', 404);
    }

    responder(formatearPostApi($fila, true));
}

function cargarPostModificable($idPost, array $usuario)
{
    $existente = (new Post($idPost))->buscar();

    if ($existente === null) {
        responderError('El post no existe.', 404);
    }

    if ((int) $usuario['idRol'] !== 1 && (int) $existente['idUsuario'] !== (int) $usuario['idUsuario']) {
        responderError('No tiene permiso para modificar este post.', 403);
    }

    return $existente;
}

function apiCrearPost()
{
    $usuario = exigirUsuarioApi([1, 2]);
    $datos = datosPostValidados(cuerpoJson());

    $post = postDesdeDatos(null, $datos, (int) $usuario['idUsuario']);
    $post->insertar();

    header('Location: ' . API_BASE . '/posts/' . $post->idPost);
    responder(formatearPostApi($post->buscar(), true), 201);
}

function apiEditarPost($idPost)
{
    $usuario = exigirUsuarioApi([1, 2]);
    $existente = cargarPostModificable($idPost, $usuario);
    $entrada = cuerpoJson();

    $actual = [
        'idCategoria' => $existente['idCategoria'],
        'titulo' => $existente['titulo'],
        'subtitulo' => $existente['subtitulo'],
        'texto' => $existente['texto'],
        'imagenFondo' => $existente['imagenFondo'],
        'fechaCreacion' => $existente['fechaCreacion'],
        'publicado' => (bool) $existente['publicado']
    ];

    $datos = datosPostValidados(array_merge($actual, array_intersect_key($entrada, $actual)));

    postDesdeDatos($idPost, $datos)->editar();

    responder(formatearPostApi((new Post($idPost))->buscar(), true));
}

function apiBorrarPost($idPost)
{
    $usuario = exigirUsuarioApi([1, 2]);
    cargarPostModificable($idPost, $usuario);

    (new Post($idPost))->eliminar();

    responderSinContenido();
}
