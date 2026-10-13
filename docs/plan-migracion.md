# Plan de migración CI3 → CI4 (ejecución)

Registro vivo en el repo de la app. El plan largo vive en el store (`docs/MIGRATION_PLAN.md`). CI3 permanece publicado. Misma BD `selesteexdb`. UI: **Beagle**, no Material Design. No se salta a E7–E12.

| Etapa | Estado | Fecha | Rama / notas |
| --- | --- | --- | --- |
| E0 Contrato + tests CI3 | **Hecho** | 2026-10-07 | `docs/e0-contrato-negocio.md`, `tests/e0`. Caracterización sin arrancar CI3. |
| E1 CI4 paralelo `/v2/` + `/health` | **Hecho** | 2026-10-07; **BD verificada 2026-10-13** | `ci4/` CI4.7. `SELECT 1` OK contra `selesteexdb` (MySQL Docker en este host). |
| E2 Auth + layout Beagle | **Hecho (esta tanda)** | 2026-10-13 | Login/logout CI4, filter Auth, CSRF, shell Beagle, menú mixto CI4/CI3. Sin SOAP. |
| E3 Core (personas/roles/usuarios) | No iniciado | — | Siguiente. No se abrió: conviene validar login con un usuario real en UI. |
| E4–E12 | No iniciado | — | No adelantar. |

## Cómo entrar (E2)

CI4 (`spark`):

```bash
cd ci4
# .env: app.baseURL, app.ci3BaseURL, database.default.* (misma BD que CI3)
php spark serve --port 8080
```

- Login: http://localhost:8080/login  (también `/` redirige aquí). En Docker Desktop, `database.default.hostname = 127.0.0.1` (no `localhost`/socket).
- Tras login: http://localhost:8080/dashboard
- Salud: http://localhost:8080/health  (`database` = `ok` si MySQL responde)
- Mismo vhost: http://HOST/v2/login  (`.htaccess` raíz → `v2/index.php`)

CI3 sigue en `php -S localhost:8000 router.php` (ver `AGENTS.md`).

Credenciales: las mismas de `seg_usuarios`. SHA-1 legado y `password_hash` para cuentas nuevas. El formulario envía Base64 como CI3; también acepta texto plano.

Tests CI4: `cd ci4 && ./vendor/bin/phpunit --no-coverage`  
Tests E0: `cd tests/e0 && ./vendor/bin/phpunit` (live BD: exportar `DB_HOST`/`DB_USER`/`DB_PASS`/`DB_NAME`)

## Decisiones E2

- Sesión CI4 propia (`ci4_session`); no se comparte cookie con CI3 (dual-login hasta E12).
- Tipo de cambio: último registro de `cla_tipo_cambio` (binds). NuSOAP no se porta.
- Assets Beagle: symlink `ci4/public/assets` → `public/assets` (no duplicar el tema comercial).
- CSRF (sesión) en POST; `/health` exceptuado.
- Menú Guías/Core/Cla/Neg → URLs CI3 (`app.ci3BaseURL` + `index.php/...`).
- `pass` varchar(45) sigue en schema; bcrypt para altas nuevas queda para E3 (hay que alargar columna).
