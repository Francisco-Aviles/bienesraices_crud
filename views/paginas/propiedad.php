    <main class="contenedor seccion contenido-centrado">
        <h1><?= s($propiedad->titulo); ?></h1>
        <div class="imagen-anuncio">
            <img loading="lazy" width="300" height="200" src="/imagenes/<?= s($propiedad->imagen) ?>" alt="Imagen destacada">
        </div>
        <p class="precio">$ <?= number_format(s($propiedad->precio), 2) ?></p>
        <ul class="iconos-caracteristicas">
            <li>
                <img class="icono" loading="lazy" src="build/img/icono_wc.svg" alt="icono wc">
                <p><?= s($propiedad->wc) ?></p>
            </li>
            <li>
                <img class="icono" loading="lazy" src="build/img/icono_estacionamiento.svg" alt="icono estacionamiento">
                <p><?= s($propiedad->estacionamiento) ?></p>
            </li>
            <li>
                <img class="icono" loading="lazy" src="build/img/icono_dormitorio.svg" alt="icono habitaciones">
                <p><?= s($propiedad->habitaciones) ?></p>
            </li>
        </ul>
        <p>
            <?= s($propiedad->descripcion) ?>
        </p>
    </main>