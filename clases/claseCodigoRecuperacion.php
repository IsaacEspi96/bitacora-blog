<?php

require_once __DIR__ . '/../includes/conexionBD.php';

class CodigoRecuperacion{
    public $idCodigo;
    public $codigo;
    public $caducidad;
    public $idUsuario;

    public function __construct($idCodigo = null, $codigo = null, $caducidad = null, $idUsuario = null){
        $this->idCodigo = $idCodigo;
        $this->codigo = $codigo;
        $this->caducidad = $caducidad;
        $this->idUsuario = $idUsuario;
    }

    public function insertar(){
        ejecutarBD("INSERT INTO codigosrecuperacion (codigo, caducidad, idUsuario) VALUES (:codigo, :caducidad, :idUsuario)", [
            ':codigo' => $this->codigo,
            ':caducidad' => $this->caducidad,
            ':idUsuario' => $this->idUsuario
        ]);

        $this->idCodigo = ultimoIdBD();

        return $this->idCodigo;
    }

    public function limpiar(){
        return ejecutarBD("DELETE FROM codigosrecuperacion WHERE caducidad < NOW()");
    }

    public function buscarVigente(){
        $filas = consultarBD("SELECT a.idCodigo, b.idUsuario, b.username FROM codigosrecuperacion AS a INNER JOIN usuarios AS b ON a.idUsuario = b.idUsuario WHERE a.codigo = :codigo AND a.caducidad > NOW()", [
            ':codigo' => $this->codigo
        ]);

        return $filas[0] ?? null;
    }

    public function eliminar(){
        return ejecutarBD("DELETE FROM codigosrecuperacion WHERE idCodigo = :idCodigo", [
            ':idCodigo' => $this->idCodigo
        ]);
    }

    public function eliminarDeUsuario(){
        return ejecutarBD("DELETE FROM codigosrecuperacion WHERE idUsuario = :idUsuario", [
            ':idUsuario' => $this->idUsuario
        ]);
    }
}