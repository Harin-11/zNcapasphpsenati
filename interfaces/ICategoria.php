<?php
require_once '../entidades/Categoria.php';
    interface ICategoria{
        //Definimos nuestras firmas de metodos 
        public function cargar();
        public function guardar(Categoria $categoria);
    }
?>