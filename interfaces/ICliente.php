<?php
require_once '../entidades/Cliente.php';
    interface ICliente{
        //Definimos nuestras firmas de metodos 
        public function cargar();
        public function guardar(Cliente $cliente);
    }
?>