<?php
require __DIR__ . '/includes/auth.php';

requerirLogin();
exigirPost();
cerrarSesion();
redirigir('login.php');
