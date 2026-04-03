<?php
define('TEMPLATE_URL', __DIR__ . '/templades');
define('FUNCIONES_URL', __DIR__ . 'funciones.php');
define('CARPETA_IMAGENES', $_SERVER['DOCUMENT_ROOT'] . '/imagenes/');

function incluirTemplade($nombre, $inicio = false){
    include TEMPLATE_URL . "/{$nombre}.php";
}

function estaAutenticado() :bool {
    session_start();
    $auth = $_SESSION['login'] ?? false;
    if($auth){
        return true;
    }

    return false;
}

function debuguear($variable){
    echo '<pre>';
    var_dump($variable);
    echo '</pre>';
    exit;
}

//Escapar / sanitizar el html de los inputs
function s($html){
    $s = htmlspecialchars($html);
    return $s;
}

function mostrarNotificacion($codigo){
    $mensaje = '';
    switch($codigo) {
        case 1:
            $mensaje = 'Creado Correctamente';
            break;
        case 2:
            $mensaje = 'Actualizado Correctamente';
            break;
        case 3:
            $mensaje = 'Eliminado Correctamente';
            break;
        default:
            $mensaje = false;
            break;
    }

    return $mensaje;
}

function validarORedireccionar(String $url){
    $id = $_GET['id'] ?? $_POST['id'] ?? null;
    $id = filter_var($id, FILTER_VALIDATE_INT);

    if(!$id){
        header("Location: {$url}");
        exit;
    }

    return $id;
}

function redireccionar(String $url){
    header("Location: {$url}");
    exit;
}