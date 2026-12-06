<?php
session_start();

require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/limpiaFormulario.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/usuario.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/claseArchivo.php';

$_POST = limpiaFormulario($_POST);

switch($_POST['orden']){

    case 'listarPorUsuario':
        $archivo = new Archivo();
        $archivo->idUsuario = $_SESSION['idUsuario'];
        echo json_encode ($archivo->listarPorUsuario());
    break;

    case 'eliminar':

        $archivo = new Archivo();
        $archivo->idArchivo = $_POST['idArchivo'];

        // Verificamos que el archivo pertenezca al usuario de la sesión.
        $respuesta = $archivo->buscar();
        if(isset($respuesta[0])){
            if($respuesta[0]['idUsuario'] == $_POST['idUsuario']){
                echo json_encode ($archivo->eliminar());
                break;
            }
        }

        $respuesta = [
            'error' => 'No tiene permisos para eliminar este archivo'
        ];

        echo json_encode($respuesta);

    break;
    
} // Fin de switch



?>