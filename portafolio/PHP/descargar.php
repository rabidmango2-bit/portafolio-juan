<?php
// Entrega los PDF, pero SOLO a usuarios con sesión iniciada.
// Uso: descargar.php?archivo=bases-de-datos
// La carpeta Archivos tiene un .htaccess que bloquea abrir los PDF directo por su URL,
// así que la única forma de obtenerlos es pasando por aquí.
require __DIR__ . '/sesion.php';
require __DIR__ . '/archivos.php';
sinCache();
header('X-Content-Type-Options: nosniff');

if (!$autenticado) {
    http_response_code(403);
    exit('Debes iniciar sesión para descargar este archivo.');
}

// Solo se aceptan los nombres de la lista (nunca una ruta escrita por el usuario)
$id = $_GET['archivo'] ?? '';
if (!is_string($id) || !isset($archivos[$id])) {
    http_response_code(404);
    exit('Archivo no encontrado.');
}

$nombre = $archivos[$id];
$ruta   = dirname(__DIR__) . '/Archivos/' . $nombre;
if (!is_readable($ruta)) {
    http_response_code(404);
    exit('El archivo solicitado todavía no está disponible.');
}

// El CV se abre dentro de la página (inline), salvo que se pida descargar; los demás se descargan
$verEnPagina = $id === 'cv' && !isset($_GET['descargar']);
header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($ruta));
header('Content-Disposition: ' . ($verEnPagina ? 'inline' : 'attachment') . '; filename="' . $nombre . '"');
readfile($ruta);
