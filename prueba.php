<?php

session_start();        // Para tener acceso a la sesión de usuario, basta con ponerlo en este archivo porque se hereda
require_once 'clases/usuario.php';

$usuario = new Usuario();

 //Creamos un usuario:
$usuario->idUsuario = null;
$usuario->username = 'isaac';
$usuario->contraseña = '1234';
$usuario->nombreUsuario = 'Isaac';
$usuario->apellido1 = 'Espinosa';
$usuario->apellido2 = 'Acevedo';
$usuario->email = 'isaac.espi@hotmail.es';
$usuario->avatar = 'avatar';
$usuario->fechaRegistro = '2026-07-01';
$usuario->ultimoAcceso = '2026-07-07';
$usuario->idRol = 1;

$resultado = $usuario->insertar();
var_dump($resultado);

echo '<br>';

$resultado = $usuario->validar();
var_dump($resultado);

?>