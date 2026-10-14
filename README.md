# Seleste Express

Sistema de encomiendas. Registra guías, las sigue de pendientes a recibidas, las agrupa en consolidados y embarques, e imprime el ticket con código de barras.

La interfaz usa el shell Beagle y **Bootstrap 5.3** en el contenido (formularios, botones, tablas y alertas). DataTables, Select2 y el wizard siguen con sus scripts actuales, conectados a Bootstrap 5 por `public/js/bs5-compat.js`.

## Requisitos

- PHP 8.2 o superior, con extensión `mysqli`
- Composer
- MySQL o MariaDB

## Configuración

```bash
composer install
cp env .env
```

En `.env` define al menos:

- `CI_ENVIRONMENT` (`development` en local)
- `app.baseURL` (con barra final; en local `http://localhost:8080/`)
- `database.default.hostname`, `database.default.database`, `database.default.username`, `database.default.password` y `database.default.DBDriver`
- `encryption.key`

El archivo `.env` no se versiona. El esquema de referencia está en `docs/script.sql`.

Entra siempre por el mismo host que `app.baseURL`. Si la base corre en Docker Desktop, usa `127.0.0.1` como hostname, no el socket de `localhost`.

## Arranque

```bash
php spark serve --port 8080
```

- Aplicación: http://localhost:8080/
- Salud: http://localhost:8080/health

El document root de un servidor real es `public/`. `index.php` y `router.php` en la raíz solo cubren el caso en que el vhost apunta a la raíz del repositorio.

## Módulos

| Ruta | Quién entra | Qué hace |
| --- | --- | --- |
| `core/personas`, `core/roles`, `core/usuarios`, `core/cliente` | Administrador (rol 1) | Personas, roles, usuarios y clientes |
| `cla/tipo_producto`, `cla/productos`, `cla/paises`, `cla/tarifas` | Administrador | Catálogos y tarifas |
| `neg/embarque` | Administrador | Embarques |
| `neg/orden` | Administrador | Guías (encabezado, detalle y resumen) |
| `neg/seguimiento/pendientes` | Administrador | Guías completadas, listas para enviar |
| `neg/seguimiento/enviadas` y `recibidas` | Administrador y envíos (rol 4) | En ruta y recibidas |
| `neg/seguimiento/consolidadoInicializado` y el resto de consolidados | Administrador arma y envía; envíos recibe y desconsolida | Consolidados |
| `neg/reportes/printOrden/{id}` | Administrador | PDF de la guía |

Al iniciar sesión se consulta el tipo de cambio del día en Banguat. Si el servicio no responde, se usa el último valor guardado en `cla_tipo_cambio`.

Las contraseñas nuevas se guardan con `password_hash`. El login sigue aceptando el SHA-1 que ya está en `seg_usuarios`. El formulario envía la clave en Base64.

## Pruebas

```bash
./vendor/bin/phpunit --no-coverage
```

PHPUnit usa SQLite en memoria y no toca la base de trabajo.
