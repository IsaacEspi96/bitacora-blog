<?php
require_once __DIR__ . '/../../includes/sesion.php';
require_once __DIR__ . '/../../includes/limpiaFormulario.php';
require_once __DIR__ . '/../../clases/clasePost.php';
require_once __DIR__ . '/../../clases/usuario.php';
require_once __DIR__ . '/../../clases/claseCategoria.php';

$_POST = limpiaFormulario($_POST);

exigirRol([1, 2]);

switch($_POST['orden'] ?? ''){

    case 'listarPosts':
        $post = new Post();
        $listaPosts = $post->listar();

        $usuario = new Usuario();
        $categoria = new Categoria();
        for($n = 0; $n < count($listaPosts); $n++){
            $usuario->idUsuario = $listaPosts[$n]['idUsuario'];
            $listaPosts[$n]['nombreUsuario'] = $usuario->buscarNombre();

            $categoria->idCategoria = $listaPosts[$n]['idCategoria'];
            $listaPosts[$n]['nombreCategoria'] = $categoria->buscarNombre();
        }

        echo json_encode($listaPosts);
    break;

    case 'buscarPost':
        $post = new Post();
        $post->idPost = $_POST['idPost'] ?? null;
        $resultado = $post->buscar();

        $usuario = new Usuario();
        $usuario->idUsuario = $resultado['idUsuario'];
        $resultado['nombreUsuario'] = $usuario->buscarNombre();
        $resultado['texto'] = htmlspecialchars_decode($resultado['texto'], ENT_HTML5);

        echo json_encode($resultado);
    break;

    case 'borrar':
        $post = new Post();
        $post->idPost = $_POST['idPost'] ?? null;

        if(rolActual() !== 1){
            $datosPost = $post->buscar();
            if(empty($datosPost['idUsuario']) || (int) $datosPost['idUsuario'] !== idUsuarioActual()){
                http_response_code(403);
                echo json_encode(['error' => 'No tienes permiso para eliminar este post']);
                break;
            }
        }

        echo json_encode($post->eliminar());
    break;

    case 'listarCategorias':
        $categorias = new Categoria();
        echo json_encode($categorias->listar());
    break;

    case 'guardarPost':
        $post = new Post();
        $post->idPost = $_POST['idPost'] ?? '';
        $post->idCategoria = $_POST['idCategoria'] ?? null;
        $post->titulo = $_POST['titulo'] ?? '';
        $post->subtitulo = $_POST['subtitulo'] ?? '';
        $post->texto = $_POST['texto'] ?? '';
        $post->imagenFondo = $_POST['imagenFondo'] ?? '';
        $post->fechaCreacion = $_POST['fechaCreacion'] ?? null;
        $post->publicado = isset($_POST['publicado']) ? 1 : 0;

        if($post->idPost == ''){
            $post->idUsuario = idUsuarioActual();
            echo json_encode($post->insertar());
            break;
        }

        $existente = $post->buscar();
        if(empty($existente['idUsuario'])){
            http_response_code(404);
            echo json_encode(['error' => 'El post no existe']);
            break;
        }

        if(rolActual() !== 1 && (int) $existente['idUsuario'] !== idUsuarioActual()){
            http_response_code(403);
            echo json_encode(['error' => 'No tienes permiso para editar este post']);
            break;
        }

        $post->idUsuario = $existente['idUsuario'];
        echo json_encode($post->editar());
    break;
}