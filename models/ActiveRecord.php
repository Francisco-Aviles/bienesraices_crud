<?php
namespace Model;

class ActiveRecord {
    protected static $db;
    protected static $tabla = '';
    protected static $columnasDB = [];

    //Errores
    protected static $errores = [];

    public function guardar(){
        if(isset($this->id)){
            //ACTUALIZAR
            // debuguear($this);
            $this->actualizar();
        }else{
            //CREAR REGISTRO
            $this->crear();
        }
    }

    public function eliminar() {
        // Eliminar el registro
        $query = "DELETE FROM "  . static::$tabla . " WHERE id = " . self::$db->escape_string($this->id) . " LIMIT 1";
        $resultado = self::$db->query($query);

        if($resultado) {
            $this->borrarImagen();
            header('location: /admin?resultado=3');
        }
    }

    public function crear() {
        // Sanitizar los datos
        $atributos = $this->sanitizarAtributos();

        // Insertar en la base de datos
        $query = " INSERT INTO " . static::$tabla . " ( ";
        $query .= join(', ', array_keys($atributos));
        $query .= " ) VALUES (' "; 
        $query .= join("', '", array_values($atributos));
        $query .= " ') ";

        // Resultado de la consulta
        $resultado = self::$db->query($query);

        // Mensaje de exito
        if($resultado) {
            // Redireccionar al usuario.
            header('Location: /admin?resultado=1');
        }
    }

    public function actualizar() {

        // Sanitizar los datos
        $atributos = $this->sanitizarAtributos();

        $valores = [];
        foreach($atributos as $key => $value) {
            $valores[] = "{$key}='{$value}'";
        }

        $query = "UPDATE " . static::$tabla ." SET ";
        $query .=  join(', ', $valores );
        $query .= " WHERE id = '" . self::$db->escape_string($this->id) . "' ";
        $query .= " LIMIT 1 "; 

        $resultado = self::$db->query($query);

        if($resultado) {
            // Redireccionar al usuario.
            header('Location: /admin?resultado=2');
        }
    }

    //Siempre va apuntar a la misma conexion de base de datos sin importar cuantas veces se crea una instancia de la clase
    public static function setDB($database){
        self::$db = $database;
    }

    public function atributos() {
        $atributos = [];
        foreach(static::$columnasDB as $columna) {
            if($columna === 'id') continue;
            $atributos[$columna] = trim($this->$columna);
        }
        return $atributos;
    }

    /* 
        NOTA:
        en lugar de crear la funcion atributos que lo que hace es mapear en un nuevo arreglo los atributos de la clase con su valor
        podemos obtener ese mismo resultado usando el metodo get_object_vars y le pasamos $this porque lo estamos usando dentro de la
        misma clase y lo que va devolver esto es Las propiedades no inicializadas son consideradas inaccesibles, y por lo tanto no serán incluidas en el array.
    */

    public function sanitizarAtributos() {
        $atributos = $this->atributos();
        $sanitizado = [];
        foreach($atributos as $key => $value ) {
            $sanitizado[$key] = self::$db->escape_string($value);
        }
        return $sanitizado;
    }

    public static function getErrores(){
        return static::$errores;
    }

    public function validar(){
        static::$errores = [];
        return static::$errores;
    }

    public function setImagen($imagen){
        //Eliminar la imagen previa.
        //Cuando se crea una propiedad el id esta vacio, cuando se edita el id si contiene informacion
        if(isset($this->id)){
            $this->borrarImagen();
        }

        //agrega la nueva imagen al objeto en memoria
        if($imagen){
            $this->imagen = $imagen;
        }
    }

    public function borrarImagen(){
        //Verifica si existe la imagen en el servidor
        $existeImagen = file_exists(CARPETA_IMAGENES . $this->imagen);
        if($existeImagen){
            //Elimina la imagen del servidor
            unlink(CARPETA_IMAGENES . $this->imagen);
        }
    }

    //Lista todas las propiedades
    public static function all() {
        $query = "SELECT * FROM " . static::$tabla;

        $resultado = self::consultarSQL($query);

        return $resultado;
    }

    public static function get($cantidad) {
        $query = "SELECT * FROM " . static::$tabla . " LIMIT " . $cantidad;

        $resultado = self::consultarSQL($query);

        return $resultado;
    }

    public static function find($id) {
        $query = "SELECT * FROM " . static::$tabla  ." WHERE id = {$id}";

        $resultado = self::consultarSQL($query);

        return array_shift( $resultado ) ;
    }

    public static function consultarSQL($query) {
        // Consultar la base de datos
        $resultado = self::$db->query($query);

        // Iterar los resultados
        $array = [];
        while($registro = $resultado->fetch_assoc()) {
            $array[] = static::crearObjeto($registro);
        }

        // liberar la memoria
        $resultado->free();

        // retornar los resultados
        return $array;
    }


    protected static function crearObjeto($registro){
        //Crea un objeto con todas las propiedades del objeto.
        $objeto = new static;

        //Itera cada registro y se asigna ese valor a la propiedad del objeto que le corresponda
        //Por eso se verifica si la propiedad existe en el objeto para agregarlo
        foreach($registro as $key => $value){
            if(property_exists($objeto, $key)){
                $objeto->$key = $value;
            }
        }

        //Retorna el objeto con los valores corectos de la consulta
        return $objeto;
    }

    public function sincronizar($args = []){
        foreach($args as $key => $value){
            if(property_exists($this, $key) && !is_null($value)){
                $this->$key = $value;
            }
        }
    }
}