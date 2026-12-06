<?php
session_start();

require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/limpiaFormulario.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/conexionBD.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/clasePost.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/usuario.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/claseCategoria.php';

$_POST = limpiaFormulario($_POST);

switch($_POST['orden']){

    case 'listarPosts':

        $post = new Post();
        $listaPosts = $post->listar();

        $usuario = new Usuario();
        $categoria = new Categoria();
        for($n=0; $n<count($listaPosts); $n++){
            $usuario->idUsuario = $listaPosts[$n]['idUsuario'];
            $nombre = $usuario->buscarNombre();
            $listaPosts[$n]['nombreUsuario'] = $nombre;

            $categoria->idCategoria = $listaPosts[$n]['idCategoria'];
            $nombreCategoria = $categoria->buscarNombre();
            $listaPosts[$n]['nombreCategoria'] = $nombreCategoria;
        }

        echo json_encode($listaPosts);

    break;

    case 'buscarPost':
        $post = new Post();
        $post->idPost = $_POST['idPost'];
        $resultado = $post->buscar();

        $usuario = new Usuario();
        $usuario->idUsuario = $resultado['idUsuario'];
        $nombreUsuario = $usuario->buscarNombre();
        $resultado['nombreUsuario'] = $nombreUsuario;
        $resultado['texto'] = htmlspecialchars_decode($resultado['texto'], ENT_HTML5);

        echo json_encode($resultado);
    break;

    case 'borrar':

        if($_SESSION['idRol']==1){
            $post = new Post();
            $post->idPost = $_POST['idPost'];
            $respuesta = $post->eliminar();
            echo json_encode($respuesta);
        }else if($_SESSION['idRol']==2){
            $post = new Post();
            $post->idPost = $_POST['idPost'];
            $datosPost = $post->buscar();

            if($_SESSION['idUsuario']==$datosPost['idUsuario']){
            $respuesta = $post->eliminar();
            echo json_encode($respuesta);  
            }else{
                $respuesta=[
                'error' => 'No tienes permiso para eliminar este post'
                ];
            echo json_encode($respuesta);
            }
        }else{
            $respuesta=[
                'error' => 'No tienes permiso para eliminar este post'
            ];
            echo json_encode($respuesta);
        }

    break;

    case 'listarCategorias':
        $categorias = new Categoria();
        $listaCategorias = $categorias->listar();
        echo json_encode($listaCategorias);
    break;

    case 'guardarPost':
        
        // Cancelamos los casos de lector y de editor para un post que no es suyo
        if($_SESSION['idRol'] == 3){
            $respuesta=[
                'error' => 'No tienes permiso para editar este post'
            ];
            echo json_encode($respuesta);
            break;
        }else if($_SESSION['idRol'] == 2 && $_SESSION['idUsuario'] != $_POST['idUsuario']){
            $respuesta=[
                'error' => 'No tienes permiso para editar este post'
            ];
            echo json_encode($respuesta);
            break;
        }

        $post = new Post();
        $post->idPost = $_POST['idPost'];
        $post->idCategoria = $_POST['idCategoria'];
        $post->idUsuario = $_POST['idUsuario'];
        $post->titulo = $_POST['titulo'];
        $post->subtitulo = $_POST['subtitulo'];
        $post->texto = $_POST['texto'];
        $post->imagenFondo = $_POST['imagenFondo'];
        $post->fechaCreacion = $_POST['fechaCreacion'];

        if(isset($_POST['publicado'])){
            $post->publicado = 1;
        }else{
            $post->publicado = 0;
        }


        // Si tenemos un idPost, el post ya existe y hay que editarlo.
        // Si no, es un post nuevo y hay que crearlo.
        if($_POST['idPost'] == ''){
            $post->idUsuario = $_SESSION['idUsuario'];
            echo json_encode($post->insertar());
        }else{
            echo json_encode($post->editar());
        }

    break;
} // Fin de switch

?>