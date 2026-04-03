    <main class="contenedor seccion">
        <h1>Administrador de Bienes Raices</h1>
        <?php
            if($respuesta):

                $mensaje = mostrarNotificacion(intval($respuesta));
                if($mensaje):
        ?>
                <p class="alerta exito"><?= s($mensaje); ?></p>
            <?php endif; ?>
        <?php endif; ?>

        <a href="/propiedades/crear" class="boton-verde">Crear Nueva Propiedad</a>
        <a href="/vendedores/crear" class="boton-verde">Crear Nuevo(a) Vendedor</a>

        <h2>Propiedades</h2>
        <table class="propiedades">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titulo</th>
                    <th>Imagen</th>
                    <th>Vendedor ID</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody> <!--Mostrar las propiedades -->
                <?php foreach($propiedades as $propiedad): ?>
                    <tr>
                        <td><?= s($propiedad->id) ?></td>
                        <td><?= s($propiedad->titulo) ?></td>
                        <td> <img src="../imagenes/<?= s($propiedad->imagen) ?>" alt="imagen anuncio" class="imagen-propiedad"></td>
                        <td><?= S($propiedad->vendedores_id) ?></td>
                        <td>$ <?= S($propiedad->precio) ?></td>
                        <td>
                            <form action="/propiedades/eliminar" method="post">
                                <input type="hidden" name="id" value="<?= $propiedad->id ?>">
                                <input type="submit" value="Eliminar" class="boton-rojo-block w-100">
                            </form>
                            <!-- <a href="/admin/propiedades/borrar.php" class="">Eliminar</a> -->
                            <a href="/propiedades/actualizar?id=<?= $propiedad->id ?>" class="boton-amarillo">Actualizar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h2>Vendedores</h2>
        <table class="propiedades">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Telefono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody> <!--Mostrar los vendedores -->
                <?php foreach($vendedores as $vendedor): ?>
                    <tr>
                        <td><?= s($vendedor->id) ?></td>
                        <td><?= s($vendedor->nombre) . ' ' . s($vendedor->apellido); ?></td>
                        <td><?= s($vendedor->telefono); ?></td>
                        <td>
                            <form action="/vendedores/eliminar" method="post">
                                <input type="hidden" name="id" value="<?= s($vendedor->id); ?>">
                                <input type="submit" value="Eliminar" class="boton-rojo-block w-100">
                            </form>
                            <!-- <a href="/admin/propiedades/borrar.php" class="">Eliminar</a> -->
                            <a href="/vendedores/actualizar?id=<?= $vendedor->id ?>" class="boton-amarillo">Actualizar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>