// =====================================================
// FORMULARIO DE CONTACTO
// Envía los mensajes al correo del administrador usando
// Web3Forms (servicio gratuito, no necesita servidor propio).
// =====================================================


// PEGA AQUÍ tu clave gratuita de https://web3forms.com (con ella los mensajes llegan a TU correo)
const ACCESS_KEY = 'dc65cb2f-f46f-4e2e-9397-137f792819d1';

// Esperamos a que todo el HTML esté cargado antes de buscar elementos
document.addEventListener('DOMContentLoaded', () => {

    // 2) Guardamos referencias a los elementos que vamos a usar
    const form = document.getElementById('form-contacto');           // el formulario
    const estado = document.getElementById('contacto-estado');       // <p> donde mostramos mensajes
    const boton = form.querySelector('.btn-enviar');                 // botón "Enviar"

    // 3) Cuando el usuario presiona "Enviar"...
    form.addEventListener('submit', async (e) => {

        // Evita que la página se recargue (comportamiento normal de un form)
        e.preventDefault();

        // 4) Validación: revisa los atributos "required" y el formato del email
        if (!form.checkValidity()) {
            estado.textContent = 'Por favor completa todos los campos con datos válidos.';
            return; // detenemos aquí, no se envía nada
        }

        // 5) Armamos el paquete de datos que se enviará a Web3Forms
        const datos = {
            access_key: ACCESS_KEY,                        // tu clave
            subject: 'Portafolio: ' + form.asunto.value,   // asunto que verás en tu correo
            from_name: form.nombre.value,                  // nombre que aparece como remitente
            name: form.nombre.value,                       // nombre del visitante
            email: form.email.value,                       // correo del visitante (para responderle)
            message: form.mensaje.value                    // el mensaje
        };

        // 6) Desactivamos el botón para evitar envíos dobles y avisamos al usuario
        boton.disabled = true;
        estado.textContent = 'Enviando...';

        try {
            // 7) Enviamos los datos a Web3Forms por internet (petición POST en formato JSON)
            const respuesta = await fetch('https://api.web3forms.com/submit', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(datos)
            });

            // 8) Leemos la respuesta del servicio
            const resultado = await respuesta.json();

            if (resultado.success) {
                // Todo salió bien: confirmamos y limpiamos el formulario
                estado.textContent = '¡Mensaje enviado! Te responderé pronto.';
                form.reset();
            } else {
                // Web3Forms respondió, pero rechazó el envío (clave incorrecta, etc.)
                estado.textContent = 'No se pudo enviar. Inténtalo de nuevo.';
            }

        } catch (error) {
            // Falló la conexión (sin internet, bloqueo del navegador, etc.)
            estado.textContent = 'Error de conexión. Inténtalo más tarde.';

        } finally {
            // 9) Pase lo que pase, volvemos a activar el botón
            boton.disabled = false;
        }
    });
});