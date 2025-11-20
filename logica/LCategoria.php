<?php
require_once '../datos/DB.php';
require_once '../entidades/Categoria.php';
require_once '../interfaces/ICategoria.php';
class LCategoria implements ICategoria{
    public function cargar(){
                $db=new DB(); //declaramos nuestra instancioa DB para consumir el metodo conectar
                $cn=$db->conectar(); //obtenemos la conexion que retorna nuestro metodo
                $sql='select * from categoria'; //consulta a ejecutar
                $ps=$cn->prepare($sql); //preparamos la query
                $ps->execute(); //ejecutamos la query
                $filas=$ps->fetchAll(); //obtenemos todas las filas de la ejecucion
                $categorias=array(); //declaramos una lista de tamaño dinamico
                foreach($filas as $f){ //iteramos nuestra filas //declaramos un objeto de tipo familia para seterarle nueestra fila
                    $cat=new Categoria();
                    $cat->setIdCategoria($f[0]);
                    $cat->setNombre($f[1]);
                    $cat->setIdFamilia($f[2]);
                    array_push($categorias,$cat); //agregamos nuestro objeto con la fila seteada a nuestra lista de familias
                }
                return $categorias; //devolvemos el listado de familias poblado
        }
        public function guardar(Categoria $categoria){
            $db=new DB(); 
            $cn=$db->conectar();
            $sql="insert into categoria (nombre, idfamilia) values (:nom, :idfam)";
            $ps=$cn->prepare($sql);
            $ps->bindParam(':nom', $categoria->getNombre());
            $ps->bindParam(':idfam', $categoria->getIdFamilia());
            $ps->execute();
        }

        public function modificar(Categoria $categoria){
            $db=new DB(); 
            $cn=$db->conectar();
            $sql="update (idcategoria) values (:idcat)";
            $ps=$cn->prepare($sql);
            $ps->bindParam(':nom', $categoria->getNombre());
            $ps->bindParam(':idfam', $categoria->getIdFamilia());
            $ps->execute();
        }

        public function borrar(Categoria $categoria){
            $db=new DB(); 
            $cn=$db->conectar();
            $sql="delete from  categoria where idfamilia:idfam)";
            $ps=$cn->prepare($sql);
            $ps->bindParam(':nom', $categoria->getNombre());
            $ps->bindParam(':idfam', $categoria->getIdFamilia());
            $ps->execute();
        }
    }




?>