<?php if (!isset($codigo)) { http_response_code(404); exit; } ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($codigo . ' ' . $titulo) ?></title>
    <link rel="stylesheet" href="<?= e(url('css/estilos.css')) ?>">
</head>
<body class="centrado">
    <main class="tarjeta angosta">
        <p class="codigo"><?= e($codigo) ?></p>
        <h1><?= e($titulo) ?></h1>
        <p><?= e($mensaje) ?></p>
        <a class="boton" href="<?= e(url('index.php')) ?>">Volver al inicio</a>
        <a class="boton claro" href="<?= e(url('../portafolio/index.php')) ?>">Ir al portafolio</a>
    </main>
</body>
</html>
