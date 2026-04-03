        <fieldset>
            <legend>Información General</legend>

            <label for="nombre">Nombre</label>
            <input type="text" name="vendedor[nombre]" id="nombre" value="<?= s($vendedor->nombre); ?>">

            <label for="apellido">Apellido</label>
            <input type="text" name="vendedor[apellido]" id="apellido" value="<?= s($vendedor->apellido); ?>">

            <label for="telefono">Telefono</label>
            <input type="tel" name="vendedor[telefono]" id="telefono" value="<?= s($vendedor->telefono); ?>">
        </fieldset>