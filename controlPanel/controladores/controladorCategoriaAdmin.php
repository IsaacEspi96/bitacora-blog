<?php
require_once __DIR__ . '/../../includes/api.php';
require_once __DIR__ . '/../../clases/claseCategoria.php';

exigirRol([1]);

const LONGITUD_MAXIMA_NOMBRE = 50;

function nombreCategoriaValido()
{
    $nombre = trim((string) ($_POST['nombreCategoria'] ?? ''));
    $nombre = preg_replace('/\s+/u', ' ', $nombre) ?? '';

    if ($nombre === '') {
        responderError('El nombre de la categoría no puede estar vacío.');
    }

    if (mb_strlen($nombre) > LONGITUD_MAXIMA_NOMBRE) {
        responderError('El nombre no puede superar los ' . LONGITUD_MAXIMA_NOMBRE . ' caracteres.');
    }

    return $nombre;
}

switch ($_POST['orden'] ?? '') {

    case 'listar':
        responder((new Categoria())->listarConTotal());

    case 'guardar':
        $categoria = new Categoria(null, nombreCategoriaValido());
        $idRecibido = $_POST['idCategoria'] ?? '';

        if ($idRecibido === '') {
            if ($categoria->existeNombre()) {
                responderError('Ya existe una categoría con ese nombre.', 409);
            }

            $categoria->insertar();

            responder(['exito' => 'La categoría se creó correctamente.', 'idCategoria' => $categoria->idCategoria], 201);
        }

        $categoria->idCategoria = enteroPositivo($idRecibido);
        if ($categoria->idCategoria === null) {
            responderError('Identificador no válido.');
        }

        if ($categoria->buscar() === null) {
            responderError('La categoría no existe.', 404);
        }

        if ($categoria->existeNombre()) {
            responderError('Ya existe una categoría con ese nombre.', 409);
        }

        $categoria->editar();

        responder(['exito' => 'La categoría se actualizó correctamente.']);

    case 'borrar':
        $idCategoria = enteroPositivo($_POST['idCategoria'] ?? null);
        if ($idCategoria === null) {
            responderError('Identificador no válido.');
        }

        $categoria = new Categoria($idCategoria);

        if ($categoria->buscar() === null) {
            responderError('La categoría no existe.', 404);
        }

        $mensajeConArticulos = 'No se puede eliminar una categoría que tiene artículos. Muévelos antes a otra categoría.';

        if ($categoria->contarPosts() > 0) {
            responderError($mensajeConArticulos, 409);
        }

        try {
            $categoria->eliminar();
        } catch (PDOException $error) {
            if ((int) ($error->errorInfo[1] ?? 0) === 1451) {
                responderError($mensajeConArticulos, 409);
            }
            throw $error;
        }

        responder(['exito' => 'La categoría se eliminó correctamente.']);

    default:
        responderError('Orden no válida.');
}
