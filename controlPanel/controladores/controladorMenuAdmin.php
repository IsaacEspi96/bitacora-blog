<?php
require_once __DIR__ . '/../../includes/api.php';

exigirRol([1, 2, 3]);

switch($_POST['orden'] ?? ''){

    case 'botonesAdmin':
        if(rolActual() !== 1){
            responder([
                'idRol' => rolActual(),
                'redireccion' => $_ENV['urlBase']
            ]);
        }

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

        responder([
            'idRol' => 1,
            'botones' => $botones
        ]);

    default:
        responderError('Orden no válida.');
}