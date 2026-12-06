<?php
/*
Cargamos el archivo creado con composer.

Para instalar composer, se escribe en el terminal de laragon:

C:\laragon\www                          Para bajar de carpeta, para instalarlo fuera de www, donde el usuario no tiene acceso
λ cd ..

C:\laragon                              Instalamos composer en la carpeta laragon
λ composer require vlucas/phpdotenv
*/

require (__DIR__ . '/../../../../vendor/autoload.php');
// o directamente 'c:/laragon/vendor/autoload.php'

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../../../', 'blog.env');       // Leemos el archivo blog.env en laragon
$dotenv->load();

// echo $_ENV['claveEjemplo']; Esto lee las variables definidas en blog.env

function conexionBD (){
    try{
        // Intenta conectarse a la base de datos
        //$servidor = 'mysql:host=localhost;dbname=blog';
        $servidor = 'mysql:host='.$_ENV['bDatosServer'].';dbname='.$_ENV['bDatos'];
        //$user='root';
        $user=$_ENV['bDatosUser'];
        //$password='';
        $password=$_ENV['bDatosPass'];
        $options=array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
        );
        //Creamos la conexión PDO a la base de datos
        $pdo = new PDO($servidor, $user, $password, $options);
    }
    catch(PDOException $e){
        // Si no puede conectarse
        //$resultado = ['error' => $e->getMessage()];
        $resultado = ['error' => 'Error Temporal: No se puede conectar con la base de datos.'];
        return $resultado;
    }
    
    return $pdo;
}
?>