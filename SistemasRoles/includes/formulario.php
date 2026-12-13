<?php
// Formulario compartido por crear.php y editar.php
if (!isset($yo)) { http_response_code(404); exit; }
require __DIR__ . '/header.php';
?>
<section class="tarjeta angosta">
    <h1><?= e($titulo) ?></h1>
    <?php foreach ($errores as $error): ?>
        <p class="aviso error" role="alert"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">

        <label for="nombre">Nombre completo</label>
        <input id="nombre" name="nombre" maxlength="100" value="<?= e($datos['nombre']) ?>" required>

        <label for="correo">Correo electrónico</label>
        <input id="correo" name="correo" type="email" maxlength="150" value="<?= e($datos['correo']) ?>" required autocomplete="off">

        <label for="password"><?= $esEdicion ? 'Nueva contraseña' : 'Contraseña' ?></label>
        <div class="campo-password">
            <input id="password" name="password" type="password" minlength="8" maxlength="72"
                   autocomplete="new-password" <?= $esEdicion ? '' : 'required' ?>>
            <button type="button" class="boton claro ver-password" aria-controls="password" aria-pressed="false">Mostrar</button>
        </div>
        <small><?= $esEdicion ? 'Déjala vacía para conservar la actual.' : 'Mínimo 8 caracteres.' ?></small>

        <label for="rol">Rol</label>
        <select id="rol" name="rol" <?= $soyYo ? 'disabled' : '' ?>>
            <option value="usuario" <?= $datos['rol'] === 'usuario' ? 'selected' : '' ?>>Usuario</option>
            <option value="admin" <?= $datos['rol'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
        </select>

        <label for="estado">Estado</label>
        <select id="estado" name="estado" <?= $soyYo ? 'disabled' : '' ?>>
            <option value="activo" <?= $datos['estado'] === 'activo' ? 'selected' : '' ?>>Activo</option>
            <option value="inactivo" <?= $datos['estado'] === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
        </select>
        <?php if ($soyYo): ?>
            <small>No puedes cambiar tu propio rol ni tu estado.</small>
        <?php endif; ?>

        <div class="acciones pie">
            <button class="boton">Guardar</button>
            <a class="boton claro" href="index.php">Cancelar</a>
        </div>
    </form>
</section>
<script src="<?= e(url('js/password-toggle.js')) ?>"></script>
<?php require __DIR__ . '/footer.php'; ?>
