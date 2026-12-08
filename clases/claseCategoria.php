<?php

require_once __DIR__ . '/../includes/conexionBD.php';

class Categoria
{
    public $idCategoria;
    public $nombreCategoria;

    public function __construct($idCategoria = null, $nombreCategoria = null)
    {
        $this->idCategoria = $idCategoria;
        $this->nombreCategoria = $nombreCategoria;
    }

    public function listar()
    {
        return consultarBD("SELECT * FROM categorias");
    }

    public function listarConTotal()
    {
        return consultarBD("SELECT c.idCategoria, c.nombreCategoria, COUNT(p.idPost) AS totalPosts FROM categorias c LEFT JOIN posts p ON p.idCategoria = c.idCategoria GROUP BY c.idCategoria, c.nombreCategoria ORDER BY c.nombreCategoria");
    }

    public function buscar()
    {
        $filas = consultarBD("SELECT * FROM categorias WHERE idCategoria = :idCategoria", [
            ':idCategoria' => $this->idCategoria
        ]);

        return $filas[0] ?? null;
    }

    public function buscarNombre()
    {
        $categoria = $this->buscar();

        return $categoria['nombreCategoria'] ?? '';
    }

    public function existeNombre()
    {
        $filas = consultarBD("SELECT idCategoria FROM categorias WHERE nombreCategoria = :nombreCategoria AND idCategoria <> :idCategoria", [
            ':nombreCategoria' => $this->nombreCategoria,
            ':idCategoria' => $this->idCategoria ?? 0
        ]);

        return count($filas) > 0;
    }

    public function contarPosts()
    {
        $filas = consultarBD("SELECT COUNT(*) AS total FROM posts WHERE idCategoria = :idCategoria", [
            ':idCategoria' => $this->idCategoria
        ]);

        return (int) $filas[0]['total'];
    }

    public function insertar()
    {
        ejecutarBD("INSERT INTO categorias (nombreCategoria) VALUES (:nombreCategoria)", [
            ':nombreCategoria' => $this->nombreCategoria
        ]);

        $this->idCategoria = ultimoIdBD();

        return $this->idCategoria;
    }

    public function editar()
    {
        return ejecutarBD("UPDATE categorias SET nombreCategoria = :nombreCategoria WHERE idCategoria = :idCategoria", [
            ':nombreCategoria' => $this->nombreCategoria,
            ':idCategoria' => $this->idCategoria
        ]);
    }

    public function eliminar()
    {
        return ejecutarBD("DELETE FROM categorias WHERE idCategoria = :idCategoria", [
            ':idCategoria' => $this->idCategoria
        ]);
    }
}
