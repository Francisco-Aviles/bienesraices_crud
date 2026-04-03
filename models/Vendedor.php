<?php
namespace Model;

class Vendedor extends ActiveRecord {
    public static $tabla = "vendedores";
    public static $columnasDB = ['id', 'nombre', 'apellido', 'telefono'];
    public $id;
    public $nombre;
    public $apellido;
    public $telefono;

    public function __construct($args = []) {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->apellido = $args['apellido'] ?? '';
        $this->telefono = $args['telefono'] ?? '';
    }

    public function validar(){
        // debuguear();
        if(!$this->nombre){
            self::$errores[] = "El nombre es obligatorio";
        }

        if(!$this->apellido){
            self::$errores[] = "El apellido es obligatorio";
        }

        if(!$this->telefono){
           self::$errores[] = "El telefono es obligatorio";
        }

        /*Se necesita el ^ y el $ al incio y al final para indicar que el valor sea exactamente 10 digitos  */
        if(!preg_match('/^[0-9]{10}$/', $this->telefono)){
            self::$errores[] = "Telefono no válido";
        }

        return self::$errores;
    }
}