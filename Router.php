<?php
namespace MVC;

class Router {

    //Almacena todas las url para el metodo get
    public $rutasGET = [];

    //Almacena todas las url para el metodo post
    public $rutasPOST = [];

    //Obtiene una url y la funcion que se va ejecutar en esa url
    public function get($url, $fn){
        $this->rutasGET[$url] = $fn;
    }
    public function post($url, $fn){
        $this->rutasPOST[$url] = $fn;
    }

    public function comprobarRutas(){
        //Verifica si el usario esta autenticado
        session_start();
        $auth = $_SESSION['login'] ?? false;

        //Arreglo de rutas protegidas
        $rutasProtegidas = ['/admin', '/propiedades/crear', '/propiedades/actualizar', '/propiedades/eliminar', '/vendedores/crear', '/vendedores/actualizar', '/vendedores/eliminar'];

        //Sino existe significa que se encuentra en la raiz por eso se agrega el '/'
        // $urlActual = $_SERVER['PATH_INFO'] ?? '/';
        // ✅ Cambia PATH_INFO por REQUEST_URI
        $urlActual = strtok($_SERVER['REQUEST_URI'], '?') ?? '/';
        $metodo = $_SERVER['REQUEST_METHOD'];

        //Comparamos el tipo de metodo para obtener la funcion de la ruta
        if($metodo === 'GET'){
            $fn = $this->rutasGET[$urlActual] ?? null;
        }else if($metodo === 'POST'){
            $fn = $this->rutasPOST[$urlActual] ?? null;
        }

        if(in_array($urlActual, $rutasProtegidas) && !$auth){
            redireccionar('/');
        }

        if($fn){
            //La url existe y tiene una funcion asociada
            //como no se sabe el nombre de la funcion con el call lo manda a llamar
            call_user_func($fn, $this);
        }else{
            echo "Pagina no encontrada aqui en el router";
        }
    }

    public function render($view, $datos = []){

        foreach($datos as $key => $value){
            //Lo que hace este codigo que es en cada iteracion crea una variable
            //con el nombre de la clave del arreglo pero con el mismo valor
            //asi ya se puede hacer uso en la vista con el nombre que se pasamos
            $$key = $value;
        }
        ob_start(); //Almacenamiento en memoria durante un momento

        include_once __DIR__ . "/views/{$view}.php";

        $contenido = ob_get_clean(); //Limpia el buffer

        include_once __DIR__ . '/views/layout.php';
    }
}