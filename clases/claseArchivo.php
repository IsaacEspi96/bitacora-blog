<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/conexionBD.php';

class Archivo{
    public $idArchivo;
    public $idUsuario;
    public $nombreOriginal;
    public $extensionOriginal;
    public $directorio;
    public $nombreCifrado;
    public $extensionCifrada;
    public $fechaSubida;
    public $compartido;

    public function __construct($idArchivo=null, $idUsuario=null, $nombreOriginal=null, $extensionOriginal=null, $directorio=null, $nombreCifrado=null, $extensionCifrada=null, $fechaSubida=null, $compartido=null){
        $this->idArchivo=$idArchivo;
        $this->idUsuario=$idUsuario;
        $this->nombreOriginal=$nombreOriginal;
        $this->extensionOriginal=$extensionOriginal;
        $this->directorio=$directorio;
        $this->nombreCifrado=$nombreCifrado;
        $this->extensionCifrada=$extensionCifrada;
        $this->fechaSubida=$fechaSubida;
        $this->compartido=$compartido;
    } // Fin constructor

    public function insertar(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("INSERT INTO archivos (idUsuario, nombreOriginal, extensionOriginal, directorio, nombreCifrado, extensionCifrada, fechaSubida, compartido) VALUES (:idUsuario, :nombreOriginal, :extensionOriginal, :directorio, :nombreCifrado, :extensionCifrada, :fechaSubida, :compartido)");
                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->bindParam(':nombreOriginal', $this->nombreOriginal);
                $consulta->bindParam(':extensionOriginal', $this->extensionOriginal);
                $consulta->bindParam(':directorio', $this->directorio);
                $consulta->bindParam(':nombreCifrado', $this->nombreCifrado);
                $consulta->bindParam(':extensionCifrada', $this->extensionCifrada);
                $fechaSubida=date('Y/m/d');
                $consulta->bindParam(':fechaSubida', $fechaSubida);
                $consulta->bindParam(':compartido', $this->compartido);
                $consulta->execute();
                $respuesta = [
                    'exito' => 'El archivo se guardó correctamente.',
                    'exito_tecnico' => $conexion->lastInsertId()
                ];
                return $respuesta;
            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al guardar el archivo.',
                    'error_tecnico' => $error
                ];
                $conexion = null;
                return $respuesta;
            }
        }
    } // Fin método insertar

    public function listar(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM archivos");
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
    } // Fin método listar

    public function eliminar(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                // Primero buscamos el archivo y su directorio real en el pc, para eliminarlo físicamente luego
                $consulta = $conexion->prepare("SELECT * FROM archivos WHERE idArchivo=:idArchivo");
                $consulta->bindParam(':idArchivo', $this->idArchivo);
                $consulta->execute();
                $respuesta = $consulta->fetch(PDO::FETCH_ASSOC);

                if(isset($respuesta)){
                    $this->nombreCifrado = $respuesta['nombreCifrado'];
                    $this->extensionCifrada = $respuesta['extensionCifrada'];
                }
                // Directorio real del archivo:
                $nombreArchivo = $_ENV['dirBase'].'/uploads/'.$this->nombreCifrado.'.'.$this->extensionCifrada;

                // Lo eliminamos físicamente
                if (file_exists($nombreArchivo)) {
                    if (unlink($nombreArchivo)) {
                        $respuesta = [
                            'exito' => 'El archivo se eliminó correctamente.'
                        ];
                    }else{
                        $respuesta = [
                            'error' => 'No se pudo eliminar el archivo físico.'
                        ];
                    }
                }else{
                    $respuesta = [
                        'error' => 'El archivo no existe.'
                    ];
                }

                // Lo eliminamos de la base de datos
                $consulta = $conexion->prepare("DELETE FROM archivos WHERE idArchivo=:idArchivo");
                $consulta->bindParam(':idArchivo', $this->idArchivo);
                $consulta->execute();

                return $respuesta;

            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'No se pudo eliminar el archivo.',
                    'error_tecnico' => $error
                ];
                $conexion = null;
                return $respuesta;
            }
        }
    } // Fin método eliminar

    public function editar(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("UPDATE archivos SET idUsuario=:idUsuario, nombreOriginal=:nombreOriginal, extensionOriginal=:extensionOriginal, directorio=:directorio, nombreCifrado=:nombreCifrado, extensionCifrada=:extensionCifrada, fechaSubida=:fechaSubida, compartido=:compartido WHERE idArchivo=:idArchivo");
                $consulta->bindParam(':idArchivo', $this->idArchivo);
                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->bindParam(':nombreOriginal', $this->nombreOriginal);
                $consulta->bindParam(':extensionOriginal', $this->extensionOriginal);
                $consulta->bindParam(':directorio', $this->directorio);
                $consulta->bindParam(':nombreCifrado', $this->nombreCifrado);
                $consulta->bindParam(':extensionCifrada', $this->extensionCifrada);
                $consulta->bindParam(':fechaSubida', $this->fechaSubida);
                $consulta->bindParam(':compartido', $this->compartido);
                $consulta->execute();
                $respuesta = [
                    'exito' => 'El archivo se editó correctamente.',
                    'exito_tecnico' => $this->idArchivo
                ];
                return $respuesta;
            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al editar el archivo.',
                    'error_tecnico' => $error
                ];
                $conexion = null;
                return $respuesta;
            }
        }
    } // Fin método editar

    public function buscar(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM archivos WHERE idArchivo=:idArchivo");
                $consulta->bindParam(':idArchivo', $this->idArchivo);
                $consulta->execute();
                return $consulta->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al buscar el archivo.',
                    'error_tecnico' => $error
                ];
                $conexion = null;
                return $respuesta;
            }
        }
    } // Fin método buscar

    public function listarPorUsuario(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM archivos WHERE idUsuario=:idUsuario OR compartido=1");
                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->execute();

                $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
                if(!isset($resultado[0])){
                    $respuesta = [
                    'error' => 'No existen archivos de este usuario.'
                    ];
                    return $respuesta;
                }else{
                    return $resultado;
                }
            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al obtener los archivos del usuario.',
                    'error_tecnico' => $error
                ];
                $conexion = null;
                return $respuesta;
            }
        }
    } // Fin método listarPorUsuario

} // Fin clase

?>