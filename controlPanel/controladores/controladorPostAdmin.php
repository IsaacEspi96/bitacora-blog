<?php
require_once __DIR__ . '/../../includes/api.php';
require_once __DIR__ . '/../../clases/clasePost.php';
require_once __DIR__ . '/../../clases/claseCategoria.php';
require_once __DIR__ . '/../../includes/validacionPost.php';

exigirRol([1, 2]);


switch ($_POST['orden'] ?? '') {

    case 'listarPosts':
        $post = new Post();
        responder($post->listar());

    case 'buscarPost':
        $idPost = enteroPositivo($_POST['idPost'] ?? null);
        if ($idPost === null) {
            responderError('Identificador no válido.');
        }

        $post = new Post($idPost);
        $datos = $post->buscar();
        if ($datos === null) {
            responderError('El post no existe.', 404);
        }

        responder($datos);

    case 'borrar':
        $idPost = enteroPositivo($_POST['idPost'] ?? null);
        if ($idPost === null) {
            responderError('Identificador no válido.');
        }

        $post = new Post($idPost);

        if (rolActual() !== 1) {
            $datos = $post->buscar();
            if ($datos === null || (int) $datos['idUsuario'] !== idUsuarioActual()) {
                responderError('No tienes permiso para eliminar este post.', 403);
            }
        }

        if ($post->eliminar() === 0) {
            responderError('El post no existe.', 404);
        }

        responder(['exito' => 'El post se eliminó correctamente.']);

    case 'listarCategorias':
        $categoria = new Categoria();
        responder($categoria->listar());

    case 'guardarPost':
        $entrada = $_POST;
        $entrada['publicado'] = isset($_POST['publicado']);
        $datos = datosPostValidados($entrada);

        $idPost = enteroPositivo($_POST['idPost'] ?? null);

        if ($idPost === null) {
            $post = postDesdeDatos(null, $datos, idUsuarioActual());
            $post->insertar();

            responder(['exito' => 'El post se creó correctamente.', 'idPost' => $post->idPost], 201);
        }

        $existente = (new Post($idPost))->buscar();
        if ($existente === null) {
            responderError('El post no existe.', 404);
        }

        if (rolActual() !== 1 && (int) $existente['idUsuario'] !== idUsuarioActual()) {
            responderError('No tienes permiso para editar este post.', 403);
        }

        $datos['fechaCreacion'] = $datos['fechaCreacion'] ?? $existente['fechaCreacion'];
        postDesdeDatos($idPost, $datos)->editar();

        responder(['exito' => 'El post se editó correctamente.']);

    default:
        responderError('Orden no válida.');
}
