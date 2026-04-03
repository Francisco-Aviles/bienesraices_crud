<?php

require 'funciones.php';
require 'config/database.php';
require __DIR__ . '/../vendor/autoload.php';

//Conexion a la base de datos
$db = conectarDB();

use Model\ActiveRecord;
// $propiedad = new Propiedad();
// //Pasamos la conexion de la base de datos a la clase de propiedad
// $propiedad->setDB($db);
/* Ahora active record es la clase padre y todos sus hijos van a heredar la misma conexion, es la misma
porque la clase es estatica y se accede mediante el self
cuando se usa static:: es cuando se usa algo que esta definido en la clase padre pero que en la clase hijo
se agrega su propia informacion  */
ActiveRecord::setDB($db);