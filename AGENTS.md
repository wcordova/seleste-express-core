# seleste-express

<<< PENDIENTE >>> Descripción del proyecto en una línea.

> Las reglas personales viven en `~/.claude/CLAUDE.md` (Claude Code) y en las
> User Rules de Cursor. Este archivo solo contiene lo **específico de este repo**
> más el perfil aplicado: **work-codeigniter**.

## Stack

- Stack detectado: php
- Codeigniter 3 y 4
- PHP 5 y 8
- MySQL / MariaDB

## Estructura

- `index.php` (raíz): front controller de CI3.
- `system/`: core de CodeIgniter 3, no se modifica.
- `application/`: código de la aplicación (CI3). `controllers/`, `models/` y `views/` se organizan en los mismos módulos:
  - `core/`: seguridad y administración (usuarios, roles, personas, cliente). Tablas `seg_*`.
  - `cla/`: catálogos (países, ciudades, productos, tipo de producto, tarifas, tipo de cambio). Tablas `cla_*`.
  - `neg/`: negocio (órdenes, embarques, seguimiento/consolidados, clientes, reportes). Tablas `neg_*`.
  - `home/Init.php` y `Login.php`: login, sesión y actualización del tipo de cambio (WS Banguat).
- `application/views/layout/`: plantilla base (`content.php` + head, header, menu, sidebar, footer).
- `application/helpers/`: `validacion_usuario` (`hay_usuario()`), `fechas`, `notificacion`.
- `application/libraries/`: `Usuarios`, `Nusoap_library` y NuSOAP.
- `public/assets/`: CSS, JS y librerías del tema admin (Bootstrap 4).
- `public/docs/script.sql`: esquema de la base de datos.

## Comandos

- Build: `composer install`
- Tests: `./vendor/bin/phpunit`
- Run local (CI3, PHP 8.2): `CI_ENV=testing DB_HOST=127.0.0.1 DB_USER=root DB_PASS=<clave> DB_NAME=selesteexdb APP_BASE_URL=http://localhost:8000/ php -d session.save_path=/tmp/seleste-sessions -S localhost:8000 router.php` (`testing` oculta los deprecations de CI3 en PHP 8.2 que rompen la sesión; crear antes `/tmp/seleste-sessions`)
- <<< PENDIENTE >>> otros comandos críticos (migraciones, scripts, etc.)

## Decisiones de arquitectura / didácticas

<<< PENDIENTE >>> Las decisiones no obvias propias de este proyecto.

## Glosario del dominio

<<< PENDIENTE >>>
- **Término1**: qué significa
- **Término2**: qué significa

---

## Perfil: work-codeigniter (trabajo, PHP/CodeIgniter)

Aplica igual en Claude y en Cursor. Responder y comentar en español.

### Stack

- CodeIgniter 3 (CI3) y CodeIgniter 4 (CI4). Antes de escribir código, identificar la versión del proyecto (`system/core/CodeIgniter.php` en CI3; `app/Config/` y `composer.json` con `codeigniter4/framework` en CI4) y **no mezclar APIs de una versión con la otra**.
- PHP: respetar la versión que ya soporta el proyecto (CI3 suele correr en PHP 5.6–8.x; CI4 requiere PHP 7.4+/8.1+ según la versión del framework).
- MySQL/MariaDB con **utf8mb4** (`utf8mb4_unicode_ci` o la collation que ya use el proyecto).
- Frontend: **Bootstrap 3 y 4** + **Material Design** (ver sección de UI).

### PHP

- Tipar parámetros y retornos cuando la versión de PHP del proyecto lo permita; en CI3 sobre PHP antiguo, no introducir sintaxis que rompa la compatibilidad (ej. `?Type`, `match`, propiedades tipadas).
- `declare(strict_types=1);` solo en archivos nuevos de CI4 y si el resto del proyecto lo usa.
- PSR-12 en CI4. En CI3 seguir el estilo existente del repo (el de CodeIgniter usa tabs y `snake_case` en métodos).
- No silenciar errores con `@` ni `catch (\Throwable $e) {}` vacío.

### CodeIgniter 3 — convenciones

- Estructura MVC en `application/` (`controllers/`, `models/`, `views/`, `libraries/`, `helpers/`). Nunca modificar `system/`.
- Controllers extienden `CI_Controller` (o un `MY_Controller` base si el proyecto lo tiene); modelos extienden `CI_Model` (o `MY_Model`).
- Nombres de clase con la primera letra en mayúscula y archivo con el mismo nombre (`Usuarios.php` → `class Usuarios`).
- Cargar recursos con `$this->load->model()`, `->library()`, `->helper()`; usar `autoload.php` solo para lo que realmente se usa en todas partes.
- Lógica de negocio en modelos o librerías, no en controllers ni vistas.
- Configuración sensible por entorno (`application/config/<ENVIRONMENT>/`), no credenciales hardcodeadas en `database.php` versionado.

### CodeIgniter 4 — convenciones

- Namespaces PSR-4 (`App\Controllers`, `App\Models`, etc.) y Composer para dependencias.
- Controllers extienden `BaseController`; modelos extienden `CodeIgniter\Model` con `$table`, `$primaryKey`, `$allowedFields`, `$returnType` y `$useTimestamps` explícitos.
- **`$allowedFields` siempre definido** (protección de mass assignment); no dejarlo vacío ni abrirlo a todo.
- Validación con `$this->validate()` / reglas en el modelo (`$validationRules`) o clases de reglas; nunca confiar solo en el frontend.
- Configuración en `.env` (no versionar `.env`); leer con `env()` o las clases `Config\*`.
- Rutas explícitas en `app/Config/Routes.php`; desactivar auto-routing (`$autoRoute = false` / `setAutoRoute(false)`) salvo que el proyecto ya dependa de él.
- Filters para autenticación/autorización/CSRF, no `if` dispersos en cada controller.
- Entidades (`CodeIgniter\Entity\Entity`) cuando el modelo tenga lógica de casting o mutadores.
- Migraciones y Seeders con `php spark`; migraciones son **append-only** (nunca editar una ya aplicada, crear una nueva).

### Base de datos (MySQL utf8mb4)

- Conexión con `charset = utf8mb4` y `DBCollat = utf8mb4_unicode_ci` (CI3 `config/database.php`; CI4 `app/Config/Database.php` o `.env`).
- Tablas nuevas: `ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`.
- Índices sobre `VARCHAR` en utf8mb4: tener en cuenta el límite de longitud de clave (usar `VARCHAR(191)` en índices únicos si el servidor es MySQL < 5.7.7 o sin `innodb_large_prefix`).
- Nombres de tablas y columnas en `snake_case`.
- **Query Builder** de CodeIgniter siempre que sea posible. Si hace falta SQL crudo, usar bindings (`$this->db->query($sql, [$a, $b])` en CI3; `$db->query($sql, [$a, $b])` en CI4) — **nunca** concatenar input del usuario.
- `$this->db->escape()` / `escape_str()` solo como último recurso, no como sustituto de bindings.
- Transacciones (`trans_start()`/`trans_complete()` en CI3; `$db->transStart()`/`transComplete()` en CI4) para operaciones multi-tabla atómicas.
- Evitar N+1: traer los datos relacionados con `join` o una consulta `WHERE IN`, no consultas dentro de un `foreach`.

### Seguridad

- CSRF activado (`csrf_protection = TRUE` en CI3; filtro `csrf` en CI4) y token incluido en todos los formularios y peticiones AJAX.
- Escapar salida en vistas: `html_escape()` en CI3, `esc()` en CI4. No imprimir variables sin escapar.
- No depender del XSS filtering global de CI3 (`global_xss_filtering`) como única defensa.
- Contraseñas con `password_hash()` / `password_verify()`; nunca MD5/SHA1 ni hashing propio.
- Validar y restringir subidas de archivos (tipo, tamaño, nombre aleatorio, fuera del webroot si es posible).
- `ENVIRONMENT = production` en producción (sin mostrar errores ni el profiler).

### UI — Bootstrap 3/4 y Material Design

- Identificar qué versión de Bootstrap carga la vista/layout (3 o 4) y usar **solo clases de esa versión**.
- **Prohibido usar clases o utilidades de Bootstrap 5**, por ejemplo: `ms-*`/`me-*`/`ps-*`/`pe-*`, `float-start`/`float-end`, `text-start`/`text-end`, `fw-*`, `fs-*`, `rounded-pill` como utilidad de BS5, `g-*`/`gx-*`/`gy-*`, `form-select`, `form-check-input` con estilo BS5, `form-floating`, `btn-close`, `visually-hidden`, `data-bs-*`, `offcanvas`, `accordion-button`, `row-cols-*` de BS5, ni el bundle JS de BS5.
- Bootstrap 3: `col-xs-*`, `panel`, `panel-heading`, `panel-body`, `btn-default`, `pull-left`/`pull-right`, `hidden-xs`, `img-responsive`, `label`, `glyphicon`, `data-toggle`, `data-target`.
- Bootstrap 4: `col-*`, `card`, `card-header`, `card-body`, `btn-secondary`, `float-left`/`float-right`, `ml-*`/`mr-*`/`pl-*`/`pr-*`, `text-left`/`text-right`, `d-none d-md-block`, `img-fluid`, `badge`, `custom-select`, `custom-control`, `sr-only`, `data-toggle`, `data-target`.
- No mezclar clases de BS3 y BS4 en la misma vista.
- Material Design: seguir la librería que ya use el proyecto (Bootstrap Material Design, Materialize, MDB o Material Icons) y su versión; no agregar una segunda librería de Material sin acuerdo.
- Íconos: Material Icons (`<i class="material-icons">nombre</i>`) o Glyphicons/Font Awesome según lo que ya cargue el layout.
- Mantener componentes consistentes con el resto del sistema (elevación/sombras, paleta, tipografía Roboto si aplica).
- jQuery es dependencia de BS3/BS4: respetar la versión ya cargada.

### Vistas

- Layout/plantilla base reutilizable (header, footer, menú) en lugar de duplicar HTML; en CI4 usar `extend`/`section` de View Layouts.
- Sin lógica de negocio ni consultas a BD dentro de las vistas.
- Assets (CSS/JS) referenciados con `base_url()`/`site_url()`, nunca rutas absolutas hardcodeadas.

### Tests

- CI4: PHPUnit con `CIUnitTestCase` / `FeatureTestTrait` / `DatabaseTestTrait`; usar la BD de testing, nunca la de desarrollo o producción.
- CI3: si el proyecto no tiene tests, no introducir un framework de tests sin acuerdo; al menos verificar manualmente happy path + 1 caso de error.
- Mínimo por endpoint: happy path + 1 caso de error (validación fallida, no autorizado, no encontrado).

### <<< PENDIENTE >>> Específico de Beesion / cliente

- Versiones exactas de CI3/CI4 y PHP por proyecto.
- Versión de Bootstrap (3 o 4) y librería de Material Design estándar por sistema.
- Convenciones internas de nombres de controllers/modelos/tablas.
- Patrones obligatorios de logging (`log_message()`) y manejo de errores.
