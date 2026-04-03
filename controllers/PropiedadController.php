<?php
namespace Controllers;

use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager as Image;
use Model\Propiedad;
use Model\Vendedor;
use MVC\Router;

class PropiedadController {

    public static function index(Router $router){

        $propiedades = Propiedad::all();
        $vendedores = Vendedor::all();
        $respuesta = $_GET['resultado'] ?? null;

        $router->render('propiedades/admin', [
            'propiedades' => $propiedades,
            'vendedores' => $vendedores,
            'respuesta' => $respuesta,
        ]);
    }

    public static function crear(Router $router){
        $propiedad = new Propiedad;
        $errores = Propiedad::getErrores();
        $vendedores = Vendedor::all();

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // debuguear($_POST);
            // debuguear($_FILES['propiedad']);
            //Debido a que a los name de los inputs le puse propiedad[name] la informacion del post esta en el array de propiedad
            //es por eso que se la pasa $_POST['propiedad'] para que se tenga acceso a la informacion. Esto para que en actualizar
            //funcione de manera correcta 
            $propiedad = new Propiedad($_POST['propiedad']);
            // debuguear($propiedad);
            /* Aqui cambia la forma en como se va gurdar la imagen porque para guardar la info se pasa el POST pero los archivos y en este caso la imagen se encuenetra en la variable $_FILES. Entonces primero tenemos que validar la imagen y despues guardarlo en la DB.
            Se valida usando intervation image. Primero se genera el nombre unico de la imagen. Luego verificamos si existe la imagen en la variables $_FILES.
            Creamoa una instancia de intervention image con el ImageManager
            pero en el use le cambiamos el nombre con as Image y ese vamos a usar. Se le tiene que pasar el driver a usar que en este caso sera el de GD que es una de las extenciones que habilitamos en el php.ini
            */
            //Nombre unico para las imagenes
            $nombreImagen = md5( uniqid( rand(), true )) . '.jpg';
            if($_FILES['propiedad']['tmp_name']['imagen']){
                $manager = new Image(Driver::class);
                //Leemos la imagen con el metodo read y le pasamos la imagen a leer y usamos cover para aplicarle una transformacion
                $imagen = $manager->decode($_FILES['propiedad']['tmp_name']['imagen'])->cover(800,600);
                $propiedad->setImagen($nombreImagen);
            }

            //Validamos los datos
            $errores = $propiedad->validar();


            //Revisar que el array de errores este vacio
            if(empty($errores)){
                // Subida de arhivos
                
                //Crear carptea
                // $carpetaImagenes = '../../imagenes/';

                // is_dir varifica si existe esa ruta, sino existe vamos a crear la carpeta
                //CARPETA_IMAGENES VIENE DE LAS FUNCIONES Y APUNTA A LA RUTA DE LAS IMAGENES
                if(!is_dir(CARPETA_IMAGENES)){
                    mkdir(CARPETA_IMAGENES);
                }

                //Subir imagen
                $imagen->save(CARPETA_IMAGENES . $nombreImagen);

                // move_uploaded_file($imagen['tmp_name'], $carpetaImagenes . $nombreImagen );
        
                $resultado = $propiedad->guardar();
            }

        }

        $router->render('/propiedades/crear', [
            'propiedad' => $propiedad,
            'errores' => $errores,
            'vendedores' => $vendedores,
        ]);
    }

    public static function actualizar(Router $router){
        $id = validarORedireccionar('/admin');

        $propiedad = Propiedad::find($id);

        if(!$propiedad){
            redireccionar('/admin');
        }

        //Obtener todos los vendedores
        $vendedores = Vendedor::all();
        
        //Mensajes de errores
        $errores = Propiedad::getErrores();

        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            //Asignar los atributos
            $args = $_POST['propiedad'];

            //Sincroniza la informacion del post con la del objeto en memoria
            $propiedad->sincronizar($args);

            //Validaciones
            $errores = $propiedad->validar();

            //Revisar que el array de errores este vacio
            if(empty($errores)){
                //Sino hay errores y existe la imagen se sube la imagen
                $nombreImagen = md5( uniqid( rand(), true )) . '.jpg';
                if($_FILES['propiedad']['tmp_name']['imagen']){
                    $manager = new Image(Driver::class);
                    //Leemos la imagen con el metodo read y le pasamos la imagen a leer y usamos cover para aplicarle una transformacion
                    $imagen = $manager->decode($_FILES['propiedad']['tmp_name']['imagen'])->cover(800,600);
                    $propiedad->setImagen($nombreImagen);
                    //Subir imagen
                    $imagen->save(CARPETA_IMAGENES . $nombreImagen);
                }

                //Subida de archivos
                //Generar nombre de la imagen
                $nombreImagen = md5( uniqid( rand(), true )) . '.jpg';
                if($_FILES['propiedad']['tmp_name']['imagen']){
                    $manager = new Image(Driver::class);
                    //Leemos la imagen con el metodo read y le pasamos la imagen a leer y usamos cover para aplicarle una transformacion
                    $imagen = $manager->decode($_FILES['propiedad']['tmp_name']['imagen'])->cover(800,600);
                    $propiedad->setImagen($nombreImagen);
                    //Subir imagen
                    $imagen->save(CARPETA_IMAGENES . $nombreImagen);
                }

                //Guardamos la informacion actualizada. Y si es correcto redirige al usuario
                $propiedad->guardar();
            }
        }

        $router->render('propiedades/actualizar', [
            'propiedad' =>$propiedad,
            'vendedores' => $vendedores,
            'errores' => $errores
        ]);
    }

    public static function eliminar(){
        $id = validarORedireccionar('/admin');

        $propiedad = Propiedad::find($id);

        //Si la propiedad a eliminar no existe se redirige
        if(!$propiedad){
            redireccionar('/admin');
        }

        //Se elimina el registro cuando si exista y si sea un id valido
        $propiedad->eliminar();
    }
}