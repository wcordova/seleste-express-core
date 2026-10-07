# Tests E0 (caracterización CI3)

No reescriben negocio. Fijan el contrato leído del código y del dump SQL. La prueba de BD en vivo se **omite** si MySQL no está arriba (no es fallo).

```bash
cd tests/e0
composer install
./vendor/bin/phpunit
```

Opcional, contra la misma BD que CI3 (solo lectura): dejar MySQL escuchando y las credenciales en `application/config/database.php` (no se copian aquí).

No hay que levantar el front CI3 para esta suite.
