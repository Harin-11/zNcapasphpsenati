<?php
require_once '../datos/DB.php';
require_once '../entidades/Cliente.php';
require_once '../interfaces/ICliente.php';
class LCliente implements ICliente{
    public function cargar(){
                $db=new DB(); //declaramos nuestra instancioa DB para consumir el metodo conectar
                $cn=$db->conectar(); //obtenemos la conexion que retorna nuestro metodo
                $sql='select * from cliente'; //consulta a ejecutar
                $ps=$cn->prepare($sql); //preparamos la query
                $ps->execute(); //ejecutamos la query
                $filas=$ps->fetchAll(); //obtenemos todas las filas de la ejecucion
                $clientes=array(); //declaramos una lista de tamaño dinamico
                foreach($filas as $f){ //iteramos nuestra filas //declaramos un objeto de tipo familia para seterarle nueestra fila
                    $cli=new Cliente();
                    $cli->setIdCliente($f[0]);
                    $cli->setNombre($f[1]);
                    $cli->setApellidos($f[2]);
                    $cli->setDni($f[3]);
                    array_push($clientes,$cli); //agregamos nuestro objeto con la fila seteada a nuestra lista de familias
                }
                return $clientes; //devolvemos el listado de familias poblado
        }
        public function guardar(Cliente $cliente){
            $db=new DB(); 
            $cn=$db->conectar();
            $sql="insert into cliente (nombre, apellidos, dni) values (:nom, :ape, :dni)";
            $ps=$cn->prepare($sql);
            $ps->bindParam(':nom', $cliente->getNombre());
            $ps->bindParam(':ape', $cliente->getApellidos());
            $ps->bindParam(':dni', $cliente->getDni());


            $ps->execute();
        }
    }

?>