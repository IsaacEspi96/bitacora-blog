<?php
session_start();

require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/limpiaFormulario.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/usuario.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/claseArchivo.php';

$_POST = limpiaFormulario($_POST);

if(count($_FILES)>0){

    $carpetaDestino = $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/uploads/';
    $nombreOriginal = $_FILES['archivoSubido']['name'];
    $nombreTemporal = $_FILES['archivoSubido']['tmp_name'];
    $codigoError = $_FILES['archivoSubido']['error'];

    if($codigoError != 0){
        // Si hay algún error
        $mensaje = [
            'error' => 'Se produjo un error al subir el archivo.',
            'errorTecnico' => $codigoError
        ];
        echo json_encode ($mensaje);
        die();
    }
    

    $extensionOriginal = pathinfo($nombreOriginal, PATHINFO_EXTENSION);
    $nombreOriginal = pathinfo($nombreOriginal, PATHINFO_FILENAME);

    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'pdf'];
    if(!in_array($extensionOriginal, $extensionesPermitidas)){
        // Si la extension del archivo subido no está en las permitidas

        $mensaje = [
            'error' => 'La extensión no está permitida. Solo se permiten archivos .jpg, .jpeg, .png o .pdf'
        ];
        echo $mensaje['error'];

    }else{
        // Si la extensión está permitida, seguimos el proceso de subir el archivo

        // Ofuscamos el nombre del archivo, y si queremos tambien el de la extensión, para que sea ilegible
        $extensionCifrada = hash('md5', uniqid());         // O tan solo uniqid()
        $nombreCifrado = hash('md5', uniqid());
        $nombreUnico = $nombreCifrado . '.' . $extensionCifrada;
        //echo 'extension: '.$extension.'<br>';
        //echo 'nombre: '.$nombreUnico;

        $rutaFinal = $carpetaDestino . $nombreUnico;        // uploads/nombreUnico

        // Subimos el archivo a la ruta final (nombre del archivo, ruta final)
        move_uploaded_file($nombreTemporal, $rutaFinal);

        // Creamos un nuevo objeto archivo de la clase Archivo
        (isset($_POST['compartido']) && ($_POST['compartido']=='on')) ? $compartido = 1 : $compartido = 0;

        $archivo = new Archivo();

        // Si no hay nadie con sesion iniciado, ponemos al 1 como placeholder
        (isset($_SESSION['idUsuario'])) ? $id=$_SESSION['idUsuario'] : $id = 1;

        $archivo->idUsuario = $id;
        $archivo->nombreOriginal = $nombreOriginal;
        $archivo->extensionOriginal = $extensionOriginal;
        $archivo->directorio = $carpetaDestino;
        $archivo->nombreCifrado = $nombreCifrado;
        $archivo->extensionCifrada = $extensionCifrada;
        $archivo->fechaSubida = null;   // La fecha ya la guarda la clase
        $archivo->compartido = $compartido;

        $resultado = $archivo->insertar();
        echo json_encode($resultado);
        die();
    }
} // Fin si se ha enviado un archivo
