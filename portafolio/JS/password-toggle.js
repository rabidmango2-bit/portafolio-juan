// Botón del "ojito" para mostrar u ocultar la contraseña (login y registro).
document.querySelectorAll('.auth-ver').forEach((boton) => {
    const input = document.getElementById(boton.getAttribute('aria-controls'));
    const icono = boton.querySelector('i');

    boton.addEventListener('click', () => {
        const mostrar = input.type === 'password';         // true = hay que mostrarla
        input.type = mostrar ? 'text' : 'password';
        icono.className = mostrar ? 'bx bx-hide' : 'bx bx-show';
        boton.setAttribute('aria-pressed', String(mostrar));
        boton.setAttribute('aria-label', (mostrar ? 'Ocultar' : 'Mostrar') + ' contraseña');
        input.focus();
    });
});
