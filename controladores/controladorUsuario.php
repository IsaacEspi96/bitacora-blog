<?php
require_once __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../includes/limpiaFormulario.php';
require_once __DIR__ . '/../clases/usuario.php';
require_once __DIR__ . '/../clases/claseCodigoRecuperacion.php';
require_once __DIR__ . '/../includes/enviarEmail.php';

$_POST = limpiaFormulario($_POST);

$patronPassword = '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{8,}$/';
$errorPassword = 'La contraseña debe tener al menos ocho caracteres, con mayúsculas, minúsculas, un número y un carácter especial, y sin espacios.';
$errorEnlace = 'El enlace no es válido o ha caducado.';

switch ($_POST['orden'] ?? '') {

    case 'revisarCookies':
        $token = $_COOKIE['autentificadoEnBlog'] ?? '';

        if ($token === '') {
            if (!empty($_SESSION['validadoPorCookie'])) {
                cerrarSesionUsuario();
            }
            responder(['estado' => 'No hay cookies de autentificación en el navegador']);
        }

        $usuario = new Usuario();
        $usuario->cookie = hash('sha256', $token);
        $fila = $usuario->buscarPorCookie();

        if ($fila === null) {
            if (!empty($_SESSION['validadoPorCookie'])) {
                cerrarSesionUsuario();
            } else {
                borrarCookieRecuerdo();
            }
            responder(['estado' => 'La cookie de autentificación no es válida']);
        }

        if (idUsuarioActual() !== (int) $fila['idUsuario']) {
            iniciarSesion($fila, true);
            $usuario->idUsuario = $fila['idUsuario'];
            $usuario->setUltimoAcceso();
        }

        responder([
            'nombreUsuario' => $fila['nombreUsuario'],
            'avatar' => $fila['avatar']
        ]);

    case 'validar':
        $usuario = new Usuario();
        $usuario->username = $_POST['username'] ?? '';
        $usuario->contraseña = $_POST['contraseña'] ?? '';
        $fila = $usuario->validar();

        if ($fila === null) {
            usleep(400000);
            responderError('Usuario o contraseña incorrectos.', 401);
        }

        iniciarSesion($fila);

        $usuario->idUsuario = $fila['idUsuario'];
        $usuario->setUltimoAcceso();

        if (($_POST['recordar'] ?? '') === 'true') {
            $token = bin2hex(random_bytes(32));
            $usuario->cookie = hash('sha256', $token);
            $usuario->guardaCookie();
            crearCookieRecuerdo($token);
        }

        $destino = ((int) $fila['idRol'] === 3) ? $_ENV['urlBase'] : $_ENV['urlBase'] . '/controlPanel/index.php';

        responder([
            'exito' => 'Usuario validado.',
            'destinoSalto' => $destino
        ]);

    case 'desconectar':
        if (usuarioConectado() && isset($_COOKIE['autentificadoEnBlog'])) {
            $usuario = new Usuario(idUsuarioActual());
            $usuario->cookie = null;
            $usuario->guardaCookie();
        }

        cerrarSesionUsuario();

        responder(['exito' => 'La sesión se ha cerrado correctamente.']);

    case 'recuperacion':
        $email = trim($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            responderError('Introduzca un correo electrónico válido.');
        }

        $respuestaGenerica = ['exito' => 'Si el correo está registrado, recibirá un mensaje con las instrucciones.'];

        $codigo = new CodigoRecuperacion();
        $codigo->limpiar();

        $usuario = new Usuario();
        $usuario->email = $email;
        $fila = $usuario->buscarPorEmail();

        if ($fila === null) {
            responder($respuestaGenerica);
        }

        $codigo->idUsuario = $fila['idUsuario'];
        $codigo->eliminarDeUsuario();

        $token = bin2hex(random_bytes(32));
        $codigo->codigo = hash('sha256', $token);
        $codigo->caducidad = (new DateTime('+1 hour'))->format('Y-m-d H:i:s');
        $codigo->insertar();

        $url = $_ENV['urlBase'] . '/restablecer.php?codigo=' . $token;
        $cuerpo = '<h1>Recuperación de contraseña</h1><p>Ha solicitado la recuperación de su contraseña en Bitácora.</p><p>Haga clic en el vínculo de abajo si desea continuar. Le llevaremos a una página para restablecer su contraseña.</p><p>Si usted no lo ha solicitado, ignore este mensaje.</p><p>El enlace será válido durante una hora.</p><a href="' . $url . '">Restablecer contraseña</a><p>Gracias.</p><p>El equipo de Bitácora.</p>';
        $cuerpoAlternativo = 'Visite ' . $url . ' para restablecer su contraseña. El enlace es válido durante una hora.';

        $resultado = enviarEmail($cuerpo, $cuerpoAlternativo, 'Recuperación de contraseña', $_ENV['emailUsername'], 'Administración Bitácora', $email);

        if (isset($resultado['error'])) {
            error_log('Bitácora: no se pudo enviar el email de recuperación: ' . ($resultado['error_tecnico'] ?? ''));
        }

        responder($respuestaGenerica);

    case 'comprobarCodigo':
        $codigo = new CodigoRecuperacion();
        $codigo->codigo = hash('sha256', (string) ($_POST['codigo'] ?? ''));
        $fila = $codigo->buscarVigente();

        if ($fila === null) {
            responderError($errorEnlace, 404);
        }

        responder(['username' => $fila['username']]);

    case 'editarPassword':
        $password = $_POST['password1'] ?? '';

        if ($password !== ($_POST['password2'] ?? null)) {
            responderError('Las contraseñas no coinciden.');
        }

        if (!preg_match($patronPassword, $password)) {
            responderError($errorPassword);
        }

        $codigo = new CodigoRecuperacion();
        $codigo->codigo = hash('sha256', (string) ($_POST['codigo'] ?? ''));
        $fila = $codigo->buscarVigente();

        if ($fila === null) {
            responderError($errorEnlace, 404);
        }

        $codigo->idCodigo = $fila['idCodigo'];
        $codigo->idUsuario = $fila['idUsuario'];

        $usuario = new Usuario($fila['idUsuario']);
        $usuario->contraseña = $password;
        $usuario->cookie = null;

        $pdo = conexionBD();
        $pdo->beginTransaction();

        try {
            if ($codigo->eliminar() === 0) {
                $pdo->rollBack();
                responderError($errorEnlace, 404);
            }

            $usuario->editarPassword();
            $usuario->guardaCookie();
            $codigo->eliminarDeUsuario();

            $pdo->commit();
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }

        responder(['exito' => 'La contraseña se ha cambiado correctamente.']);

    default:
        responderError('Orden no válida.');
}
