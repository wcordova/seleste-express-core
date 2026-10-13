# E2 — Auth y layout Beagle

Login, logout, dashboard y shell Beagle en CI4. El negocio sigue en CI3.

## URLs

| Qué | spark (`:8080`) | strangler |
| --- | --- | --- |
| Login | `/login` | `/v2/login` |
| Dashboard | `/dashboard` | `/v2/dashboard` |
| Logout | `/logout` | `/v2/logout` |
| Salud | `/health` | `/v2/health` |

En `.env` de `ci4/`: `app.ci3BaseURL = 'http://localhost:8000/'` (menú mixto).

## Qué no entra

CRUD personas/roles/usuarios (E3), SOAP Banguat (E11), Material Design, corte de CI3.
