<?php

require_once __DIR__ . '/../includes/conexionBD.php';

class Categoria{
    public $idCategoria;
    public $nombreCategoria;

    public function __construct($idCategoria = null, $nombreCategoria = null){
        $this->idCategoria = $idCategoria;
        $this->nombreCategoria = $nombreCategoria;
    }

    public function listar(){
        return consultarBD("SELECT * FROM categorias");
    }

    public function buscar(){
        $filas = consultarBD("SELECT * FROM categorias WHERE idCategoria = :idCategoria", [
            ':idCategoria' => $this->idCategoria
        ]);

        return $filas[0] ?? null;
    }

    public function buscarNombre(){
        $categoria = $this->buscar();

        return $categoria['nombreCategoria'] ?? '';
    }
}