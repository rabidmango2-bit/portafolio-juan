<?php
// Registro de cuentas nuevas. Se guardan en la tabla usuarios de SistemasRoles
// con rol 'usuario' y estado 'activo'; el administrador las ve en su panel.
require __DIR__ . '/sesion.php';
sinCache();

if ($autenticado) {
    header('Location: ../index.php');
    exit;
}

$errores = [];
$nombre  = '';
$correo  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim(campo('nombre'));
    $correo    = trim(campo('correo'));
    $password  = campo('password');
    $confirmar = campo('confirmar');

    // Mismas reglas que SistemasRoles/includes/validar.php
    if (!csrfValido()) {
        $errores[] = 'El formulario venció. Inténtalo otra vez.';
    }
    if ($nombre === '' || mb_strlen($nombre) > 100) {
        $errores[] = 'Escribe tu nombre completo (máximo 100 caracteres).';
    }
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 150) {
        $errores[] = 'Escribe un correo válido.';
    }
    if (mb_strlen($password) < 8 || strlen($password) > 72) { // bcrypt solo usa los primeros 72 bytes
        $errores[] = 'La contraseña debe tener entre 8 y 72 caracteres.';
    } elseif ($password !== $confirmar) {
        $errores[] = 'Las contraseñas no coinciden.';
    }

    if (!$errores) {
        try {
            $consulta = $pdo->prepare(
                "INSERT INTO usuarios (nombre, correo, password, rol, estado) VALUES (?, ?, ?, 'usuario', 'activo')"
            );
            $consulta->execute([$nombre, $correo, password_hash($password, PASSWORD_BCRYPT)]); // nunca texto plano
            header('Location: login.php?registro=exitoso');
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {      // se rompió la regla UNIQUE del correo
                $errores[] = 'Ese correo ya está registrado. Inicia sesión.';
            } else {
                error_log('Error en registro: ' . $ex->getMessage());
                $errores[] = 'No se pudo crear la cuenta. Inténtalo más tarde.';
            }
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
    <title>Crear cuenta | Portafolio Juan Magdiel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="../CSS/style.css?v=<?= filemtime(__DIR__ . '/../CSS/style.css') ?>">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body class="auth-pagina">

    <main class="auth-contenedor">
        <section class="auth-caja">
            <a class="logo auth-logo" href="../index.php">JM <span>Juan Magdiel</span></a>
            <h1 class="auth-titulo">Crear cuenta</h1>
            <p class="auth-descripcion">Regístrate para ver mi CV y descargar mis proyectos.</p>

            <?php foreach ($errores as $error): ?>
                <p class="auth-mensaje error" role="alert"><i class="bx bx-error-circle"></i> <?= e($error) ?></p>
            <?php endforeach; ?>

            <form class="auth-form" method="post" action="registro.php" novalidate>
                <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">

                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" maxlength="100"
                       value="<?= e($nombre) ?>" autocomplete="name" required autofocus>

                <label for="correo">Correo</label>
                <input type="email" id="correo" name="correo" placeholder="tucorreo@ejemplo.com" maxlength="150"
                       value="<?= e($correo) ?>" autocomplete="email" required>

                <label for="password">Contraseña</label>
                <div class="auth-password">
                    <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres" maxlength="72" autocomplete="new-password" required>
                    <button type="button" class="auth-ver" aria-controls="password" aria-pressed="false" aria-label="Mostrar contraseña"><i class="bx bx-show"></i></button>
                </div>

                <label for="confirmar">Repetir contraseña</label>
                <div class="auth-password">
                    <input type="password" id="confirmar" name="confirmar" placeholder="Repite tu contraseña" maxlength="72" autocomplete="new-password" required>
                    <button type="button" class="auth-ver" aria-controls="confirmar" aria-pressed="false" aria-label="Mostrar contraseña"><i class="bx bx-show"></i></button>
                </div>

                <button type="submit" class="btn-enviar"><i class="bx bx-user-plus"></i> Crear cuenta</button>
            </form>

            <p class="auth-pie">
                ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a><br>
                <a href="../index.php">&larr; Volver al portafolio</a>
            </p>
        </section>
    </main>

    <?php require __DIR__ . '/footer.php'; ?>

    <script src="../JS/password-toggle.js" defer></script>
</body>
</html>
