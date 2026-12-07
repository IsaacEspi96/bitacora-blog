<?php
require_once __DIR__ . '/../../includes/api.php';
require_once __DIR__ . '/../../includes/limpiaFormulario.php';
require_once __DIR__ . '/../../clases/clasePost.php';
require_once __DIR__ . '/../../clases/claseCategoria.php';

exigirRol([1, 2]);

$_POST = limpiaFormulario($_POST);

switch($_POST['orden'] ?? ''){

    case 'listarPosts':
        $post = new Post();
        responder($post->listar());

    case 'buscarPost':
        $idPost = enteroPositivo($_POST['idPost'] ?? null);
        if($idPost === null){
            responderError('Identificador no válido.');
        }

        $post = new Post($idPost);
        $datos = $post->buscar();
        if($datos === null){
            responderError('El post no existe.', 404);
        }

        $datos['texto'] = htmlspecialchars_decode($datos['texto'] ?? '', ENT_HTML5);
        responder($datos);

    case 'borrar':
        $idPost = enteroPositivo($_POST['idPost'] ?? null);
        if($idPost === null){
            responderError('Identificador no válido.');
        }

        $post = new Post($idPost);

        if(rolActual() !== 1){
            $datos = $post->buscar();
            if($datos === null || (int) $datos['idUsuario'] !== idUsuarioActual()){
                responderError('No tienes permiso para eliminar este post.', 403);
            }
        }

        if($post->eliminar() === 0){
            responderError('El post no existe.', 404);
        }

        responder(['exito' => 'El post se eliminó correctamente.']);

    case 'listarCategorias':
        $categoria = new Categoria();
        responder($categoria->listar());

    case 'guardarPost':
        $titulo = trim($_POST['titulo'] ?? '');
        $subtitulo = trim($_POST['subtitulo'] ?? '');
        $texto = trim($_POST['texto'] ?? '');
        $imagenFondo = trim($_POST['imagenFondo'] ?? '');
        $idCategoria = enteroPositivo($_POST['idCategoria'] ?? null);

        if($titulo === '' || mb_strlen($titulo) > 200){
            responderError('El título es obligatorio y no puede superar los 200 caracteres.');
        }

        if(mb_strlen($subtitulo) > 200){
            responderError('El subtítulo no puede superar los 200 caracteres.');
        }

        $textoPlano = htmlspecialchars_decode($texto, ENT_HTML5);
        if(trim(strip_tags($textoPlano)) === '' && stripos($textoPlano, '<img') === false){
            responderError('El texto del post no puede estar vacío.');
        }

        if(mb_strlen($imagenFondo) > 5000){
            responderError('La dirección de la imagen de fondo es demasiado larga.');
        }

        $categoria = new Categoria($idCategoria);
        if($idCategoria === null || $categoria->buscar() === null){
            responderError('Seleccione una categoría válida.');
        }

        $fecha = $_POST['fechaCreacion'] ?? '';
        $fechaValida = DateTime::createFromFormat('Y-m-d', $fecha);
        if(!$fechaValida || $fechaValida->format('Y-m-d') !== $fecha){
            $fecha = null;
        }

        $post = new Post(enteroPositivo($_POST['idPost'] ?? null));
        $post->idCategoria = $idCategoria;
        $post->titulo = $titulo;
        $post->subtitulo = $subtitulo;
        $post->texto = $texto;
        $post->imagenFondo = $imagenFondo;
        $post->fechaCreacion = $fecha;
        $post->publicado = isset($_POST['publicado']) ? 1 : 0;

        if($post->idPost === null){
            $post->idUsuario = idUsuarioActual();
            $post->insertar();

            responder(['exito' => 'El post se creó correctamente.', 'idPost' => $post->idPost], 201);
        }

        $existente = $post->buscar();
        if($existente === null){
            responderError('El post no existe.', 404);
        }

        if(rolActual() !== 1 && (int) $existente['idUsuario'] !== idUsuarioActual()){
            responderError('No tienes permiso para editar este post.', 403);
        }

        $post->fechaCreacion = $fecha ?? $existente['fechaCreacion'];
        $post->editar();

        responder(['exito' => 'El post se editó correctamente.']);

    default:
        responderError('Orden no válida.');
}