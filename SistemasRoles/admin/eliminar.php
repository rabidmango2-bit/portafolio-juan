<?php
// Elimina un usuario de la base de datos
require __DIR__ . '/../includes/auth.php';

$yo = requerirAdmin();
exigirPost();

$id = (int) campo('id');

if ($id === (int) $yo['id']) {
    // Regla de integridad: se valida aquí aunque el botón no se muestre
    avisar('error', 'No puedes eliminar tu propia cuenta.');
} else {
    $consulta = $pdo->prepare('DELETE FROM usuarios WHERE id = ?');
    $consulta->execute([$id]);
    if ($consulta->rowCount() > 0) {
        avisar('exito', 'Usuario eliminado.');
    } else {
        avisar('error', 'Ese usuario ya no existe.');
    }
}
redirigir('admin/index.php?pagina=' . max(1, (int) campo('pagina'))); // regresa a la misma página de la tabla
