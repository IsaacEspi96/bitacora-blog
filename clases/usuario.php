<?php

require_once __DIR__ . '/../includes/conexionBD.php';

class Usuario
{
    private const COLUMNAS = 'idUsuario, username, nombreUsuario, apellido1, apellido2, email, avatar, fechaRegistro, ultimoAcceso, idRol';

    public $idUsuario;
    public $username;
    public $contraseña;
    public $nombreUsuario;
    public $apellido1;
    public $apellido2;
    public $email;
    public $avatar;
    public $fechaRegistro;
    public $ultimoAcceso;
    public $idRol;
    public $cookie;

    public function __construct($idUsuario = null, $username = null, $contraseña = null, $nombreUsuario = null, $apellido1 = null, $apellido2 = null, $email = null, $avatar = null, $fechaRegistro = null, $ultimoAcceso = null, $idRol = null, $cookie = null)
    {
        $this->idUsuario = $idUsuario;
        $this->username = $username;
        $this->contraseña = $contraseña;
        $this->nombreUsuario = $nombreUsuario;
        $this->apellido1 = $apellido1;
        $this->apellido2 = $apellido2;
        $this->email = $email;
        $this->avatar = $avatar;
        $this->fechaRegistro = $fechaRegistro;
        $this->ultimoAcceso = $ultimoAcceso;
        $this->idRol = $idRol;
        $this->cookie = $cookie;
    }

    public function existeUsername()
    {
        $filas = consultarBD("SELECT idUsuario FROM usuarios WHERE username = :username AND idUsuario <> :idUsuario", [
            ':username' => $this->username,
            ':idUsuario' => $this->idUsuario ?? 0
        ]);

        return count($filas) > 0;
    }

    public function existeEmail()
    {
        $filas = consultarBD("SELECT idUsuario FROM usuarios WHERE email = :email AND idUsuario <> :idUsuario", [
            ':email' => $this->email,
            ':idUsuario' => $this->idUsuario ?? 0
        ]);

        return count($filas) > 0;
    }

    public function insertar()
    {
        ejecutarBD("INSERT INTO usuarios (username, contraseña, nombreUsuario, apellido1, apellido2, email, avatar, fechaRegistro, ultimoAcceso, idRol, cookie) VALUES (:username, :contrasena, :nombreUsuario, :apellido1, :apellido2, :email, :avatar, :fechaRegistro, NULL, :idRol, NULL)", [
            ':username' => $this->username,
            ':contrasena' => password_hash((string) $this->contraseña, PASSWORD_DEFAULT),
            ':nombreUsuario' => $this->nombreUsuario,
            ':apellido1' => $this->apellido1,
            ':apellido2' => $this->apellido2,
            ':email' => $this->email,
            ':avatar' => $this->avatar,
            ':fechaRegistro' => date('Y-m-d'),
            ':idRol' => $this->idRol
        ]);

        $this->idUsuario = ultimoIdBD();

        return $this->idUsuario;
    }

    public function listar()
    {
        return consultarBD("SELECT " . self::COLUMNAS . " FROM usuarios ORDER BY idUsuario");
    }

    public function buscar()
    {
        $filas = consultarBD("SELECT " . self::COLUMNAS . " FROM usuarios WHERE idUsuario = :idUsuario", [
            ':idUsuario' => $this->idUsuario
        ]);

        return $filas[0] ?? null;
    }

    public function buscarPorEmail()
    {
        $filas = consultarBD("SELECT " . self::COLUMNAS . " FROM usuarios WHERE email = :email", [
            ':email' => $this->email
        ]);

        return $filas[0] ?? null;
    }

    public function buscarPorCookie()
    {
        $filas = consultarBD("SELECT " . self::COLUMNAS . " FROM usuarios WHERE cookie = :cookie", [
            ':cookie' => $this->cookie
        ]);

        return $filas[0] ?? null;
    }

    public function buscarNombre()
    {
        $filas = consultarBD("SELECT CONCAT_WS(' ', nombreUsuario, apellido1) AS nombre FROM usuarios WHERE idUsuario = :idUsuario", [
            ':idUsuario' => $this->idUsuario
        ]);

        return $filas[0]['nombre'] ?? '';
    }

    public function validar()
    {
        $filas = consultarBD("SELECT * FROM usuarios WHERE username = :username", [
            ':username' => $this->username
        ]);

        $fila = $filas[0] ?? null;

        if ($fila === null || !password_verify((string) $this->contraseña, $fila['contraseña'])) {
            return null;
        }

        unset($fila['contraseña'], $fila['cookie']);

        return $fila;
    }

    public function editar()
    {
        return ejecutarBD("UPDATE usuarios SET nombreUsuario = :nombreUsuario, apellido1 = :apellido1, apellido2 = :apellido2, email = :email, idRol = :idRol WHERE idUsuario = :idUsuario", [
            ':idUsuario' => $this->idUsuario,
            ':nombreUsuario' => $this->nombreUsuario,
            ':apellido1' => $this->apellido1,
            ':apellido2' => $this->apellido2,
            ':email' => $this->email,
            ':idRol' => $this->idRol
        ]);
    }

    public function editarPerfil()
    {
        return ejecutarBD("UPDATE usuarios SET nombreUsuario = :nombreUsuario, apellido1 = :apellido1, apellido2 = :apellido2, email = :email WHERE idUsuario = :idUsuario", [
            ':nombreUsuario' => $this->nombreUsuario,
            ':apellido1' => $this->apellido1,
            ':apellido2' => $this->apellido2,
            ':email' => $this->email,
            ':idUsuario' => $this->idUsuario
        ]);
    }

    public function comprobarPassword()
    {
        $filas = consultarBD("SELECT contraseña FROM usuarios WHERE idUsuario = :idUsuario", [
            ':idUsuario' => $this->idUsuario
        ]);

        return isset($filas[0]) && password_verify((string) $this->contraseña, $filas[0]['contraseña']);
    }

    public function editarPassword()
    {
        return ejecutarBD("UPDATE usuarios SET contraseña = :contrasena WHERE idUsuario = :idUsuario", [
            ':contrasena' => password_hash((string) $this->contraseña, PASSWORD_DEFAULT),
            ':idUsuario' => $this->idUsuario
        ]);
    }

    public function guardarAvatar()
    {
        return ejecutarBD("UPDATE usuarios SET avatar = :avatar WHERE idUsuario = :idUsuario", [
            ':avatar' => $this->avatar,
            ':idUsuario' => $this->idUsuario
        ]);
    }

    public function setUltimoAcceso()
    {
        return ejecutarBD("UPDATE usuarios SET ultimoAcceso = :ultimoAcceso WHERE idUsuario = :idUsuario", [
            ':ultimoAcceso' => date('Y-m-d'),
            ':idUsuario' => $this->idUsuario
        ]);
    }

    public function guardaCookie()
    {
        return ejecutarBD("UPDATE usuarios SET cookie = :cookie WHERE idUsuario = :idUsuario", [
            ':cookie' => $this->cookie,
            ':idUsuario' => $this->idUsuario
        ]);
    }

    public function eliminar()
    {
        return ejecutarBD("DELETE FROM usuarios WHERE idUsuario = :idUsuario", [
            ':idUsuario' => $this->idUsuario
        ]);
    }

    public function contarPosts()
    {
        $filas = consultarBD("SELECT COUNT(*) AS total FROM posts WHERE idUsuario = :idUsuario", [
            ':idUsuario' => $this->idUsuario
        ]);

        return (int) $filas[0]['total'];
    }

    public function contarArchivos()
    {
        $filas = consultarBD("SELECT COUNT(*) AS total FROM archivos WHERE idUsuario = :idUsuario", [
            ':idUsuario' => $this->idUsuario
        ]);

        return (int) $filas[0]['total'];
    }
}
