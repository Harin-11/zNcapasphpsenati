<?php
require_once '../entidades/Familia.php';
    interface IFamilia{
        //Definimos nuestras firmas de metodos 
        public function cargar();
        public function guardar(Familia $familia);
    }
?>