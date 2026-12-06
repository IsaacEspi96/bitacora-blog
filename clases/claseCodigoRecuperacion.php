<?php

// Usamos ruta absoluta, para que siempre sea válida desde otros archivos y en cualquier pc
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/conexionBD.php';
// Equivalente a require_once 'c:/laragon/www/Modulo2/blog/includes/conexionBD.php';


class CodigoRecuperacion{
    public $idCodigo;
    public $codigo;
    public $caducidad;
    public $idUsuario;

    function __construct($idCodigo=null, $codigo=null, $caducidad=null, $idUsuario=null){
        $this->idCodigo = $idCodigo;
        $this->codigo = $codigo;
        $this->caducidad = $caducidad;
        $this->idUsuario = $idUsuario;
    } // Fin __construct()

    public function insertar(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("INSERT INTO codigosrecuperacion (idCodigo, codigo, caducidad, idUsuario) VALUES (:idCodigo, :codigo, :caducidad, :idUsuario)");
                $consulta->bindParam(':idCodigo', $this->idCodigo);
                $consulta->bindParam(':codigo', $this->codigo);
                $consulta->bindParam(':caducidad', $this->caducidad);
                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->execute();
                $respuesta = [
                    'exito' => 'Se creó un código de recuperación correctamente.',
                    'exito_tecnico' => $conexion->lastInsertId()
                ];
                return $respuesta;
            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al crear un código de recuperación.',
                    'error_tecnico' => $error
                ];
                $conexion = null;
                return $respuesta;
            }
        }
    } // Fin insertar()

    public function limpiar(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("DELETE FROM codigosrecuperacion WHERE caducidad < CURDATE()");
                $consulta->execute();

                $respuesta = [
                    'exito' => 'Los códigos de recuperación caducados se eliminaron correctamente.',
                    'exito_tecnico' => $consulta->rowCount()
                ];

                return $respuesta;

            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al limpiar los códigos de recuperación.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        }
    } // Fin limpiar()

    public function existe(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT a.idCodigo, b.idUsuario, b.username FROM codigosrecuperacion AS a INNER JOIN usuarios AS b ON a.idUsuario=b.idUsuario WHERE codigo = :codigo");

                $consulta->bindParam(':codigo', $this->codigo);
                $consulta->execute();

                return $consulta->fetchAll(PDO::FETCH_ASSOC);

            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al comprobar si existe el código.<br><br> Por favor, vuelva a intentarlo generando otro código.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin existe()

    public function eliminar(){
        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{

                $consulta = $conexion->prepare("DELETE FROM codigosrecuperacion WHERE idCodigo=:idCodigo");
                $consulta->bindParam(':idCodigo', $this->idCodigo);

                $consulta->execute();

                $respuesta = [
                    'exito' => 'Se eliminó correctamente el código del usuario.',
                    'exito_tecnico' => $this->idCodigo
                ];

                return $respuesta;
            //return [];

            }catch(PDOException $error){
                $respuesta = [
                            'error' => 'Ocurrió un error al eliminar el código del usuario.',
                            'error_tecnico' => $error
                            ];
                
                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin eliminar()

} // Fin de la clase CodigoRecuperacion

?>