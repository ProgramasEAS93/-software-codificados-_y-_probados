<?php

class consultas extends dbconexion{
    
    public function select_referencias(){
        $sqlp= dbconexion::conexion()->prepared("SELECT * FROM  tblreferencias");
        $sqlp->execute ();
        $array = $sqlp->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }

    public function insertar_referencia($codgenerado,$Codreferencia,$Descripreferencia,$Fcrecion,$Estado){
        $sqlp = dbconexion::conexion()->prepare("INSERT INTO tblreferencias(nombusuario,nombrecompleto,clave,estado,Fechacreacion)
        VALUES ($codgenerado,$Codreferencia,$Descripreferencia,$Fcrecion,$Estado)");

        if($sqlp->execute()){
            $resultado=self::select_clientes();
            return $resultado;
        }
    }

    public function consultar_referencia($Codreferencia){
        $sql=dbconexion::conexion()->prepare("SELECT  * FROM  tblreferencia WHERE codrefencia='".$Codreferencia."'");
        if($sqlp->execute()){
            return $array=$sqlp->fetchAll(PDO::FETCH_ASSOC);
        }else{
            return "Error";
        }
    }

    public function Actualizar_referencia(($codgenerado,$Codreferencia,$Descripreferencia,$Fcrecion,$Estado)){
        $sqlp=dbconexion::conexion()->prepare("UPDATE tblreferencia SET codreferencia='".$Codreferencia."',descripreferencia='".$Descripreferencia."' 
        WHERE  CodGenrado='".$codgenerado."'");
          if($sqlp->rowCount()>0){
                $resultado= self::select_clientes();
                return $resultado;
            }else{
                return "error";
            }

    }

    public function Eliminar_referencia($codgenerado){
        $sqlq=dbconexion::conexion()->prepare("DELETE FROM tblreferencias WHERE codreferencia='".$codgenerado."'");
        $sqlp->execute();
        if($sqlp->rowCount()>0){
            $resultado=self::select_clientes();
            return $resultado;
        }else{
            return "Error";
        }
    }



}