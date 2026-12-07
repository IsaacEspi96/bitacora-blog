<?php
require_once __DIR__ . '/../../includes/sesion.php';

require_once __DIR__.'/../../includes/limpiaFormulario.php';
require_once __DIR__.'/../../includes/conexionBD.php';

$_POST = limpiaFormulario($_POST);

exigirRol([1, 2, 3]);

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