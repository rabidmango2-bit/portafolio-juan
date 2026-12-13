<?php
// RUTA DE USUARIO: cualquier persona con sesión activa
require __DIR__ . '/includes/auth.php';

$yo = requerirLogin();
$titulo = 'Mi perfil';
require __DIR__ . '/includes/header.php';
?>
<section class="tarjeta">
    <h1>Hola, <?= e($yo['nombre']) ?></h1>
    <dl>
        <dt>Correo</dt><dd><?= e($yo['correo']) ?></dd>
        <dt>Rol</dt><dd><?= $yo['rol'] === 'admin' ? 'Administrador' : 'Usuario estándar' ?></dd>
        <dt>Estado</dt><dd><?= e(ucfirst($yo['estado'])) ?></dd>
    </dl>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
