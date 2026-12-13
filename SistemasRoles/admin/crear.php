<?php
// Agrega un usuario nuevo
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/validar.php';

$yo = requerirAdmin();
$datos   = ['nombre' => '', 'correo' => '', 'rol' => 'usuario', 'estado' => 'activo'];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigirPost();
    $datos    = leerDatosUsuario();
    $password = campo('password');
    $errores  = validarUsuario($datos, $password, true);

    if (!$errores) {
        try {
            $consulta = $pdo->prepare(
                'INSERT INTO usuarios (nombre, correo, password, rol, estado) VALUES (?, ?, ?, ?, ?)'
            );
            $consulta->execute([
                $datos['nombre'],
                $datos['correo'],
                password_hash($password, PASSWORD_BCRYPT), // nunca se guarda el texto plano
                $datos['rol'],
                $datos['estado'],
            ]);
            avisar('exito', 'Usuario creado.');
            redirigir('admin/index.php');
        } catch (PDOException $ex) {
            $errores[] = errorAlGuardar($ex);
        }
    }
}

$titulo    = 'Agregar usuario';
$esEdicion = false;
$soyYo     = false;
require __DIR__ . '/../includes/formulario.php';
