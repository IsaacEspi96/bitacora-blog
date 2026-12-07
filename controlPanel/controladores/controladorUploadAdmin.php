<?php
require_once __DIR__ . '/../../includes/sesion.php';
require_once __DIR__ . '/../../includes/limpiaFormulario.php';
require_once __DIR__ . '/../../clases/claseArchivo.php';

exigirRol([1, 2]);

$_POST = limpiaFormulario($_POST);

function rechazarSubida($codigo, $mensaje)
{
    http_response_code($codigo);
    echo json_encode(['error' => $mensaje]);
    exit;
}

if (!isset($_FILES['archivoSubido'])) {
    rechazarSubida(400, 'No se ha recibido ningún archivo.');
}

$subido = $_FILES['archivoSubido'];

if ($subido['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($subido['tmp_name'])) {
    rechazarSubida(400, 'Se produjo un error al subir el archivo.');
}

if ($subido['size'] > 2 * 1024 * 1024) {
    rechazarSubida(413, 'El archivo supera el máximo permitido de 2 MB.');
}

$tiposPermitidos = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'application/pdf' => 'pdf'
];

$mime = (new finfo(FILEINFO_MIME_TYPE))->file($subido['tmp_name']);

if (!isset($tiposPermitidos[$mime])) {
    rechazarSubida(415, 'Tipo de archivo no permitido. Solo se aceptan jpg, png y pdf.');
}

$nombreOriginal = pathinfo($subido['name'], PATHINFO_FILENAME);
$nombreOriginal = preg_replace('/[^\p{L}\p{N} ._-]/u', '_', $nombreOriginal);
$nombreOriginal = mb_substr($nombreOriginal, 0, 100);
if ($nombreOriginal === '') {
    $nombreOriginal = 'archivo';
}

$nombreCifrado = bin2hex(random_bytes(16));
$extensionCifrada = bin2hex(random_bytes(8));
$rutaFinal = __DIR__ . '/../../uploads/' . $nombreCifrado . '.' . $extensionCifrada;

if (!move_uploaded_file($subido['tmp_name'], $rutaFinal)) {
    rechazarSubida(500, 'No se pudo guardar el archivo en el servidor.');
}

$archivo = new Archivo();
$archivo->idUsuario = idUsuarioActual();
$archivo->nombreOriginal = $nombreOriginal;
$archivo->extensionOriginal = $tiposPermitidos[$mime];
$archivo->directorio = 'uploads/';
$archivo->nombreCifrado = $nombreCifrado;
$archivo->extensionCifrada = $extensionCifrada;
$archivo->fechaSubida = null;
$archivo->compartido = (($_POST['compartido'] ?? '') === 'on') ? 1 : 0;

$resultado = $archivo->insertar();

if (isset($resultado['error'])) {
    unlink($rutaFinal);
    rechazarSubida(500, 'No se pudo registrar el archivo.');
}

echo json_encode($resultado);
