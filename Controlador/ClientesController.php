<?php

class consultas extends dbconexion{
    
    public function select_clientes(){
        $sqlp= dbconexion::conexion()->prepared("SELECT * FROM  tblclientes");
        $sqlp->execute ();
        $array = $sqlp->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }

    public function insertar_clientes($codcliente,$nit,$nombrecomercial,$FechaCreacion,$Estado){
        $sqlp = dbconexion::conexion()->prepare("INSERT INTO tblclientes(codcliente,nit,nombrecomerical,fechacreacion,estado)
        VALUES ($codcliente,$nit,$nombrecomercial,$FechaCreacion,$Estado
        ");

        if($sqlp->execute()){
            $resultado=self::select_clientes();
            return $resultado;
        }
    }

    public function consultar_cliente($nit){
        $sql=dbconexion::conexion()->prepare("SELECT  * FROM  tblcleintes WHERE nit='".$nit."'");
        if($sqlp->execute()){
            return $array=$sqlp->fetchAll(PDO::FETCH_ASSOC);
        }else{
            return "Error";
        }
    }

    public function Actualizar_Cliente($nit,$nombrecomercial,$FechaCreacion,$Estado){
        $sqlp=dbconexion::conexion()->prepare("UPDATE tblclientes SET nit='".$nit."',nombrecomercial='".$nombrecomercial."',fechacreacion='".$FechaCreacion."',estado='".$Estado."' 
        WHERE CodCliente='".$codcliente."'");
          if($sqlp->rowCount()>0){
                $resultado= self::select_clientes();
                return $resultado;
            }else{
                return "error";
            }

    }

    public function Eliminar_cliente($codcliente){
        $sqlq=dbconexion::conexion()->prepare("DELETE FROM tblclientes WHERE Codcliente='".$codcliente."'");
        $sqlp->execute();
        if($sqlp->rowCount()>0){
            $resultado=self::select_clientes();
            return $resultado;
        }else{
            return "Error";
        }
    }



}