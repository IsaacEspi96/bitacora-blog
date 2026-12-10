<?php
require_once __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../includes/password.php';
require_once __DIR__ . '/../clases/usuario.php';
require_once __DIR__ . '/../includes/avatar.php';

exigirRol([1, 2, 3]);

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

switch ($_POST['orden'] ?? '') {

    case 'buscar':
        $fila = (new Usuario(idUsuarioActual()))->buscar();

        if ($fila === null) {
            responderError('El usuario no existe.', 404);
        }

        $fila['nombreRol'] = nombreRol($fila['idRol']);
        $fila['avatarUrl'] = urlAvatar($fila['avatar']);

        responder($fila);

    case 'guardarDatos':
        $usuario = new Usuario(idUsuarioActual());
        $usuario->nombreUsuario = textoLimpio('nombreUsuario');
        $usuario->apellido1 = textoLimpio('apellido1');
        $usuario->apellido2 = textoLimpio('apellido2');
        $usuario->email = textoLimpio('email');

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

        if ($usuario->existeEmail()) {
            responderError('Ese correo electrónico ya está registrado.', 409);
        }

        $usuario->editarPerfil();

        $_SESSION['nombreUsuario'] = $usuario->nombreUsuario;

        responder(['exito' => 'Tus datos se han guardado correctamente.']);

    case 'cambiarPassword':
        $actual = $_POST['passwordActual'] ?? '';
        $nueva = $_POST['password1'] ?? '';

        if (!is_string($actual) || !is_string($nueva)) {
            responderError('Datos no válidos.');
        }

        if ($nueva !== ($_POST['password2'] ?? null)) {
            responderError('Las contraseñas nuevas no coinciden.');
        }

        if (!passwordValida($nueva)) {
            responderError(mensajePasswordInvalida());
        }

        if ($actual === $nueva) {
            responderError('La nueva contraseña debe ser distinta de la actual.');
        }

        $usuario = new Usuario(idUsuarioActual());
        $usuario->contraseña = $actual;

        if (!$usuario->comprobarPassword()) {
            usleep(400000);
            responderError('La contraseña actual no es correcta.');
        }

        $usuario->contraseña = $nueva;
        $usuario->editarPassword();

        if (isset($_COOKIE['autentificadoEnBlog'])) {
            $token = bin2hex(random_bytes(32));
            $usuario->cookie = hash('sha256', $token);
            $usuario->guardaCookie();
            crearCookieRecuerdo($token);
        } else {
            $usuario->cookie = null;
            $usuario->guardaCookie();
        }

        session_regenerate_id(true);

        responder(['exito' => 'La contraseña se ha cambiado correctamente.']);

    case 'cambiarAvatar':
        $usuario = new Usuario(idUsuarioActual());
        $actual = $usuario->buscar();

        $nuevo = guardarImagenAvatar($_FILES['avatar'] ?? null, idUsuarioActual());

        $usuario->avatar = $nuevo;
        $usuario->guardarAvatar();
        borrarArchivoAvatar($actual['avatar'] ?? null);

        responder([
            'exito' => 'Tu foto de perfil se ha actualizado.',
            'avatarUrl' => urlAvatar($nuevo)
        ]);

    case 'quitarAvatar':
        $usuario = new Usuario(idUsuarioActual());
        $actual = $usuario->buscar();

        $usuario->avatar = null;
        $usuario->guardarAvatar();
        borrarArchivoAvatar($actual['avatar'] ?? null);

        responder([
            'exito' => 'Tu foto de perfil se ha quitado.',
            'avatarUrl' => urlAvatar(null)
        ]);

    default:
        responderError('Orden no válida.');
}
