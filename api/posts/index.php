<?php

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Recogemos el número pedido de la url, quitando el prefijo
$prefix = '/Modulo2/blog/api/posts/';
$route = trim(substr($uri, strlen($prefix)), '/');

// Si nos hacen petición por método GET
if ($method === 'GET' && $route === '') {
    // Si la ruta viene vacía, no hay petición concreta de la api, por lo que mostramos todos los posts
    // GET /api/posts
    echo 'Listado de todos los posts: <br>';

    // Preparamos la consulta al controlador
    $controlador = 'http://localhost/Modulo2/blog/controladores/controladorPosts.php';

    $datos = [
        'orden' => 'listar'
    ];

    $opciones = [
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($datos)
        ]
    ];

    $contexto = stream_context_create($opciones);

    // Almacenamos la respuesta del controlador
    $respuesta = file_get_contents($controlador, false, $contexto);
    echo $respuesta;

    exit;
}

if ($method === 'GET' && ctype_digit($route)) {
    $idPost = (int) $route;

    // GET /api/posts/$id
    echo "Post $idPost: <br>";

    // Preparamos la consulta al controlador
    $controlador = 'http://localhost/Modulo2/blog/controladores/controladorPosts.php';

    $datos = [
        'orden' => 'muestraPost',
        'idPost' => $idPost
    ];

    $opciones = [
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($datos)
        ]
    ];

    $contexto = stream_context_create($opciones);

    // Almacenamos la respuesta del controlador
    $respuesta = file_get_contents($controlador, false, $contexto);
    echo $respuesta;

    exit;
}

// Si nos hacen petición por método POST
if ($method === 'POST' && ctype_digit($route)) {
    $idPost = (int) $route;

    echo "Post $idPost: <br>";

    // Preparamos la consulta al controlador
    $controlador = 'http://localhost/Modulo2/blog/controladores/controladorPosts.php';

    // Metemos username y contraseña en los datos enviados para poder validar al usuario
    $datos = [
        'orden' => 'insertar',
        'username' => $_POST['username'],
        'contraseña' => $_POST['contraseña'],
        'idPost' => $idPost,
        'idCategoria' => $_POST['idCategoria'],
        'idUsuario' => $_POST['idUsuario'],
        'titulo' => $_POST['titulo'],
        'subtitulo' => $_POST['subtitulo'],
        'texto' => $_POST['texto'],
        'imagenFondo' => $_POST['imagenFondo'],
        'fechaCreacion' => $_POST['fechaCreacion'],
        'publicado' => $_POST['publicado']
    ];

    $opciones = [
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($datos)
        ]
    ];

    $contexto = stream_context_create($opciones);

    // Almacenamos la respuesta del controlador
    $respuesta = file_get_contents($controlador, false, $contexto);
    echo $respuesta;

    exit;;
}

http_response_code(404);
echo json_encode(['error' => 'Ruta no encontrada']);

?>