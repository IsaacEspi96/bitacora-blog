<?php
require_once __DIR__ . '/../includes/sesion.php';
require_once __DIR__.'/../clases/claseArchivo.php';

$idArchivo = '';
$nombreArchivo = '';

// 1. Obtener el protocolo (http o https)
$protocolo = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";

// 2. Construir la URI completa actual del navegador
$uriActual = $protocolo . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

// 3. Definir el patrón de búsqueda
$patron = '/https?:\/\/localhost\/Bitacora\/download\/(\d+)\/(.+)$/';

// 4. Analizar la URI
if (preg_match($patron, $uriActual, $coincidencias)) {
    $idArchivo = (int)$coincidencias[1]; 
    $nombreArchivo = $coincidencias[2];  
    // Aquí ya tienes tus variables listas para usar
    // Ejemplo de uso:
    //echo "ID detectado: " . $idArchivo . "<br>";
    //echo "Archivo detectado: " . $nombreArchivo;
} else {
    echo "El archivo no existe.";
}


// Buscamos el archivo en la base de datos
$arch = new Archivo();
$arch->idArchivo = $idArchivo;
$archivo = $arch->buscar();

// Error 404: Recurso solicitado no existe
if(!isset($archivo[0])){
    http_response_code(404);
    echo 'Error: El recurso no existe.';
    exit;
}

$rutaReal = $_ENV['dirBase'].'/uploads/'.$archivo[0]['nombreCifrado'].'.'.$archivo[0]['extensionCifrada'];


// Los siguientes bloques de headers no pueden coexistir a la vez porque serían dos peticiones diferentes.

// Headers para descargar el archivo:
/*
header('Content-Description: File transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'.$nombreArchivo.'"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: '.filesize($rutaReal));

readfile($rutaReal);
*/

// Headers para mostrar el archivo en pantalla si es una imagen.
$mimeType = mime_content_type($rutaReal);
header('Content-Description: File transfer');
header('Content-Type:'.$mimeType);
header('Content-Disposition: inline; filename="'.$nombreArchivo.'"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: '.filesize($rutaReal));
readfile($rutaReal);

exit;

?>