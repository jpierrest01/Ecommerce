# Guía de despliegue — MiTienda (Laravel 12 + Stripe Test Mode)

Este documento describe, en orden, los pasos para poner en marcha el proyecto
en un servidor Linux (Ubuntu/Debian con PHP-FPM + Nginx/Apache y MySQL) una vez
que los archivos fuente ya fueron subidos (por ejemplo a `/var/www/tienda-laravel`).

> Requisitos previos en el servidor: PHP >= 8.2 con extensiones
> `pdo_mysql`, `mbstring`, `xml`, `curl`, `fileinfo`, `tokenizer`, `ctype`,
> Composer 2.x y un servidor MySQL 8.x accesible.

## 1. Instalar dependencias (sin paquetes de desarrollo)

```bash
cd /var/www/tienda-laravel
composer install --no-dev --optimize-autoloader
```

## 2. Crear y configurar el archivo `.env`

```bash
cp .env.example .env
php artisan key:generate
```

Edita `.env` y completa, como mínimo:

```
APP_URL=https://tu-dominio.com
DB_DATABASE=tienda_laravel
DB_USERNAME=tienda_user
DB_PASSWORD=TU_PASSWORD_SEGURO

# Llaves de prueba (Test/Dev) desde https://dashboard.stripe.com/test/apikeys
STRIPE_KEY=pk_test_xxxxxxxxxxxxxxxxxxxxxxxxxxxx
STRIPE_SECRET=sk_test_xxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

## 3. Crear la base de datos y el usuario en MySQL

```sql
CREATE DATABASE tienda_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'tienda_user'@'localhost' IDENTIFIED BY 'TU_PASSWORD_SEGURO';
GRANT ALL PRIVILEGES ON tienda_laravel.* TO 'tienda_user'@'localhost';
FLUSH PRIVILEGES;
```

## 4. Ejecutar migraciones y seeders

```bash
php artisan migrate --seed --force
```

Esto crea las tablas (`users`, `products`, `orders`, `order_items`, etc.) y
siembra 1 cuenta administradora y 10 productos de catálogo.

## 5. Enlace de almacenamiento y permisos de carpetas

```bash
php artisan storage:link
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

## 6. Cachear configuración/rutas y verificar credenciales de prueba

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

- **Panel admin:** `admin@tienda.com` / `password`
- **Tarjeta de prueba Stripe:** `4242 4242 4242 4242`, cualquier fecha futura, cualquier CVC de 3 dígitos.

> Si más adelante cambias `.env`, recuerda ejecutar
> `php artisan config:clear && php artisan config:cache` para refrescar la caché.

## Notas sobre Stripe

- El proyecto usa **Stripe Checkout en modo de pruebas** mediante el cliente HTTP
  nativo de Laravel (`Http::withToken(...)`), sin SDK adicional en `composer.json`.
- Si `STRIPE_KEY`/`STRIPE_SECRET` no están configuradas, el checkout sigue
  funcionando y la orden se guarda como `pending`, mostrando un aviso con el
  enlace para obtener las llaves gratuitas de prueba.
- El webhook de retorno exitoso (`/pago/exito`) verifica el `payment_status`
  directamente contra la API de Stripe antes de marcar la orden como `paid`.
