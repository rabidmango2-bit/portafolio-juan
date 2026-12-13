<?php
// Sesión del portafolio. Todas las páginas del portafolio incluyen este archivo.
// Usa la MISMA sesión que SistemasRoles (mismo nombre y misma cookie), así que
// si inicias sesión en uno ya estás dentro del otro.
require_once __DIR__ . '/conexion.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'path'     => '/',                     // la cookie sirve para /portafolio y /SistemasRoles
        'httponly' => true,                    // JavaScript no puede leer la cookie
        'secure'   => esHttps(),               // la cookie solo viaja por HTTPS en producción
        'samesite' => 'Lax',
    ]);
    session_name('EP1SESION'); // igual que en SistemasRoles/includes/auth.php
    session_start();
}

// Escapa texto antes de mostrarlo en HTML (evita ataques XSS)
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// Lee un campo de texto enviado por POST
function campo($nombre)
{
    return isset($_POST[$nombre]) && is_string($_POST[$nombre]) ? $_POST[$nombre] : '';
}

// Token CSRF: comprueba que el formulario salió de esta página.
// Usa la misma clave de sesión ('csrf') que SistemasRoles.
function tokenCsrf()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfValido()
{
    return hash_equals(tokenCsrf(), campo('csrf'));
}

// Le dice al navegador que no guarde la página, así siempre ve si hay sesión o no
function sinCache()
{
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

// Busca en la base al usuario de la sesión EN CADA PETICIÓN.
// Si el administrador lo desactiva o lo elimina, pierde la sesión en su siguiente clic.
function usuarioActual()
{
    global $pdo;

    if (empty($_SESSION['usuario_id'])) {
        return null;
    }
    $consulta = $pdo->prepare('SELECT id, nombre, correo, rol, estado FROM usuarios WHERE id = ?');
    $consulta->execute([$_SESSION['usuario_id']]);
    $u = $consulta->fetch();

    if (!$u || $u['estado'] !== 'activo') {
        unset($_SESSION['usuario_id']); // lo saca, pero conserva la sesión para el mensaje
        return null;
    }
    return $u;
}

$usuario     = usuarioActual();
$autenticado = $usuario !== null;
$esAdmin     = $autenticado && $usuario['rol'] === 'admin';
