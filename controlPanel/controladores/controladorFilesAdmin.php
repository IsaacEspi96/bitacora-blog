<?php
require_once __DIR__ . '/../../includes/api.php';
require_once __DIR__ . '/../../clases/claseArchivo.php';

exigirRol([1, 2]);

switch($_POST['orden'] ?? ''){

    case 'listar':
        $archivo = new Archivo();
        $archivo->idUsuario = idUsuarioActual();
        $lista = $archivo->listarVisibles();

        foreach($lista as &$fila){
            $fila['puedeBorrar'] = rolActual() === 1 || (int) $fila['idUsuario'] === idUsuarioActual();
        }
        unset($fila);

        responder($lista);

    case 'eliminar':
        $idArchivo = enteroPositivo($_POST['idArchivo'] ?? null);
        if($idArchivo === null){
            responderError('Identificador no válido.');
        }

        $archivo = new Archivo($idArchivo);
        $datos = $archivo->buscar();
        if($datos === null){
            responderError('El archivo no existe.', 404);
        }

        if(rolActual() !== 1 && (int) $datos['idUsuario'] !== idUsuarioActual()){
            responderError('No tiene permisos para eliminar este archivo.', 403);
        }

        $archivo->nombreCifrado = $datos['nombreCifrado'];
        $archivo->extensionCifrada = $datos['extensionCifrada'];

        $archivo->eliminar();

        if(!$archivo->borrarFichero()){
            error_log('Bitácora: no se pudo borrar el fichero ' . $archivo->rutaFisica());
        }

        responder(['exito' => 'El archivo se eliminó correctamente.']);

    default:
        responderError('Orden no válida.');
}