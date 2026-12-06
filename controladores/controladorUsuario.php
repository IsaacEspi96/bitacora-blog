<?php
session_start();

require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/limpiaFormulario.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/usuario.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/claseCodigoRecuperacion.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/enviarEmail.php';

$_POST = limpiaFormulario($_POST);

switch($_POST['orden']){

    case 'revisarCookies':

        if(isset($_COOKIE['autentificadoEnBlog'])){
            $usuario = new Usuario();
            $usuario->cookie = $_COOKIE['autentificadoEnBlog'];
            $respuesta = $usuario->compruebaCookie();

            if(isset($respuesta['sinCoincidencias'])){
                if($_SESSION['validadoPorCookie']){
                   $usuario->cerrarSesion();
                }
                echo json_encode ($respuesta);
            }else{
                // Almacenamos datos del usuario para que javascript los utilice, pero no pasamos datos sensibles
                $datosUsuario = [
                    'nombreUsuario' => $usuario->nombreUsuario,
                    'avatar' => $usuario->avatar
                ];
                echo json_encode($datosUsuario);
            }
        }else{
            // Si hay un usuario autentificado por cookie pero ya no está la cookie
            if(isset($_SESSION['idUsuario'])){
                if(isset($_SESSION['validadoPorCookie']) && $_SESSION['validadoPorCookie']){
                    $usuario = new Usuario();
                    $usuario->cerrarSesion();
                }
            }
        }

        if(!isset($_COOKIE['autentificadoEnBlog'])){
            $respuesta=[
                'estado' => 'No hay cookies de autentificación en el navegador'
            ];
            echo json_encode($respuesta);
        }

    break;

    case 'validar':
        
        $usuario = new Usuario();

        // var_dump($_POST);

        $usuario->username = $_POST['username'];
        $usuario->contraseña = $_POST['contraseña'];
        $validacion = $usuario->validar();

        // Le podemos meter datos necesarios al array validacion (la respuesta al validar)
        // La variable destinoSalto servirá para decirle a cabecera.php a qué página debe saltar si consigue validar al usuario

        if($usuario->idRol == 3){
                // Si el usuario es lector, lo mandamos a la misma página de nuevo
                $destinoSalto = $_ENV['urlBase'];
            }else{
                // Si es administrador, lo mandamos a adminPanel.php
                $destinoSalto = $_ENV['urlBase'].'/controlPanel/index.php';
            }

        /*
        // Variables que usaremos en adminPanel.php para asegurarnos que sea administrador
        $_SESSION['paginaEsperada'] = $destinoSalto;
        $_SESSION['usuarioEsperado'] = $usuario->idUsuario;
        */

        $camposAgregados = [
            'apellido1' => $usuario->apellido1,
            'apellido2' => $usuario->apellido2,
            'destinoSalto' => $destinoSalto
            ];

        $validacion = array_merge($validacion, $camposAgregados);

        if($_POST['recordar'] == "true" && isset($validacion['exito'])){
            // Si el usuaro ha pulsado la casilla de recordar credenciales, creamos una cookie
            // Se puede ver la cookie en inspeccionar, almacenamiento, cookis. Una vez que se ha iniciado sesión

            // Creamos una cadena aleatoria de 100 caracteres para nombrar las cookies
            $caracteres='QWERTYUIOPASDFGHJKLZXCVBNMqwertyuiopasdfghjklzxcvbnm1234567890-_';
            $max = strlen($caracteres)-1;
            $cookie = '';

            for($i=0; $i<100; $i++){
                $cookie .= $caracteres[random_int(0, $max)];
            };

            // Guardamos la cookie en los datos del usuario
            $usuario->cookie = $cookie;
            $usuario->guardaCookie();
            // var_dump($usuario->guardaCookie());

            //echo $usuario->cookie;

            // setcookie(nombre, valor, tiempo de vida en segundos) son las propiedades mínimas
            setcookie('autentificadoEnBlog', $cookie, time()+864000);
        }

        echo json_encode($validacion);

    break;

    case 'desconectar':
        $usuario = new Usuario();
        $respuesta = $usuario->cerrarSesion();
        // Caducamos la cookie
        setcookie ("autentificadoEnBlog", "", time() - 3600);
        echo json_encode($respuesta);
    break;

    case 'recuperacion':
        // Eliminamos códigos caducados para mantener la tabla limpia.
        $codigo = new CodigoRecuperacion();
        $codigo->limpiar();

        // Generamos un código aleatorio y lo guardamos en la base de datos.

        // Creamos el código aleatorio
        $caracteres='QWERTYUIOPASDFGHJKLZXCVBNMqwertyuiopasdfghjklzxcvbnm1234567890-_';
        $max = strlen($caracteres)-1;
        $codigoRecuperacion = '';

        for($i=0; $i<100; $i++){
            $codigoRecuperacion .= $caracteres[random_int(0, $max)];
        };

        // Creamos la fecha de caducidad
        $fechaCaducidad = new DateTime();
        $fechaCaducidad->modify('+2 days');

        // Buscamos el idUsuario usando el email proporcionado
        $usuario = new Usuario();
        $usuario->email = $_POST['email'];
        $idUsuario = $usuario->buscarId();

        if($idUsuario==null){
            $respuesta = [
                'error' => 'No hay usuarios registrados con ese email.'
            ];
            echo json_encode($respuesta);
            break;
        }

        $codigo->codigo = $codigoRecuperacion;
        $codigo->caducidad = $fechaCaducidad->format('Y-m-d');
        $codigo->idUsuario = $idUsuario[0]['idUsuario'];
        $codigo->insertar();

        // Enviamos el correo electrónico de instrucciones con el enlace personalizado.
        $url = $_ENV['urlBase'].'/restablecer.php?codigo='.$codigoRecuperacion;
        $cuerpo = '<h1>Recuperación de contraseña</h1> <p>Ha solicitado la recuperación de su contraseña en el PedazoBlog</p> <p>Haga click en el vínculo de abajo si desea continuar con el procedimiento. Le redirigiremos a una web para restablecer su contraseña.</p> <p>Si usted no ha solicitado esto o cree que es un error, simplemente ignore este mensaje.</p> <p>El enlace será válido durante dos días</p>
        <a href="'.$url.'">Restablecimiento de contraseña</a> <p>Gracias.</p> <p>El equipo del PedazoBlog.<p>';
        $cuerpoAlternativo = 'Visite '.$url.' para restablecer su contraseña.';
        $asunto = 'Recuperación de contraseña';

        $resultado = enviarEmail($cuerpo, $cuerpoAlternativo, $asunto, $_ENV['emailUsername'], 'Administración PedazoBlog', $_POST['email']);

        $respuesta =[
            'exito' => 'Se ha iniciado el proceso de recuperación. Revise su bandeja de entrada de correo electrónico.'
        ];
        echo json_encode($respuesta);


    break;

    case 'comprobarCodigo':

        $codigo = new CodigoRecuperacion();
        $codigo->codigo = $_POST['codigo'];
        $resultado = $codigo->existe();

        if(count($resultado)==0){
            $respuesta = [
                'fracaso' => 'Ha ocurrido un error. No existe el código. <br><br> Por favor, vuelva a intentarlo generando otro código.'
            ];
            echo json_encode($respuesta);
        }else{
            echo json_encode($resultado);
        }

    break;

    case 'editarPassword':

        $usuario = new Usuario();
        $usuario->idUsuario = $_POST['idUsuario'];
        $usuario->contraseña = $_POST['password1'];
        echo json_encode($usuario->editarPassword());

    break;

    case 'eliminarCodigo':

        $codigo = new CodigoRecuperacion();
        $codigo->idCodigo = $_POST['idCodigo'];
        echo json_encode($codigo->eliminar());
        
    break;

} // Fin de switch



?>