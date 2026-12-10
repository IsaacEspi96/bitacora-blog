<?php
require_once __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../clases/clasePost.php';
require_once __DIR__ . '/../includes/avatar.php';

function postConAvatar(array $fila)
{
    $fila['avatarUrl'] = urlAvatar($fila['autorAvatar'] ?? null);
    unset($fila['autorAvatar']);

    return $fila;
}

switch ($_POST['orden'] ?? '') {

    case 'listarBloque':
        $numeroBloque = max(1, (int) ($_POST['numeroBloque'] ?? 1));
        $tamanoBloque = min(50, max(1, (int) ($_POST['tamanoBloque'] ?? 5)));

        $post = new Post();
        $totalPosts = $post->contar();

        responder([
            'posts' => array_map('postConAvatar', $post->listarBloque($numeroBloque, $tamanoBloque)),
            'totalPosts' => $totalPosts,
            'totalBloques' => (int) ceil($totalPosts / $tamanoBloque),
            'tamanoBloque' => $tamanoBloque,
            'numeroBloque' => $numeroBloque
        ]);

    case 'listarCategoria':
        $idCategoria = enteroPositivo($_POST['idCategoria'] ?? null);
        if ($idCategoria === null) {
            responderError('Categoría no válida.');
        }

        $post = new Post();
        $post->idCategoria = $idCategoria;

        responder(array_map('postConAvatar', $post->listarPorCategoria()));

    case 'buscarPost':
        $idPost = enteroPositivo($_POST['idPost'] ?? null);
        if ($idPost === null) {
            responderError('Identificador no válido.');
        }

        $post = new Post($idPost);
        $datos = $post->buscarPublicado();
        if ($datos === null) {
            responderError('El post no existe.', 404);
        }

        responder(postConAvatar($datos));

    default:
        responderError('Orden no válida.');
}
