<?php
require_once __DIR__ . '/../includes/sesion.php';

require_once __DIR__ . '/../includes/limpiaFormulario.php';
require_once __DIR__ . '/../clases/usuario.php';
require_once __DIR__ . '/../clases/claseCategoria.php';

$_POST = limpiaFormulario($_POST);

switch ($_POST['orden']) {

    case 'generaMenu':

        //Generamos un array con los botones de la página. Cada botón es un elemento array dentro de este.
        $botones = [
            [
                'id' => 'botInicio',
                'texto' => 'Inicio',
                'enlace' => $_ENV['urlBase'] . '/index.php',
                'hijos' => false,
                'ordenacion' => 1
            ],
            [
                'id' => 'botCategorias',
                'texto' => 'Categorias',
                'enlace' => $_ENV['urlBase'] . '/index.php',
                'hijos' => true,
                'ordenacion' => 2
            ],
            [
                'id' => 'botBuscar',
                'texto' => 'Buscar',
                'enlace' => $_ENV['urlBase'] . '/index.php',
                'hijos' => false,
                'ordenacion' => 3
            ],
            [
                'id' => 'botContacto',
                'texto' => 'Háblanos',
                'enlace' => $_ENV['urlBase'] . '/index.php',
                'hijos' => false,
                'ordenacion' => 4
            ],
        ];


        if (isset($_SESSION['idUsuario']) && isset($_SESSION['idRol'])) {
            if ($_SESSION['idRol'] == 1 || $_SESSION['idRol'] == 2) { //Si el usuario es administrador o editor, mostramos el acceso al panel de control
                $masBotones = [
                    [
                        'id' => 'botPanelControl',
                        'texto' => 'Panel de Control',
                        'enlace' => $_ENV['urlBase'] . '/ControlPanel',
                        'hijos' => false,
                        'ordenacion' => 6
                    ]
                ];
                $botones = array_merge($botones, $masBotones);
            }
            //para todos los usuarios registrados, incluidos lectores, mostramos el botón de cerrar sesión
            $masBotones = [
                [
                    'id' => 'botUsuario',
                    'texto' => 'Tu cuenta',
                    'enlace' => $_ENV['urlBase'] . '/index.php',
                    'hijos' => false,
                    'ordenacion' => 5
                ],
                [
                    'id' => 'botCerrarSesion',
                    'texto' => 'Desconectar',
                    'enlace' => $_ENV['urlBase'] . '/index.php',
                    'hijos' => false,
                    'ordenacion' => 7
                ]
            ];
            $botones = array_merge($botones, $masBotones);
        } else {
            //elementos que añadimos al menú cuando no hay un usuario validado (hacer login)
            $masBotones = [
                [
                    'id' => 'botIngresar',
                    'texto' => 'Ingresar',
                    'enlace' => $_ENV['urlBase'] . '/index.php',
                    'hijos' => false,
                    'ordenacion' => 8
                ]
            ];
            $botones = array_merge($botones, $masBotones);
        }

        $categorias = new Categoria;
        $listaCategorias = $categorias->listar();
        $masBotones = [];
        $orden = 1;
        foreach ($listaCategorias as $boton) {
            $esteBoton = [
                'id' => 'bot' . $boton['nombreCategoria'],
                'texto' => $boton['nombreCategoria'],
                'enlace' => $_ENV['urlBase'] . '/index.php',
                'hijos' => false,
                'ordenacion' => $orden,
                'madre' => 'botCategorias',
                'idCat' => $boton['idCategoria']
            ];
            array_push($masBotones, $esteBoton);
            $orden++;
        }

        $botones = array_merge($botones, $masBotones);
        echo json_encode($botones);
        break;
} // Fin de switch
