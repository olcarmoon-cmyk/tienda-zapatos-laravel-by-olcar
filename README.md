# Tienda de Zapatos

Sistema web en Laravel para administrar una tienda de zapatos. Incluye autenticacion con Breeze, roles de usuario, productos, categorias, clientes, ventas con detalle, dashboard, API JSON, migraciones, seeders, factories y pruebas basicas.

## Tecnologias

- PHP 8.2+
- Laravel 12
- MySQL
- Laravel Breeze
- Blade
- Bootstrap 5 por CDN
- Vite y npm
- PHPUnit

## Requisitos

- PHP 8.2 o superior
- Composer
- Node.js y npm
- MySQL o MariaDB
- Extension PHP para MySQL habilitada

## Instalacion

1. Instalar dependencias PHP:

```bash
composer install
```

2. Instalar dependencias frontend:

```bash
npm install
```

3. Crear el archivo `.env`:

```bash
cp .env.example .env
```

En Windows tambien puede copiarse manualmente `.env.example` como `.env`.

4. Generar la clave de aplicacion:

```bash
php artisan key:generate
```

5. Configurar MySQL en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tienda_zapatos
DB_USERNAME=root
DB_PASSWORD=
```

6. Crear la base de datos `tienda_zapatos` en MySQL.

7. Compilar assets:

```bash
npm run build
```

8. Ejecutar migraciones y seeders:

```bash
php artisan migrate --seed
```

9. Levantar el servidor:

```bash
php artisan serve
```

10. Ejecutar pruebas:

```bash
php artisan test
```

## Usuario de Prueba

Administrador:

- Email: `admin@tienda.com`
- Password: `password`

Vendedor:

- Email: `vendedor@tienda.com`
- Password: `password`

## Roles

- `admin`: administra productos y registra usuarios.
- `vendedor`: ve productos, crea clientes y registra ventas.

## Rutas Web Principales

- `GET /login`: inicio de sesion.
- `POST /logout`: cerrar sesion.
- `GET /dashboard`: panel principal.
- `GET /productos`: listado de productos.
- `GET /productos/create`: crear producto, solo admin.
- `GET /clientes`: listado de clientes.
- `GET /clientes/create`: crear cliente.
- `GET /ventas`: listado de ventas.
- `GET /ventas/create`: registrar venta.
- `GET /ventas/{id}`: detalle de venta.
- `GET /register`: registrar usuarios, solo admin autenticado.

## Endpoints API

La API es publica para pruebas academicas con Postman.

- `GET /api/productos`
- `GET /api/productos/{id}`
- `POST /api/productos`
- `GET /api/clientes`
- `POST /api/clientes`
- `GET /api/ventas`
- `GET /api/ventas/{id}`

Ejemplo para crear cliente:

```json
{
  "Nombre": "Cliente API",
  "Telefono": "76543210",
  "Correo": "cliente.api@example.com"
}
```

Ejemplo para crear producto:

```json
{
  "Nombre": "Zapatilla Urbana",
  "Marca": "Puma",
  "Talla": 40,
  "Color": "Negro",
  "Precio": 250.50,
  "Stock": 20,
  "IdCategoria": 1
}
```

## Flujo de Ventas

El vendedor selecciona un cliente y agrega uno o varios productos con sus cantidades. El sistema valida que exista stock suficiente, calcula subtotales por producto, registra la venta, guarda los detalles y descuenta el stock de cada producto vendido.

## Base de Datos

El proyecto usa nombres de tablas y columnas existentes para mantener compatibilidad con las vistas y modelos:

- `Categoria`: `Id`, `Nombre`
- `Cliente`: `Id`, `Nombre`, `Telefono`, `Correo`
- `Producto`: `Id`, `Nombre`, `Marca`, `Talla`, `Color`, `Precio`, `Stock`, `Imagen`, `IdCategoria`
- `Venta`: `Id`, `Fecha`, `IdCliente`, `IdUsuario`, `Total`
- `DetalleVenta`: `Id`, `IdVenta`, `IdProducto`, `Cantidad`, `Precio`, `SubTotal`
- `users`: incluye `role` con valores `admin` o `vendedor`

## Datos de Prueba

Los seeders crean categorias, usuarios, clientes, productos, ventas y detalles. En conjunto generan mas de 500 registros de prueba para usar el sistema inmediatamente despues de `php artisan migrate --seed`.
