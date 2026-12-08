<?php
require_once __DIR__ . '/../../includes/api.php';
require_once __DIR__ . '/../../clases/claseArchivo.php';

exigirRol([1, 2]);

function esPropietario(array $datos)
{
    return (int) $datos['idUsuario'] === idUsuarioActual();
}

function puedeEliminar(array $datos)
{
    return rolActual() === 1 || esPropietario($datos);
}

function cargarArchivo()
{
    $idArchivo = enteroPositivo($_POST['idArchivo'] ?? null);
    if ($idArchivo === null) {
        responderError('Identificador no válido.');
    }

    $archivo = new Archivo($idArchivo);
    $datos = $archivo->buscar();

    if ($datos === null) {
        responderError('El archivo no existe.', 404);
    }

    $archivo->nombreOriginal = $datos['nombreOriginal'];
    $archivo->nombreCifrado = $datos['nombreCifrado'];
    $archivo->extensionCifrada = $datos['extensionCifrada'];

    return [$archivo, $datos];
}

switch ($_POST['orden'] ?? '') {

    case 'listar':
        $archivo = new Archivo();
        $archivo->idUsuario = idUsuarioActual();
        $lista = $archivo->listarVisibles();

        foreach ($lista as &$fila) {
            $fila['puedeModificar'] = esPropietario($fila);
            $fila['puedeEliminar'] = puedeEliminar($fila);
        }
        unset($fila);

        responder($lista);

    case 'renombrar':
        [$archivo, $datos] = cargarArchivo();

        if (!esPropietario($datos)) {
            responderError('Solo el propietario puede renombrar el archivo.', 403);
        }

        $nuevoNombre = $_POST['nombreOriginal'] ?? '';
        if (!is_string($nuevoNombre) || trim($nuevoNombre) === '') {
            responderError('El nombre no puede estar vacío.');
        }

        $archivo->nombreOriginal = Archivo::limpiarNombre($nuevoNombre);
        $archivo->renombrar();

        responder(['exito' => 'El archivo se renombró correctamente.']);

    case 'compartir':
        [$archivo, $datos] = cargarArchivo();

        if (!esPropietario($datos)) {
            responderError('Solo el propietario puede cambiar si el archivo está compartido.', 403);
        }

        $archivo->compartido = (($_POST['compartido'] ?? '') === '1') ? 1 : 0;
        $archivo->cambiarCompartido();

        responder(['exito' => $archivo->compartido ? 'El archivo ahora está compartido con los demás usuarios del panel.' : 'El archivo ya no está compartido.']);

    case 'eliminar':
        [$archivo, $datos] = cargarArchivo();

        if (!puedeEliminar($datos)) {
            responderError('No tiene permisos para eliminar este archivo.', 403);
        }

        $archivo->eliminar();

        if (!$archivo->borrarFichero()) {
            error_log('Bitácora: no se pudo borrar el fichero ' . $archivo->rutaFisica());
        }

        responder(['exito' => 'El archivo se eliminó correctamente.']);

    default:
        responderError('Orden no válida.');
}
