<main class="contenedor seccion">
    <h1>Crear Vendedor(a)</h1>
    <a href="/admin" class="boton-verde">Volver</a>
    <?php foreach($errores as $error): ?>
        <div class="alerta error">
            <?= $error ?>
        </div>
    <?php endforeach ?>
    <form method="post" class="formulario">

        <?php include __DIR__ . '/formulario.php'; ?>

        <input type="submit" value="Crear Vendedor(a)" class="boton-verde">
    </form>
</main>