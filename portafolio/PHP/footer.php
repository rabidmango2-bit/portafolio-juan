<?php
// Pie de página. Se usa en index.php, login.php y registro.php.
// $prefijo vale '' en index.php y '../' en las páginas de la carpeta PHP.
require_once __DIR__ . '/datos.php';
$prefijo = $prefijo ?? '';

$enlaces = [
    'Inicio'      => 'Inicio',
    'SobreMi'     => 'Sobre Mí',
    'Actividades' => 'Actividades',
    'habilidades' => 'Habilidades',
    'Contacto'    => 'Contacto',
];
?>
<footer class="footer">

    <div class="footer-grid">

        <!-- redes sociales -->
        <div class="footer-col">
            <a href="<?= e($prefijo) ?>index.php#Inicio" class="logo">JM <span>Juan Magdiel</span></a>
            <p class="footer-texto">Sígueme en mis redes sociales.</p>
            <div class="footer-redes">
                <?php require __DIR__ . '/redes.php'; ?>
            </div>
        </div>

        <!-- menú -->
        <div class="footer-col">
            <h4>Menú</h4>
            <ul class="footer-menu">
                <?php foreach ($enlaces as $id => $texto): ?>
                    <li><a href="<?= e($prefijo) ?>index.php#<?= e($id) ?>"><?= e($texto) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- organización -->
        <div class="footer-col">
            <h4>Organización</h4>
            <?php if ($datos['institucion'] !== ''): ?>
                <p class="footer-dato"><strong>Institución:</strong> <?= e($datos['institucion']) ?></p>
            <?php endif; ?>
            <p class="footer-dato"><strong>Carrera:</strong> <?= e($datos['carrera']) ?></p>
            <?php if ($datos['cuatrimestre'] !== ''): ?>
                <p class="footer-dato"><strong>Nivel:</strong> <?= e($datos['cuatrimestre']) ?></p>
            <?php endif; ?>
            <p class="footer-dato"><strong>Ubicación:</strong> <?= e($datos['ubicacion']) ?></p>
        </div>

        <!-- correo -->
        <div class="footer-col">
            <h4>Correo</h4>
            <a class="footer-correo" href="mailto:<?= e($datos['correo']) ?>">
                <i class="bx bx-envelope"></i> <?= e($datos['correo']) ?>
            </a>
        </div>

        <!-- mapa de ubicación -->
        <div class="footer-col">
            <h4>Ubicación</h4>
            <iframe class="footer-mapa"
                title="Mapa de ubicación: <?= e($datos['mapa']) ?>"
                src="https://maps.google.com/maps?q=<?= urlencode($datos['mapa']) ?>&z=13&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

    </div>

    <!-- barra inferior: copyright, desarrollador y año (date pone el año actual) -->
    <div class="footer-copy">
        <p>Copyright &copy; <?= date('Y') ?> <?= e($datos['nombre']) ?>. Todos los derechos reservados.</p>
        <p>Desarrollado por <strong>Juan Magdiel</strong></p>
    </div>

</footer>
