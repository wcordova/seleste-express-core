# E1 — App CI4 paralela

CodeIgniter **4.7** vive en `ci4/`. CodeIgniter **3** sigue en `index.php` de la raíz. Misma BD `selesteexdb`. UI Beagle está en **E2** (`docs/e2-auth-layout.md`). Este documento describe solo el esqueleto E1.

## Cómo levantar CI4 (desarrollo)

```bash
cd ci4
cp env .env   # luego completar hostname/usuario/clave/base (no versionar .env)
# app.baseURL = 'http://localhost:8080/'
php spark serve --port 8080
```

- Home: http://localhost:8080/
- Salud: http://localhost:8080/health  (`database` = `ok` o `unavailable`)

Tests:

```bash
cd ci4 && ./vendor/bin/phpunit --no-coverage
```

## Cómo enrutar `/v2/` (mismo vhost que CI3)

El `.htaccess` de la raíz manda ` /v2/* ` a `v2/index.php` (que arranca `ci4/public`). El resto sigue en CI3.

En `.env` de CI4, cuando se sirva bajo subpath:

```
app.baseURL = 'http://TU-HOST/v2/'
```

No hay migraciones destructivas. No se apaga CI3.
