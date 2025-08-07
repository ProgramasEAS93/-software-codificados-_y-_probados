<?php

class consultas extends dbconexion{
    
    public function select_usuarios(){
        $sqlp= dbconexion::conexion()->prepared("SELECT * FROM  tblusuarios");
        $sqlp->execute ();
        $array = $sqlp->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }

    public function insertar_usuario($codusuarios,$nomusuario,$nombrecompleto,$clave,$estado,$FechaCreacion){
        $sqlp = dbconexion::conexion()->prepare("INSERT INTO tblusuarios(nomusuario,nombrecompleto,clave,estado,fechacreacion)
                VALUES ($codusuarios,$nomusuario,$nombrecompleto,$clave,$estado,$FechaCreacion)");

        if($sqlp->execute()){
            $resultado=self::select_clientes();
            return $resultado;
        }
    }

    public function consultar_usuario($nomusuario){
        $sql=dbconexion::conexion()->prepare("SELECT  * FROM  tblusuarios WHERE nomusuario='".$nomusuario."'");
        if($sqlp->execute()){
            return $array=$sqlp->fetchAll(PDO::FETCH_ASSOC);
        }else{
            return "Error";
        }
    }

    public function Actualizar_usuario($codusuarios,$nomusuario,$nombrecompleto,$clave,$estado,$FechaCreacion){
        $sqlp=dbconexion::conexion()->prepare("UPDATE tblusuarios SET nomusuario='".$nomusuario."',nombrecompleto='".$nombrecompleto."',clave='".$clave."',estado='".$Estado."' 
        WHERE codusuarios='".$codusuarios."'");
          if($sqlp->rowCount()>0){
                $resultado= self::select_clientes();
                return $resultado;
            }else{
                return "error";
            }

    }

    public function Eliminar_usuario($codusuarios){
        $sqlq=dbconexion::conexion()->prepare("DELETE FROM tblusuarios WHERE codusuario='".$codusuarios."'");
        $sqlp->execute();
        if($sqlp->rowCount()>0){
            $resultado=self::select_clientes();
            return $resultado;
        }else{
            return "Error";
        }
    }



}