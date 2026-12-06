<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/includes/conexionBD.php';

class Post{
    public $idPost;
    public $idCategoria;
    public $idUsuario;
    public $titulo;
    public $subtitulo;
    public $texto;
    public $imagenFondo;
    public $fechaCreacion;
    public $publicado;

    public function __construct($idPost=null, $idCategoria=null, $idUsuario=null, $titulo=null, $subtitulo=null, $texto=null, $imagenFondo=null, $fechaCreacion=null, $publicado=null){
        $this->idPost=$idPost;
        $this->idCategoria=$idCategoria;
        $this->idUsuario=$idUsuario;
        $this->titulo=$titulo;
        $this->subtitulo=$subtitulo;
        $this->texto=$texto;
        $this->imagenFondo=$imagenFondo;
        $this->fechaCreacion=$fechaCreacion;
        $this->publicado=$publicado;
    }//fin constructor

    public function insertar(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("INSERT INTO posts 
                (idCategoria, idUsuario, titulo, subtitulo, texto, imagenFondo, fechaCreacion, publicado) 
                VALUES 
                (:idCategoria, :idUsuario, :titulo, :subtitulo, :texto, :imagenFondo, :fechaCreacion, :publicado)");
                $consulta->bindParam(':idCategoria', $this->idCategoria);
                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->bindParam(':titulo', $this->titulo);
                $consulta->bindParam(':subtitulo', $this->subtitulo);
                $consulta->bindParam(':texto', $this->texto);
                $consulta->bindParam(':imagenFondo', $this->imagenFondo);
                $fechaCreacion = date('Y/m/d');
                $consulta->bindParam(':fechaCreacion', $fechaCreacion);
                $consulta->bindParam(':publicado', $this->publicado);
                $consulta->execute();
                $respuesta = [
                    'exito' => 'El post se creó correctamente.',
                    'exito_tecnico' => $conexion->lastInsertId()
                ];
                return $respuesta;
            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al guardar el post.',
                    'error_tecnico' => $error
                ];
                $conexion=null;
                return $respuesta;
            }
        }
    }//fin insertar

    public function listar(){
        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM posts");
                $consulta->execute();

                return $consulta->fetchAll(PDO::FETCH_ASSOC);

            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al obtener el listado.',
                    'error_tecnico' => $error
                ];
                $conexion=null;
                return $respuesta;
            }
        }
    }//fin listar

    public function buscar(){
        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM posts WHERE idPost=:idPost");
                $consulta->bindParam(':idPost', $this->idPost);
                $consulta->execute();

                $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
                if(!isset($resultado[0])){
                    $respuesta = [
                        'error' => 'No se pudo encontrar el post con el id '.$this->idPost
                    ];
                    return $respuesta;
                }else{
                    return $resultado[0];
                }

            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al buscar el post.',
                    'error_tecnico' => $error
                ];
                $conexion=null;
                return $respuesta;
            }
        }
    }//fin buscar

    public function editar(){
        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("UPDATE posts SET 
                    idCategoria=:idCategoria,
                    idUsuario=:idUsuario,
                    titulo=:titulo,
                    subtitulo=:subtitulo,
                    texto=:texto,
                    imagenFondo=:imagenFondo,
                    fechaCreacion=:fechaCreacion,
                    publicado=:publicado
                    WHERE idPost=:idPost");


                $consulta->bindParam(':idPost', $this->idPost);
                $consulta->bindParam(':idCategoria', $this->idCategoria);
                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->bindParam(':titulo', $this->titulo);
                $consulta->bindParam(':subtitulo', $this->subtitulo);
                $consulta->bindParam(':texto', $this->texto);
                $consulta->bindParam(':imagenFondo', $this->imagenFondo);
                $consulta->bindParam(':fechaCreacion', $this->fechaCreacion);
                $consulta->bindParam(':publicado', $this->publicado);

                $consulta->execute();


                $respuesta = [
                    'exito' => 'El post se editó correctamente.',
                    'exito_tecnico' => $this->idPost
                ];

                return $respuesta;


            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al editar el post.',
                    'error_tecnico' => $error
                ];

                $conexion=null;
                return $respuesta;
            }
        }
    }//fin editar

    public function eliminar(){
        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{

                $consulta = $conexion->prepare("DELETE FROM posts WHERE idPost=:idPost");

                $consulta->bindParam(':idPost', $this->idPost);

                $consulta->execute();


                $respuesta = [
                    'exito' => 'El post se eliminó correctamente.',
                    'exito_tecnico' => $this->idPost
                ];

                return $respuesta;


            }catch(PDOException $error){

                $respuesta = [
                    'error' => 'No se pudo eliminar el post.',
                    'error_tecnico' => $error
                ];

                $conexion=null;
                return $respuesta;
            }
        }
    }//fin eliminar

    public function listarPublicados(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM posts WHERE publicado=1 ORDER BY fechaCreacion DESC");
                $consulta->execute();
                return $consulta->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'No se pudieron obtener los 10 últimos posts publicados.',
                    'error_tecnico' => $error
                ];
                $conexion=null;
                return $respuesta;
            }
        }
    }//fin listarPublicados

    public function listar10Ultimos(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM posts WHERE publicado=1 ORDER BY fechaCreacion DESC LIMIT 10");
                $consulta->execute();
                return $consulta->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'No se pudieron obtener los posts publicados.',
                    'error_tecnico' => $error
                ];
                $conexion=null;
                return $respuesta;
            }
        }
    }//fin listar10Ultimos

    public function listarPorCategoria(){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM posts WHERE idCategoria=:idCategoria AND publicado=:publicado");
                $consulta->bindParam(':idCategoria', $this->idCategoria);
                $consulta->bindParam(':publicado', $this->publicado);
                $consulta->execute();
                return $consulta->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al obtener el listado de esta categoría.',
                    'error_tecnico' => $error
                ];
                $conexion = null;
                return $respuesta;
            }
        }   
    }//fin método listar

    public function listarBloque($numeroBloque, $tamanoBloque){
        $conexion = conexionBD();
        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT * FROM posts WHERE publicado=1 ORDER BY fechaCreacion DESC LIMIT :tamanoBloque OFFSET :numeroBloque");

                $consulta->bindParam(':tamanoBloque', $tamanoBloque, PDO::PARAM_INT);
                $offset = $tamanoBloque*($numeroBloque -1);
                $consulta->bindParam(':numeroBloque', $offset, PDO::PARAM_INT);
                $consulta->execute();

                return $consulta->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'No se pudieron obtener los posts publicados de este bloque.',
                    'error_tecnico' => $error->getMessage()
                ];
                $conexion=null;
                return $respuesta;
            }
        }
    }//fin listarBloque

    public function contar(){
        $conexion = conexionBD();

        if(is_array($conexion)){
            return $conexion;
        }else{
            try{
                $consulta = $conexion->prepare("SELECT COUNT(*) FROM posts where publicado=1");
                $consulta->execute();

                return (int) $consulta->fetchColumn();

            }catch(PDOException $error){
                $respuesta = [
                    'error' => 'Ocurrió un error al obtener el número total de posts.',
                    'error_tecnico' => $error
                ];
                $conexion=null;
                return $respuesta;
            }
        }
    }//fin contar

}//fin clase Post

?>