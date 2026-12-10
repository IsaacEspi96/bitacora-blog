<?php

const AVATAR_CARPETA = __DIR__ . '/../assets/avatares/';
const AVATAR_PATRON = '/^\d+-[a-f0-9]{16}\.jpg$/D';
const AVATAR_BYTES_MAXIMOS = 5242880;
const AVATAR_PIXELES_MAXIMOS = 16000000;
const AVATAR_LADO = 256;

function urlAvatar($avatar)
{
    $base = rtrim($_ENV['urlBase'] ?? '', '/');

    if (is_string($avatar) && preg_match(AVATAR_PATRON, $avatar) === 1) {
        return $base . '/assets/avatares/' . $avatar;
    }

    return $base . '/assets/avatar.png';
}

function borrarArchivoAvatar($avatar)
{
    if (!is_string($avatar) || preg_match(AVATAR_PATRON, $avatar) !== 1) {
        return;
    }

    $ruta = AVATAR_CARPETA . $avatar;

    if (is_file($ruta)) {
        unlink($ruta);
    }
}

function guardarImagenAvatar($archivo, $idUsuario)
{
    if (!is_array($archivo) || !isset($archivo['error']) || !is_int($archivo['error'])) {
        responderError('Seleccione una imagen.');
    }

    if ($archivo['error'] === UPLOAD_ERR_INI_SIZE || $archivo['error'] === UPLOAD_ERR_FORM_SIZE) {
        responderError('La imagen supera el máximo de 5 MB.', 413);
    }

    if ($archivo['error'] === UPLOAD_ERR_NO_FILE) {
        responderError('Seleccione una imagen.');
    }

    if ($archivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($archivo['tmp_name'])) {
        responderError('No se pudo subir la imagen.');
    }

    if ($archivo['size'] > AVATAR_BYTES_MAXIMOS) {
        responderError('La imagen supera el máximo de 5 MB.', 413);
    }

    if (!extension_loaded('gd')) {
        throw new RuntimeException('La extensión GD no está activada.');
    }

    $info = @getimagesize($archivo['tmp_name']);
    $tiposPermitidos = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP];

    if ($info === false || !in_array($info[2], $tiposPermitidos, true)) {
        responderError('Formato no permitido. Use JPG, PNG, GIF o WebP.');
    }

    if ($info[0] * $info[1] > AVATAR_PIXELES_MAXIMOS) {
        responderError('La imagen es demasiado grande (máximo 16 megapíxeles). Reduzca su tamaño e inténtelo de nuevo.');
    }

    $original = @imagecreatefromstring((string) file_get_contents($archivo['tmp_name']));

    if ($original === false) {
        responderError('No se pudo leer la imagen. Pruebe con otra.');
    }

    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $exif = @exif_read_data($archivo['tmp_name']);
        $orientacion = (int) ($exif['Orientation'] ?? 1);
        $giros = [3 => 180, 6 => -90, 8 => 90];

        if (isset($giros[$orientacion])) {
            $girada = imagerotate($original, $giros[$orientacion], 0);

            if ($girada !== false) {
                $original = $girada;
            }
        }
    }

    $ancho = imagesx($original);
    $alto = imagesy($original);
    $lado = min($ancho, $alto);

    $destino = imagecreatetruecolor(AVATAR_LADO, AVATAR_LADO);
    imagefill($destino, 0, 0, imagecolorallocate($destino, 255, 255, 255));
    imagecopyresampled($destino, $original, 0, 0, intdiv($ancho - $lado, 2), intdiv($alto - $lado, 2), AVATAR_LADO, AVATAR_LADO, $lado, $lado);

    $nombre = $idUsuario . '-' . bin2hex(random_bytes(8)) . '.jpg';

    if (!imagejpeg($destino, AVATAR_CARPETA . $nombre, 85)) {
        throw new RuntimeException('No se pudo guardar el avatar.');
    }

    return $nombre;
}

function tieneAvatarPropio($avatar)
{
    return is_string($avatar) && preg_match(AVATAR_PATRON, $avatar) === 1;
}
