    <main class="contenedor seccion contenido-centrado">
        <h1>Iniciar Sesión</h1>

        <?php foreach($errores as $error): ?>
            <p class="alerta error"><?= $error ?></p>
        <?php endforeach; ?>

        <form method="post" class="formulario" action="/login">
            <fieldset>
                <legend>E-mail y Password</legend>

                <label for="email">Email:</label>
                <input type="text" name="email" id="email" placeholder="Tu email">
    
                <label for="password">Contraseña:</label>
                <input type="password" name="passsword" id="password" placeholder="Tu contraseña">
            </fieldset>
            <input type="submit" value="Iniciar Sesión" class="boton-verde">
        </form>
    </main>