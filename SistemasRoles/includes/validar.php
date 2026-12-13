<?php
// Funciones compartidas por crear.php y editar.php

function leerDatosUsuario()
{
    return [
        'nombre' => trim(campo('nombre')),
        'correo' => trim(campo('correo')),
        'rol'    => campo('rol'),
        'estado' => campo('estado'),
    ];
}

function validarUsuario($datos, $password, $passwordObligatoria)
{
    $errores = [];
    if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 100) {
        $errores[] = 'Escribe el nombre completo (máximo 100 caracteres).';
    }
    if (!filter_var($datos['correo'], FILTER_VALIDATE_EMAIL) || strlen($datos['correo']) > 150) {
        $errores[] = 'Escribe un correo válido.';
    }
    // bcrypt solo toma en cuenta los primeros 72 bytes
    if (($passwordObligatoria || $password !== '') && (mb_strlen($password) < 8 || strlen($password) > 72)) {
        $errores[] = 'La contraseña debe tener entre 8 y 72 caracteres.';
    }
    if (!in_array($datos['rol'], ['admin', 'usuario'], true)) {
        $errores[] = 'Rol no válido.';
    }
    if (!in_array($datos['estado'], ['activo', 'inactivo'], true)) {
        $errores[] = 'Estado no válido.';
    }
    return $errores;
}

// 23000 = se violó una restricción; aquí, la regla UNIQUE del correo
function errorAlGuardar(PDOException $ex)
{
    if ($ex->getCode() === '23000') {
        return 'Ese correo ya está registrado.';
    }
    error_log($ex->getMessage());
    return 'No se pudo guardar. Inténtalo otra vez.';
}
