//habilitar campos login
const btn_login = document.getElementById('btn_login');
const btn_logup = document.getElementById('btn_logup');
const lbl_login = document.getElementById('lbl_login');
const lbl_logup = document.getElementById('lbl_logup');
const form_login = document.getElementById('form_login');
const form_logup = document.getElementById('form_logup');

btn_login.addEventListener('click', (event) =>{
    form_logup.disabled = true;
    form_logup.classList.add("hide_me");
    form_login.disabled = false;
    form_login.classList.remove("hide_me")
});

btn_logup.addEventListener('click', (event) =>{
    form_login.disabled = true;
    form_login.classList.add("hide_me")
    form_logup.disabled = false;
    form_logup.classList.remove("hide_me")
});

//verif contraseña
const pass_logup = document.getElementById('pass_logup');

pass_logup.addEventListener('input', () =>{
    pass_logup.con
});


document.addEventListener('DOMContentLoaded', () => {
    
    // Login
    if (!form_login) {
        return;
    }

    form_login.addEventListener('submit', async function(e) {
        e.preventDefault();
        const datos = new FormData(this);

        try {
            const respuesta = await fetch(this.action, { method: 'POST', body: datos});
            const resultado = await respuesta.json();

            const correotest = datos.get('correo')
            const passtest = datos.get('password')

            if (resultado.exito) {
                alert(`Has iniciado Sesión con exito`);
                window.location.href = (resultado.tipo === 'usuario') ? 'index.php' : 'index.php'; // El segundo index cambiarlo al archivo de admins
            } else {
                alert(resultado.mensaje);
            }
        } catch (error) {
            alert('Hubo un problema al conectar con el servidor');
        }
    });

    // Logup
    if (!form_logup) {
        return;
    }
        form_logup.addEventListener('submit', async function(e) {
            e.preventDefault();
            const datos = new FormData(this);

            try {
                const respuesta = await fetch(this.action, { method: 'POST', body: datos });
                const resultado = await respuesta.json();

                const correotest = datos.get('correo')
                const passtest = datos.get('password')
                const nombretest = datos.get('nombre')

                if (resultado.exito) {
                    alert('resultado es exitoso');
                    window.location.href = 'index.html'; 
                } else {
                    alert(resultado.mensaje); // como "cuenta ya registrada"
                }
            } catch (error) {
                alert('Hubo un problema al conectar con el servidor.');
            }
        });

});