<?php

require_once __DIR__ . '/../clases/clasePost.php';
require_once __DIR__ . '/../clases/claseCategoria.php';

const POST_LONGITUD_TITULO = 200;
const POST_LONGITUD_SUBTITULO = 200;
const POST_LONGITUD_IMAGEN = 5000;

function campoTextoPost(array $entrada, $clave, $etiqueta)
{
    $valor = $entrada[$clave] ?? '';

    if ($valor === null) {
        return '';
    }

    if (!is_string($valor)) {
        responderError('El campo ' . $etiqueta . ' debe ser texto.');
    }

    return trim($valor);
}

function datosPostValidados(array $entrada)
{
    $titulo = campoTextoPost($entrada, 'titulo', 'título');
    $subtitulo = campoTextoPost($entrada, 'subtitulo', 'subtítulo');
    $texto = campoTextoPost($entrada, 'texto', 'texto');
    $imagenFondo = campoTextoPost($entrada, 'imagenFondo', 'imagen de fondo');
    $fecha = campoTextoPost($entrada, 'fechaCreacion', 'fecha de creación');

    if ($titulo === '' || mb_strlen($titulo) > POST_LONGITUD_TITULO) {
        responderError('El título es obligatorio y no puede superar los ' . POST_LONGITUD_TITULO . ' caracteres.');
    }

    if (mb_strlen($subtitulo) > POST_LONGITUD_SUBTITULO) {
        responderError('El subtítulo no puede superar los ' . POST_LONGITUD_SUBTITULO . ' caracteres.');
    }

    if (trim(strip_tags($texto)) === '' && stripos($texto, '<img') === false) {
        responderError('El texto del post no puede estar vacío.');
    }

    if (mb_strlen($imagenFondo) > POST_LONGITUD_IMAGEN) {
        responderError('La dirección de la imagen de fondo es demasiado larga.');
    }

    $valorCategoria = $entrada['idCategoria'] ?? null;
    $idCategoria = (is_int($valorCategoria) || is_string($valorCategoria)) ? enteroPositivo($valorCategoria) : null;

    if ($idCategoria === null || (new Categoria($idCategoria))->buscar() === null) {
        responderError('Seleccione una categoría válida.');
    }

    if ($fecha !== '') {
        $fechaValida = DateTime::createFromFormat('Y-m-d', $fecha);

        if (!$fechaValida || $fechaValida->format('Y-m-d') !== $fecha) {
            responderError('La fecha de creación no es válida. Use el formato AAAA-MM-DD.');
        }
    }

    return [
        'idCategoria' => $idCategoria,
        'titulo' => $titulo,
        'subtitulo' => $subtitulo,
        'texto' => $texto,
        'imagenFondo' => $imagenFondo,
        'fechaCreacion' => $fecha === '' ? null : $fecha,
        'publicado' => filter_var($entrada['publicado'] ?? false, FILTER_VALIDATE_BOOLEAN) ? 1 : 0
    ];
}

function postDesdeDatos($idPost, array $datos, $idUsuario = null)
{
    return new Post(
        $idPost,
        $datos['idCategoria'],
        $idUsuario,
        $datos['titulo'],
        $datos['subtitulo'],
        $datos['texto'],
        $datos['imagenFondo'],
        $datos['fechaCreacion'],
        $datos['publicado']
    );
}
