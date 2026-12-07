<?php
require_once __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../clases/claseCategoria.php';

if (($_POST['orden'] ?? '') !== 'generaMenu') {
    responderError('Orden no válida.');
}

$urlBase = $_ENV['urlBase'];

$botones = [
    ['id' => 'botInicio', 'texto' => 'Inicio', 'enlace' => $urlBase . '/index.php', 'hijos' => false, 'ordenacion' => 1],
    ['id' => 'botCategorias', 'texto' => 'Categorias', 'enlace' => $urlBase . '/index.php', 'hijos' => true, 'ordenacion' => 2],
    ['id' => 'botBuscar', 'texto' => 'Buscar', 'enlace' => $urlBase . '/index.php', 'hijos' => false, 'ordenacion' => 3],
    ['id' => 'botContacto', 'texto' => 'Háblanos', 'enlace' => $urlBase . '/index.php', 'hijos' => false, 'ordenacion' => 4]
];

if (usuarioConectado()) {
    $botones[] = ['id' => 'botUsuario', 'texto' => 'Tu cuenta', 'enlace' => $urlBase . '/index.php', 'hijos' => false, 'ordenacion' => 5];

    if (in_array(rolActual(), [1, 2], true)) {
        $botones[] = ['id' => 'botPanelControl', 'texto' => 'Panel de Control', 'enlace' => $urlBase . '/controlPanel/index.php', 'hijos' => false, 'ordenacion' => 6];
    }

    $botones[] = ['id' => 'botCerrarSesion', 'texto' => 'Desconectar', 'enlace' => $urlBase . '/index.php', 'hijos' => false, 'ordenacion' => 7];
} else {
    $botones[] = ['id' => 'botIngresar', 'texto' => 'Ingresar', 'enlace' => $urlBase . '/index.php', 'hijos' => false, 'ordenacion' => 8];
}

usort($botones, fn($a, $b) => $a['ordenacion'] <=> $b['ordenacion']);

$categoria = new Categoria();
$orden = 1;

foreach ($categoria->listar() as $fila) {
    $botones[] = [
        'id' => 'botCat' . (int) $fila['idCategoria'],
        'texto' => $fila['nombreCategoria'],
        'enlace' => $urlBase . '/index.php',
        'hijos' => false,
        'ordenacion' => $orden++,
        'madre' => 'botCategorias',
        'idCat' => $fila['idCategoria']
    ];
}

responder($botones);
