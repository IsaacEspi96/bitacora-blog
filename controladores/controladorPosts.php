<?php
session_start();

require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/limpiaFormulario.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/usuario.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/claseCategoria.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/clasePost.php';

$_POST = limpiaFormulario($_POST);

switch($_POST['orden']){

    case 'listar10Ultimos':
        $post = new Post();
        $listaPosts = $post->listar10Ultimos();

        // Buscamos el nombre del usuario con el id recogido en el post, para nombrarlo. Y lo guardamos en una nueva variable de la respuesta, para poder usarlo
        $usuario = new Usuario();

        for($n=0; $n<count($listaPosts); $n++){
            $usuario->idUsuario = $listaPosts[$n]['idUsuario'];
            $listaPosts[$n]['nombreCompleto'] = $usuario->buscarNombre();
        }

        echo json_encode($listaPosts);
    break;

    case 'listarCategoria':
        $post = new Post();

        $post->idCategoria = $_POST['idCategoria'];
        $post->publicado = 1;
        $listaPosts = $post->listarPorCategoria();

        $usuario = new Usuario();

        for($n=0; $n<count($listaPosts); $n++){
            $usuario->idUsuario = $listaPosts[$n]['idUsuario'];
            $listaPosts[$n]['nombreCompleto'] = $usuario->buscarNombre();
        }

        echo json_encode($listaPosts);

    break;

    case 'buscarPost':
        $post = new Post();
        $post->idPost = $_POST['idPost'];
        $datosPost = $post->buscar();

        $usuario = new Usuario();
        $usuario->idUsuario = $datosPost['idUsuario'];
        $datosPost['nombreCompleto'] = $usuario->buscarNombre();

        echo json_encode($datosPost);
    break;

    case 'listarBloque':

        $post = new Post();
        $listaPosts = $post->listarBloque($_POST['numeroBloque'], $_POST['tamanoBloque']);

        // Recogemos el número total de posts publicados y de bloques
        $totalPosts = $post->contar();
        $totalBloques = ceil($totalPosts / $_POST['tamanoBloque']);  // ceil redondea hacia arriba

        // Buscamos el nombre del usuario con el id recogido en el post, para nombrarlo. Y lo guardamos en una nueva variable de la respuesta, para poder usarlo
        $usuario = new Usuario();

        for($n=0; $n<count($listaPosts); $n++){
            $usuario->idUsuario = $listaPosts[$n]['idUsuario'];
            $listaPosts[$n]['nombreCompleto'] = $usuario->buscarNombre();
        }

        // Recogemos todos los datos necesarios auxiliares
        $parametros = [
            'totalPosts' => $totalPosts,
            'totalBloques' => $totalBloques,
            'tamanoBloque' => $_POST['tamanoBloque'],
            'numeroBloque' => $_POST['numeroBloque']
        ];

        array_push($listaPosts, $parametros);
        echo json_encode($listaPosts);

    break;

    // cases usados para la api

    case 'listar':
        $post = new Post();
        $listaPosts = $post->listar();
        echo json_encode($listaPosts);
    break;

    case 'muestraPost':
        $post = new Post();
        $post->idPost = $_POST['idPost'];
        $resultado = $post->buscar();

        echo json_encode($resultado);
    break;

    case 'insertar':
        // Validamos el usuario
        $validacion = validarUsuario($_POST['username'], $_POST['contraseña']);

        if(!$validacion['validado'] || !($validacion['idRol']==1 || $validacion['idRol']==2)){
            $respuesta = [
                'error' => 'No tiene permisos para crear un post'
            ];
            echo json_encode($respuesta);
            break;
        }

        $post = new Post();
        $post->idCategoria = $_POST['idCategoria'];
        $post->idUsuario = $validacion['idUsuario'];
        $post->titulo = $_POST['tituto'];
        $post->subtitulo = $_POST['subtitulo'];
        $post->texto = $_POST['texto'];
        $post->imagenFondo = $_POST['imagenFondo'];
        $post->fechaCreacion = $_POST['fechaCreacion'];
        $post->publicado = $_POST['publicado'];

        // Comprobamos que la categoría y el usuario existan
        $categoria = new Categoria();
        $listaCategorias = $categoria->listar();
        $existe = false;
        foreach($listaCategorias as $categoria){
            if($categoria['idCategoria'] == $_POST['idCategoria']){
                $existe=true;
            }
        }
        if($existe==false){
            $respuesta = [
                'error' => 'La categoría no existe.'
            ];
            echo json_encode($respuesta);
            break;
        }

        $usuario = new Usuario();
        $usuario->idUsuario = $_POST['idUsuario'];
        $idUsuario = $usuario->buscar();

        if(isset($idUsuario[0]['error'])){
            $respuesta = [
                'error' => 'El usuario no existe.'
            ];
            echo json_encode($respuesta);
            break;
        }

        $resultado = $post->insertar();
        echo json_encode($resultado);
    break;

} // Fin de switch

// Función para validar al usuario
function validarUsuario($username, $contraseña){
        $usuario = new Usuario();
        $usuario->username = $username;
        $usuario->contraseña = $contraseña;
        $resultado = $usuario->validar();

        if(isset($resultado['exito'])){
            $respuesta = [
                'validado' => true,
                'idUsuario' => $resultado['idUsuario'],
                'idRol' => $resultado['tipoUsuario']
            ];
            return $respuesta;
        }else{
            $respuesta = [
                'validado' => false,
                'idUsuario' => null,
                'idRol' => null
            ];
            return $respuesta;
        }
} // Fin validarUsuario


?>