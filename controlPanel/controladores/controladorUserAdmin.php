<?php
session_start();

require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/limpiaFormulario.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/conexionBD.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/clasePost.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/usuario.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/claseCategoria.php';

$_POST = limpiaFormulario($_POST);

switch($_POST['orden']){

    case 'listarUsuarios':

        $usuario = new Usuario();
        $listaUsuarios = $usuario->listar();

        for($i =0; $i<count($listaUsuarios); $i++){
            if($listaUsuarios[$i]['idRol']==1){
                $nombreRol = "Administrador";
            }else if($listaUsuarios[$i]['idRol']==2){
                $nombreRol = "Editor";
            }else if($listaUsuarios[$i]['idRol']==3){
                $nombreRol = "Lector";
            }
            $listaUsuarios[$i]['nombreRol'] = $nombreRol;
        }

        echo json_encode($listaUsuarios);

    break;

    case 'buscarUsuario':
        $usuario = new Usuario();
        $usuario->idUsuario = $_POST['idUsuario'];
        $resultado = $usuario->buscar();

        echo json_encode($resultado);
    break;

    case 'borrar':

        if($_SESSION['idRol']==1){
            $usuario = new Usuario();
            $usuario->idUsuario = $_POST['idUsuario'];
            $respuesta = $usuario->eliminar();
            echo json_encode($respuesta);
        }else if($_SESSION['idRol']==2){
            $usuario = new Usuario();
            $usuario->idUsuario = $_POST['idUsuario'];
            $datosUsuario = $usuario->buscar();

            if($_SESSION['idUsuario']==$datosUsuario['idUsuario']){
            $respuesta = $usuario->eliminar();
            echo json_encode($respuesta);  
            }else{
                $respuesta=[
                'error' => 'No tienes permiso para eliminar este usuario'
                ];
            echo json_encode($respuesta);
            }
        }else{
            $respuesta=[
                'error' => 'No tienes permiso para eliminar este usuario'
            ];
            echo json_encode($respuesta);
        }

    break;

    case 'guardarUsuario':
        
        // Cancelamos los casos de lector y de editor para un post que no es suyo
        if($_SESSION['idRol'] == 3){
            $respuesta=[
                'error' => 'No tienes permiso para editar este usuario'
            ];
            echo json_encode($respuesta);
            break;
        }else if($_SESSION['idRol'] == 2 && $_SESSION['idUsuario'] != $_POST['idUsuario']){
            $respuesta=[
                'error' => 'No tienes permiso para editar este usuario'
            ];
            echo json_encode($respuesta);
            break;
        }

        $usuario = new Usuario();

        // ESTO HAY QUE CAMBIARLO A DATOS DE USUARIOS
        $usuario->idPost = $_POST['idPost'];
        $usuario->idCategoria = $_POST['idCategoria'];
        $usuario->idUsuario = $_POST['idUsuario'];
        $usuario->titulo = $_POST['titulo'];
        $usuario->subtitulo = $_POST['subtitulo'];
        $usuario->texto = $_POST['texto'];
        $usuario->imagenFondo = $_POST['imagenFondo'];
        $usuario->fechaCreacion = $_POST['fechaCreacion'];


        // Si tenemos un idPost, el post ya existe y hay que editarlo.
        // Si no, es un post nuevo y hay que crearlo.
        if($_POST['idUsuario'] == ''){
            $usuario->idUsuario = $_SESSION['idUsuario'];
            echo json_encode($usuario->insertar());
        }else{
            echo json_encode($usuario->editar());
        }

    break;

    case 'identificar':
        echo ($_SESSION['idUsuario']);
    break;
    
} // Fin de switch

?>