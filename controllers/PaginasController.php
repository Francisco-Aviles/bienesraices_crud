<?php
namespace Controllers;

use Model\Propiedad;
use MVC\Router;
use PHPMailer\PHPMailer\PHPMailer;
include  __DIR__ . '/../includes/config/mail.php';

class PaginasController {

    public static function index(Router $router){
        $propiedades = Propiedad::get(3);
        $inicio = true;

        $router->render('paginas/index',[
            'propiedades' => $propiedades,
            'inicio' => $inicio,
        ]);
    }
    public static function nosotros(Router $router){

        $router->render('paginas/nosotros');
    }
    public static function propiedades(Router $router){

        $propiedades = Propiedad::all();
        $router->render('paginas/propiedades',[
            'propiedades' => $propiedades,
        ]);
    }
    public static function propiedad(Router $router){
        $id = validarORedireccionar('/');
        $propiedad = Propiedad::find($id);

        if(!$propiedad){
            redireccionar('/');
        }

        $router->render('paginas/propiedad', [
            'propiedad' => $propiedad,
        ]);
    }

    public static function entrada(Router $router){
        $router->render('paginas/entrada');
    }

    public static function blog(Router $router){
        $router->render('paginas/blog');
    }
    public static function contacto(Router $router){

        $mensaje = null;

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $respuestas = $_POST['contacto'];
            //Crear una nueva instancia de PHPMailer
            $mail = new PHPMailer();

            //Configurar SMTP
            $mail->isSMTP();
            $mail->Host = MAIL_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = MAIL_USER;
            $mail->Password = MAIL_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = MAIL_PORT;

            //Configurar el contenido
            $mail->setFrom('admin@bienesraices.com');
            $mail->addAddress('admin@bienesraices.com', 'BienesRaices.com');
            $mail->Subject = 'Tienes un nuevo Mensaje';

            //Habilitar HTML
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';

            //Definidir el contenido
            $contenido = '<html>';
            $contenido .= '<p>Tienes un nuevo Mensaje</p>';
            $contenido .= '<p>Nombre: ' . $respuestas['nombre'] .'</p>';
            $contenido .= '<p>Mensaje: ' . $respuestas['mensaje'] .'</p>';

            //Enviar informacion de manera condicional
            if($respuestas['contacto'] === 'Telefono'){
                $contenido .= '<p>Usted eligió ser contactado por Telefono</p>';
                $contenido .= '<p>Telefono: ' . $respuestas['telefono'] .'</p>';
                $contenido .= '<p>Fecha: ' . $respuestas['fecha'] .'</p>';
                $contenido .= '<p>Hora: ' . $respuestas['hora'] .'</p>';
            }else{
                $contenido .= '<p>Usted eligió ser contactado por Correo</p>';
                $contenido .= '<p>Correo: ' . $respuestas['email'] .'</p>';
            }

            $contenido .= '<p>Compra o Venta: ' . $respuestas['opcion'] .'</p>';
            $contenido .= '<p>Precio o Presupuesto: $ ' . $respuestas['precio'] .'</p>';
            $contenido .= '<p>Prefiere ser contactado por: ' . $respuestas['contacto'] .'</p>';
            $contenido .= '</html>';

            $mail->Body = $contenido;
            $mail->AltBody = 'Esto es texto alternativo';

            if($mail->send()){
                $mensaje =  'mensaje enviado correctamente';
            }else{
                $mensaje = 'El mensaje no se pudo enviar';
            }
        }

        $router->render('paginas/contacto', [
            'mensaje' => $mensaje
        ]);
    }
}