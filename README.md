# Proyecto Laravel - ejemplo-app

Este repositorio contiene una pequeña aplicación Laravel con un CRUD de `clientes` (nombre, apellido, carnet, correo, teléfono, términos - booleano).

Este README recoge los pasos necesarios para que otro desarrollador pueda levantar el proyecto rápidamente, con y sin Docker.

Requisitos
- PHP 8.1+ (según versión del proyecto)
- Composer
- Node.js + npm (para assets si los necesitas)
- PostgreSQL (si trabajas sin Docker) o Docker + Docker Compose

Archivos importantes
- Rutas web: `routes/web.php`
- Rutas API: `routes/api.php` (expuestas en `/api/clientes`)
- Modelo: `app/Models/Cliente.php`
- Controlador: `app/Http/Controllers/ClienteController.php`
- Migración: `database/migrations/2025_12_19_030000_create_clientes_table.php`
- Vistas Blade: `resources/views/clientes/*`
- Configuración CORS: `config/cors.php`

1) Configuración local (sin Docker)
1. Clona el repositorio y entra en el directorio:
   cd example-app

2. Instala dependencias PHP y JS:
   composer install
   npm install

3. Copia el archivo de entorno y ajusta variables:
   cp .env.example .env
   - Ajusta `APP_URL`, `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` según tu entorno local.
   - Si vas a usar la base de datos local PostgreSQL, asegúrate de que `DB_DATABASE` existe y las credenciales son correctas.

4. Genera la llave de la aplicación:
   php artisan key:generate

5. Ejecuta migraciones y seeders (si aplica):
   php artisan migrate
   php artisan db:seed   # opcional si tienes seeders

6. Compila assets (opcional):
   npm run build
   o en modo dev:
   npm run dev

7. Levanta servidor de desarrollo:
   php artisan serve
   -> La app estará disponible en http://127.0.0.1:8000

2) Levantar solo la BBDD con Docker Compose (recomendado para aislar la DB)
Este repositorio incluye un `docker-compose.yml` que arranca un servicio Postgres.

1. Inicia Docker Compose:
   docker compose up -d

   Esto iniciará el servicio `postgres` (según `docker-compose.yml`).

2. Cambia la variable DB_HOST en tu `.env` a `postgres` (nombre del servicio en docker-compose)
   DB_HOST=postgres
   DB_PORT=5432
   DB_DATABASE=prueba
   DB_USERNAME=postgres
   DB_PASSWORD=00000000

3. Limpia caché de configuración (para que Laravel lea el .env actualizado):
   php artisan config:clear

4. Ejecuta migraciones apuntando a la base de datos dockerizada:
   php artisan migrate

Notas: si prefieres que la aplicación también corra dentro de un contenedor, puedes añadir un servicio `app` en `docker-compose.yml` y construir una imagen PHP+Composer+Node. Actualmente el `docker-compose.yml` incluido solo arranca Postgres.

3) API - endpoints y ejemplos
Rutas principales (API REST):
- GET  /api/clientes          -> listar (paginado)
- POST /api/clientes          -> crear
- GET  /api/clientes/{id}     -> ver detalle
- PUT  /api/clientes/{id}     -> actualizar
- DELETE /api/clientes/{id}   -> eliminar

Ejemplo curl (crear cliente):
curl -X POST http://127.0.0.1:8000/api/clientes \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"nombre":"Juan","apellido":"Pérez","carnet":"123","correo":"juan@example.com","telefono":"5551234","terminos":true}'

Ejemplo GET (lista):
curl -H "Accept: application/json" http://127.0.0.1:8000/api/clientes

Nota sobre CSRF y rutas web: las rutas dentro de `routes/web.php` usan formularios Blade y CSRF. Para peticiones API desde frontends externos, usa las rutas en `routes/api.php`.

4) CORS (para usar desde React/Vue/otro frontend)
- El proyecto incluye `config/cors.php`. Por defecto para desarrollo hemos añadido `http://localhost:3000` y `http://localhost:8080`.
- Si tu frontend corre en otro puerto/origen, añade ese origen a `config/cors.php` en `allowed_origins`.
- Después de editar `config/cors.php` ejecuta:
  php artisan config:clear

Si usas cookies/sesión (Sanctum):
- `supports_credentials` debe estar en `true`.
- No uses `'*'` en `allowed_origins` cuando `supports_credentials` sea true.
- En el frontend usa `fetch(..., { credentials: 'include' })` y llama a `/sanctum/csrf-cookie` antes de autenticar.

5) Problemas comunes
- Error CORS en navegador pero funciona en Postman: Postman no está sujeto a CORS. Verifica `config/cors.php` y que Laravel esté devolviendo headers CORS (usa `curl -i -X OPTIONS ...` para depurar).
- Ruta API no encontrada: asegúrate de que `routes/api.php` existe y que no hay cache de rutas. Ejecuta `php artisan route:list` y `php artisan route:clear`.
- Migraciones fallan: verifica credenciales DB en `.env` y que la base de datos exista (o crea la DB antes de migrar).

6) Comandos útiles resumidos
- composer install
- npm install
- cp .env.example .env
- php artisan key:generate
- docker compose up -d    # inicia Postgres (si usas docker)
- php artisan config:clear
- php artisan migrate
- php artisan db:seed
- php artisan serve

7) Contribuir / pruebas
- Ramas: usa `dev` para desarrollo.
- Tests: si añades tests ejecuta `vendor/bin/phpunit` o `./vendor/bin/pest` según configuración.

Contacto
- Si algo falla, pega la salida del comando que ejecutaste y el error para poder ayudarte.

---

Este README es una guía mínima para arrancar el proyecto localmente y con Docker Compose para la base de datos. Si quieres, puedo añadir un `Dockerfile` y un servicio `app` en `docker-compose.yml` para que toda la aplicación corra en contenedores y se pueda levantar únicamente con `docker compose up -d`.
