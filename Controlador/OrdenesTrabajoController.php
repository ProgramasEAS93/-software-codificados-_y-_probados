<?php

class consultas extends dbconexion{
    
    public function select_OrdenesT(){
        $sqlp= dbconexion::conexion()->prepared("SELECT * FROM  tblusuarios");
        $sqlp->execute ();
        $array = $sqlp->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }

    public function insertar_OT($codOp,$CodMaquila,$CantidadOT,$FechaOT,$Fespera,$EntregadoX,$RecibidoX,$Estado){
        $sqlp = dbconexion::conexion()->prepare("INSERT INTO tblot(codOp,CodMaquila,CantidadOT,FechaOT,Fespera,EntregadoX,RecibidoX,Estado)
                VALUES ($codOp,$CodMaquila,$CantidadOT,$FechaOT,$Fespera,$EntregadoX,$RecibidoX,$Estado)");

        if($sqlp->execute()){
            $resultado=self::select_clientes();
            return $resultado;
        }
    }

    public function consultar_OrdenT($codOT){
        $sql=dbconexion::conexion()->prepare("SELECT  * FROM  tblot WHERE CodOT='".$codOT."'");
        if($sqlp->execute()){
            return $array=$sqlp->fetchAll(PDO::FETCH_ASSOC);
        }else{
            return "Error";
        }
    }

    public function Actualizar_OrdenesT($codOT,$CodMaquila,$CantidadOT,$FechaOT,$Fespera,$EntregadoX,$RecibidoX,$Estado){
        $sqlp=dbconexion::conexion()->prepare("UPDATE tblot SET CodMaquila='".$CodMaquila."',CantidadOT='".$CantidadOT."',FechaOT='".$FechaOT."',Fespera='".$Fespera."',EntregadoX='".$EntregadoX."', RecibidoX='".$RecibidoX."', ESTADO='".$Estado."'
        WHERE CodOP ='".$CodOP."'");
          if($sqlp->rowCount()>0){
                $resultado= self::select_OrdenesT();
                return $resultado;
             }else{
            return "Error";
            }
        }

    public function Eliminar_OrdenesT($CodOT){
        $sqlq=dbconexion::conexion()->prepare("DELETE FROM tblot WHERE CodOT='".$CodOT."'");
        $sqlp->execute();
        if($sqlp->rowCount()>0){
            $resultado=self::select_clientes();
            return $resultado;
        }else{
            return "Error";
        }
    }



}