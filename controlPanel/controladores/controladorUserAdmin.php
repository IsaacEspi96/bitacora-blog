<?php
require_once __DIR__ . '/../../includes/api.php';
require_once __DIR__ . '/../../clases/usuario.php';

exigirRol([1]);

$nombresRol = [1 => 'Administrador', 2 => 'Editor', 3 => 'Lector'];

switch($_POST['orden'] ?? ''){

    case 'listarUsuarios':
        $usuario = new Usuario();
        $lista = $usuario->listar();

        foreach($lista as &$fila){
            $fila['nombreRol'] = $nombresRol[(int) $fila['idRol']] ?? '';
        }
        unset($fila);

        responder($lista);

    case 'buscarUsuario':
        $idUsuario = enteroPositivo($_POST['idUsuario'] ?? null);
        if($idUsuario === null){
            responderError('Identificador no válido.');
        }

        $fila = (new Usuario($idUsuario))->buscar();
        if($fila === null){
            responderError('El usuario no existe.', 404);
        }

        $fila['nombreRol'] = $nombresRol[(int) $fila['idRol']] ?? '';

        responder($fila);

    case 'borrar':
        $idUsuario = enteroPositivo($_POST['idUsuario'] ?? null);
        if($idUsuario === null){
            responderError('Identificador no válido.');
        }

        if($idUsuario === idUsuarioActual()){
            responderError('No puedes eliminar tu propio usuario.');
        }

        try{
            $borrados = (new Usuario($idUsuario))->eliminar();
        }catch(PDOException $error){
            if((int) ($error->errorInfo[1] ?? 0) === 1451){
                responderError('No se puede eliminar un usuario que tiene artículos o archivos asociados.', 409);
            }
            throw $error;
        }

        if($borrados === 0){
            responderError('El usuario no existe.', 404);
        }

        responder(['exito' => 'El usuario se eliminó correctamente.']);

    default:
        responderError('Orden no válida.');
}