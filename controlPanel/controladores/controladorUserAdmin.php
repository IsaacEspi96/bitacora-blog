<?php
require_once __DIR__ . '/../../includes/api.php';
require_once __DIR__ . '/../../includes/password.php';
require_once __DIR__ . '/../../clases/usuario.php';
require_once __DIR__ . '/../../includes/avatar.php';

exigirRol([1]);

const LONGITUD_USERNAME = 30;
const LONGITUD_NOMBRE = 50;
const LONGITUD_APELLIDO = 50;
const LONGITUD_EMAIL = 100;

function textoLimpio($clave)
{
    $valor = $_POST[$clave] ?? '';

    if (!is_string($valor)) {
        return '';
    }

    return preg_replace('/\s+/u', ' ', trim($valor)) ?? '';
}

function comprobarDatosUsuario(Usuario $usuario)
{
    $usuario->nombreUsuario = textoLimpio('nombreUsuario');
    $usuario->apellido1 = textoLimpio('apellido1');
    $usuario->apellido2 = textoLimpio('apellido2');
    $usuario->email = textoLimpio('email');
    $usuario->idRol = enteroPositivo($_POST['idRol'] ?? null);

    if ($usuario->nombreUsuario === '') {
        responderError('El nombre no puede estar vacío.');
    }

    if (mb_strlen($usuario->nombreUsuario) > LONGITUD_NOMBRE) {
        responderError('El nombre no puede superar los ' . LONGITUD_NOMBRE . ' caracteres.');
    }

    if (mb_strlen($usuario->apellido1) > LONGITUD_APELLIDO || mb_strlen($usuario->apellido2) > LONGITUD_APELLIDO) {
        responderError('Cada apellido no puede superar los ' . LONGITUD_APELLIDO . ' caracteres.');
    }

    if (!filter_var($usuario->email, FILTER_VALIDATE_EMAIL) || mb_strlen($usuario->email) > LONGITUD_EMAIL) {
        responderError('Introduzca un correo electrónico válido.');
    }

    if (!in_array($usuario->idRol, [1, 2, 3], true)) {
        responderError('El rol no es válido.');
    }

    if ($usuario->existeEmail()) {
        responderError('Ese correo electrónico ya está registrado.', 409);
    }
}

switch ($_POST['orden'] ?? '') {

    case 'listarUsuarios':
        $lista = (new Usuario())->listar();

        foreach ($lista as &$fila) {
            $fila['nombreRol'] = nombreRol($fila['idRol']);
            $fila['avatarUrl'] = urlAvatar($fila['avatar']);
            $fila['tieneAvatar'] = tieneAvatarPropio($fila['avatar']);
        }
        unset($fila);

        responder($lista);

    case 'guardarUsuario':
        $idRecibido = $_POST['idUsuario'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!is_string($idRecibido) || !is_string($password)) {
            responderError('Datos no válidos.');
        }

        $usuario = new Usuario();

        if ($idRecibido === '') {
            $usuario->username = textoLimpio('username');

            if (!preg_match('/^[A-Za-z0-9._-]{3,' . LONGITUD_USERNAME . '}$/', $usuario->username)) {
                responderError('El usuario debe tener entre 3 y ' . LONGITUD_USERNAME . ' caracteres: letras, números, punto, guion o guion bajo.');
            }

            if ($usuario->existeUsername()) {
                responderError('Ese nombre de usuario ya existe.', 409);
            }

            if (!passwordValida($password)) {
                responderError(mensajePasswordInvalida());
            }

            comprobarDatosUsuario($usuario);

            $usuario->contraseña = $password;
            $usuario->insertar();

            responder(['exito' => 'El usuario se creó correctamente.', 'idUsuario' => $usuario->idUsuario], 201);
        }

        $usuario->idUsuario = enteroPositivo($idRecibido);
        if ($usuario->idUsuario === null) {
            responderError('Identificador no válido.');
        }

        if ($usuario->buscar() === null) {
            responderError('El usuario no existe.', 404);
        }

        comprobarDatosUsuario($usuario);

        if ($usuario->idUsuario === idUsuarioActual() && $usuario->idRol !== rolActual()) {
            responderError('No puedes cambiar tu propio rol.');
        }

        if ($password !== '' && !passwordValida($password)) {
            responderError(mensajePasswordInvalida());
        }

        $pdo = conexionBD();
        $pdo->beginTransaction();

        try {
            $usuario->editar();

            if ($password !== '') {
                $usuario->contraseña = $password;
                $usuario->editarPassword();
                $usuario->cookie = null;
                $usuario->guardaCookie();
            }

            $pdo->commit();
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }

        if ($usuario->idUsuario === idUsuarioActual()) {
            $_SESSION['nombreUsuario'] = $usuario->nombreUsuario;
        }

        responder(['exito' => 'El usuario se actualizó correctamente.']);

    case 'borrar':
        $idUsuario = enteroPositivo($_POST['idUsuario'] ?? null);
        if ($idUsuario === null) {
            responderError('Identificador no válido.');
        }

        if ($idUsuario === idUsuarioActual()) {
            responderError('No puedes eliminar tu propio usuario.');
        }

        $usuario = new Usuario($idUsuario);

        $existente = $usuario->buscar();

        if ($existente === null) {
            responderError('El usuario no existe.', 404);
        }

        $posts = $usuario->contarPosts();
        $archivos = $usuario->contarArchivos();

        if ($posts > 0 || $archivos > 0) {
            responderError('No se puede eliminar: tiene ' . $posts . ' artículo(s) y ' . $archivos . ' archivo(s). Elimínalos antes.', 409);
        }

        $usuario->eliminar();

        borrarArchivoAvatar($existente['avatar']);

        responder(['exito' => 'El usuario se eliminó correctamente.']);

    case 'quitarAvatar':
        $idUsuario = enteroPositivo($_POST['idUsuario'] ?? null);

        if ($idUsuario === null) {
            responderError('Identificador no válido.');
        }

        $usuario = new Usuario($idUsuario);
        $existente = $usuario->buscar();

        if ($existente === null) {
            responderError('El usuario no existe.', 404);
        }

        $usuario->avatar = null;
        $usuario->guardarAvatar();
        borrarArchivoAvatar($existente['avatar']);

        responder([
            'exito' => 'La foto de perfil se ha quitado.',
            'avatarUrl' => urlAvatar(null)
        ]);

    default:
        responderError('Orden no válida.');
}
