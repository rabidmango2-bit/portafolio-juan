<?php
// Entrada: manda a cada quien a su página según el rol.
// Administrador -> panel de usuarios. Usuario estándar -> el portafolio (su página de bienvenida).
require __DIR__ . '/includes/auth.php';

$yo = requerirLogin();
redirigir($yo['rol'] === 'admin' ? 'admin/index.php' : '../portafolio/index.php');
