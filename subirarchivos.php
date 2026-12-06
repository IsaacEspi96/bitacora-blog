<?php
/*
// Este script es una demo de cómo subir archivos al servidor mediante formularios

echo '<pre>';
var_dump ($_FILES);     // Array con información de los archivos subidos
echo '</pre>';

if(count($_FILES)>0){
    echo '<h2> Se ha recibido un archivo </h2>';
}

$nombreOriginal = $_FILES['archivoSubido']['name'];
$nombreTemporal = $_FILES['archivoSubido']['tmp_name'];
$codigoError    = $_FILES['archivoSubido']['error'];

$carpetaDestino = 'uploads/';



$extensionOriginal = pathinfo($nombreOriginal, PATHINFO_EXTENSION);

$extensionesPermitidas = ['jpg', 'jpeg', 'png', 'pdf'];
if(!in_array($extensionOriginal, $extensionesPermitidas)){
    // Si la extension del archivo subido no está en las permitidas

    $mensaje = [
        'error' => 'La extensión no está permitida. Solo se permiten archivos .jpg, .jpeg, .png o .pdf'
    ];
    echo $mensaje['error'];
}else{
    // Si la extensión está permitida, seguimos el proceso de subir el archivo

    // Ofuscamos el nombre del archivo, y si queremos tambien el de la extensión, para que sea ilegible
    $extension = hash('md5', uniqid());         // O tan solo uniqid()
    $nombreUnico = hash('md5', uniqid()) . '.' . $extension;
    //echo 'extension: '.$extension.'<br>';
    //echo 'nombre: '.$nombreUnico;

    $rutaFinal = $carpetaDestino . $nombreUnico;        // uploads/nombreUnico

    // Subimos el archivo a la ruta final (nombre del archivo, ruta final)
    move_uploaded_file($nombreTemporal, $rutaFinal);
}
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Archivos con PHP</title>
</head>
<body>

    <form action="controladores/controladorArchivo.php" method="POST" enctype="multipart/form-data">
        <h2>Subir Archivo al Servidor</h2>
    
        <label for="archivoSubido">Seleccionar Archivo:</label>
        <input type="file" name="archivoSubido" id="archivoSubido" required><br>
        <br>

        <label for="compartido">Compartir</label>
        <input type="checkbox" name="compartido" id="compartido"><br>
        <br>

        <button type="submit" name="submit">Subir Archivo</button>
    </form>


        
</body>
</html>