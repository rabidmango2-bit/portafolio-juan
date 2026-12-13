<?php
// Cierra la sesión (la misma que usa SistemasRoles) y regresa al portafolio.
// Solo funciona por POST y con token CSRF, para que otra página no pueda cerrarte la sesión.
require __DIR__ . '/sesion.php';
sinCache();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfValido()) {
    $_SESSION = [];                               // 1. vacía los datos
    $c = session_get_cookie_params();
    setcookie(session_name(), '', [               // 2. borra la cookie del navegador
        'expires'  => time() - 3600,
        'path'     => $c['path'],
        'httponly' => true,
        'secure'   => $c['secure'],
        'samesite' => 'Lax',
    ]);
    session_destroy();                            // 3. elimina la sesión en el servidor
}

header('Location: ../index.php');
exit;
