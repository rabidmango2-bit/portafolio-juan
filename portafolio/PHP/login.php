<?php
// Inicio de sesión del portafolio (con la base de datos, ya no con localStorage)
require __DIR__ . '/sesion.php';
sinCache();

if ($autenticado) {               // si ya inició sesión no necesita ver el login
    header('Location: ../index.php');
    exit;
}

const MENSAJE_INACTIVA = 'Tu cuenta se encuentra inactiva. Contacta al administrador.';

$error  = '';
$exito  = ($_GET['registro'] ?? '') === 'exitoso' ? '¡Tu cuenta fue creada! Inicia sesión para continuar.' : '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo   = trim(campo('correo'));
    $password = campo('password');

    if (!csrfValido()) {
        $error = 'El formulario venció. Inténtalo otra vez.';
    } elseif ($correo === '' || $password === '') {
        $error = 'Escribe tu correo y tu contraseña.';
    } else {
        try {
            // Consulta preparada: el correo nunca se pega dentro del SQL
            $consulta = $pdo->prepare('SELECT id, password, estado FROM usuarios WHERE correo = ?');
            $consulta->execute([$correo]);
            $cuenta = $consulta->fetch();

            // Mismo mensaje si falla el correo o la contraseña (no da pistas)
            if (!$cuenta || !password_verify($password, $cuenta['password'])) {
                $error = 'Correo o contraseña incorrectos.';
            } elseif ($cuenta['estado'] !== 'activo') {
                $error = MENSAJE_INACTIVA; // contraseña correcta, pero no se crea la sesión
            } else {
                session_regenerate_id(true); // id de sesión nuevo (evita robo de sesión)
                unset($_SESSION['csrf']);
                $_SESSION['usuario_id'] = $cuenta['id'];
                header('Location: ../index.php');
                exit;
            }
        } catch (PDOException $ex) {
            error_log('Error en login: ' . $ex->getMessage());
            $error = 'Ocurrió un error. Inténtalo más tarde.';
        }
    }
}

$prefijo = '../';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Portafolio Juan Magdiel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="../CSS/style.css?v=<?= filemtime(__DIR__ . '/../CSS/style.css') ?>">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body class="auth-pagina">

    <main class="auth-contenedor">
        <section class="auth-caja">
            <a class="logo auth-logo" href="../index.php">JM <span>Juan Magdiel</span></a>
            <h1 class="auth-titulo">Iniciar sesión</h1>
            <p class="auth-descripcion">Entra a tu cuenta para ver mi CV y descargar mis proyectos.</p>

            <?php if ($exito): ?>
                <p class="auth-mensaje exito" role="status"><i class="bx bx-check-circle"></i> <?= e($exito) ?></p>
            <?php endif; ?>
            <?php if ($error): ?>
                <p class="auth-mensaje error" role="alert"><i class="bx bx-error-circle"></i> <?= e($error) ?></p>
            <?php endif; ?>

            <form class="auth-form" method="post" action="login.php" novalidate>
                <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">

                <label for="correo">Correo</label>
                <input type="email" id="correo" name="correo" placeholder="tucorreo@ejemplo.com"
                       value="<?= e($correo) ?>" autocomplete="username" required autofocus>

                <label for="password">Contraseña</label>
                <div class="auth-password">
                    <input type="password" id="password" name="password" placeholder="Tu contraseña" autocomplete="current-password" required>
                    <button type="button" class="auth-ver" aria-controls="password" aria-pressed="false" aria-label="Mostrar contraseña"><i class="bx bx-show"></i></button>
                </div>

                <button type="submit" class="btn-enviar"><i class="bx bx-log-in"></i> Entrar</button>
            </form>

            <p class="auth-pie">
                ¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a><br>
                <a href="../index.php">&larr; Volver al portafolio</a>
            </p>
        </section>
    </main>

    <?php require __DIR__ . '/footer.php'; ?>

    <script src="../JS/password-toggle.js" defer></script>
</body>
</html>
