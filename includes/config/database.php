<?php
include 'config.php';
//Indicamos que lo que retorna es una instacia de mysqli
function conectarDB() : mysqli{
    //Forma orientada a objetos de mysqli
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    //Sino se pudo establecer la conexión se detiene todo el programa eso se logra con el exit;
    if(!$db){
        echo 'No se pudo establecer la conexión';
        exit;
    }

    //Retornamos la instancia de la conexión
    return $db;
}