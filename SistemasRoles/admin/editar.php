<?php
// Modifica un usuario existente
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/validar.php';

$yo = requerirAdmin();
$id = (int) ($_GET['id'] ?? 0);

$consulta = $pdo->prepare('SELECT id, nombre, correo, rol, estado FROM usuarios WHERE id = ?');
$consulta->execute([$id]);
$datos = $consulta->fetch();
if (!$datos) {
    avisar('error', 'Ese usuario no existe.');
    redirigir('admin/index.php');
}

$soyYo   = $id === (int) $yo['id'];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigirPost();
    $datos    = leerDatosUsuario();
    $password = campo('password');

    // Regla de integridad: en mi propia cuenta se ignoran el rol y el estado recibidos
    if ($soyYo) {
        $datos['rol']    = $yo['rol'];
        $datos['estado'] = $yo['estado'];
    }
    $errores = validarUsuario($datos, $password, false);

    if (!$errores) {
        try {
            $sql     = 'UPDATE usuarios SET nombre = ?, correo = ?, rol = ?, estado = ?';
            $valores = [$datos['nombre'], $datos['correo'], $datos['rol'], $datos['estado']];

            if ($password !== '') { // si se deja vacía, conserva la contraseña actual
                $sql      .= ', password = ?';
                $valores[] = password_hash($password, PASSWORD_BCRYPT);
            }
            $valores[] = $id;

            $pdo->prepare($sql . ' WHERE id = ?')->execute($valores);
            avisar('exito', 'Cambios guardados.');
            redirigir('admin/index.php');
        } catch (PDOException $ex) {
            $errores[] = errorAlGuardar($ex);
        }
    }
}

$titulo    = 'Editar usuario';
$esEdicion = true;
require __DIR__ . '/../includes/formulario.php';
