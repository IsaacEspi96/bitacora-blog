<?php

// Usamos ruta absoluta, para que siempre sea válida desde otros archivos y en cualquier pc
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/conexionBD.php';
// Equivalente a require_once 'c:/laragon/www/Modulo2/blog/includes/conexionBD.php';


class Usuario{
    public $idUsuario;
    public $username;
    public $contraseña;
    public $nombreUsuario;
    public $apellido1;
    public $apellido2;
    public $email;
    public $avatar;
    public $fechaRegistro;
    public $ultimoAcceso;
    public $idRol;
    public $cookie;

    function __construct($idUsuario=null, $username=null, $contraseña=null, $nombreUsuario=null, $apellido1=null, $apellido2=null, $email=null, $avatar=null, $fechaRegistro=null, $ultimoAcceso=null, $idRol=null, $cookie=null){
        $this->idUsuario = $idUsuario;
        $this->username = $username;
        $this->contraseña = $contraseña;
        $this->nombreUsuario = $nombreUsuario;
        $this->apellido1 = $apellido1;
        $this->apellido2 = $apellido2;
        $this->email = $email;
        $this->avatar = $avatar;
        $this->fechaRegistro = $fechaRegistro;
        $this->ultimoAcceso = $ultimoAcceso;
        $this->idRol = $idRol;
        $this->cookie = $cookie;
    } // Fin __construct()

    public function insertar(){

        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                // Comprobamos que el username esté libre
                $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE username= :username");
                $consulta->bindParam(':username', $this->username);
                $consulta->execute();
                $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
                if(count($resultado)>0){
                    $respuesta = ['error' => 'El nombre de usuario ya existe.'];
                    return $respuesta;
                }

                // Comprobamos que el email esté libre
                $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE email= :email");
                $consulta->bindParam(':email', $this->email);
                $consulta->execute();
                $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
                if(count($resultado)>0){
                    $respuesta = ['error' => 'Ya existe un usuario con este correo.'];
                    return $respuesta;
                }

                $consulta = $conexion->prepare("INSERT INTO usuarios (idUsuario, username, contraseña, nombreUsuario, apellido1, apellido2, email, avatar, fechaRegistro, ultimoAcceso, idRol, cookie) VALUES (:idUsuario, :username, :contrasena, :nombreUsuario, :apellido1, :apellido2, :email, :avatar, :fechaRegistro, :ultimoAcceso, :idRol, :cookie)");

                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->bindParam(':username', $this->username);

                // Ciframos la contraseña
                $pass = password_hash($this->contraseña, PASSWORD_DEFAULT);
                $consulta->bindParam(':contrasena', $pass);

                $consulta->bindParam(':nombreUsuario', $this->nombreUsuario);
                $consulta->bindParam(':apellido1', $this->apellido1);
                $consulta->bindParam(':apellido2', $this->apellido2);
                $consulta->bindParam(':email', $this->email);
                $consulta->bindParam(':avatar', $this->avatar);

                $fechaRegistro=date('Y/m/d');
                $consulta->bindParam(':fechaRegistro', $fechaRegistro);

                $consulta->bindParam(':ultimoAcceso', $this->ultimoAcceso);
                $consulta->bindParam(':idRol', $this->idRol);
                $consulta->bindParam(':cookie', $this->cookie);

                $consulta->execute();

                $respuesta = [
                    'exito' => 'El usuario se registró correctamente.',
                    'exito_tecnico' => $conexion->lastInsertId()
                ];

                return $respuesta;

            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al crear al usuario.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin insertar()

    public function listar(){
        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM usuarios");
                $consulta->execute();

                $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
                return $resultado;

            }catch(PDOException $error){
                $respuesta = [
                            'error' => 'Ocurrió un error al obtener el listado de usuarios.',
                            'error_tecnico' => $error
                            ];
                
                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin listar()

    public function eliminar(){
        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{

                $consulta = $conexion->prepare("DELETE FROM usuarios WHERE idUsuario=:idUsuario");
                $consulta->bindParam(':idUsuario', $this->idUsuario);

                $consulta->execute();

                $respuesta = [
                    'exito' => 'Se eliminó correctamente al usuario.',
                    'exito_tecnico' => $this->idUsuario
                ];

                return $respuesta;
            //return [];

            }catch(PDOException $error){
                $respuesta = [
                            'error' => 'Ocurrió un error al eliminar al usuario.',
                            'error_tecnico' => $error
                            ];
                
                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin eliminar()

    public function editar(){
        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("UPDATE usuarios SET username=:username, contraseña=:contrasena, nombreUsuario=:nombreUsuario, apellido1=:apellido1, apellido2=:apellido2, email=:email, avatar=:avatar, fechaRegistro=:fechaRegistro, ultimoAcceso=:ultimoAcceso, idRol=:idRol, cookie=:cookie WHERE idUsuario=:idUsuario");

                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->bindParam(':username', $this->username);
                $consulta->bindParam(':contrasena', $this->contraseña);
                $consulta->bindParam(':nombreUsuario', $this->nombreUsuario);
                $consulta->bindParam(':apellido1', $this->apellido1);
                $consulta->bindParam(':apellido2', $this->apellido2);
                $consulta->bindParam(':email', $this->email);
                $consulta->bindParam(':avatar', $this->avatar);
                $consulta->bindParam(':fechaRegistro', $this->fechaRegistro);
                $consulta->bindParam(':ultimoAcceso', $this->ultimoAcceso);
                $consulta->bindParam(':idRol', $this->idRol);
                $consulta->bindParam(':cookie', $this->cookie);

                $consulta->execute();

                $respuesta = [
                    'exito' => 'El usuario se editó correctamente.',
                    'exito_tecnico' => $this->idUsuario
                ];

                return $respuesta;

            }catch(PDOException $error){
                $respuesta = [
                            'error' => 'Ocurrió un error al editar al usuario.',
                            'error_tecnico' => $error
                ];
                
                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin editar()

    public function editarPassword(){
        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("UPDATE usuarios SET contraseña=:contrasena WHERE idUsuario=:idUsuario");

                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $pass = password_hash($this->contraseña, PASSWORD_DEFAULT);
                $consulta->bindParam(':contrasena', $pass);

                $consulta->execute();

                $respuesta = [
                    'exito' => 'La contraseña del usuario se editó correctamente.'
                ];

                return $respuesta;

            }catch(PDOException $error){
                $respuesta = [
                            'error' => 'Ocurrió un error al editar la contraseña del usuario.',
                            'error_tecnico' => $error->getMessage()
                ];
                
                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin editarPassword()

    public function buscar(){
        // De momento solo buscamos por idUsuario

        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE idUsuario=:idUsuario");

                $consulta->bindParam(':idUsuario', $this->idUsuario);

                $consulta->execute();

                $respuesta = $consulta->fetchAll(PDO::FETCH_ASSOC);
                if(!isset($respuesta[0])){
                    $respuesta = [
                        'error' => 'No se encontró al usuario.'
                    ];
                }
                return $respuesta;

            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al buscar al usuario.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin buscar()

    public function validar(){
        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{

                $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE username= :username");
                $consulta->bindParam(':username', $this->username);
                $consulta->execute();

                $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);

                // Si el usuario no existe
                if(count($resultado)==0){
                    $respuesta = ['error' => 'Usuario o contrasena incorrectos.'];
                    return $respuesta;
                }

                $pass = $resultado[0]['contraseña'];

                if(password_verify($this->contraseña, $pass)){
                    // La pass es correcta, el usuario está validado

                    // Actualizamos variables y también el objeto actual, para que se sepa qué usuario tiene sesión iniciado en cualquier página del proyecto
                    $_SESSION['idUsuario'] = $resultado[0]['idUsuario'];
                    $_SESSION['nombreUsuario'] = $resultado[0]['nombreUsuario'];
                    $_SESSION['idRol'] = $resultado[0]['idRol'];
                    $_SESSION['cookieUsuario'] = $resultado[0]['cookie'];

                    $this->idUsuario = $resultado[0]['idUsuario'];
                    $this->username = $resultado[0]['username'];
                    $this->nombreUsuario = $resultado[0]['nombreUsuario'];
                    $this->apellido1 = $resultado[0]['apellido1'];
                    $this->apellido2 = $resultado[0]['apellido2'];
                    $this->email = $resultado[0]['email'];
                    $this->avatar = $resultado[0]['avatar'];
                    $this->fechaRegistro = $resultado[0]['fechaRegistro'];
                    $this->ultimoAcceso = date('Y/m/d');
                    $this->idRol = $resultado[0]['idRol'];
                    $this->cookie = $resultado[0]['cookie'];

                    // Guardamos la fecha de último acceso
                    $this->setUltimoAcceso();

                    //var_dump($_SESSION);

                    // Almacenamos datos que usaremos en la respuesta
                    $respuesta = [
                        'exito' => 'Usuario validado.',
                        'tipoUsuario' => $resultado[0]['idRol'],
                        'nombreUsuario' => $resultado[0]['nombreUsuario'],
                        'idUsuario' => $resultado[0]['idUsuario']
                    ];
                    return $respuesta;
                }else{
                    // pass incorrecta
                    // Eliminamos los datos por si hubiera alguna sesión iniciado si alguien ha introducido mal la contraseña
                    unset($_SESSION['idUsuario']);
                    unset($_SESSION['nombreUsuario']);
                    unset($_SESSION['idRol']);

                    $this->idUsuario = null;
                    $this->username = null;
                    $this->nombreUsuario = null;
                    $this->apellido1 = null;
                    $this->apellido2 = null;
                    $this->email = null;
                    $this->avatar = null;
                    $this->fechaRegistro = null;
                    $this->ultimoAcceso = null;
                    $this->idRol = null;
                    $this->cookie = null;

                    $respuesta = ['error' => 'Usuario o contrasena incorrectos.'];
                    return $respuesta;
                }
            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al validar al usuario.',
                    'error_tecnico' => $error
                ];
                
                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin validar()

    public function setUltimoAcceso(){

        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("UPDATE usuarios SET ultimoAcceso= :ultimoAcceso WHERE idUsuario= :idUsuario");
                $consulta->bindParam(':ultimoAcceso', $this->ultimoAcceso);
                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->execute();

                $respuesta = [
                    'exito' => 'Se ha actualizado la fecha de último ingreso.',
                    'exito_tecnico' => $this->ultimoAcceso
                ];

                return $respuesta;

            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'No se puedo actualizar la fecha del último login.',
                    'error_tecnico' => $error
                ];
                
                $conexion = null;
                return $respuesta;
            }
        } // Fin else

    } // Fin setUltimoAcceso()

    public function guardaCookie(){

        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("UPDATE usuarios SET cookie=:cookie WHERE idUsuario=:idUsuario");
                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->bindParam(':cookie', $this->cookie);
                $consulta->execute();

                $respuesta = [
                    'exito' => 'La cookie del usuario se almacenó correctamente.',
                    'exito_tecnico' => $this->cookie
                ];

                return $respuesta;
            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al guadar la cookie del usuario.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else

    } // Fin guardaCookie()

    public function compruebaCookie(){
        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE cookie=:cookie");
                $consulta->bindParam(':cookie', $this->cookie);
                $consulta->execute();
                $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);

                if(count($resultado)>0){
                    // Si se ha encontrado usuario con esa cookie, validamos el usuario y actualizamos sus datos

                    // Actualizamos variables y también el objeto actual, para que se sepa qué usuario tiene sesión iniciado en cualquier página del proyecto
                    $_SESSION['idUsuario'] = $resultado[0]['idUsuario'];
                    $_SESSION['nombreUsuario'] = $resultado[0]['nombreUsuario'];
                    $_SESSION['idRol'] = $resultado[0]['idRol'];
                    $_SESSION['cookieUsuario'] = $resultado[0]['cookie'];
                    $_SESSION['validadoPorCookie']=true;

                    $this->idUsuario = $resultado[0]['idUsuario'];
                    $this->username = $resultado[0]['username'];
                    $this->nombreUsuario = $resultado[0]['nombreUsuario'];
                    $this->apellido1 = $resultado[0]['apellido1'];
                    $this->apellido2 = $resultado[0]['apellido2'];
                    $this->email = $resultado[0]['email'];
                    $this->avatar = $resultado[0]['avatar'];
                    $this->fechaRegistro = $resultado[0]['fechaRegistro'];
                    $this->ultimoAcceso = date('Y/m/d');
                    $this->idRol = $resultado[0]['idRol'];
                    $this->cookie = $resultado[0]['cookie'];

                    // Guardamos la fecha de último acceso
                    $this->setUltimoAcceso();

                    //var_dump($_SESSION);

                    // Almacenamos datos que usaremos en la respuesta
                    $respuesta = [
                        'exito' => 'Usuario validado.',
                        'tipoUsuario' => $resultado[0]['idRol'],
                        'nombreUsuario' => $resultado[0]['nombreUsuario']
                    ];
                    return $respuesta;
                }else{
                    // Si no hay usuarios con esta cookie
                    $respuesta = [
                        'sinCoindidencias' => 'La cookie no se encuentra en la base de datos.'
                    ];

                    return $respuesta;
                };

            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al comprobar la cookie.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin compruebaCookie()

    public function cerrarSesion(){
        
        unset($_SESSION['idUsuario']);
        unset($_SESSION['nombreUsuario']);
        unset($_SESSION['idRol']);
        unset($_SESSION['cookieUsuario']);
        unset($_SESSION['validadoPorCookie']);

        $respuesta = [
            'exito' => 'La sesión se ha cerrado correctamente'
        ];

        // Caducamos la cookie
        setcookie ("autentificadoEnBlog", "", time() - 3600);

        return $respuesta;
    } // Fin cerrarSesion()

    public function buscarNombre(){

        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT nombreUsuario, apellido1 FROM usuarios WHERE idUsuario=:idUsuario");

                $consulta->bindParam(':idUsuario', $this->idUsuario);

                $consulta->execute();

                $datos = $consulta->fetchAll(PDO::FETCH_ASSOC);
                $nombre = $datos[0]['nombreUsuario'].' '.$datos[0]['apellido1'];
                return $nombre;

            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al buscar al usuario.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin buscarNombre()

    public function buscarId(){

        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE email = :email");

                $consulta->bindParam(':email', $this->email);
                $consulta->execute();

                return $consulta->fetchAll(PDO::FETCH_ASSOC);

            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al buscar al usuario.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin buscarId()

} // Fin de la clase Usuario

/*
// Se puede ingresar un nuevo usuario desde aquí así:
$usuario = new Usuario('2', 'vitorino', '1234', 'Victor', 'Rodriguez', 'Camacho', 'vitorino@hotmail.com', 'avatar', '2026-07-20', '2026-07-20', '3');
$usuario->insertar();
*/

?>