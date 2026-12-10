<?php

require_once __DIR__ . '/../includes/conexionBD.php';

class Post
{
    public $idPost;
    public $idCategoria;
    public $idUsuario;
    public $titulo;
    public $subtitulo;
    public $texto;
    public $imagenFondo;
    public $fechaCreacion;
    public $publicado;

    private const AUTOR = "CONCAT_WS(' ', u.nombreUsuario, u.apellido1) AS nombreCompleto, u.avatar AS autorAvatar, c.nombreCategoria";
    private const ORIGEN = "FROM posts p LEFT JOIN usuarios u ON u.idUsuario = p.idUsuario LEFT JOIN categorias c ON c.idCategoria = p.idCategoria";
    private const RESUMEN = "p.idPost, p.idCategoria, p.idUsuario, p.titulo, p.subtitulo, p.imagenFondo, p.fechaCreacion, p.publicado";
    private const ORDEN = "ORDER BY p.fechaCreacion DESC, p.idPost DESC";

    public function __construct($idPost = null, $idCategoria = null, $idUsuario = null, $titulo = null, $subtitulo = null, $texto = null, $imagenFondo = null, $fechaCreacion = null, $publicado = null)
    {
        $this->idPost = $idPost;
        $this->idCategoria = $idCategoria;
        $this->idUsuario = $idUsuario;
        $this->titulo = $titulo;
        $this->subtitulo = $subtitulo;
        $this->texto = $texto;
        $this->imagenFondo = $imagenFondo;
        $this->fechaCreacion = $fechaCreacion;
        $this->publicado = $publicado;
    }

    public function insertar()
    {
        ejecutarBD("INSERT INTO posts (idCategoria, idUsuario, titulo, subtitulo, texto, imagenFondo, fechaCreacion, publicado) VALUES (:idCategoria, :idUsuario, :titulo, :subtitulo, :texto, :imagenFondo, :fechaCreacion, :publicado)", [
            ':idCategoria' => $this->idCategoria,
            ':idUsuario' => $this->idUsuario,
            ':titulo' => $this->titulo,
            ':subtitulo' => $this->subtitulo,
            ':texto' => $this->texto,
            ':imagenFondo' => $this->imagenFondo,
            ':fechaCreacion' => $this->fechaCreacion ?: date('Y-m-d'),
            ':publicado' => $this->publicado
        ]);

        $this->idPost = ultimoIdBD();

        return $this->idPost;
    }

    public function editar()
    {
        return ejecutarBD("UPDATE posts SET idCategoria = :idCategoria, titulo = :titulo, subtitulo = :subtitulo, texto = :texto, imagenFondo = :imagenFondo, fechaCreacion = :fechaCreacion, publicado = :publicado WHERE idPost = :idPost", [
            ':idPost' => $this->idPost,
            ':idCategoria' => $this->idCategoria,
            ':titulo' => $this->titulo,
            ':subtitulo' => $this->subtitulo,
            ':texto' => $this->texto,
            ':imagenFondo' => $this->imagenFondo,
            ':fechaCreacion' => $this->fechaCreacion,
            ':publicado' => $this->publicado
        ]);
    }

    public function eliminar()
    {
        return ejecutarBD("DELETE FROM posts WHERE idPost = :idPost", [
            ':idPost' => $this->idPost
        ]);
    }

    public function buscar()
    {
        $filas = consultarBD("SELECT p.*, " . self::AUTOR . " " . self::ORIGEN . " WHERE p.idPost = :idPost", [
            ':idPost' => $this->idPost
        ]);

        return $filas[0] ?? null;
    }

    public function buscarPublicado()
    {
        $filas = consultarBD("SELECT p.*, " . self::AUTOR . " " . self::ORIGEN . " WHERE p.idPost = :idPost AND p.publicado = 1", [
            ':idPost' => $this->idPost
        ]);

        return $filas[0] ?? null;
    }

    public function listar()
    {
        return consultarBD("SELECT " . self::RESUMEN . ", " . self::AUTOR . " " . self::ORIGEN . " " . self::ORDEN);
    }

    public function listarPorCategoria()
    {
        return consultarBD("SELECT " . self::RESUMEN . ", " . self::AUTOR . " " . self::ORIGEN . " WHERE p.idCategoria = :idCategoria AND p.publicado = 1 " . self::ORDEN, [
            ':idCategoria' => $this->idCategoria
        ]);
    }

    public function listarBloque($numeroBloque, $tamanoBloque, $idCategoria = null)
    {
        $limite = (int) $tamanoBloque;
        $desplazamiento = $limite * ((int) $numeroBloque - 1);
        $filtro = $idCategoria === null ? '' : ' AND p.idCategoria = :idCategoria';
        $parametros = $idCategoria === null ? [] : [':idCategoria' => $idCategoria];

        return consultarBD("SELECT " . self::RESUMEN . ", " . self::AUTOR . " " . self::ORIGEN . " WHERE p.publicado = 1" . $filtro . " " . self::ORDEN . " LIMIT " . $limite . " OFFSET " . $desplazamiento, $parametros);
    }

    public function contar($idCategoria = null)
    {
        $filtro = $idCategoria === null ? '' : ' AND idCategoria = :idCategoria';
        $parametros = $idCategoria === null ? [] : [':idCategoria' => $idCategoria];

        $filas = consultarBD("SELECT COUNT(*) AS total FROM posts WHERE publicado = 1" . $filtro, $parametros);

        return (int) $filas[0]['total'];
    }
}
