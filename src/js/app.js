document.addEventListener('DOMContentLoaded', function() {
    eventListener();
    darkMode();
});

function darkMode() {
    // const prefiereDarkMode = window.matchMedia('(prefers-color-scheme: dark)');

    // if (prefiereDarkMode.matches) {
    //     document.body.classList.add('dark-mode');
    // } else {
    //     document.body.classList.remove('dark-mode');
    // }
        
    // prefiereDarkMode.addEventListener('change', function() {
    //     if (prefiereDarkMode.matches) {
    //         document.body.classList.add('dark-mode');
    //     } else {
    //         document.body.classList.remove('dark-mode');
    //     }
    // });

    const botonDarkMode =  document.querySelector('.dar-mode-boton');
    botonDarkMode.addEventListener('click', function () {
        document.documentElement.classList.toggle('dark-mode');
        //Para que el modo elegido se quede guardado en local-storage
        if (document.documentElement.classList.contains('dark-mode')) {
            localStorage.setItem('modo-oscuro','true');
        } else {
            localStorage.setItem('modo-oscuro','false');
        }
    });

    // //Obtenemos el modo del color actual
    // if (localStorage.getItem('modo-oscuro') === 'true') {
    //     document.documentElement.classList.add('dark-mode');
    // } else {
    //     document.documentElement.classList.remove('dark-mode');
    // }
}

function eventListener() {
    const mobileMenu = document.querySelector('.mobile-menu');

    mobileMenu.addEventListener('click', navegacionResponsive);

    const metodosContacto = document.querySelectorAll('input[name="contacto[contacto]"]');
    console.log(metodosContacto);

    metodosContacto.forEach(metodo => {
        metodo.addEventListener('click', mostrarInformacion);
    });
    
}

function navegacionResponsive(){
    const navegacion = document.querySelector('.navegacion');

    navegacion.classList.toggle('mostrar');
}

function mostrarInformacion(e){    
    const contactoDiv = document.querySelector('#contacto');
    if(e.target.value === 'Telefono'){
        contactoDiv.innerHTML= `
            <label for="telefono">Número de Telefono:</label>
            <input type="tel" id="telefono" placeholder="Tu Telefono" name="contacto[telefono]">

            <p>Seleccione una fecha y hora</p>
            <label for="fecha">Fecha:</label>
            <input type="date" id="fecha" name="contacto[fecha]">

            <label for="hora">Hora:</label>
            <input type="time" id="hora" min="09:00" max="18:00" name="contacto[hora]">
        `;

        //comprueba si la fecha elegida es igual o mayor que hoy        
        const today = new Date().toISOString().split('T')[0];
        const dateInput = document.querySelector('#fecha');
        dateInput.setAttribute('min', today);

    }else{
        contactoDiv.innerHTML= `
            <label for="email">E-mail</label>
            <input type="email" id="email" placeholder="Tu E-mail" name="contacto[email]" required></input>
        `;
    }
    
}