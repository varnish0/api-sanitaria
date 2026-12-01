# API Sanitaria

API REST en Laravel que simula la gestión de datos médicos de un servicio público de salud. Solo API (sin frontend).

## Puesta en marcha

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate:fresh --seed
```

Con Laravel Herd queda disponible en `http://apimedica.test` (o `php artisan serve` → cambia `base_url` en Postman).

## Usuarios de prueba (contraseña `password`)

| Email | Rol |
|---|---|
| medico@salud.test | médico |
| paciente1@salud.test | paciente |
| paciente2@salud.test | paciente |

## Autenticación

`POST /api/login` devuelve un token (se guarda hasheado en la tabla `api_tokens`, caduca a las 24 h). Se puede enviar como:

- Cabecera `Authorization: Bearer <token>`
- Cabecera `X-API-TOKEN: <token>`
- Parámetro `?token=<token>`

Middlewares: `api.token` (401 si falta o no es válido) y `role:medico` (403 si no es médico).

## Endpoints

| Método | Ruta | Acceso | Descripción |
|---|---|---|---|
| POST | /api/register | público | Registro (siempre como paciente) |
| POST | /api/login | público | Login, devuelve token |
| POST | /api/logout | token | Revoca el token actual |
| GET | /api/me | token | Datos médicos + historial propio |
| GET | /api/me/history | token | Historial propio |
| PATCH | /api/me/biometrics | token | Actualiza peso y/o altura |
| GET | /api/patients | médico | Lista de pacientes |
| GET | /api/patients/{id} | médico | Ficha e historial completo |
| POST | /api/patients/{id}/records | médico | Añade entrada al historial |
| PATCH | /api/patients/{id}/allergies | médico | Modifica alergias |

Todas las respuestas siguen el formato:

```json
{ "success": true, "message": "...", "data": {} }
```

## Postman

En `postman/` están la colección y el entorno. Importa ambos en Postman y ejecuta la colección completa con el Runner (los logins guardan los tokens automáticamente). También con Newman:

```bash
npx newman run postman/API_Sanitaria.postman_collection.json -e postman/API_Sanitaria.postman_environment.json
```
