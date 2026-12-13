# Portafolio de Juan Magdiel Quiñones Limón

Portafolio personal con conexión a base de datos. Los visitantes pueden **registrarse e iniciar sesión** para ver el CV y descargar los proyectos, y el **administrador** gestiona a los usuarios desde un panel con roles.

**Sitio publicado:** https://TU-SERVICIO.onrender.com  <!-- cambia esta línea por tu URL de Render -->

## Tecnologías (stack)

| Capa | Tecnología |
|---|---|
| Frontend | HTML5, CSS3, JavaScript (sin frameworks), Boxicons |
| Backend | PHP 8.3 con PDO |
| Base de datos | MySQL 8 (local: Laragon · producción: TiDB Cloud, compatible con MySQL) |
| Servidor | Apache 2.4 (imagen oficial `php:8.3-apache`) |
| Despliegue | Docker en Render (HTTPS incluido) |

## Funciones

- Registro, inicio y cierre de sesión con contraseñas cifradas con **bcrypt**.
- Dos roles: **admin** y **usuario**. El usuario estándar no puede entrar al panel (responde 403).
- Panel del administrador: crear, editar, eliminar, cambiar estado y cambiar rol, con paginación.
- Las cuentas **inactivas** no pueden iniciar sesión y pierden la sesión abierta.
- El CV y los PDF de proyectos solo se descargan con sesión iniciada (`portafolio/PHP/descargar.php`).
- Consultas preparadas (sin inyección SQL), token CSRF en todos los formularios y escape de HTML.
- Formulario de contacto con Web3Forms.

## Estructura

```
├── index.php              Redirige al portafolio
├── portafolio/            Sitio público (index.php, PHP/, CSS/, JS/, imagenes/, Archivos/)
├── SistemasRoles/         Login del panel, panel de administración y conexión a la base
│   ├── config/conexion.php   Conexión: lee las variables de entorno
│   └── database.sql          Script para crear la base y la tabla usuarios
├── Dockerfile             Imagen de producción (PHP 8.3 + Apache)
├── render.yaml            Configuración de Render (opcional, modo Blueprint)
├── composer.json          Versión de PHP y extensiones requeridas
└── .env.example           Lista de variables de entorno (sin datos reales)
```

## Requisitos

- PHP 8.1 o superior con las extensiones `pdo`, `pdo_mysql` y `mbstring` (ver `composer.json`).
- MySQL 8 o compatible.
- No usa librerías externas, así que no hace falta `composer install`.

## Ejecutar en local (Laragon)

1. Copia la carpeta del proyecto en `C:\laragon\www\` e inicia Laragon.
2. Ejecuta `SistemasRoles/database.sql` en HeidiSQL.
3. Abre `http://localhost/<carpeta>/portafolio`.

En local no hace falta configurar variables: si no existen, se usan los valores de Laragon (`127.0.0.1`, usuario `root`, sin contraseña).

## Variables de entorno

Las credenciales **no están en el código**. Se leen en `SistemasRoles/config/conexion.php`:

| Variable | Ejemplo | Para qué sirve |
|---|---|---|
| `DB_HOST` | `gateway01.us-east-1.prod.aws.tidbcloud.com` | Servidor de la base |
| `DB_PORT` | `4000` | Puerto (TiDB usa 4000, MySQL local 3306) |
| `DB_NAME` | `ep1_usuarios` | Nombre de la base |
| `DB_USER` | `xxxxxxxx.root` | Usuario |
| `DB_PASS` | *(secreto)* | Contraseña |
| `DB_SSL` | `true` | Conexión cifrada (obligatoria en TiDB Cloud) |

## Despliegue en Render

1. Crea la base en **TiDB Cloud** (plan Starter gratuito) y ejecuta `SistemasRoles/database.sql` en su SQL Editor.
2. En **Render**: *New > Web Service*, elige este repositorio, lenguaje **Docker** y plan **Free**.
3. En *Environment Variables* captura las variables de la tabla anterior.
4. *Create Web Service*. Render construye la imagen con el `Dockerfile` y publica el sitio con HTTPS.

Cada `git push` a la rama `main` vuelve a publicar el sitio automáticamente.

> El plan gratuito de Render apaga el servicio tras 15 minutos sin visitas; la siguiente visita tarda alrededor de un minuto en cargar.

## Cuentas de prueba

`database.sql` crea tres cuentas de prueba (`admin@example.com`, `usuario@example.com`, `inactivo@example.com`). **En producción cambia la contraseña del administrador** desde *Panel > Editar* justo después de publicar.

## Autor

Juan Magdiel Quiñones Limón · Ingeniería en Sistemas · Universidad Politécnica del Valle de Évora (UPVE) · rabidmango2@gmail.com
