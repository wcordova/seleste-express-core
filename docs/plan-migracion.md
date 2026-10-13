# Plan de migración CI3 → CI4 (ejecución)

Registro vivo en el repo de la app. El plan largo vive en el store (`docs/MIGRATION_PLAN.md`). El front publicado es CI4. El código CI3 sigue en el árbol, en `ci3-front.php`, y el servidor no lo publica. Misma BD `selesteexdb`. UI: **Beagle**, no Material Design.

| Etapa | Estado | Fecha | Rama / notas |
| --- | --- | --- | --- |
| E0 Contrato + tests CI3 | **Hecho** | 2026-10-07 | `docs/e0-contrato-negocio.md`, `tests/e0`. Caracterización sin arrancar CI3. |
| E1 CI4 paralelo `/v2/` + `/health` | **Hecho** | 2026-10-07; **BD verificada 2026-10-13** | `ci4/` CI4.7. `SELECT 1` OK contra `selesteexdb` (MySQL Docker en este host). |
| E2 Auth + layout Beagle | **Hecho** | 2026-10-13 | Login OK/KO, logout y dashboard Beagle verificados en navegador (`localhost:8080`, host = `app.baseURL`). Menú Guías → CI3. Sin SOAP ni Material. PHPUnit 19 tests (SQLite; no toca `selesteexdb`). Rama `cursor/ci4-e2-auth-layout-3107`. |
| E3 Core (personas/roles/usuarios) | **Hecho** | 2026-10-13 | CRUD personas/roles/usuarios en CI4. Filtro `role:admin` (403 si no es rol 1). `pass` varchar(255). Hash moderno al crear o al cambiar clave; SHA-1 intacto si no se toca. CI3 login acepta ambos. Clientes siguen en CI3. PHPUnit 26 tests. |
| E4 Clasificadores | **Hecho** | 2026-10-13 | Tipos, productos, destinos y tarifas en CI4. Ciudades por país en AJAX. Filtro admin (403). Clientes, embarque, guías y PDF siguen en CI3. PHPUnit 32 tests. |
| E5 Clientes | **Hecho** | 2026-10-13 | CRUD de `neg_cliente` en CI4. NIT duplicado rechazado. Ciudades por país. El modal de la guía sigue en CI3. PHPUnit 36 tests. |
| E6 Embarque | **Hecho** | 2026-10-13 | CRUD de `neg_embarque` en CI4, con conteos de consolidados y órdenes. Guías siguen en CI3 y leen la misma tabla. PHPUnit 40 tests. |
| E7 Órdenes / guías | **Hecho** | 2026-10-13 | Wizard de 3 pasos (encabezado, detalle, resumen) en CI4. Alta en transacción. Gastos quedan fuera: `gasto`/`tipo_gasto` son un feature futuro. PDF sigue en CI3. PHPUnit 46 tests. |
| E8 Seguimiento | **Hecho** | 2026-10-13 | Pendientes, en ruta y recibidas en CI4. Transiciones 1→2→3→4 y regreso. Código `origen-anio-orden`. Rol 4 no envía pendientes. Consolidados siguen en CI3. PHPUnit 52 tests. |
| E9 Consolidados | **Hecho** | 2026-10-13 | Iniciar, enviar, recibir, asignar guías, guía madre, desconsolidar y cerrar. `estado=11` lo sigue poniendo el trigger, no PHP. PDF sigue en CI3. PHPUnit 54 tests. |
| E10 PDF | **Hecho** | 2026-10-13 | `printOrden` en CI4 con Dompdf 3.1.6 y Picqer Code128 del código `origen-anio-orden`. El enlace del wizard ya no va a CI3. PHPUnit 57 tests. |
| E11 Tipo de cambio | **Hecho** | 2026-10-13 | Login consulta Banguat por HTTP XML (sin NuSOAP). Si falla, usa el último `cla_tipo_cambio`. No inserta otra fila si la fecha y la cifra ya están. PHPUnit 59 tests. |
| E12 Corte | **Hecho** | 2026-10-13 | La raíz arranca CI4. `ci3-front.php` responde 403. El volcado quedó en `docs/script.sql`. Cabeceras `secureheaders`. Menú y login ya no enlazan CI3. utf8mb4 queda como paso de DBA, sin ALTER sobre la BD viva. PHPUnit 59 tests. |

## Cómo entrar (E2)

CI4 (`spark`):

```bash
cd ci4
# .env: app.baseURL, app.ci3BaseURL, database.default.* (misma BD que CI3)
php spark serve --port 8080
```

- Login: http://localhost:8080/login  (también `/` redirige aquí). Entrar por el mismo host que `app.baseURL`; si el host no coincide (p. ej. `127.0.0.1` vs `localhost`), la cookie de sesión no viaja y el CSRF del POST responde 403. En Docker Desktop, `database.default.hostname = 127.0.0.1` (no `localhost`/socket).
- Tras login: http://localhost:8080/dashboard
- Salud: http://localhost:8080/health  (`database` = `ok` si MySQL responde)
- Mismo vhost: la raíz y `/v2/` arrancan CI4. `ci3-front.php` responde prohibido.

El front de CI3 ya no se publica. `router.php` también carga CI4.

Credenciales: las mismas de `seg_usuarios`. SHA-1 legado y `password_hash` para cuentas nuevas. El formulario envía Base64 como el login anterior; también acepta texto plano.

Tests CI4: `cd ci4 && ./vendor/bin/phpunit --no-coverage`  
Tests E0: `cd tests/e0 && ./vendor/bin/phpunit` (live BD: exportar `DB_HOST`/`DB_USER`/`DB_PASS`/`DB_NAME`)

## Decisiones E2

- Sesión CI4 propia (`ci4_session`); no se comparte cookie con CI3 (dual-login hasta E12).
- Tipo de cambio: último registro de `cla_tipo_cambio` (binds). NuSOAP no se porta.
- Assets Beagle: symlink `ci4/public/assets` → `public/assets` (no duplicar el tema comercial).
- CSRF (sesión) en POST; `/health` exceptuado.
- Menú Guías y Negocio → URLs CI3 (`app.ci3BaseURL` + `index.php/...`). Core se partió en E3 y clasificadores en E4.
- `pass` se alargó en E3 a varchar(255).

## Decisiones E3

- Menú Core: Personas, Usuarios y Roles apuntan a CI4. Clientes sigue en CI3.
- Solo el rol 1 entra a esas URLs. Un autenticado con otro rol recibe 403, no un redirect.
- Contraseña nueva o cambiada: `password_hash`. Editar sin escribir clave no pisa el hash (el bug de CI3 que hacía `sha1` de vacío no se replica). El redirect de edición usa el id de usuario.
- CI3 `Init::login` verifica SHA-1 o `password_verify`, para que una cuenta rehasheada en CI4 siga entrando por CI3.

## Decisiones E4

- Menú Clasificadores (tipos, productos, destinos, tarifas) apunta a CI4. Clientes y embarque siguen en CI3.
- Mismas URLs de administrador que el menú: solo rol 1. Otro rol autenticado recibe 403.
- La tarifa elige país y tipo; las ciudades y los productos llegan por GET JSON (no pelean el CSRF de la sesión).
- Al editar, el redirect usa el id de la tarifa. CI3 redirige con el id de producto.
- El interruptor de ciudad vive en el formulario de destino, como en CI3. No hay pantalla aparte de ciudades ni se porta el tipo de cambio (E11) ni `getTarifas` del wizard (E7).

## Decisiones E5

- Un solo modelo `neg_cliente`. La pantalla de mantenimiento está en CI4; el modal de la guía y `buscarClientesPorNombre` siguen en CI3 hasta E7.
- NIT vacío se puede repetir. Un NIT con texto que ya existe se rechaza, también al editar otro cliente.
- CI3 leía el correo con el nombre `correo'` y no lo guardaba al crear. CI4 guarda `correo`.

## Decisiones E6

- El menú Embarque apunta a CI4. Guías, seguimiento, consolidados y PDF siguen en CI3.
- El alta deja `estado` 0. Los conteos salen de las mismas tablas (`neg_consolidado`, órdenes y detalle), así que un embarque creado aquí aparece al armar una guía en CI3.
- CI3, si el insert falla, redirige a `form/` con un id vacío. CI4 vuelve al formulario en blanco y solo entra al registro cuando el alta sí se guardó.

## Decisiones E7

- El menú Iniciadas apunta a CI4. Pendientes, en ruta, recibidas, consolidados y PDF siguen en CI3.
- El wizard tiene 3 pasos. El paso de gastos no se porta: `gasto` y `tipo_gasto` no existen en la base y quedan como feature futuro.
- Origen, destino y orden se guardan en una transacción. El embarque queda en `neg_orden` (CI3, al crear, lo escribía en el cliente y no en la orden).
- Quetzales se convierten a dólares con el tipo de cambio de la sesión. Sin cambio, el detalle en quetzales no se guarda.
- El peso volumétrico en pulgadas es `(largo × ancho × alto / 139)` redondeado hacia arriba, igual que el JS de CI3.

## Decisiones E8

- Pendientes (estado 1), en ruta (2) y recibidas (3) apuntan a CI4. Consolidados y PDF siguen en CI3.
- El avance es 1→2→3→4. Desde en ruta se regresa a 1 y desde recibidas a 2. Un salto que la pantalla no ofrece se rechaza.
- El código de barra `origen-anio-orden` usa el tercer tramo como id. Si esa guía no está en la lista, no cambia.
- El rol 4 ve en ruta y recibidas. No entra a pendientes ni las envía.
- La bitácora `neg_orden_estados` la sigue escribiendo el trigger de MySQL al actualizar `estado`. CI4 no la duplica.

## Decisiones E9

- El menú de consolidados apunta a CI4. El PDF sigue en CI3.
- Asignar una guía inserta `neg_consolidado_orden` y recuenta `cantidad_guias`. El `estado = 11` de la orden lo pone el trigger `AFTER INSERT`, igual que al quitar vuelve a 1. CI4 no repite ese update.
- La guía madre deja la referencia `{origen}-{anio}-{orden}-CO-{consolidado}`.
- Cerrar (estado 9) solo cuando ya no quedan guías sin desconsolidar.

## Decisiones E10

- El PDF de la guía se genera en CI4 (`neg/reportes/printOrden/{id}`). Dompdf queda fijado en 3.1.6 y el código de barras en Picqer 2.4.2. No se usa `dev-master`.
- El código impreso y el Code128 son `origen-anio-orden`. Con `tipo > 0` el ticket incluye el detalle y el total.
- Si la guía no existe, vuelve al listado. NuSOAP no entra en este paso.

## Decisiones E11

- El login pide `TipoCambioDia` con un sobre SOAP por HTTP. La librería NuSOAP no se copia a CI4.
- La referencia y la fecha se leen del XML. Un cambio mayor que cero se guarda en `cla_tipo_cambio` con query builder. Si la fecha y la cifra ya son las últimas, no se inserta otra fila.
- Si Banguat no responde o el XML no trae referencia, la sesión usa el último registro. Los tests no llaman a la red: el servicio de testing devuelve vacío y el login cae en ese respaldo.

## Decisiones E12

- `index.php` de la raíz carga CI4. El front anterior quedó en `ci3-front.php` y `.htaccess` lo responde con 403. El árbol `application/` y `system/` sigue en el repo.
- El volcado `script.sql` salió de `public/docs/` a `docs/script.sql`, y `.htaccess` niega `docs/*.sql`.
- El login ya no ofrece volver a CI3. El pie de Beagle no carga mapas, charts ni Summernote. Las vistas CI4 no usan `col-xs`.
- `secureheaders` queda activo en cada respuesta CI4.
- La base viva sigue en el charset del volcado. Pasarla a utf8mb4 es un ALTER de DBA, aparte de este corte.
