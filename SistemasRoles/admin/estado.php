<?php
// Cambia el estado de un usuario (activo / inactivo)
require __DIR__ . '/../includes/auth.php';

$yo = requerirAdmin();
exigirPost();

$id     = (int) campo('id');
$estado = campo('estado');

if (!in_array($estado, ['activo', 'inactivo'], true)) {
    avisar('error', 'Estado no válido.');
} elseif ($id === (int) $yo['id']) {
    // Regla de integridad: se valida aquí aunque el botón esté deshabilitado
    avisar('error', 'No puedes cambiar el estado de tu propia cuenta.');
} else {
    $consulta = $pdo->prepare('UPDATE usuarios SET estado = ? WHERE id = ?');
    $consulta->execute([$estado, $id]);
    avisar('exito', 'Estado actualizado a ' . $estado . '.');
}
redirigir('admin/index.php?pagina=' . max(1, (int) campo('pagina'))); // regresa a la misma página de la tabla
