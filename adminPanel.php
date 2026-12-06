<?php

session_start();

echo 'Bienvenido, '.$_SESSION['nombreUsuario'];

/*
// Para evitar que ningún usuario vaya directamente a adminPanel.php escribiéndola en el console.log, obligamos a que $_SESSION tenga los valores exactos de administrador, definidos en controladorUsuario.php

if($_SESSION['paginaEsperada'] == 'http://localhost/Modulo2/blog/adminPanel.php'
    && $_SESSION['usuarioEsperado'] == $_SESSION['idUsuario']){
        echo 'Bienvenido, '.$_SESSION['nombreUsuario'];
    }else{
        header('location: http://localhost/Modulo2/blog/index.php');
    }
*/

?>