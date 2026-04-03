<fieldset>
    <legend>Información General</legend>

    <label for="titulo">Titulo:</label>
    <input type="text" name="propiedad[titulo]" id="titulo" placeholder="Titulo Propiedad" value="<?= s($propiedad->titulo) ?>">

    <label for="precio">Precio:</label>
    <input type="number" name="propiedad[precio]" id="precio" placeholder="Precio Propiedad" value="<?= s($propiedad->precio) ?>">

    <label for="imagen">Imagen:</label>
    <input type="file" name="propiedad[imagen]" id="imagen" accept="image/jpg, image/png, image/jpeg">

    <?php if($propiedad->imagen): ?>
        <img src="/imagenes/<?= $propiedad->imagen ?>" alt="Imagen de la propiedad" class="imagen-small">
    <?php endif; ?>

    <label for="descripcion">Descripción:</label>
    <textarea name="propiedad[descripcion]" id="descripcion"><?= s($propiedad->descripcion) ?></textarea>
</fieldset>
<fieldset>
    <legend>Información Propiedad</legend>

    <label for="habitaciones">Habitaciones:</label>
    <input type="number" name="propiedad[habitaciones]" id="habitaciones" placeholder="Ej. 3" min="1" max="9" value="<?= s($propiedad->habitaciones) ?>">

    <label for="wc">Baños:</label>
    <input type="number" name="propiedad[wc]" id="wc" placeholder="Ej. 3" min="1" max="9" value="<?= s($propiedad->wc) ?>">

    <label for="estacionamiento">Estacionamiento:</label>
    <input type="number" name="propiedad[estacionamiento]" id="estacionamiento" placeholder="Ej. 3" min="1" max="9" value="<?= s($propiedad->estacionamiento) ?>">
</fieldset>
<fieldset>
    <legend>Vendedor</legend>

    <label for="vendedores_id">Vendedor</label>
    <select name="propiedad[vendedores_id]" id="vendedores_id">
        <option value="" selected disabled>-- Seleccione una opcion --</option>
        <?php foreach($vendedores as $vendedor): ?>
            <option 
            <?= $propiedad->vendedores_id == $vendedor->id ? 'selected' : ''; ?>
            value="<?= $vendedor->id ?>"><?= $vendedor->nombre . ' ' . $vendedor->apellido ?></option>
        <?php endforeach; ?>
    </select>
</fieldset>