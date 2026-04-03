<?php
    if(!isset($_SESSION)){
        session_start();
    }

    $auth = $_SESSION['login'] ?? false;

    if(!isset($inicio)){
        $inicio = false;
    }
 ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../build/css/app.css">
    <title>Bienes Raices</title>
    <script>
        //Obtenemos el modo del color actual
        if (localStorage.getItem('modo-oscuro') === 'true') {
            document.documentElement.classList.add('dark-mode');
        } else {
            document.documentElement.classList.remove('dark-mode');
        }
    </script>
</head>
<body>
    <header class="header <?= $inicio ? 'inicio' : '' ?>">
        <div class="contenedor contenido-header">
            <div class="barra">
                <div class="barra-mobile">
                    <a href="/">
                        <img src="/build/img/logo.svg" alt="Logotipo de Bienes Raices">
                    </a>
    
                    <div class="mobile-menu">
                        <img src="/build/img/barras.svg" alt="icono menu responsive">
                    </div>
                </div>
                <div class="derecha">
                    <img class="dar-mode-boton" src="/build/img/dark-mode.svg" alt="Icono dark mode">
                    <nav class="navegacion">
                        <a href="/nosotros" class="navegacion-enlace">Nosotros</a>
                        <a href="/propiedades" class="navegacion-enlace">Anuncios</a>
                        <a href="/blog" class="navegacion-enlace">Blog</a>
                        <a href="/contacto" class="navegacion-enlace">Contacto</a>
                        <?php if($auth): ?>
                            <a href="/cerrar-session" class="navegacion-enlace">Cerrar Sesión</a>
                        <?php endif; ?>    
                    </nav>
                </div>
            </div>
            <?php
                echo $inicio ? '<h1>Venta de Casas y Departamentos Exclusivos de Lujo</h1>' : '';
            ?>
        </div>
    </header>
    <?php echo $contenido ?>
    <footer class="footer seccion">
        <div class="contenedor contenedor-footer">
            <nav class="navegacion">
                <a href="nosotros.php" class="navegacion-enlace">Nosotros</a>
                <a href="anuncios.php" class="navegacion-enlace">Anuncios</a>
                <a href="blog.php" class="navegacion-enlace">Blog</a>
                <a href="contacto.php" class="navegacion-enlace">Contacto</a>
            </nav>
        </div>
        <p class="copyright">Todos los derechos reservados <?= date('Y'); ?> &copy;</p>
    </footer>
    <script src="../build/js/bundle.min.js"></script>
</body>
</html>