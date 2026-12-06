<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/conexionBD.php';

class Categoria{
    public $idCategoria;
    public $nombreCategoria;

    public function __construct($idCategoria=null, $nombreCategoria=null){
        $this->idCategoria=$idCategoria;
        $this->nombreCategoria=$nombreCategoria;
    } // Fin __construct()

    public function listar(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM categorias");
                $consulta->execute();
                return $consulta->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al obtener el listado.',
                    'error_tecnico' => $error
                ];
                $conexion = null;
                return $respuesta;
            }
        }   
    } // Fin listar()

    public function buscarNombre(){

        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT nombreCategoria FROM categorias WHERE idCategoria=:idCategoria");

                $consulta->bindParam(':idCategoria', $this->idCategoria);

                $consulta->execute();

                $datos = $consulta->fetchAll(PDO::FETCH_ASSOC);
                $nombre = $datos[0]['nombreCategoria'];
                return $nombre;

            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al buscar la categoría.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin buscarNombre()

}//fin clase


?>