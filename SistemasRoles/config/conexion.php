<?php
// Conexión a MySQL con PDO. La usan SistemasRoles y el portafolio.
//
// Los datos de conexión se leen de VARIABLES DE ENTORNO, así ninguna contraseña
// queda escrita en el código ni se sube a GitHub:
//   - En producción (Render) se configuran en Environment > Environment Variables.
//   - En Laragon no hace falta configurar nada: si una variable no existe se usa
//     el valor por defecto de Laragon (127.0.0.1, usuario root, sin contraseña).
function entorno($nombre, $porDefecto = '')
{
    $valor = getenv($nombre);
    return ($valor === false || $valor === '') ? $porDefecto : $valor;
}

$host      = entorno('DB_HOST', '127.0.0.1');
$puerto    = entorno('DB_PORT', '3306');
$baseDatos = entorno('DB_NAME', 'ep1_usuarios');
$usuarioBD = entorno('DB_USER', 'root');
$claveBD   = entorno('DB_PASS', '');

$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // los errores SQL lanzan excepción
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // resultados como arreglo asociativo
    PDO::ATTR_EMULATE_PREPARES   => false,                  // consultas preparadas reales
];

// Las bases en la nube (TiDB Cloud) exigen conexión cifrada con TLS
if (entorno('DB_SSL') === 'true') {
    $opciones[PDO::MYSQL_ATTR_SSL_CA] = entorno('DB_SSL_CA', '/etc/ssl/certs/ca-certificates.crt');
    $opciones[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
}

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$puerto;dbname=$baseDatos;charset=utf8mb4",
        $usuarioBD,
        $claveBD,
        $opciones
    );
} catch (PDOException $e) {
    error_log('Error de conexión: ' . $e->getMessage()); // el detalle va al log, no a la pantalla
    http_response_code(500);
    exit('No se pudo conectar a la base de datos. Inténtalo más tarde.');
}
unset($claveBD); // la contraseña ya no se necesita en memoria

// true si la página se abrió con HTTPS. En Render el HTTPS lo atiende un proxy,
// que avisa con la cabecera X-Forwarded-Proto.
function esHttps()
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}
