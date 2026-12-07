<?php
require_once __DIR__ . '/../../includes/sesion.php';
require_once __DIR__ . '/../../includes/limpiaFormulario.php';
require_once __DIR__ . '/../../clases/usuario.php';

$_POST = limpiaFormulario($_POST);

$nombresRol = [1 => 'Administrador', 2 => 'Editor', 3 => 'Lector'];

switch($_POST['orden'] ?? ''){

    case 'listarUsuarios':
        exigirRol([1]);

        $usuario = new Usuario();
        $listaUsuarios = $usuario->listar();

        for($i = 0; $i < count($listaUsuarios); $i++){
            $listaUsuarios[$i]['nombreRol'] = $nombresRol[(int) $listaUsuarios[$i]['idRol']] ?? '';
            unset($listaUsuarios[$i]['contraseña'], $listaUsuarios[$i]['cookie']);
        }

        echo json_encode($listaUsuarios);
    break;

    case 'buscarUsuario':
        exigirRol([1]);

        $usuario = new Usuario();
        $usuario->idUsuario = $_POST['idUsuario'] ?? null;
        $resultado = $usuario->buscar();
        unset($resultado['contraseña'], $resultado['cookie']);

        echo json_encode($resultado);
    break;

    case 'borrar':
        exigirRol([1]);

        if((int) ($_POST['idUsuario'] ?? 0) === idUsuarioActual()){
            http_response_code(400);
            echo json_encode(['error' => 'No puedes eliminar tu propio usuario']);
            break;
        }

        $usuario = new Usuario();
        $usuario->idUsuario = $_POST['idUsuario'] ?? null;
        echo json_encode($usuario->eliminar());
    break;

    case 'guardarUsuario':
        exigirRol([1]);
        http_response_code(501);
        echo json_encode(['error' => 'Función pendiente de implementar']);
    break;

    case 'identificar':
        exigirRol([1, 2, 3]);
        echo idUsuarioActual();
    break;
}