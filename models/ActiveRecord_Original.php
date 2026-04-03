<?php
namespace App;
class ActiveRecord_Original  {
    protected static $db;
    protected static $columnaDB = ['id', 'titulo', 'precio', 'imagen', 'descripcion', 'habitaciones', 'wc', 'estacionamiento', 'creado', 'vendedores_id'];

    //Errores
    protected static $errores = [];
    public $id;
    public $titulo;
    public $precio;
    public $imagen;
    public $descripcion;
    public $habitaciones;
    public $wc;
    public $estacionamiento;
    public $creado;
    public $vendedores_id;

    public function __construct($args = []){
        $this->id = $args['id'] ?? null;
        $this->titulo = $args['titulo'] ?? '';
        $this->precio = $args['precio'] ?? '';
        $this->imagen = $args['imagen'] ?? '';
        $this->descripcion = $args['descripcion'] ?? '';
        $this->habitaciones = $args['habitaciones'] ?? '';
        $this->wc = $args['wc'] ?? '';
        $this->estacionamiento = $args['estacionamiento'] ?? '';
        $this->creado = date('Y/m/d');
        $this->vendedores_id = $args['vendedores_id'] ?? 1;
    }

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

    public function eliminar(){
        $query = "DELETE FROM propiedades WHERE id = ? LIMIT 1";
        $stm = self::$db->prepare($query);
        $stm->bind_param("i", htmlspecialchars($this->id));
        $resultado = $stm->execute();

        //Eliminamos la imagen
        $this->borrarImagen();

        //SI el resultado es exitoso = true
        if($resultado){
            //Redirigir al admin
            header('Location: /admin?resultado=3');
            exit;
        }
    }

    public function crear() {
        //Sanitizar datos
        $atributos = $this->sanitizarAtributos();

        // echo "guardando en la base de datos";
        // $query = "INSERT INTO propiedades (titulo, precio, imagen, descripcion, habitaciones, estacionamiento, wc, creado, vendedores_id)
        // VALUES ('$this->titulo', '$this->precio', '$this->imagen', '$this->descripcion', '$this->habitaciones', '$this->estacionamiento', 
        // '$this->wc','$this->creado', '$this->vendedores_id')";

        $query = "INSERT INTO propiedades (titulo, precio, imagen, descripcion, habitaciones, estacionamiento, wc, creado, vendedores_id)
        VALUES (?,?,?,?,?,?,?,?,?)";

        $stm = self::$db->prepare($query);
        // $datos = join(", ", array_values($atributos));

        $stm->bind_param("sdssiiisi", 
            $atributos['titulo'],
            $atributos['precio'],
            $atributos['imagen'],
            $atributos['descripcion'],
            $atributos['habitaciones'],
            $atributos['estacionamiento'],
            $atributos['wc'],
            $atributos['creado'],
            $atributos['vendedores_id']
        );

        $resultado = $stm->execute();

        //Si el resultado es correcto se redirige al usuario
        if($resultado){
            //Redireccionar al usuario para evitar que cree el mismo registro multiples  veces y mostrarle el mensaje de exito.
            header('Location: /admin?resultado=1');
            exit;
        }
    }

    public function actualizar(){
        //Sanitizar datos
        $atributos = $this->sanitizarAtributos();

        $query = "UPDATE propiedades SET
        titulo = ?, precio = ?, imagen = ?, descripcion = ?, habitaciones = ?,
        wc = ?, estacionamiento = ?, creado = ?, vendedores_id = ?
        WHERE id = ?";

        $stm = self::$db->prepare($query);
        $stm->bind_param("sdssiiisii", 
            $atributos['titulo'],
            $atributos['precio'],
            $atributos['imagen'],
            $atributos['descripcion'],
            $atributos['habitaciones'],
            $atributos['estacionamiento'],
            $atributos['wc'],
            $atributos['creado'],
            $atributos['vendedores_id'],
            $this->id
        );

        $resultado = $stm->execute();

        if($resultado){
            //Redireccionar al usuario para evitar que cree el mismo registro multiples  veces y mostrarle el mensaje de exito.
            header('Location: /admin?resultado=2');
            exit;
        }

    }

    //Siempre va apuntar a la misma conexion de base de datos sin importar cuantas veces se crea una instancia de la clase
    public static function setDB($database){
        self::$db = $database;
    }

    public function atributos(){
        $atributos = [];
        foreach(self::$columnaDB as $columna){
            //Estos datos son los que se van a sanitizar por eso se excluye el id porque se debe crear una copia del objeto con la informacion
            // que se debe almacenar en la base de datos
            if($columna === 'id') continue;
            $atributos[$columna] = $this->$columna;
        }

        //Retorna el array ya mapeado con la columna y su respectivo valor
        return $atributos;
    }

    /* 
        NOTA:
        en lugar de crear la funcion atributos que lo que hace es mapear en un nuevo arreglo los atributos de la clase con su valor
        podemos obtener ese mismo resultado usando el metodo get_object_vars y le pasamos $this porque lo estamos usando dentro de la
        misma clase y lo que va devolver esto es Las propiedades no inicializadas son consideradas inaccesibles, y por lo tanto no serán incluidas en el array.
    */

    public function sanitizarAtributos(){
        //Obetenemos ya los atributos listos para sanitizar
        $atributos = $this->atributos();
        //Almacena los datos sanitizados
        $sanitizado = [];

        foreach($atributos as $key => $value){
            //Como se estan usando sentencias preparadas con mysqli no es necesario usar el escape_string
            //ya que el binm_param se encarga de prevenir la injeccion sql.
            $sanitizado[$key] = trim($value);
        }

        //Devuelve el array con los datos ya sanitizados
        return $sanitizado;
    }

    public static function getErrores(){
        return self::$errores;
    }

    public function validar(){
        if(!$this->titulo){
            self::$errores[] = "El titulo es obligatorio";
        }

        if(!$this->precio){
            self::$errores[] = "El precio es obligatorio";
        }

        if(strlen($this->descripcion) < 50){
           self::$errores[] = "La descripción es obligatoria y debe tener al menos 50 caracteres";
        }

        if(!$this->habitaciones){
            self::$errores[] = "El número de habitaciones es obligatorio";
        }

        if(!$this->estacionamiento){
            self::$errores[] = "El número de lugares de estacionamiento es obligatorio";
        }

        if(!$this->wc){
            self::$errores[] = "El número de baños es obligatorio";
        }

        if(!$this->vendedores_id){
            self::$errores[] = "Seleccione un vendedor";
        }

        if(!$this->imagen){
            self::$errores[] = "La imagen es obligatoria";
        }

        return self::$errores;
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
    public static function all(){
        $query = "SELECT * FROM propiedades";
        $resultado = self::consultarSQL($query);
        // $stm = self::$db->prepare($query);
        // $stm->execute();

        // $resultado = $stm->get_result();           // obtiene el resultado
        // $propiedades = $resultado->fetch_all(MYSQLI_ASSOC); // convierte a array asociativo
        
        return $resultado;
    }

    /* Busca un registro por su id
    Para hacer el codigo seguro hacemos la consulta en el find y no se usa el funcion consultarSQL
    pero es solo ese paso que se salta ya que la funcion find termina devolviendo el objeto con la informacion
    */
    public static function find($id){
        $query = "SELECT * FROM propiedades WHERE id = ?";
        $stm = self::$db->prepare($query);
        $stm->bind_param('i', $id);
        $stm->execute();
        $resultado = $stm->get_result();
        $propiedad = $resultado->fetch_all(MYSQLI_ASSOC);

        $array = [];
        foreach($propiedad as $value){
            $array[] = self::crearObjeto($value);
        }

        //Se agrega la funcion array_shift para que devuelva directamente el objeto sin que sea un array, asi
        //no se tiene que recorrer en un loop ya se puede accerder directamente
        return array_shift($array);
    }

    public static function consultarSQL($query){
        //Prepara la consulta, la ejecuta, obtiene los resultados y despues lo convierte en un array asociativo
        $stm = self::$db->prepare($query);
        $stm->execute();
        $resultado = $stm->get_result();           // obtiene el resultado
        $propiedades = $resultado->fetch_all(MYSQLI_ASSOC); // convierte a array asociativo

        //Iterar los resultados
        $array = [];
        //Lo que se hace aqui es crear un arreglo con diferentes objetos asi como lo hace eloquent con laravel.
        foreach($propiedades as $propiedad){
            //Crear un objeto y lo agrega el array
            $array[] = self::crearObjeto($propiedad);
        }

        //retorna el array con todos los objetos
        return $array;
    }

    protected static function crearObjeto($registro){
        //Crea un objeto con todas las propiedades del objeto.
        $objeto = new self;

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