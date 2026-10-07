# E0 — Contrato de negocio (paridad CI3)

Fuente de verdad para migrar: **el menú Beagle y los POST de cambio de estado**, no los `COMMENT` incompletos del dump SQL. Este documento congela el comportamiento observado en el árbol CI3. No cambia reglas de negocio.

**Fecha:** 2026-10-07. **App:** CodeIgniter 3.1.11. **UI:** Beagle (no Material Design).

---

## Estados de `neg_orden.estado`

| Valor | Etiqueta en UI / bitácora | Cómo se llega | Dónde se lista |
| --- | --- | --- | --- |
| 0 | Iniciado (`neg_orden_estados` = `INICIADO` al INSERT) | Alta wizard (`Orden::encabezado`); default de columna | Guías → Iniciadas (`getOrdenesList(0, 1)`) |
| 1 | Completado / Pendientes de envío (`COMPLETADO`) | `Orden::completarOrden`; o trigger `neg_consolidado_orden_AFTER_DELETE` (vuelve a 1) | Iniciadas y Pendientes (`getOrdenesList(1)`) |
| 2 | Enviado / En ruta (`ENVIADO`) | POST `cambiarEstadoOrden` estado=2 desde Pendientes | Guías → En ruta |
| 3 | Recibido (`RECIBIDO`) | POST estado=3 desde En ruta | Guías → Recibidas |
| 4 | Finalizado (`FINALIZADO`) | POST estado=4 desde Recibidas | **Sale** de Recibidas (esa lista solo pide estado 3) |
| 9 | Cancelado (`CANCELADO`) | `Orden::cancelarOrden` | No hay ítem de menú |
| 11 | Consolidado (`CONSOLIDADO`) | Trigger `neg_consolidado_orden_AFTER_INSERT` (no hay POST de app) | No hay lista de guías; la guía queda atada al consolidado |

Flujo operativo de seguimiento (menú): **1 → 2 → 3 → 4**. Desde En ruta se puede **regresar a 1**; desde Recibidas **regresar a 2**.

Código de barras / escaneo: `origen-anio-orden`. Si el POST trae `-`, `cambiarEstadoOrden` toma `explode("-", $orden)[2]` como id.

Inconsistencias que **no se “arreglan” en CI4 a ciegas** (hay que preguntar a negocio, plan §16.2):

- COMMENT de `neg_orden.estado` solo menciona 0 / 1 / 9; la app y los triggers usan también 2, 3, 4 y 11.
- El menú llama “Pendientes” al estado **1** (completado, listo para envío), no al 0.

---

## Estados de `neg_consolidado.estado`

| Valor | Etiqueta UI | Lista |
| --- | --- | --- |
| 0 | Inicializado | Consolidados → Inicializados |
| 1 | Enviado | Consolidados → Enviados **y** “En ruta” (mismo `getOrdenesList(array(1))`) |
| 2 | Recibido | Consolidados → Desconsolidar |
| 9 | Cerrado | `cerrarConsolidado` pone estado 9 |

Triggers al asignar/quitar guía:

- INSERT en `neg_consolidado_orden`: `cantidad_guias` y `neg_orden.estado = 11`.
- DELETE: `cantidad_guias` y `neg_orden.estado = 1`.

---

## Roles (`seg_roles` en dump; menú en `layout/menu.php`)

| `rol` | Nombre dump | `inactivo` dump | Menú CI3 |
| --- | --- | --- | --- |
| 1 | Administrador | 0 | Core, Clasificadores, Negocio (embarque), Guías (iniciadas + pendientes + ruta + recibidas), Consolidados (todos) |
| 2 | Consultas | 1 | Sin rama de menú |
| 3 | Reportes | 1 | Sin rama de menú |
| 4 | Envíos | 0 | Guías en ruta/recibidas; Consolidados en ruta/desconsolidar |
| 5 | Receptor US | 0 | **Sin rama de menú** (el rol existe en BD; la UI no lo usa) |

Autorización en servidor: **solo** `hay_usuario()` (sesión). Cualquier autenticado puede pegarle a URLs de Core/Cla/Neg si las conoce. El rol **solo oculta el menú**.

Login CI3: POST `username` + `password` en Base64; se compara `sha1(base64_decode($password))` y `inactivo = 0`.

---

## Gastos

`Orden` carga `cla/Model_gasto` sobre tablas `gasto` / `tipo_gasto`. **Esas tablas no están** en `public/docs/script.sql`. Confirmar DDL en producción antes de E7.

---

## PDF

`neg/Reportes::printOrden`: vista `neg/orden/print/orden2`, Dompdf, barcode Code128 de `{origen}-{anio}-{orden}`.

---

## Criterio de paridad (hasta que negocio firme otra cosa)

Al portar E7–E9, CI4 debe reproducir **estas** listas y transiciones. Si el COMMENT SQL y el menú chocan, gana el menú.
