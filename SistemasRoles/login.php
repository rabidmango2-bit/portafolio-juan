<?php
// RUTA PÚBLICA: inicio de sesión
require __DIR__ . '/includes/auth.php';

const MENSAJE_INACTIVA = 'Tu cuenta se encuentra inactiva. Contacta al administrador.';

if (!empty($_SESSION['usuario_id'])) {
    redirigir('index.php');
}

$error  = ($_GET['motivo'] ?? '') === 'inactiva' ? MENSAJE_INACTIVA : '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim(campo('correo'));

    if (!csrfValido()) {
        $error = 'El formulario venció. Inténtalo otra vez.';
    } else {
        // Consulta parametrizada: el correo nunca se concatena al SQL
        $consulta = $pdo->prepare('SELECT id, password, estado FROM usuarios WHERE correo = ?');
        $consulta->execute([$correo]);
        $usuario = $consulta->fetch();

        if (!$usuario || !password_verify(campo('password'), $usuario['password'])) {
            $error = 'Correo o contraseña incorrectos.';
        } elseif ($usuario['estado'] !== 'activo') {
            $error = MENSAJE_INACTIVA; // contraseña correcta, pero no se crea la sesión
        } else {
            session_regenerate_id(true); // id de sesión nuevo (evita fijación de sesión)
            unset($_SESSION['csrf']);
            $_SESSION['usuario_id'] = $usuario['id'];
            redirigir('index.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="<?= e(url('css/estilos.css')) ?>">
</head>
<body class="centrado">
    <main class="tarjeta angosta">
        <h1>Iniciar sesión</h1>
        <?php if ($error): ?>
            <p class="aviso error" role="alert"><?= e($error) ?></p>
        <?php endif; ?>
        <form method="post" action="<?= e(url('login.php')) ?>">
            <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
            <label for="correo">Correo electrónico</label>
            <input id="correo" name="correo" type="email" value="<?= e($correo) ?>" required autofocus autocomplete="username">
            <label for="password">Contraseña</label>
            <div class="campo-password">
                <input id="password" name="password" type="password" required autocomplete="current-password">
                <button type="button" class="boton claro ver-password" aria-controls="password" aria-pressed="false">Mostrar</button>
            </div>
            <button class="boton ancho">Entrar</button>
        </form>
        <p class="pie-login">
            ¿No tienes cuenta? <a href="<?= e(url('../portafolio/PHP/registro.php')) ?>">Regístrate en el portafolio</a><br>
            <a href="<?= e(url('../portafolio/index.php')) ?>">&larr; Volver al portafolio</a>
        </p>
    </main>
    <script src="<?= e(url('js/password-toggle.js')) ?>"></script>
</body>
</html>
