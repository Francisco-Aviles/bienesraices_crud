    <main class="contenedor seccion">
        <h1>Actualizar Propiedad</h1>
        <a href="/admin" class="boton-verde">Volver</a>
        <?php foreach($errores as $error): ?>
            <div class="alerta error">
                <?= $error ?>
            </div>
        <?php endforeach ?>
        <form action="/propiedades/actualizar?id=<?= $propiedad->id ?>" method="post" class="formulario" enctype="multipart/form-data">

            <?php include  __DIR__ . '/formulario.php'; ?>

            <input type="submit" value="Actualizar Propiedad" class="boton-verde">
        </form>
    </main>