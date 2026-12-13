<?php
// Cambia el rol de un usuario desde la lista de la tabla (usuario / admin)
require __DIR__ . '/../includes/auth.php';

$yo = requerirAdmin();
exigirPost();

$id  = (int) campo('id');
$rol = campo('rol');

if (!in_array($rol, ['admin', 'usuario'], true)) {
    avisar('error', 'Rol no válido.');
} elseif ($id === (int) $yo['id']) {
    // Regla de integridad: se valida aquí aunque la lista esté deshabilitada,
    // así el sistema nunca se queda sin administrador
    avisar('error', 'No puedes cambiar tu propio rol.');
} else {
    $consulta = $pdo->prepare('UPDATE usuarios SET rol = ? WHERE id = ?');
    $consulta->execute([$rol, $id]);
    if ($consulta->rowCount() > 0) {
        avisar('exito', 'Rol actualizado a ' . ($rol === 'admin' ? 'Administrador' : 'Usuario') . '.');
    } else {
        avisar('error', 'No hubo cambios (el usuario ya no existe o ya tenía ese rol).');
    }
}
redirigir('admin/index.php?pagina=' . max(1, (int) campo('pagina'))); // regresa a la misma página de la tabla
