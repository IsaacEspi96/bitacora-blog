<?php

require_once __DIR__ . '/../../../vendor/autoload.php';

Dotenv\Dotenv::createImmutable(__DIR__ . '/../../../', 'Bitacora.env')->load();

function rutaCookie()
{
    return rtrim((string) parse_url($_ENV['urlBase'], PHP_URL_PATH), '/') . '/';
}

function opcionesCookie($expira)
{
    return [
        'expires' => $expira,
        'path' => rutaCookie(),
        'secure' => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ];
}

if (session_status() === PHP_SESSION_NONE) {
    session_name('bitacora_sid');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => rutaCookie(),
        'secure' => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

function crearCookieRecuerdo($valor)
{
    setcookie('autentificadoEnBlog', $valor, opcionesCookie(time() + 864000));
}

function borrarCookieRecuerdo()
{
    setcookie('autentificadoEnBlog', '', opcionesCookie(time() - 3600));
}

function usuarioConectado()
{
    return isset($_SESSION['idUsuario'], $_SESSION['idRol']);
}

function idUsuarioActual()
{
    return usuarioConectado() ? (int) $_SESSION['idUsuario'] : null;
}

function rolActual()
{
    return usuarioConectado() ? (int) $_SESSION['idRol'] : null;
}

function exigirRol(array $roles)
{
    if (!usuarioConectado()) {
        http_response_code(401);
        echo json_encode(['error' => 'Debe iniciar sesión.']);
        exit;
    }

    if (!in_array(rolActual(), $roles, true)) {
        http_response_code(403);
        echo json_encode(['error' => 'No tiene permisos para realizar esta acción.']);
        exit;
    }
}
