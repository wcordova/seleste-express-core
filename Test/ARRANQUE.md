# Seleste Express — Especificaciones de arranque

Sistema de encomiendas (guías, seguimiento, consolidados y embarques) en **CodeIgniter 4**.
Este documento describe lo necesario para levantar el proyecto en local y verificar que arrancó bien.

> Documento generado el 2026-10-24 a partir del código del repositorio (`composer.json`, `env`, `app/Config/*`, `phpunit.dist.xml`).

---

## 1. Requisitos

| Componente | Versión / detalle | Fuente |
| --- | --- | --- |
| PHP | `^8.2` (probado con 8.5 en local) | `composer.json` |
| Extensiones PHP | `mysqli`, `mbstring`, `intl`, `json`, `dom`; `gd` y `zlib` para PDF (dompdf); `sqlite3` para tests | framework + dompdf + `Config\Database::$tests` |
| Composer | 2.x | — |
| Base de datos | MySQL o MariaDB, charset `utf8mb4` | `app/Config/Database.php` |
| Framework | `codeigniter4/framework ^4.7` | `composer.json` |
| Librerías | `dompdf/dompdf ^3.1` (PDF), `picqer/php-barcode-generator ^2.4` (código de barras) | `composer.json` |
| Dev | `phpunit/phpunit ^10.5.16`, `fakerphp/faker`, `mikey179/vfsstream` | `composer.json` |

Verificación rápida:

```bash
php -v
php -m | grep -Ei 'mysqli|mbstring|intl|gd|sqlite3'
composer -V
```

## 2. Instalación

```bash
cd seleste-express
composer install
cp env .env
```

`.env` **no se versiona**. Nunca subir credenciales al repo.

## 3. Variables de entorno (`.env`)

Mínimas para arrancar:

| Variable | Ejemplo local | Notas |
| --- | --- | --- |
| `CI_ENVIRONMENT` | `development` | `production` en servidor (sin errores ni toolbar) |
| `app.baseURL` | `'http://localhost:8080/'` | Con barra final. Entrar siempre por este mismo host |
| `database.default.hostname` | `127.0.0.1` | Con Docker Desktop usar `127.0.0.1`, no `localhost` (intenta socket Unix) |
| `database.default.database` | `selesteexdb` | Misma BD que usa la versión CI3 |
| `database.default.username` | — | Completar localmente |
| `database.default.password` | — | Completar localmente |
| `database.default.DBDriver` | `MySQLi` | |
| `database.default.port` | `3306` | Opcional |
| `encryption.key` | — | Generar con `php spark key:generate` |

Opcionales:

| Variable | Default | Uso |
| --- | --- | --- |
| `app.ci3BaseURL` | — | URL de la app CI3 aún viva (menú mixto). Con barra final |
| `api.tokenDays` | `30` | Días de vida del bearer de la API móvil |
| `api.loginCapacity` | `10` | Intentos de login por IP antes de responder 429 |
| `api.loginWindow` | `60` | Ventana del throttle (segundos) |
| `api.perPage` | `20` | Paginación de la API |
| `logger.threshold` | `4` | Nivel de log |

## 4. Base de datos

1. Crear la base `selesteexdb` en `utf8mb4`.
2. Cargar el esquema de referencia: `docs/script.sql` (o restaurar un dump de `../dumps/`).
3. Aplicar las migraciones de CI4:

```bash
php spark migrate
php spark migrate:status
```

Migraciones actuales (`app/Database/Migrations/`):

| Migración | Qué hace |
| --- | --- |
| `2026-10-13-150000_WidenSegUsuariosPass` | Amplía `seg_usuarios.pass` para que quepa bcrypt (CI3 sigue leyendo la misma columna) |
| `2026-10-14-120000_CreateSegApiTokens` | Crea `seg_api_tokens` para los bearer de la app móvil (secreto guardado como SHA-256) |
| `2026-10-15-100000_SplitNegOrdenEstado` | Separa `neg_orden.estado` en ciclo de vida, tracking y consolidado. Crea respaldo `neg_orden_estado_bk` y aborta si encuentra estados no válidos |

> ⚠️ `SplitNegOrdenEstado` modifica datos. Hacer **backup de la BD** antes de correrla sobre datos reales.

No hay seeders: los usuarios y catálogos vienen del esquema/dump.

## 5. Arranque

Opción recomendada (document root = `public/`):

```bash
php spark serve --port 8080
```

Alternativa con el servidor embebido de PHP desde la raíz del repo:

```bash
php -S localhost:8080 router.php
```

En un servidor real (Apache/Nginx) el document root debe ser `public/`. `index.php`, `router.php` y `.htaccess` de la raíz solo cubren el caso en que el vhost apunta a la raíz del repositorio.

## 6. Verificación del arranque

| URL | Esperado |
| --- | --- |
| `http://localhost:8080/health` | JSON público, sin sesión |
| `http://localhost:8080/login` | Formulario de login |
| `http://localhost:8080/dashboard` | Dashboard (requiere sesión) |
| `http://localhost:8080/api/docs` | Documentación OpenAPI de la API móvil |

Respuesta esperada de `/health`:

```json
{
  "app": "seleste-express",
  "ui": "beagle",
  "database": "ok",
  "database_name": "selesteexdb"
}
```

Si `database` es `"unavailable"`, revisar credenciales/host en `.env` y que MySQL esté levantado.

Al iniciar sesión se consulta el tipo de cambio del día en Banguat; si no responde, se usa el último valor de `cla_tipo_cambio`. No bloquea el arranque.

## 7. Seguridad y acceso al arrancar

- **Auto-routing desactivado** (`Config\Routing::$autoRoute = false`): solo existen las rutas de `app/Config/Routes.php`.
- **CSRF global** activo, excepto en `health`, `api` y `api/*`.
- Filtros (`app/Filters/`):
  - `guest`: `/login` solo sin sesión.
  - `auth`: rutas web con sesión.
  - `role:admin`: rol 1 (Administrador) → `core/*`, `cla/*`, la mayor parte de `neg/*`.
  - `role:guias`: rol 1 o 4 (Envíos) → seguimiento enviadas/recibidas y recepción de consolidados.
  - `apiauth` / `apirole:*`: bearer token en `/api/v1/*`.
- Contraseñas nuevas con `password_hash`; el login todavía acepta SHA-1 heredado de `seg_usuarios`.

## 8. Tests

```bash
./vendor/bin/phpunit --no-coverage
# o
composer test
```

- Usan **SQLite en memoria** (`Config\Database::$tests`), no tocan la BD de trabajo. Requiere la extensión `sqlite3`.
- `phpunit.dist.xml` fija `app.baseURL=http://example.com/` y sube `api.loginCapacity` a 1000 para que el throttle no interfiera.
- Suites: `tests/unit`, `tests/feature`, `tests/database`, `tests/session`.

## 9. Checklist de arranque

- [ ] PHP ≥ 8.2 con `mysqli`, `mbstring`, `intl`, `gd`, `sqlite3`
- [ ] `composer install` sin errores
- [ ] `.env` creado desde `env` con BD, `app.baseURL` y `encryption.key`
- [ ] BD `selesteexdb` cargada (`docs/script.sql` o dump)
- [ ] `php spark migrate` aplicado (con backup previo)
- [ ] `php spark serve --port 8080` levantado
- [ ] `/health` responde `"database": "ok"`
- [ ] Login funciona con un usuario existente
- [ ] `./vendor/bin/phpunit --no-coverage` en verde

## 10. Problemas frecuentes

| Síntoma | Causa probable | Solución |
| --- | --- | --- |
| `/health` → `database: unavailable` | Host/credenciales incorrectos o MySQL caído | Revisar `.env`; con Docker usar `127.0.0.1` |
| Sesión se pierde o CSRF falla | Se entra por un host distinto a `app.baseURL` (`127.0.0.1` vs `localhost`) | Usar exactamente el host de `app.baseURL` |
| Assets 404 | Document root apunta a la raíz sin `.htaccess`/`router.php` | Usar `php spark serve` o apuntar el vhost a `public/` |
| Error al generar PDF | Falta `gd` o `zlib` | Instalar las extensiones |
| `writable/` sin permisos | Usuario del servidor no puede escribir cache/logs/session | Dar permisos de escritura a `writable/` |
| API devuelve 429 en login | Throttle `api.loginCapacity` / `api.loginWindow` | Esperar la ventana o ajustar en `.env` |
