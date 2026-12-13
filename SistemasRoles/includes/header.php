<?php
// Encabezado de las páginas con sesión. Necesita $titulo y $yo (usuario conectado).
if (!isset($yo)) { http_response_code(404); exit; }
$aviso = $_SESSION['aviso'] ?? null;
unset($_SESSION['aviso']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?></title>
    <link rel="stylesheet" href="<?= e(url('css/estilos.css')) ?>">
</head>
<body>
<header class="barra">
    <strong>Control de usuarios</strong>
    <nav>
        <?php if ($yo['rol'] === 'admin'): ?>
            <a href="<?= e(url('admin/index.php')) ?>">Usuarios</a>
        <?php endif; ?>
        <a href="<?= e(url('perfil.php')) ?>">Mi perfil</a>
        <a href="<?= e(url('../portafolio/index.php')) ?>">Ir al portafolio</a>
        <form method="post" action="<?= e(url('logout.php')) ?>">
            <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
            <button class="enlace">Cerrar sesión</button>
        </form>
    </nav>
</header>
<main class="contenido">
    <?php if ($aviso): ?>
        <p class="aviso <?= e($aviso['tipo']) ?>" role="status"><?= e($aviso['texto']) ?></p>
    <?php endif; ?>
