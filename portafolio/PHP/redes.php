<?php
// Iconos de redes sociales. Se usa en el inicio, en contacto y en el footer.
require_once __DIR__ . '/datos.php';

foreach ($redes as [$nombreRed, $urlRed, $iconoRed]): ?>
    <a href="<?= e($urlRed) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($nombreRed) ?>" title="<?= e($nombreRed) ?>"><i class="bx <?= e($iconoRed) ?>"></i></a>
<?php endforeach;
