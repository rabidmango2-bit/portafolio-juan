<?php
// Página principal del portafolio
require __DIR__ . '/PHP/sesion.php';   // sesión + $usuario, $autenticado, $esAdmin
require __DIR__ . '/PHP/datos.php';    // mis datos personales y redes
require __DIR__ . '/PHP/archivos.php'; // lista de PDF que se pueden descargar
sinCache(); // el navegador no guarda la página, así siempre ve si hay sesión o no

// Proyectos: título, imagen, descripción e id del PDF (ver PHP/archivos.php)
$proyectos = [
    ['Proyecto 1: Fundamentos de programación', 'actividad1.svg',
        'Diseño de la lógica y resolución de problemas algorítmicos. Desarrollo de scripts base implementando estructuras de control y buenas prácticas de código.',
        'fundamentos-de-programacion'],
    ['Proyecto 2: Gestión de bases de datos', 'actividad2.svg',
        'Modelado relacional y no relacional, diseño de esquemas eficientes, consultas avanzadas (SQL/NoSQL) y conexión con sistemas de información.',
        'bases-de-datos'],
    ['Proyecto 3: Desarrollo de aplicaciones web', 'actividad3.svg',
        'Creación de plataformas interactivas full-stack, integración de interfaces de usuario responsivas y arquitectura de servicios del lado del servidor.',
        'aplicaciones-web'],
    ['Proyecto 4: Calidad en el diseño de software', 'actividad4.svg',
        'Aplicación de estándares de calidad, patrones de diseño, pruebas unitarias y refactorización para garantizar software robusto, escalable y mantenible.',
        'calidad-de-software'],
];

$prefijo = ''; // el footer no necesita '../' porque index.php está en la carpeta principal
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portafolio de Juan Magdiel Quiñones Limón, estudiante de Ingeniería en Sistemas.">
    <title>Juan Magdiel Quiñones Limón | Portafolio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css?v=<?= filemtime(__DIR__ . '/CSS/style.css') ?>">

    <!-- iconos -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>


<body<?= $esAdmin ? ' class="con-admin"' : '' ?>>

    <!-- barra de arriba -->
    <header class="navbar">

        <a href="#Inicio" class="logo">JM <span>Juan Magdiel</span></a>

        <!-- botón del menú para celular -->
        <button class="hamburguesa" id="btn-menu" aria-label="Abrir menú" aria-controls="nav-menu">
            <span class="barra"></span>
            <span class="barra"></span>
            <span class="barra"></span>
        </button>

        <ul class="navmenu" id="nav-menu">
            <li><a href="#Inicio">Inicio</a></li>
            <li><a href="#SobreMi">Sobre Mi</a></li>
            <li><a href="#Actividades">Actividades</a></li>
            <li><a href="#habilidades">Habilidades</a></li>
            <li><a href="#Contacto">Contacto</a></li>
            <li>
                <?php if ($autenticado): ?>
                    <!-- con sesión: saludo y botón para salir (POST + token, igual que SistemasRoles) -->
                    <form method="post" action="PHP/logout.php" class="form-salir">
                        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
                        <button type="submit" class="btn-cuenta" title="Cerrar sesión">
                            <i class="bx bx-user"></i> Hola, <?= e(strtok($usuario['nombre'], ' ')) ?>
                            <i class="bx bx-log-out"></i>
                        </button>
                    </form>
                <?php else: ?>
                    <a href="PHP/login.php" class="btn-cuenta"><i class="bx bx-user"></i> Iniciar sesión</a>
                <?php endif; ?>
            </li>
        </ul>

    </header>

    <?php if ($esAdmin): ?>
        <!-- solo el administrador ve este botón hacia su panel -->
        <a class="btn-admin-panel" href="../SistemasRoles/admin/index.php">
            <i class="bx bx-shield-quarter"></i> Ver panel de control del administrador
        </a>
    <?php endif; ?>


    <main>

        <!-- ===== INICIO ===== -->
        <section class="inicio" id="Inicio">

            <div class="inicio-contenido">

                <p class="inicio-etiqueta">Portafolio Personal</p>

                <h1>Hola, soy <span>Juan</span></h1>

                <p class="inicio-texto">
                    Soy Juan Magdiel Quiñones Limón, estudiante de Ingeniería en Sistemas
                    y me apasiona el desarrollo web, la programación en Python y las redes.
                    Aquí comparto mis proyectos, mis habilidades y todo lo que voy
                    aprendiendo en el camino.
                </p>

                <!-- data-autenticado le dice a cv.js si abre el CV o manda al login -->
                <button type="button" class="btn-inicio" id="btn-cv" data-autenticado="<?= $autenticado ? 'true' : 'false' ?>">
                    <i class="bx <?= $autenticado ? 'bx-file' : 'bx-lock-alt' ?>"></i> CV
                </button>
                <?php if (!$autenticado): ?>
                    <small class="aviso-login">Inicia sesión para ver mi CV</small>
                <?php endif; ?>

                <div class="inicio-redes">
                    <?php require __DIR__ . '/PHP/redes.php'; ?>
                </div>
            </div>

            <div class="inicio-imagen">

                <div class="imagen-wrap">

                    <img src="imagenes/juan.jpeg" alt="Foto de Juan Magdiel Quiñones Limón">

                    <!-- laptop hecha solo con css -->
                    <div class="laptop">
                        <div class="laptop-pantalla">
                            <span class="linea l1"></span>
                            <span class="linea l2"></span>
                            <span class="linea l3"></span>
                            <span class="linea l4"></span>
                            <span class="cursor"></span>
                        </div>
                        <div class="laptop-base"></div>
                    </div>

                    <!-- iconos que flotan alrededor de la foto -->
                    <i class="bx bxl-python icono-flotante ic1"></i>
                    <i class="bx bx-chip icono-flotante ic2"></i>
                    <i class="bx bx-network-chart icono-flotante ic3"></i>
                    <i class="bx bx-code-alt icono-flotante ic4"></i>

                </div>
            </div>

        </section>


        <!-- ===== SOBRE MÍ ===== -->
        <section class="SobreMi" id="SobreMi">

            <h2 class="revelar">Sobre Mi</h2>

            <div class="sobre-grid">

                <!-- texto -->
                <div class="sobre-texto revelar" style="--retraso: 0.1s">
                    <h3>Apasionado por crear con tecnología</h3>

                    <p>
                        Soy Juan Magdiel Quiñones Limón, estudiante de Ingeniería en Sistemas.
                        Disfruto construir soluciones que funcionen: desde sitios web
                        hasta pequeñas bases de datos
                    </p>
                    <p>
                        Me gusta trabajar en equipo, resolver problemas con calma y seguir
                        aprendiendo cada día para mejorar mis proyectos.
                    </p>
                </div>

                <!-- tarjetas -->
                <div class="sobre-tarjetas">

                    <article class="tarjeta revelar" style="--retraso: 0.2s">
                        <div class="tarjeta-icono"><i class="bx bx-book-alt"></i></div>
                        <h4>Estudios</h4>
                        <p>Ingeniería en Sistemas</p>
                    </article>

                    <article class="tarjeta revelar" style="--retraso: 0.3s">
                        <div class="tarjeta-icono"><i class="bx bx-map"></i></div>
                        <h4>Ubicación</h4>
                        <p><?= e($datos['ubicacion']) ?></p>
                    </article>

                    <article class="tarjeta revelar" style="--retraso: 0.4s">
                        <div class="tarjeta-icono"><i class="bx bx-chip"></i></div>
                        <h4>Intereses</h4>
                        <p>Desarrollo web y Base De Datos</p>
                    </article>

                    <article class="tarjeta revelar" style="--retraso: 0.5s">
                        <div class="tarjeta-icono"><i class="bx bx-world"></i></div>
                        <h4>Idiomas</h4>
                        <p>Español (nativo) · Inglés (A2)</p>
                    </article>

                </div>
            </div>
        </section>


        <!-- ===== ACTIVIDADES ===== -->
        <section class="Actividades" id="Actividades">

            <h2 class="revelar">Actividades</h2>
            <p class="actividades-intro revelar" style="--retraso: 0.1s">
                Estos son algunos de los proyectos y actividades en los que he trabajado.
                <?php if (!$autenticado): ?><br><strong>Inicia sesión para descargar sus archivos.</strong><?php endif; ?>
            </p>

            <div class="actividades-grid">
                <?php foreach ($proyectos as $i => [$titulo, $imagen, $descripcion, $idArchivo]): ?>
                    <?php $disponible = archivoDisponible($idArchivo); ?>
                    <article class="act-card <?= $disponible ? '' : 'act-card--pronto' ?> revelar" style="--retraso: <?= ($i + 1) / 10 ?>s">
                        <div class="act-imagen">
                            <img src="imagenes/<?= e($imagen) ?>" alt="Imagen del <?= e($titulo) ?>" loading="lazy">
                        </div>
                        <div class="act-cuerpo">
                            <h3><?= e($titulo) ?></h3>
                            <p><?= e($descripcion) ?></p>

                            <?php if (!$disponible): ?>
                                <!-- el PDF todavía no está en la carpeta Archivos -->
                                <span class="btn-descarga btn-descarga--off" aria-disabled="true">
                                    <i class="bx bx-time-five"></i> Próximamente
                                </span>
                            <?php elseif ($autenticado): ?>
                                <a class="btn-descarga" href="PHP/descargar.php?archivo=<?= e($idArchivo) ?>">
                                    <i class="bx bx-download"></i> Descargar
                                </a>
                            <?php else: ?>
                                <!-- sin sesión: botón con candado que manda al login -->
                                <a class="btn-descarga btn-descarga--bloqueada" href="PHP/login.php" title="Inicia sesión para descargar este archivo">
                                    <i class="bx bx-lock-alt"></i> Descargar
                                </a>
                                <small class="aviso-login">Inicia sesión para descargar</small>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>


        <!-- ===== HABILIDADES ===== -->
        <section class="habilidades" id="habilidades">

            <h2 class="revelar">Habilidades</h2>
            <p class="habilidades-intro revelar" style="--retraso: 0.1s">
                Estas son las tecnologías que manejo y las cualidades que me ayudan a trabajar mejor.
            </p>

            <!-- técnicas -->
            <div class="habilidades-grupo">
                <h3 class="habilidades-subtitulo revelar">Habilidades técnicas</h3>

                <div class="habilidades-grid">

                    <div class="habilidad revelar" style="--retraso: 0.1s; --nivel: 80%">
                        <div class="habilidad-top">
                            <span><i class="bx bxl-html5"></i> HTML y CSS</span>
                            <span class="habilidad-pct">80%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.2s; --nivel: 65%">
                        <div class="habilidad-top">
                            <span><i class="bx bxl-javascript"></i> JavaScript</span>
                            <span class="habilidad-pct">65%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.3s; --nivel: 75%">
                        <div class="habilidad-top">
                            <span><i class="bx bxl-python"></i> Python</span>
                            <span class="habilidad-pct">75%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.4s; --nivel: 60%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-network-chart"></i> Redes de computadoras</span>
                            <span class="habilidad-pct">60%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.5s; --nivel: 70%">
                        <div class="habilidad-top">
                            <span><i class="bx bxl-git"></i> Git y GitHub</span>
                            <span class="habilidad-pct">70%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.6s; --nivel: 45%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-world"></i> Inglés (A2)</span>
                            <span class="habilidad-pct">45%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                </div>
            </div>

            <!-- blandas -->
            <div class="habilidades-grupo">
                <h3 class="habilidades-subtitulo revelar">Habilidades blandas</h3>

                <div class="habilidades-grid">

                    <div class="habilidad revelar" style="--retraso: 0.1s; --nivel: 90%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-group"></i> Trabajo en equipo</span>
                            <span class="habilidad-pct">90%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.2s; --nivel: 85%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-conversation"></i> Comunicación</span>
                            <span class="habilidad-pct">85%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.3s; --nivel: 80%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-bulb"></i> Resolución de problemas</span>
                            <span class="habilidad-pct">80%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.4s; --nivel: 90%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-brain"></i> Aprendizaje autónomo</span>
                            <span class="habilidad-pct">90%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.5s; --nivel: 75%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-time"></i> Gestión del tiempo</span>
                            <span class="habilidad-pct">75%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.6s; --nivel: 85%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-refresh"></i> Adaptabilidad</span>
                            <span class="habilidad-pct">85%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                </div>
            </div>

        </section>



        <!-- ===== CONTACTO ===== -->
        <section class="Contacto" id="Contacto">

            <h2 class="revelar">Contacto</h2>
            <p class="contacto-intro revelar" style="--retraso: 0.1s">
                ¿Tienes un proyecto, una duda o quieres trabajar conmigo? Escríbeme y te respondo lo antes posible.
            </p>

            <div class="contacto-grid">

                <!-- datos y redes -->
                <div class="contacto-info revelar" style="--retraso: 0.2s">

                    <ul class="contacto-lista">
                        <li>
                            <div class="contacto-icono"><i class="bx bx-map"></i></div>
                            <div>
                                <h4>Ubicación</h4>
                                <p><?= e($datos['ubicacion']) ?></p>
                            </div>
                        </li>
                        <?php if ($datos['domicilio'] !== ''): ?>
                        <li>
                            <div class="contacto-icono"><i class="bx bx-home"></i></div>
                            <div>
                                <h4>Domicilio</h4>
                                <p><?= e($datos['domicilio']) ?></p>
                            </div>
                        </li>
                        <?php endif; ?>
                        <li>
                            <div class="contacto-icono"><i class="bx bx-envelope"></i></div>
                            <div>
                                <h4>Email</h4>
                                <a href="mailto:<?= e($datos['correo']) ?>"><?= e($datos['correo']) ?></a>
                            </div>
                        </li>
                        <?php if ($datos['telefono'] !== ''): ?>
                        <li>
                            <div class="contacto-icono"><i class="bx bx-mobile-alt"></i></div>
                            <div>
                                <h4>Celular</h4>
                                <a href="tel:<?= e($datos['telefono']) ?>"><?= e($datos['telefono']) ?></a>
                            </div>
                        </li>
                        <?php endif; ?>
                    </ul>

                    <div>
                        <h4 class="contacto-redes-titulo">Sígueme</h4>
                        <div class="contacto-redes">
                            <?php require __DIR__ . '/PHP/redes.php'; ?>
                        </div>
                    </div>
                </div>

                <!-- formulario (lo envía JS/contacto.js con Web3Forms) -->
                <form class="contacto-form revelar" id="form-contacto" style="--retraso: 0.3s" novalidate>

                    <label for="cf-nombre">Nombre
                        <input type="text" id="cf-nombre" name="nombre" placeholder="Tu nombre" autocomplete="name"
                               value="<?= $autenticado ? e($usuario['nombre']) : '' ?>" required>
                    </label>

                    <label for="cf-email">Email
                        <input type="email" id="cf-email" name="email" placeholder="tucorreo@ejemplo.com" autocomplete="email"
                               value="<?= $autenticado ? e($usuario['correo']) : '' ?>" required>
                    </label>

                    <label for="cf-asunto">Asunto
                        <input type="text" id="cf-asunto" name="asunto" placeholder="¿Sobre qué quieres hablar?" required>
                    </label>

                    <label for="cf-mensaje">Mensaje
                        <textarea id="cf-mensaje" name="mensaje" rows="6" placeholder="Escribe tu mensaje aquí" required></textarea>
                    </label>

                    <button type="submit" class="btn-enviar">
                        <i class="bx bx-send"></i> Enviar
                    </button>

                    <p class="contacto-estado" id="contacto-estado" role="status"></p>
                </form>

            </div>
        </section>

    </main>

    <!-- ===== FOOTER ===== -->
    <?php require __DIR__ . '/PHP/footer.php'; ?>


    <?php if ($autenticado): ?>
    <!-- ===== VENTANA DEL CV (solo existe si hay sesión) ===== -->
    <div class="cv-modal" id="cv-modal" aria-hidden="true">
        <div class="cv-caja" role="dialog" aria-modal="true" aria-label="Curriculum Vitae">
            <div class="cv-barra">
                <h3>Mi Curriculum</h3>
                <div class="cv-acciones">
                    <a href="PHP/descargar.php?archivo=cv&amp;descargar=1" class="btn-inicio">
                        <i class="bx bx-download"></i> Descargar
                    </a>
                    <button type="button" class="cv-cerrar" id="cv-cerrar" aria-label="Cerrar">&times;</button>
                </div>
            </div>
            <iframe class="cv-visor" id="cv-visor" title="Vista previa del CV" data-src="PHP/descargar.php?archivo=cv"></iframe>
        </div>
    </div>
    <?php endif; ?>

    <script src="JS/script.js"></script>
    <script src="JS/habilidades.js"></script>
    <script src="JS/contacto.js"></script>
    <script src="JS/cv.js"></script>

</body>

</html>
