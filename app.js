const formulario = document.querySelector('form');
const txt_email = document.getElementById('txt_email');
const regexEmail = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
const mensaje = document.getElementById('mensaje');
const btn = document.getElementById('btn_sent');
const date = document.getElementById('txt_date');


// verif fecha
const hoy = new Date();
const fechaLocal = [
    hoy.getFullYear(),
    String(hoy.getMonth() + 1).padStart(2, '0'),
    String(hoy.getDate()).padStart(2, '0')
].join('-');

if (date) {
    date.min = fechaLocal;
}

// valid correo
txt_email.addEventListener('input', () => {
    const valor = txt_email.value.trim();

    if (valor === '') {
        txt_email.classList.remove('valido', 'invalido');
        mensaje.textContent = '';
        mensaje.className = 'mensaje';
        return;
    }

    if (regexEmail.test(valor)) {
        txt_email.classList.add('valido');
        txt_email.classList.remove('invalido');

        mensaje.textContent = '';
        mensaje.className = 'mensaje valido';

    } else {
        txt_email.classList.add('invalido');
        txt_email.classList.remove('valido');

        mensaje.textContent =
            'Introduce un correo válido (ejemplo: usuario@dominio.com)';

        mensaje.className = 'mensaje invalido';
    }
});

// ENVIO DEL FORMULARIO
formulario.addEventListener('submit', (event) => {

    // Evitar el envio tradicional
    event.preventDefault();

    // Limpiar y validar correo
    const correoLimpio = txt_email.value.trim();

    if (correoLimpio === '') {

        txt_email.classList.add('invalido');
        txt_email.classList.remove('valido');

        mensaje.textContent = 'El correo no puede estar vacío.';
        mensaje.className = 'mensaje invalido';

        return;
    }

    if (!regexEmail.test(correoLimpio)) {

        txt_email.classList.add('invalido');
        txt_email.classList.remove('valido');

        mensaje.textContent = 'Introduce un correo válido antes de enviar.';
        mensaje.className = 'mensaje invalido';

        return;
    }

    // Actualizar el correo con su valor limpio
    txt_email.value = correoLimpio;

    // Activar spinner y deshabilitar boton
    btn.classList.add('loading');
    btn.disabled = true;

    // Preparar datos del formulario
    const formData = new FormData(formulario);

    // Enviar datos a PHP
    fetch('procesar.php', {
        method: 'POST',
        body: formData
    })

    .then(response => {

        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }

        return response.json();
    })

    .then(data => {

        if (data.exito) {

            alert(data.mensaje);

            // Limpiar formulario
            formulario.reset();

            // Limpiar estilos de validacion
            txt_email.classList.remove('valido', 'invalido');
            mensaje.textContent = '';
            mensaje.className = 'mensaje';

        } else {

            alert('Atención: ' + data.mensaje);

        }
    })

    .catch(error => {

        console.error('Error:', error);

        alert('Error al procesar la solicitud. Verifica la conexión con el servidor.');

    })

    .finally(() => {

        // Desactivar spinner
        btn.classList.remove('loading');
        btn.disabled = false;

    });

});
