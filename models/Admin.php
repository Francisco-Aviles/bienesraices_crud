<?php
namespace Model;

class Admin extends ActiveRecord {

    protected static $tabla = 'usuarios';
    protected static $columnasDB = ['id', 'email', 'passsword'];
    public $id;
    public $email;
    public $password;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->email = $args['email'] ?? '';
        $this->password = $args['passsword'] ?? '';
    }

    public function validar()
    {
        if(!$this->email){
            self::$errores[] = "El email es obligatorio o no es válido";
        }

        if(!$this->password){
            self::$errores[] = "El password es obligatorio";
        }

        if(mb_strlen($this->password) < 6){
            self::$errores[] = "El password debe tener al menos 6 caracteres";
        }

        return self::$errores;
    }

    public function existeUsuario() {
        $query = "SELECT * FROM " . self::$tabla . " WHERE email = '" . $this->email . "' LIMIT 1";

        $resultado = self::$db->query($query);

        if(!$resultado->num_rows){
            self::$errores[] = "El usuario no existe";
            return;
        }

        return $resultado;
    }

    /* 
        Resultado es lo que nos devolvio el query de verificar el usuario, accedemos a la informacion
        para veficar la contraseña y retorna si es valido o no  
    */
    public function comprobarPassword($resultado){
        $usuario = $resultado->fetch_object();
        $autenticado = password_verify($this->password, $usuario->passsword);

        if(!$autenticado){
            self::$errores[] = "El correo o la contraseña no son validos";
        }

        return $autenticado;
    }

    public function autenticar(){
        session_start();
        $_SESSION['usuario'] = $this->email;
        $_SESSION['login'] = true;
        redireccionar('/admin');
    }
}