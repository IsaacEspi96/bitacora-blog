<?php

require_once __DIR__ . '/../includes/conexionBD.php';

class Archivo
{
    public const CARPETA = __DIR__ . '/../uploads/';
    public const TAMANO_MAXIMO_MB = 5;

    public $idArchivo;
    public $idUsuario;
    public $nombreOriginal;
    public $extensionOriginal;
    public $directorio;
    public $nombreCifrado;
    public $extensionCifrada;
    public $fechaSubida;
    public $compartido;

    public function __construct($idArchivo = null, $idUsuario = null, $nombreOriginal = null, $extensionOriginal = null, $directorio = null, $nombreCifrado = null, $extensionCifrada = null, $fechaSubida = null, $compartido = null)
    {
        $this->idArchivo = $idArchivo;
        $this->idUsuario = $idUsuario;
        $this->nombreOriginal = $nombreOriginal;
        $this->extensionOriginal = $extensionOriginal;
        $this->directorio = $directorio;
        $this->nombreCifrado = $nombreCifrado;
        $this->extensionCifrada = $extensionCifrada;
        $this->fechaSubida = $fechaSubida;
        $this->compartido = $compartido;
    }

    public function insertar()
    {
        ejecutarBD("INSERT INTO archivos (idUsuario, nombreOriginal, extensionOriginal, directorio, nombreCifrado, extensionCifrada, fechaSubida, compartido) VALUES (:idUsuario, :nombreOriginal, :extensionOriginal, :directorio, :nombreCifrado, :extensionCifrada, :fechaSubida, :compartido)", [
            ':idUsuario' => $this->idUsuario,
            ':nombreOriginal' => $this->nombreOriginal,
            ':extensionOriginal' => $this->extensionOriginal,
            ':directorio' => $this->directorio,
            ':nombreCifrado' => $this->nombreCifrado,
            ':extensionCifrada' => $this->extensionCifrada,
            ':fechaSubida' => date('Y-m-d'),
            ':compartido' => $this->compartido
        ]);

        $this->idArchivo = ultimoIdBD();

        return $this->idArchivo;
    }

    public function buscar()
    {
        $filas = consultarBD("SELECT * FROM archivos WHERE idArchivo = :idArchivo", [
            ':idArchivo' => $this->idArchivo
        ]);

        return $filas[0] ?? null;
    }

    public function listarVisibles()
    {
        return consultarBD("SELECT a.idArchivo, a.idUsuario, a.nombreOriginal, a.extensionOriginal, a.fechaSubida, a.compartido, CONCAT_WS(' ', u.nombreUsuario, u.apellido1) AS propietario FROM archivos a LEFT JOIN usuarios u ON u.idUsuario = a.idUsuario WHERE a.idUsuario = :idUsuario OR a.compartido = 1 ORDER BY a.fechaSubida DESC, a.idArchivo DESC", [
            ':idUsuario' => $this->idUsuario
        ]);
    }

    public function eliminar()
    {
        return ejecutarBD("DELETE FROM archivos WHERE idArchivo = :idArchivo", [
            ':idArchivo' => $this->idArchivo
        ]);
    }

    public static function limpiarNombre($nombre)
    {
        $nombre = preg_replace('/[^\p{L}\p{N} ._-]/u', '_', (string) $nombre) ?? '';
        $nombre = trim(mb_substr($nombre, 0, 100));

        return $nombre === '' ? 'archivo' : $nombre;
    }

    public function renombrar()
    {
        return ejecutarBD("UPDATE archivos SET nombreOriginal = :nombreOriginal WHERE idArchivo = :idArchivo", [
            ':nombreOriginal' => $this->nombreOriginal,
            ':idArchivo' => $this->idArchivo
        ]);
    }

    public function cambiarCompartido()
    {
        return ejecutarBD("UPDATE archivos SET compartido = :compartido WHERE idArchivo = :idArchivo", [
            ':compartido' => $this->compartido ? 1 : 0,
            ':idArchivo' => $this->idArchivo
        ]);
    }

    public function rutaFisica()
    {
        return self::CARPETA . $this->nombreCifrado . '.' . $this->extensionCifrada;
    }

    public function borrarFichero()
    {
        $ruta = $this->rutaFisica();

        return !is_file($ruta) || unlink($ruta);
    }
}
