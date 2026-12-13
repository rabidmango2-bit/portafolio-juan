// Botón para mostrar u ocultar la contraseña (login y formulario de usuarios)
document.querySelectorAll('.ver-password').forEach(function (boton) {
    var input = document.getElementById(boton.getAttribute('aria-controls'));

    boton.addEventListener('click', function () {
        var mostrar = input.type === 'password';
        input.type = mostrar ? 'text' : 'password';
        boton.textContent = mostrar ? 'Ocultar' : 'Mostrar';
        boton.setAttribute('aria-pressed', String(mostrar));
        input.focus();
    });
});
