<?php
session_start();

require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/limpiaFormulario.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/conexionBD.php';

$_POST = limpiaFormulario($_POST);

switch($_POST['orden']){

    case 'botonesAdmin':

        if($_SESSION['idRol'] == 1){

            $botones = '<li class="nav-item">
                    <a href="index.php?seccion=categorias" class="nav-link">
                        <i class="bi bi-boxes"></i>
                        <p>Categorías</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?seccion=archivos" class="nav-link">
                        <i class="bi bi-file-earmark-zip-fill"></i>
                        <p>Archivos</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?seccion=usuarios" class="nav-link">
                        <i class="bi bi-people-fill"></i>
                        <p>Usuarios</p>
                    </a>
                </li>';

            $respuesta=[
                'botones' => $botones,
                'idRol' => $_SESSION['idRol']
            ];

            echo json_encode($respuesta);
        }else{
            $respuesta=[
                'idRol' => $_SESSION['idRol'],
                'redireccion' => $_ENV['urlBase']
            ];

            echo json_encode($respuesta);
        }

    break;

} // Fin de switch

?>