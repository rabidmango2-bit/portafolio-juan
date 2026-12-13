<?php
// Lista de los ÚNICOS archivos que se pueden descargar: nombre en la URL => archivo en la carpeta Archivos.
// Para activar el botón "Descargar" de un proyecto, pon su PDF en Archivos/ con el nombre exacto de aquí.
$archivos = [
    'cv'                          => 'CV_Juan_Magdiel.pdf',
    'fundamentos-de-programacion' => 'FundamentosDeProgramacion.pdf',
    'bases-de-datos'              => 'BasesDeDatos.pdf',
    'aplicaciones-web'            => 'AplicacionesWeb.pdf',
    'calidad-de-software'         => 'CalidadDeSoftware.pdf',
];

// true si el PDF ya está en la carpeta Archivos
function archivoDisponible($id)
{
    global $archivos;
    return isset($archivos[$id]) && is_readable(dirname(__DIR__) . '/Archivos/' . $archivos[$id]);
}
