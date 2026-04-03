<?php
    use App\Propiedad;


    if($_SERVER['SCRIPT_NAME'] === '/anuncios.php'){
        $propiedades = Propiedad::all();
    }else{
        $propiedades = Propiedad::get(3);
    }

?>
        <div class="contenedor-anuncios">
            <?php
                //Mostrar los datos
                // while($propiedad = mysqli_fetch_assoc($consulta)):
                    foreach($propiedades as $propiedad):
            ?>
                <div class="anuncio">
                    <img loading="lazy" width="300" height="200" src="/imagenes/<?= s($propiedad->imagen); ?>" alt="Anuncio">
                    <div class="contenido-anuncio">
                        <h3><?= s($propiedad->titulo); ?></h3>
                        <p><?= s($propiedad->descripcion); ?></p>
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
                        <a href="anuncio.php?id=<?= s($propiedad->id) ?>" class="boton boton-amarillo">
                            Ver Propiedad
                        </a>
                    </div> <!-- .contenido-anuncio -->
                </div> <!-- .anuncio -->
            <?php endforeach; ?>
        </div> <!-- .contenedor-anuncios -->