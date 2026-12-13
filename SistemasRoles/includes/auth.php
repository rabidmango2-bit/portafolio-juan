<?php
// Sesión, middlewares y funciones de apoyo. Todas las páginas incluyen este archivo.
require_once __DIR__ . '/../config/conexion.php';

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'path'     => '/',
    'httponly' => true,                     // JavaScript no puede leer la cookie
    'secure'   => esHttps(),               // la cookie solo viaja por HTTPS en producción
    'samesite' => 'Lax',
]);
session_name('EP1SESION');
session_start();

/* ---------- Funciones de apoyo ---------- */

// Arma una URL interna. Funciona en localhost/ep1usuarios y en ep1usuarios.test
function url($ruta = '')
{
    $carpeta = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $carpeta = preg_replace('#/admin$#', '', rtrim($carpeta, '/'));
    return $carpeta . '/' . $ruta;
}

function redirigir($ruta)
{
    header('Location: ' . url($ruta));
    exit;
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

// Guarda un mensaje para mostrarlo en la siguiente página
function avisar($tipo, $texto)
{
    $_SESSION['aviso'] = ['tipo' => $tipo, 'texto' => $texto];
}

function rechazar($codigo, $titulo, $mensaje)
{
    http_response_code($codigo);
    require __DIR__ . '/error.php';
    exit;
}

/* ---------- Token CSRF: comprueba que el formulario salió de esta app ---------- */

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

// Para acciones que modifican datos: solo POST y con token válido
function exigirPost()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        rechazar(405, 'Método no permitido', 'Esta acción solo se puede hacer desde los botones del sistema.');
    }
    if (!csrfValido()) {
        rechazar(403, 'Formulario vencido', 'Regresa, recarga la página e inténtalo otra vez.');
    }
}

/* ---------- Sesión ---------- */

function cerrarSesion()
{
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

/* ---------- Middlewares ---------- */

// AUTENTICACIÓN: ¿quién eres?
// Consulta la base de datos en CADA petición, así que si el administrador
// desactiva, elimina o cambia de rol a alguien, aplica en su siguiente clic.
function requerirLogin()
{
    global $pdo;

    if (empty($_SESSION['usuario_id'])) {
        redirigir('login.php');
    }

    $consulta = $pdo->prepare('SELECT id, nombre, correo, rol, estado FROM usuarios WHERE id = ?');
    $consulta->execute([$_SESSION['usuario_id']]);
    $usuario = $consulta->fetch();

    if (!$usuario) {
        cerrarSesion();
        redirigir('login.php');
    }
    if ($usuario['estado'] !== 'activo') {
        cerrarSesion();
        redirigir('login.php?motivo=inactiva');
    }
    return $usuario;
}

// AUTORIZACIÓN: ¿tienes permiso?
function requerirAdmin()
{
    $usuario = requerirLogin();
    if ($usuario['rol'] !== 'admin') {
        rechazar(403, 'Acceso denegado', 'Esta sección es solo para administradores.');
    }
    return $usuario;
}
