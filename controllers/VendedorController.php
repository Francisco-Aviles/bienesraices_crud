<?php
namespace Controllers;

use Model\Vendedor;
use MVC\Router;

class VendedorController {
    public static function crear(Router $router) {
        $errores = Vendedor::getErrores();
        $vendedor = new Vendedor;

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $vendedor = new Vendedor($_POST['vendedor']);
            // debuguear($vendedor);
            $errores = $vendedor->validar();
            // debuguear($errores);

            if(empty($errores)){
                $vendedor->guardar();
            }
        }

        $router->render('vendedores/crear', [
            'errores' => $errores,
            'vendedor' => $vendedor,
        ]);
    }

    public static function actualizar(Router $router){
        $id = validarORedireccionar('/admin');
        $errores = Vendedor::getErrores();
        $vendedor = Vendedor::find($id);

        if(!$vendedor){
            redireccionar('/admin');
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // $vendedor = new Vendedor($_POST['vendedor']);
            // debuguear($vendedor);

            $args = $_POST['vendedor'];

            //Sincroniza la informacion que el usuario escribio
            $vendedor->sincronizar($args);

            //Validamos los campos
            $errores = $vendedor->validar();

            //Si todo esta correcto se actualiza la informacion
            if(empty($errores)){
                $vendedor->guardar();
            }
        }

        $router->render('vendedores/actualizar', [
            'errores' => $errores,
            'vendedor' => $vendedor,
        ]);
    }

    public static function eliminar(){
        $id = validarORedireccionar('/admin');
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $vendedor = Vendedor::find($id);

            if(!$vendedor){
                redireccionar('/admin');
            }

            $vendedor->eliminar();
        }
    }
}