<?php
require_once __DIR__ . '/../includes/sesion.php';
require_once __DIR__ . '/../clases/claseArchivo.php';

function terminarDescarga($codigo, $mensaje)
{
    http_response_code($codigo);
    echo $mensaje;
    exit;
}

$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (!preg_match('#/download/(\d+)(?:/[^/]*)?$#', $ruta, $coincidencias)) {
    terminarDescarga(404, 'El archivo no existe.');
}

$arch = new Archivo();
$arch->idArchivo = (int) $coincidencias[1];
$encontrado = $arch->buscar();

if (!isset($encontrado[0])) {
    terminarDescarga(404, 'El archivo no existe.');
}

$datos = $encontrado[0];

$esPropietario = usuarioConectado() && (int) $datos['idUsuario'] === idUsuarioActual();
$esAdministrador = usuarioConectado() && rolActual() === 1;

if ((int) $datos['compartido'] !== 1 && !$esPropietario && !$esAdministrador) {
    terminarDescarga(403, 'No tiene permiso para ver este archivo.');
}

$rutaReal = __DIR__ . '/../uploads/' . $datos['nombreCifrado'] . '.' . $datos['extensionCifrada'];

if (!is_file($rutaReal)) {
    terminarDescarga(404, 'El archivo no existe.');
}

$tiposPermitidos = ['image/jpeg', 'image/png', 'application/pdf'];
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($rutaReal);

if (!in_array($mime, $tiposPermitidos, true)) {
    terminarDescarga(415, 'Tipo de archivo no permitido.');
}

$nombreDescarga = preg_replace('/[^A-Za-z0-9._-]/', '_', $datos['nombreOriginal'] . '.' . $datos['extensionOriginal']);
$disposicion = isset($_GET['descargar']) ? 'attachment' : 'inline';

header('Content-Type: ' . $mime);
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: ' . $disposicion . '; filename="' . $nombreDescarga . '"');
header('Content-Length: ' . filesize($rutaReal));
header('Cache-Control: private, max-age=3600');
readfile($rutaReal);
exit;
