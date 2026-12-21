# Library JWT API

API REST de biblioteca construida con **Laravel 12** y **PHP 8.2+**. Registra usuarios, emite tokens **JWT** y expone un CRUD de libros protegido por autenticación.

Si buscas la versión web clásica con PHP puro y MySQL, mira [library-system-php](https://github.com/javacachava/library-system-php).

## Stack

| Componente | Detalle |
|---|---|
| Framework | `laravel/framework` ^12.0 |
| PHP | >= 8.2 |
| Autenticación | `tymon/jwt-auth` ^2.0 (guard `api`) |
| Base de datos | SQLite por defecto (`DB_CONNECTION=sqlite` en `.env.example`) |
| Pruebas | PHPUnit (`tests/Feature/AuthAndBooksApiTest.php`) |

## Instalación

```bash
git clone https://github.com/javacachava/library-jwt-api.git
cd library-jwt-api

composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate
php artisan serve
```

La API queda en `http://localhost:8000/api`. Las variables de JWT en `.env` son `JWT_SECRET`, `JWT_TTL` (60 minutos por defecto) y `JWT_REFRESH_TTL`.

## Endpoints

Todas las rutas cuelgan de `/api`.

| Método | Ruta | Auth | Descripción |
|---|---|---|---|
| POST | `/auth/register` | No | Crea un usuario y devuelve `token` y `user` (201) |
| POST | `/auth/login` | No | Devuelve `token` con `email` y `password` |
| POST | `/auth/logout` | Sí | Invalida el token actual |
| GET | `/auth/me` | Sí | Datos del usuario autenticado |
| GET | `/books` | Sí | Lista los libros |
| GET | `/books/{id}` | Sí | Detalle de un libro |
| POST | `/books` | Sí | Crea un libro |
| PUT / PATCH | `/books/{id}` | Sí | Actualiza un libro |
| DELETE | `/books/{id}` | Sí | Elimina un libro |

Las rutas protegidas esperan la cabecera `Authorization: Bearer <token>`.

### Validaciones

- **Registro:** `name` (obligatorio, máx. 255), `email` (obligatorio, único), `password` (mín. 8 y `password_confirmation`).
- **Libro:** `title` y `author` (obligatorios, máx. 255), `isbn` (obligatorio, único, máx. 20), `available_copies` (entero >= 0).

Los errores de validación devuelven 422 con el detalle en `errors`.

### Ejemplo

```bash
# Registrar y guardar el token
curl -X POST http://localhost:8000/api/auth/register \
  -H "Accept: application/json" \
  -d "name=Ana" -d "email=ana@example.com" \
  -d "password=password123" -d "password_confirmation=password123"

# Crear un libro
curl -X POST http://localhost:8000/api/books \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>" \
  -d "title=Cien años de soledad" -d "author=Gabriel García Márquez" \
  -d "isbn=9780060883287" -d "available_copies=3"
```

## Pruebas

```bash
php artisan test
```

## Estructura relevante

```text
app/Http/Controllers/AuthController.php   # registro, login, logout, me
app/Http/Controllers/BookController.php   # CRUD de libros
app/Models/Book.php
routes/api.php
database/migrations/2026_08_24_000000_create_books_table.php
tests/Feature/AuthAndBooksApiTest.php
```
