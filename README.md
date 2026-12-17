# 🎮 IBC Games

Catálogo web de videojuegos organizado por categorías, con ficha de cada juego, tráiler y valoraciones de los usuarios registrados.

**Demo:** próximamente en Laravel Cloud

> Para valorar juegos sin registrarte, entra con **demo@ibcgames.test** / **demo1234**.

## Funcionalidades

- **Catálogo público por categorías** (acción, aventura, etc.) con la valoración media de cada juego.
- **Ficha de juego** con descripción, imagen y tráiler de YouTube en una ventana modal.
- **Valoraciones de 1 a 5 estrellas** para usuarios registrados; cada usuario puede cambiar su nota.
- **Autenticación** con Laravel Breeze (registro, login, perfil y recuperación de contraseña).

## Tecnologías

Laravel 11 · PHP 8.2 · Blade · Bootstrap · Tailwind CSS · Vite · SQLite / MySQL · PHPUnit

## Ejecutar en local

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed   # categorías, juegos, cuenta demo y valoraciones de ejemplo
php artisan serve
```

Abre http://localhost:8000.

## Tests

```bash
php artisan test
```

## Despliegue en Laravel Cloud

1. **New application** → conecta este repositorio (rama `main`) y añade una base de datos.
2. **Build commands:** `composer install --no-dev --optimize-autoloader` y `npm ci && npm run build`.
3. **Deploy commands:** `php artisan migrate --force` y `php artisan db:seed --force` (el seeder es idempotente).

## Autor

Sergio Reyes · [Portfolio](https://sergio15396.github.io/portfolio/) · [GitHub](https://github.com/sergio15396)
