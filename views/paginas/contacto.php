    <main class="contenedor seccion">
        <h1>Contacto</h1>
        <picture>
            <source srcset="build/img/destacada3.webp" type="image/webp">
            <source srcset="build/img/destacada3.jpg" type="image/jpeg">
            <img src="build/img/destacada3.jpg" alt="Imgane contacto">
        </picture>
        <h2>LLene el formulario de contacto</h2>
        <div>
            <?php if($mensaje): ?>
                <p class="alerta exito"><?= $mensaje ?></p>
            <?php endif; ?>    
        </div>
        <form action="/contacto" method="post" class="formulario" novalidate>
            <fieldset>
                <legend>Información Personal</legend>
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" placeholder="Tu Nombre" name="contacto[nombre]" required>

                <label for="mensaje">Mensaje:</label>
                <textarea name="contacto[mensaje]" id="mensaje" required></textarea>
            </fieldset>
            <fieldset>
                <legend>Información sobre la propiedad</legend>
                <label for="opciones">Vende o Compra:</label>

                <select name="contacto[opcion]" id="opciones" required>
                    <option value="" selected disabled>-- Seleccione --</option>
                    <option value="compra">Compra</option>
                    <option value="vender">Vende</option>
                </select>
                <label for="presupuesto">Precio o Presupuesto:</label>
                <input type="number" id="presupuesto" name="contacto[precio]" placeholder="Tu Precio o Presupuesto" required>
            </fieldset>
            <fieldset>
                <legend>Contacto</legend>
                <p>Como desea ser contactado</p>
                <div class="forma-contacto">
                    <label for="contacto-telefono">Telefono</label>
                    <input type="radio" value="Telefono" name="contacto[contacto]" id="contacto-telefono" required>
                    <label for="contacto-email">E-mail</label>
                    <input type="radio" value="email" name="contacto[contacto]" id="contacto-email" required>
                </div>
                <div id="contacto">

                </div>
            </fieldset>

            <input type="submit" value="Enviar" class="boton-verde">
        </form>
    </main>