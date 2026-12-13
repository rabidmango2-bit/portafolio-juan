<?php
// El portafolio usa LA MISMA conexión que SistemasRoles (misma base ep1_usuarios),
// así una cuenta creada aquí también aparece en el panel del administrador.
// Los datos se leen de variables de entorno: ver SistemasRoles/config/conexion.php
require_once __DIR__ . '/../../SistemasRoles/config/conexion.php';
