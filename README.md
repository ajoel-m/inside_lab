# Sala Aislada

**Intranet de control e investigación · Control and investigation intranet**

[Español](#español) · [English](#english)

## Español

### La historia

Eres **Andrea Pachas**, operadora de recepción de Sala Aislada. Al comenzar tu turno encuentras un reporte inquietante: una sala cerrada registró actividad nocturna bajo la cuenta de alguien que debía estar ausente. No consta una explicación oficial y otras anotaciones sugieren sesiones o identificadores duplicados. Los registros parecen rutinarios, pero sus fechas y referencias no terminan de coincidir.

Solo dispones de tu cuenta habitual de operadora, sin privilegios administrativos. Empieza por los reportes públicos, reconstruye la cronología y registra las inconsistencias. No basta con encontrar una referencia: debes respaldar tus conclusiones con evidencia y distinguir lo que sabes de lo que todavía no puedes verificar.

### El reto

- Relacionar los reportes públicos accesibles a Andrea y formular una hipótesis sobre la actividad nocturna.
- Identificar qué evidencias requieren permisos administrativos, sin asumir que conocer un nombre permite acceder a ellas.
- Examinar sesiones, cookies, autenticación, roles y validaciones del servidor.
- Comprobar que las consultas preparadas y los controles de acceso resisten entradas manipuladas.
- Documentar hallazgos y correcciones sin alterar las evidencias iniciales.

**Solo para un laboratorio local y autorizado.** No pruebes estas técnicas contra servicios ajenos ni publiques el entorno con las credenciales de ejemplo. El README no revela la solución del caso.

### Tecnología y estructura

PHP **8.4.28**, MariaDB, PDO, HTML, JavaScript y Bootstrap **5.3.3**, con estilo oscuro de consola de control. Las vistas HTML consumen una API PHP; no se requiere Composer, npm ni un framework.

```text
config/          Conexión PDO y configuración de sesiones
src/             Entidades, repositorios, validaciones y autorización
public/
  login.html     Inicio de sesión
  reportes.html  Consulta y creación de reportes
  admin_panel.html  Auditoría administrativa
  api/           Endpoints PHP, incluido csrf.php
  assets/        CSS y módulos JavaScript
sql/             Esquema, datos iniciales y plantilla de privilegios
logs/            Directorio previsto para logs privados
```

### Preparación local

Con Docker y Docker Compose puedes levantar o reiniciar todo el laboratorio (PHP + MariaDB aislada) en un solo comando:

```sh
bash scripts/reset.sh
```

La aplicación queda disponible únicamente en `http://127.0.0.1:8080/login.html` y MariaDB permanece sin puerto publicado.

Si prefieres una instalación manual sin Docker, necesitas PHP CLI con `pdo_mysql`, `mbstring` y sesiones, MariaDB disponible y un navegador moderno. Bootstrap se descarga de un CDN: la apariencia completa requiere acceso a ese recurso.

**1. Inicializa una base aislada.** Desde la raíz del proyecto, abre el cliente con una cuenta administrativa autorizada; adapta `root` a tu instalación:

```sh
mariadb -u root -p
```

Dentro del cliente, únicamente para una base nueva:

```sql
SET time_zone = '+00:00';
SOURCE sql/schema.sql;
SOURCE sql/seed.sql;
```

Los scripts usan la base **`inside_lab`**. No los vuelvas a importar sobre una base con datos que quieras conservar: las tablas y los identificadores iniciales pueden entrar en conflicto. UTC hace reproducible la interpretación temporal del seed nuevo; no convierte datos que ya existan.

**2. Crea la cuenta de la aplicación.** En la misma sesión administrativa, reemplaza la contraseña de ejemplo por una contraseña local propia antes de ejecutar:

```sql
CREATE USER 'app_php'@'localhost' IDENTIFIED BY 'REPLACE_WITH_A_LOCAL_PASSWORD';
GRANT SELECT, INSERT, UPDATE, DELETE ON inside_lab.* TO 'app_php'@'localhost';
SHOW GRANTS FOR 'app_php'@'localhost';
EXIT;
```

Este ejemplo supone PHP y MariaDB en el mismo equipo. `sql/creacion.sql` es una plantilla: no la ejecutes sin adaptar usuario, host y contraseña. La aplicación no debe conectarse como administrador.

**3. Configura el entorno del proceso PHP.** En Bash o Zsh, desde la raíz del proyecto:

```sh
export DB_HOST=localhost
export DB_NAME=inside_lab
export DB_USER=app_php
printf 'DB_PASSWORD: '
read -r -s DB_PASSWORD
printf '\n'
export DB_PASSWORD
export APP_TIMEZONE=UTC
unset APP_HTTPS
php -d display_errors=0 -S 127.0.0.1:8000 -t public
```

Introduce la contraseña de la cuenta SQL, no la del usuario de la intranet. `.env.local` **no se carga automáticamente**. No guardes secretos reales en Git; si ya se publicaron, retirarlos del archivo no elimina su exposición histórica.

**4. Abre** [http://127.0.0.1:8000/login.html](http://127.0.0.1:8000/login.html). Detén el servidor con `Ctrl+C`.

El servidor integrado es solo para desarrollo. Sirve exclusivamente `public/`, nunca la raíz del repositorio. En un despliegue HTTPS configura `APP_HTTPS=1`, mantén los logs fuera del acceso público y no muestres errores internos al cliente.

### Tu acceso inicial

| Personaje | Correo | Contraseña del seed actual |
|---|---|---|
| Andrea Pachas · usuaria | `andrea.pachas@salacontrol.local` | `password` |

El nombre del personaje cambió; se conserva su correo original para no modificar la credencial de acceso. Solo Andrea mantiene `password` como entrada pública del laboratorio. Todas las contraseñas del seed se almacenan como hashes; las demás cuentas tienen contraseñas aleatorias diferentes que no se publican aquí.

**Para quien prepara el laboratorio:** conserva las demás credenciales por separado o instala hashes propios antes de realizar pruebas administrativas. Los hashes no permiten recuperar las contraseñas. Estos cambios en `seed.sql` solo afectan nuevas cargas: no actualizan una base ya poblada. No uses estas cuentas fuera del laboratorio.

### Uso y reglas

- **Login:** introduce correo y contraseña; el navegador gestiona la cookie de sesión.
- **Reportes:** busca por parte del título o código y crea entradas con código, título, detalle y reserva. El autor se obtiene de la sesión, no del formulario.
- **Visibilidad:** usuarios comunes ven solo reportes públicos. Los reservados son exclusivos del administrador, incluso si los creó un usuario común.
- **Auditoría:** entra con el rol administrador. El filtro de acción exige el texto completo exacto de la acción; no funciona como búsqueda parcial.
- **Hasta la fecha:** es opcional e incluye todo el día seleccionado. Vacío muestra todo el historial permitido, sin límite temporal.
- **Hora:** la conexión SQL y las fechas mostradas usan UTC. `APP_TIMEZONE` define el día del filtro y su límite se convierte a UTC. Cambiarlo, por ejemplo a `America/Lima`, no convierte la hora mostrada ni migra las fechas históricas.
- **Sesiones:** caducan tras 10 minutos de inactividad o, como máximo, 2 horas desde el login. Los límites se comprueban en el servidor.
- **Intentos de acceso:** 5 fallos por cuenta existente en una ventana de 5 minutos activan una pausa de 5 minutos desde el quinto fallo. El siguiente intento devuelve 429 con `Retry-After`; una cookie nueva no reinicia el contador. Un login correcto lo limpia.
- **Salir:** utiliza «Cerrar sesión»; cerrar únicamente la pestaña no equivale al logout.

JavaScript obtiene un token desde `api/csrf.php` y lo envía como `X-CSRF-Token` en las acciones POST. PHP verifica el token, la sesión y el permiso correspondiente. No necesitas copiar tokens manualmente. Si una pestaña conserva un token anterior después de otro login, recarga la página; las acciones fallidas no se repiten automáticamente.

### Logs y almacenamiento local

PHP crea `logs/` y `logs/php_error.log` si faltan, con permisos privados (0700 para directorio y 0600 para archivo). El usuario del proceso PHP necesita permiso para crearlos/escribirlos. `.env.local` no se crea ni se carga automáticamente. `APP_LOG_FILE` permite elegir otro archivo privado fuera de `public/`.

El limitador usa un archivo JSON pequeño, protegido con bloqueo de archivo y claves hash del identificador canónico de las cuentas existentes, en un directorio privado temporal por instalación. No guarda contraseñas ni correos en claro. La cuenta se busca antes de tomar el bloqueo; los correos inexistentes reciben un 401 genérico tras una comprobación de contraseña ficticia, pero no generan entradas. Así no pueden llenar el archivo inventando correos. `APP_LOGIN_RATE_FILE` permite elegir un archivo persistente privado; su directorio debe ser exclusivo de la aplicación. Los registros vencidos se eliminan al procesar intentos y el almacenamiento admite hasta 1000 cuentas activas. Si el almacenamiento falla o se llena, el login falla de forma controlada, sin saltarse el límite. Está pensado para una sola máquina con sistema de archivos local: el bloqueo serializa la verificación de contraseñas de cuentas existentes y no es un limitador distribuido. Reiniciar el proceso PHP conserva el contador mientras exista el archivo; eliminarlo o perder el almacenamiento temporal lo reinicia.

El seed incluye una entrega de turno pública que permite empezar a comparar horarios y contexto operativo desde el panel de Andrea. Es una pista, no una prueba de culpabilidad. No se modifica una base ya importada.

### Alcance actual (versión CTF)

Esta es la **variante educativa vulnerable** del laboratorio (`ctf-lab`), diseñada para investigar el incidente paso a paso desde la cuenta de Andrea hasta administración y ejecución controlada dentro del contenedor. La referencia segura original se conserva en la rama `main`.

- [Pistas progresivas](docs/pistas.md)
- [Solución y mitigación](docs/solucion.md)

---

## English

### The story

You are **Andrea Pachas**, a reception operator at Sala Aislada. At the start of your shift, you find a disturbing report: a closed room recorded nighttime activity under the account of someone who was supposed to be absent. There is no official explanation, and other entries suggest duplicated sessions or identifiers. The records look routine, but their dates and references do not quite align.

You only have your regular operator account, without administrative privileges. Start with public reports, reconstruct the timeline, and record inconsistencies. Finding a reference is not enough: support your conclusions with evidence and distinguish what you know from what you cannot yet verify.

### The challenge

- Correlate the public reports accessible to Andrea and develop a hypothesis about the nighttime activity.
- Identify which evidence requires administrative permissions, without assuming that knowing a name grants access.
- Examine sessions, cookies, authentication, roles, and server-side validation.
- Check that prepared queries and access controls withstand manipulated input.
- Document findings and fixes without altering the original evidence.

**For an authorized local laboratory only.** Do not test these techniques against third-party services or expose the environment with its sample credentials. This README does not reveal the case solution.

### Technology and structure

PHP **8.4.28**, MariaDB, PDO, HTML, JavaScript, and Bootstrap **5.3.3**, with a dark control-console design. HTML views consume a PHP API; Composer, npm, and an application framework are not required.

```text
config/          PDO connection and session configuration
src/             Entities, repositories, validation, and authorization
public/
  login.html     Sign-in page
  reportes.html  Report listing and creation
  admin_panel.html  Administrative audit
  api/           PHP endpoints, including csrf.php
  assets/        CSS and JavaScript modules
sql/             Schema, seed data, and privilege template
logs/            Intended location for private logs
```

### Local setup

With Docker and Docker Compose, you can start or reset the entire lab (PHP + isolated MariaDB) in a single command:

```sh
bash scripts/reset.sh
```

The web app is exposed only on `http://127.0.0.1:8080/login.html` and MariaDB has no published port.

If you prefer a manual setup without Docker, you need PHP CLI with `pdo_mysql`, `mbstring`, and sessions, an available MariaDB server, and a modern browser. Bootstrap loads from a CDN: the complete appearance requires access to that resource.

**1. Initialize an isolated database.** From the project root, open the client with an authorized administrative account; replace `root` as required by your installation:

```sh
mariadb -u root -p
```

Inside the client, for a new database only:

```sql
SET time_zone = '+00:00';
SOURCE sql/schema.sql;
SOURCE sql/seed.sql;
```

The scripts use **`inside_lab`**. Do not import them again over data you need to preserve: tables and seeded identifiers may conflict. UTC makes timestamp interpretation reproducible for a fresh seed; it does not convert existing data.

**2. Create the application account.** In the same administrative session, replace the sample password with your own local password before executing:

```sql
CREATE USER 'app_php'@'localhost' IDENTIFIED BY 'REPLACE_WITH_A_LOCAL_PASSWORD';
GRANT SELECT, INSERT, UPDATE, DELETE ON inside_lab.* TO 'app_php'@'localhost';
SHOW GRANTS FOR 'app_php'@'localhost';
EXIT;
```

This example assumes PHP and MariaDB run on the same machine. `sql/creacion.sql` is a template: adapt its user, host, and password before using it. The application must not connect as an administrator.

**3. Configure the PHP process environment.** In Bash or Zsh, from the project root:

```sh
export DB_HOST=localhost
export DB_NAME=inside_lab
export DB_USER=app_php
printf 'DB_PASSWORD: '
read -r -s DB_PASSWORD
printf '\n'
export DB_PASSWORD
export APP_TIMEZONE=UTC
unset APP_HTTPS
php -d display_errors=0 -S 127.0.0.1:8000 -t public
```

Enter the SQL account password, not an intranet user's password. `.env.local` **is not loaded automatically**. Do not commit real secrets; removing a previously published secret from a file does not remove its historical exposure.

**4. Open** [http://127.0.0.1:8000/login.html](http://127.0.0.1:8000/login.html). Stop the server with `Ctrl+C`.

The built-in server is for development only. Serve only `public/`, never the repository root. For HTTPS deployment, configure `APP_HTTPS=1`, keep logs out of public access, and do not expose internal errors to clients.

### Your initial access

| Character | Email | Current seed password |
|---|---|---|
| Andrea Pachas · regular user | `andrea.pachas@salacontrol.local` | `password` |

The character's name changed; her original email remains unchanged to preserve the login credential. Only Andrea retains `password` as the lab's public entry point. All seed passwords are stored as hashes; the other accounts have different random passwords that are not published here.

**For the lab maintainer:** retain the other credentials separately or install your own hashes before administrative testing. Passwords cannot be recovered from their hashes. These `seed.sql` changes only affect new imports: they do not update an already populated database. Never use these accounts outside the lab.

### Usage and rules

- **Sign in:** enter your email and password; the browser manages the session cookie.
- **Reports:** search by part of a title or code, and create entries with a code, title, details, and reserved flag. The author comes from the session, not the form.
- **Visibility:** regular users see public reports only. Reserved reports are administrator-only, even when created by a regular user.
- **Audit:** sign in as an administrator. The action filter requires the full exact action text, not a partial match.
- **Until date:** optional; includes the entire selected day. An empty date shows all authorized history without a time limit.
- **Time:** the SQL connection and displayed timestamps use UTC. `APP_TIMEZONE` defines the filter's calendar day, whose boundary is converted to UTC. Changing it, for example to `America/Lima`, neither converts displayed timestamps nor migrates historical dates.
- **Sessions:** expire after 10 idle minutes or, at most, 2 hours after sign-in. Limits are enforced server-side.
- **Login attempts:** 5 failures per existing account within a 5-minute window trigger a 5-minute pause from the fifth failure. The next attempt returns 429 with `Retry-After`; obtaining a new cookie does not reset the counter. A valid login clears it.
- **Sign out:** use «Cerrar sesión»; merely closing the tab is not equivalent to logging out.

JavaScript obtains a token from `api/csrf.php` and sends it as `X-CSRF-Token` for POST actions. PHP verifies the token, session, and applicable permission. You do not need to copy tokens manually. If a tab retains an old token after another login, reload it; failed actions are not automatically replayed.

### Logs and local storage

PHP creates `logs/` and `logs/php_error.log` when missing, with private permissions (0700 for the directory and 0600 for the file). The PHP process user needs permission to create/write them. `.env.local` is neither created nor loaded automatically. `APP_LOG_FILE` selects another private file outside `public/`.

The limiter uses a small JSON file, protected by file locking and hashed canonical identifiers for existing accounts, in a private temporary directory per installation. It stores no plaintext passwords or emails. Account lookup occurs before acquiring the lock; nonexistent emails receive a generic 401 after a dummy password check but allocate no entries, so invented addresses cannot fill storage. `APP_LOGIN_RATE_FILE` selects a persistent private file; its directory must be dedicated to the application. Expired records are removed when processing attempts and storage holds up to 1000 active accounts. If storage fails or fills up, login fails safely rather than bypassing the limit. This is a single-machine, local-filesystem solution: locking serializes password verification for existing accounts, not a distributed limiter. PHP process restarts retain counts while the file exists; deleting it or losing temporary storage resets them.

The seed includes a routine public handover report, allowing Andrea to begin correlating times and operational context from her panel. It is a clue, not proof of guilt. Already imported databases are not updated.

### Current scope (CTF version)

This is the **educational vulnerable variant** (`ctf-lab`), designed to investigate the incident step by step from Andrea's account to administrative access and controlled command execution inside the container. The original secure baseline is preserved on the `main` branch.

- [Progressive Hints (ES)](docs/pistas.md)
- [Solution & Mitigation (ES)](docs/solucion.md)
