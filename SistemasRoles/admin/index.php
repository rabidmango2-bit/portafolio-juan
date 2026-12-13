<?php
// RUTA DE ADMINISTRADOR: tabla de usuarios
require __DIR__ . '/../includes/auth.php';

$yo = requerirAdmin();

// Paginación: 10 usuarios por página
$porPagina = 10;
$total     = (int) $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
$paginas   = max(1, (int) ceil($total / $porPagina));
$pagina    = min(max(1, (int) ($_GET['pagina'] ?? 1)), $paginas); // siempre entre 1 y el total

$consulta = $pdo->prepare('SELECT id, nombre, correo, rol, estado FROM usuarios ORDER BY id LIMIT ? OFFSET ?');
$consulta->bindValue(1, $porPagina, PDO::PARAM_INT);
$consulta->bindValue(2, ($pagina - 1) * $porPagina, PDO::PARAM_INT);
$consulta->execute();
$usuarios = $consulta->fetchAll();

$titulo = 'Usuarios';
require __DIR__ . '/../includes/header.php';
?>
<div class="cabecera">
    <h1>Usuarios</h1>
    <a class="boton" href="crear.php">Agregar usuario</a>
</div>

<div class="tarjeta tabla">
<table>
    <thead>
        <tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Acciones</th></tr>
    </thead>
    <tbody>
    <?php foreach ($usuarios as $u): ?>
        <?php
        $soyYo  = (int) $u['id'] === (int) $yo['id'];
        $activo = $u['estado'] === 'activo';
        ?>
        <tr>
            <td><?= e($u['id']) ?></td>
            <td><?= e($u['nombre']) ?><?= $soyYo ? ' <small>(tú)</small>' : '' ?></td>
            <td><?= e($u['correo']) ?></td>
            <td>
                <!-- cambiar el rol directo desde la tabla: al elegir otra opción se envía solo -->
                <form method="post" action="rol.php">
                    <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
                    <input type="hidden" name="id" value="<?= e($u['id']) ?>">
                    <input type="hidden" name="pagina" value="<?= $pagina ?>">
                    <select name="rol" class="selector-rol" aria-label="Rol de <?= e($u['nombre']) ?>" <?= $soyYo ? 'disabled title="No puedes cambiar tu propio rol"' : '' ?>>
                        <option value="usuario" <?= $u['rol'] === 'usuario' ? 'selected' : '' ?>>Usuario</option>
                        <option value="admin" <?= $u['rol'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                    </select>
                    <noscript><button class="boton claro">Guardar</button></noscript>
                </form>
            </td>
            <td>
                <form method="post" action="estado.php">
                    <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
                    <input type="hidden" name="id" value="<?= e($u['id']) ?>">
                    <input type="hidden" name="pagina" value="<?= $pagina ?>">
                    <input type="hidden" name="estado" value="<?= $activo ? 'inactivo' : 'activo' ?>">
                    <button class="interruptor <?= $activo ? 'encendido' : '' ?>" <?= $soyYo ? 'disabled' : '' ?>
                            title="<?= $soyYo ? 'No puedes desactivar tu propia cuenta' : ($activo ? 'Desactivar' : 'Activar') ?>">
                        <span class="riel"></span><?= $activo ? 'Activo' : 'Inactivo' ?>
                    </button>
                </form>
            </td>
            <td class="acciones">
                <a class="boton claro" href="editar.php?id=<?= e($u['id']) ?>">Editar</a>
                <?php if (!$soyYo): ?>
                    <form method="post" action="eliminar.php" class="eliminar" data-nombre="<?= e($u['nombre']) ?>">
                        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
                        <input type="hidden" name="id" value="<?= e($u['id']) ?>">
                        <input type="hidden" name="pagina" value="<?= $pagina ?>">
                        <button class="boton peligro">Eliminar</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php if ($paginas > 1): ?>
<nav class="paginacion" aria-label="Páginas">
    <?php if ($pagina > 1): ?>
        <a class="boton claro" href="?pagina=<?= $pagina - 1 ?>">&larr; Anterior</a>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $paginas; $i++): ?>
        <a class="boton <?= $i === $pagina ? '' : 'claro' ?>" href="?pagina=<?= $i ?>" <?= $i === $pagina ? 'aria-current="page"' : '' ?>><?= $i ?></a>
    <?php endfor; ?>
    <?php if ($pagina < $paginas): ?>
        <a class="boton claro" href="?pagina=<?= $pagina + 1 ?>">Siguiente &rarr;</a>
    <?php endif; ?>
</nav>
<?php endif; ?>
<p class="total"><?= $total ?> usuario<?= $total === 1 ? '' : 's' ?> en total · página <?= $pagina ?> de <?= $paginas ?></p>

<script>
// Al cambiar el rol en la lista, se guarda solo
document.querySelectorAll('.selector-rol').forEach(function (lista) {
    lista.addEventListener('change', function () { lista.form.submit(); });
});

// Pide confirmación antes de enviar el formulario de eliminar
document.querySelectorAll('.eliminar').forEach(function (formulario) {
    formulario.addEventListener('submit', function (evento) {
        if (!confirm('¿Eliminar a ' + formulario.dataset.nombre + '? Esta acción no se puede deshacer.')) {
            evento.preventDefault();
        }
    });
});
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
