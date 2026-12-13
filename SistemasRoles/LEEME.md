# EP1: Gestión de sesiones, roles y control de usuarios

PHP + MySQL, sin librerías externas. En VS Code puedes ver esta guía con formato con `Ctrl + Shift + V`.

## 1. Instalación en Laragon

1. Copia las carpetas `SistemasRoles` y `portafolio` a `C:\laragon\www\`. Deben quedar **una junto a la otra**: `C:\laragon\www\SistemasRoles\login.php` y `C:\laragon\www\portafolio\index.php`.
2. Abre Laragon y presiona **Iniciar todo**.
3. Presiona **Base de datos**. Se abre HeidiSQL; entra con usuario `root` y sin contraseña.
4. En HeidiSQL: **Archivo > Cargar archivo SQL**, elige `database.sql` y presiona **F9**.
5. Abre en el navegador: `http://localhost/portafolio` (el portafolio) o `http://localhost/SistemasRoles` (el panel).
   Usa `localhost/...` y no `sistemasroles.test`, porque las dos carpetas comparten la sesión y se enlazan entre sí.

| Cuenta | Correo | Contraseña |
|---|---|---|
| Administrador | admin@example.com | Admin123* |
| Usuario estándar | usuario@example.com | Usuario123* |
| Inactiva | inactivo@example.com | Inactivo123* |

**Si algo falla**

- *No se pudo conectar a la base de datos*: revisa que MySQL esté iniciado y que ejecutaste `database.sql`. Si tu MySQL tiene contraseña u otro puerto, cámbialo en `config/conexion.php`.
- *La página no abre*: mira el puerto de Apache en Laragon. Si es 8080, usa `http://localhost:8080/portafolio`.

## 2. Qué hace cada archivo

| Archivo | Función |
|---|---|
| `database.sql` | Crea la base, la tabla `usuarios` y las cuentas de prueba |
| `config/conexion.php` | Conexión a MySQL con PDO |
| `includes/auth.php` | **El más importante**: sesión y middlewares |
| `includes/validar.php` | Valida los datos al crear y editar |
| `includes/header.php`, `footer.php`, `formulario.php`, `error.php` | Partes visuales compartidas |
| `login.php`, `logout.php` | Entrar y salir |
| `perfil.php` | Página del usuario estándar |
| `admin/index.php` | Tabla de usuarios |
| `admin/crear.php`, `editar.php`, `estado.php`, `eliminar.php`, `rol.php` | Las acciones del panel (`rol.php` cambia el rol desde la lista de la tabla) |
| `js/password-toggle.js` | Botón Mostrar/Ocultar contraseña |

## 3. Unión con el portafolio

- El portafolio (`../portafolio`) usa **la misma base** (`ep1_usuarios`) y **la misma sesión** (`EP1SESION`). Si inicias sesión en uno, ya estás dentro del otro.
- Las cuentas que se registran en el portafolio (`portafolio/PHP/registro.php`) entran con rol `usuario` y estado `activo`, y aparecen en este panel.
- Al entrar, el administrador va al panel y el usuario estándar va al portafolio.
- En el portafolio, el administrador ve el botón **Ver panel de control del administrador**. El panel tiene el enlace **Ir al portafolio**.
- La tabla de usuarios muestra 10 por página y el rol se cambia directo desde la lista.

## 4. Cómo funciona

**Login.** Se busca el correo, `password_verify()` compara la contraseña con el hash y luego se revisa el estado. Solo si todo está bien se guarda `usuario_id` en la sesión.

**Middlewares.** Son funciones que se ejecutan antes del contenido de la página:

- `requerirLogin()`: si no hay sesión, manda al login.
- `requerirAdmin()`: además, si el rol no es `admin`, responde 403.

**Sesión invalidada al instante.** En la sesión solo se guarda el id. El rol y el estado se leen de la base en cada petición, por eso desactivar a alguien lo saca en su siguiente clic (el punto opcional de la actividad).

**Reglas de integridad.** El administrador no puede eliminarse ni desactivarse. Se valida en el servidor, no solo en los botones. Agregué que tampoco pueda quitarse su propio rol, para que el sistema nunca se quede sin administrador.

## 5. Guion para la revisión

1. **Cifrado.** En HeidiSQL abre `ep1_usuarios` > `usuarios` > pestaña **Datos**. Las contraseñas empiezan con `$2y$10$`, que identifica a bcrypt.
2. **CRUD.** Entra como administrador. Crea un usuario, edítalo, cambia su estado y elimínalo. Actualiza HeidiSQL con F5 después de cada paso.
3. **Cuenta inactiva.** Desactiva a *Usuario de Prueba*. En una ventana de incógnito intenta entrar con esa cuenta: aparece el mensaje de cuenta inactiva. Vuelve a activarla.
4. **Acceso forzado.** En incógnito entra como usuario estándar y escribe `http://localhost/SistemasRoles/admin/index.php`. Responde 403.
5. **Punto opcional.** Con esa sesión todavía abierta, desactívala desde el administrador. En incógnito abre **Mi perfil**: lo saca al login.

## 6. Preguntas que te pueden hacer

**¿Dónde está el middleware?** En `includes/auth.php`. Cada página del panel llama a `requerirAdmin()` antes de hacer cualquier otra cosa.

**¿Cómo evitas la inyección SQL?** Con consultas preparadas: el SQL lleva `?` y los datos se envían aparte con `execute()`, así que se tratan como datos y no como código.

**¿Se puede descifrar la contraseña?** No. bcrypt es un hash, va en un solo sentido. Al iniciar sesión se comprueba si la contraseña escrita corresponde al hash guardado.

**¿Por qué dos contraseñas iguales tienen hashes distintos?** Porque bcrypt agrega un valor aleatorio (*salt*) a cada una.

**¿Por qué el mensaje de cuenta inactiva sale solo con la contraseña correcta?** Para que un extraño no pueda averiguar qué correos están registrados.

**¿Qué es el campo `csrf`?** Un código secreto por sesión. Evita que otra página envíe acciones a nombre del administrador.

**¿Qué hace el logout?** Vacía los datos de sesión, borra la cookie y destruye la sesión en el servidor.
