<?php
require_once __DIR__ . '/../../includes/api.php';
require_once __DIR__ . '/../../clases/claseArchivo.php';

exigirRol([1, 2]);

if (!isset($_FILES['archivoSubido'])) {
    responderError('No se ha recibido ningún archivo.');
}

$subido = $_FILES['archivoSubido'];

if ($subido['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($subido['tmp_name'])) {
    responderError('Se produjo un error al subir el archivo.');
}

if ($subido['size'] > 2 * 1024 * 1024) {
    responderError('El archivo supera el máximo permitido de 2 MB.', 413);
}

$tiposPermitidos = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'application/pdf' => 'pdf'
];

$mime = (new finfo(FILEINFO_MIME_TYPE))->file($subido['tmp_name']);

if (!isset($tiposPermitidos[$mime])) {
    responderError('Tipo de archivo no permitido. Solo se aceptan jpg, png y pdf.', 415);
}

$nombreOriginal = pathinfo($subido['name'], PATHINFO_FILENAME);
$nombreOriginal = preg_replace('/[^\p{L}\p{N} ._-]/u', '_', $nombreOriginal);
$nombreOriginal = mb_substr($nombreOriginal, 0, 100);
if ($nombreOriginal === '') {
    $nombreOriginal = 'archivo';
}

$archivo = new Archivo();
$archivo->idUsuario = idUsuarioActual();
$archivo->nombreOriginal = $nombreOriginal;
$archivo->extensionOriginal = $tiposPermitidos[$mime];
$archivo->directorio = 'uploads/';
$archivo->nombreCifrado = bin2hex(random_bytes(16));
$archivo->extensionCifrada = bin2hex(random_bytes(8));
$archivo->compartido = (($_POST['compartido'] ?? '') === 'on') ? 1 : 0;

if (!move_uploaded_file($subido['tmp_name'], $archivo->rutaFisica())) {
    responderError('No se pudo guardar el archivo en el servidor.', 500);
}

try {
    $archivo->insertar();
} catch (Throwable $error) {
    $archivo->borrarFichero();
    throw $error;
}

responder(['exito' => 'El archivo se subió correctamente.', 'idArchivo' => $archivo->idArchivo], 201);
