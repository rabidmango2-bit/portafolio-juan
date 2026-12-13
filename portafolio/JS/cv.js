// =====================================================
// VISOR DEL CV
// Sin sesión: el botón "CV" manda al login.
// Con sesión: abre una ventana con el PDF (lo entrega PHP/descargar.php)
// y un botón para descargarlo.
// =====================================================
document.addEventListener('DOMContentLoaded', () => {
    const boton = document.getElementById('btn-cv');      // botón "CV"
    const modal = document.getElementById('cv-modal');    // ventana (solo existe si hay sesión)

    // Sin sesión: lo mandamos a iniciar sesión
    if (boton.dataset.autenticado !== 'true' || !modal) {
        boton.addEventListener('click', () => {
            window.location.href = 'PHP/login.php';
        });
        return;
    }

    const visor = document.getElementById('cv-visor');    // iframe donde se ve el PDF
    const cerrar = document.getElementById('cv-cerrar');  // botón "×"

    // Abrir: carga el PDF y muestra la ventana
    function abrir() {
        visor.src = visor.dataset.src;
        modal.classList.add('abierto');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden'; // evita scroll de la página de fondo
        cerrar.focus();
    }

    // Cerrar: oculta la ventana y descarga el PDF de memoria
    function cerrarModal() {
        modal.classList.remove('abierto');
        modal.setAttribute('aria-hidden', 'true');
        visor.removeAttribute('src');
        document.body.style.overflow = '';
        boton.focus();
    }

    boton.addEventListener('click', abrir);
    cerrar.addEventListener('click', cerrarModal);

    // Cerrar al hacer clic fuera de la caja (en el fondo oscuro)
    modal.addEventListener('click', (e) => {
        if (e.target === modal) cerrarModal();
    });

    // Cerrar con la tecla Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('abierto')) cerrarModal();
    });
});
