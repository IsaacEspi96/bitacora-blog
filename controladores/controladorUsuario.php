<?php
require_once __DIR__ . '/../includes/sesion.php';
require_once __DIR__ . '/../includes/limpiaFormulario.php';
require_once __DIR__ . '/../clases/usuario.php';
require_once __DIR__ . '/../clases/claseCodigoRecuperacion.php';
require_once __DIR__ . '/../includes/enviarEmail.php';

$_POST = limpiaFormulario($_POST);

$patronPassword = '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{8,}$/';

switch ($_POST['orden'] ?? '') {

    case 'revisarCookies':
        if (!isset($_COOKIE['autentificadoEnBlog'])) {
            if (!empty($_SESSION['validadoPorCookie'])) {
                $usuario = new Usuario();
                $usuario->cerrarSesion();
            }
            echo json_encode(['estado' => 'No hay cookies de autentificación en el navegador']);
            break;
        }

        $usuario = new Usuario();
        $usuario->cookie = hash('sha256', $_COOKIE['autentificadoEnBlog']);
        $respuesta = $usuario->compruebaCookie();

        if (isset($respuesta['sinCoindidencias'])) {
            if (!empty($_SESSION['validadoPorCookie'])) {
                $usuario->cerrarSesion();
            } else {
                borrarCookieRecuerdo();
            }
            echo json_encode(['estado' => 'La cookie de autentificación no es válida']);
            break;
        }

        if (isset($respuesta['error'])) {
            echo json_encode(['error' => $respuesta['error']]);
            break;
        }

        echo json_encode([
            'nombreUsuario' => $usuario->nombreUsuario,
            'avatar' => $usuario->avatar
        ]);
        break;

    case 'validar':
        $usuario = new Usuario();
        $usuario->username = $_POST['username'] ?? '';
        $usuario->contraseña = $_POST['contraseña'] ?? '';
        $validacion = $usuario->validar();

        if (!isset($validacion['exito'])) {
            usleep(400000);
            echo json_encode(['error' => $validacion['error'] ?? 'Usuario o contraseña incorrectos.']);
            break;
        }

        session_regenerate_id(true);

        if ((int) $usuario->idRol === 3) {
            $validacion['destinoSalto'] = $_ENV['urlBase'];
        } else {
            $validacion['destinoSalto'] = $_ENV['urlBase'] . '/controlPanel/index.php';
        }

        if (($_POST['recordar'] ?? '') === 'true') {
            $token = bin2hex(random_bytes(32));
            $usuario->cookie = hash('sha256', $token);
            $usuario->guardaCookie();
            crearCookieRecuerdo($token);
        }

        echo json_encode($validacion);
        break;

    case 'desconectar':
        $usuario = new Usuario();
        echo json_encode($usuario->cerrarSesion());
        break;

    case 'recuperacion':
        $respuestaGenerica = ['exito' => 'Si el correo está registrado, recibirá un mensaje con las instrucciones.'];

        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['error' => 'Introduzca un correo electrónico válido.']);
            break;
        }

        $codigo = new CodigoRecuperacion();
        $codigo->limpiar();

        $usuario = new Usuario();
        $usuario->email = $email;
        $encontrado = $usuario->buscarId();

        if (!isset($encontrado[0]['idUsuario'])) {
            echo json_encode($respuestaGenerica);
            break;
        }

        $token = bin2hex(random_bytes(32));
        $codigo->codigo = hash('sha256', $token);
        $codigo->caducidad = (new DateTime('+1 hour'))->format('Y-m-d H:i:s');
        $codigo->idUsuario = $encontrado[0]['idUsuario'];
        $codigo->insertar();

        $url = $_ENV['urlBase'] . '/restablecer.php?codigo=' . $token;
        $cuerpo = '<h1>Recuperación de contraseña</h1><p>Ha solicitado la recuperación de su contraseña en Bitácora.</p><p>Haga clic en el vínculo de abajo si desea continuar. Le llevaremos a una página para restablecer su contraseña.</p><p>Si usted no lo ha solicitado, ignore este mensaje.</p><p>El enlace será válido durante una hora.</p><a href="' . $url . '">Restablecer contraseña</a><p>Gracias.</p><p>El equipo de Bitácora.</p>';
        $cuerpoAlternativo = 'Visite ' . $url . ' para restablecer su contraseña. El enlace es válido durante una hora.';

        $resultado = enviarEmail($cuerpo, $cuerpoAlternativo, 'Recuperación de contraseña', $_ENV['emailUsername'], 'Administración Bitácora', $email);

        if (isset($resultado['error'])) {
            error_log('Bitácora: no se pudo enviar el email de recuperación: ' . ($resultado['error_tecnico'] ?? ''));
        }

        echo json_encode($respuestaGenerica);
        break;

    case 'comprobarCodigo':
        $codigo = new CodigoRecuperacion();
        $codigo->codigo = hash('sha256', (string) ($_POST['codigo'] ?? ''));
        $resultado = $codigo->existe();

        if (isset($resultado['error']) || count($resultado) === 0) {
            echo json_encode(['fracaso' => 'El enlace no es válido o ha caducado. <br><br> Por favor, solicite un nuevo código.']);
            break;
        }

        echo json_encode(['username' => $resultado[0]['username']]);
        break;

    case 'editarPassword':
        $password = $_POST['password1'] ?? '';

        if ($password !== ($_POST['password2'] ?? null)) {
            echo json_encode(['error' => 'Las contraseñas no coinciden.']);
            break;
        }

        if (!preg_match($patronPassword, $password)) {
            echo json_encode(['error' => 'La contraseña debe tener al menos ocho caracteres, con mayúsculas, minúsculas, un número y un carácter especial, y sin espacios.']);
            break;
        }

        $codigo = new CodigoRecuperacion();
        $codigo->codigo = hash('sha256', (string) ($_POST['codigo'] ?? ''));
        $resultado = $codigo->existe();

        if (isset($resultado['error']) || count($resultado) === 0) {
            echo json_encode(['error' => 'El enlace no es válido o ha caducado.']);
            break;
        }

        $usuario = new Usuario();
        $usuario->idUsuario = $resultado[0]['idUsuario'];
        $usuario->contraseña = $password;
        $cambio = $usuario->editarPassword();

        if (!isset($cambio['exito'])) {
            echo json_encode(['error' => 'No se pudo cambiar la contraseña.']);
            break;
        }

        $usuario->cookie = null;
        $usuario->guardaCookie();

        $codigo->idCodigo = $resultado[0]['idCodigo'];
        $codigo->eliminar();

        echo json_encode(['exito' => 'La contraseña se ha cambiado correctamente.']);
        break;
}
