<?php
require_once __DIR__ . '/../../includes/sesion.php';
require_once __DIR__ . '/../../includes/limpiaFormulario.php';
require_once __DIR__ . '/../../clases/usuario.php';
require_once __DIR__ . '/../../clases/claseArchivo.php';

$_POST = limpiaFormulario($_POST);

exigirRol([1, 2]);

switch($_POST['orden'] ?? ''){

    case 'listarPorUsuario':
        $archivo = new Archivo();
        $archivo->idUsuario = idUsuarioActual();
        echo json_encode($archivo->listarPorUsuario());
    break;

    case 'eliminar':
        $archivo = new Archivo();
        $archivo->idArchivo = $_POST['idArchivo'] ?? null;
        $encontrado = $archivo->buscar();

        $puedeEliminar = isset($encontrado[0]) && (rolActual() === 1 || (int) $encontrado[0]['idUsuario'] === idUsuarioActual());

        if($puedeEliminar){
            echo json_encode($archivo->eliminar());
        }else{
            http_response_code(403);
            echo json_encode(['error' => 'No tiene permisos para eliminar este archivo']);
        }
    break;
}