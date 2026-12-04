# BookManager

Sistema de gestión de librería hecho con PHP 8 (orientado a objetos), PDO y MySQL. Permite administrar **tiendas** y **títulos** (libros) desde un panel basado en Bootstrap 5.

## Funcionalidades

- Panel de inicio con el total de tiendas y títulos registrados.
- Crear, listar, editar y eliminar tiendas.
- Crear, listar, editar y eliminar títulos, cada uno asociado a una editorial.
- Validación de campos obligatorios, longitud de los ID y precio.
- Confirmación antes de eliminar.
- Consultas con sentencias preparadas y escape de la salida HTML.

## Tecnologías

- PHP 8 con PDO (`pdo_mysql`)
- MySQL (motor InnoDB)
- Bootstrap 5 y la plantilla [SB Admin v7](https://startbootstrap.com/template/sb-admin)
- Font Awesome 6

Bootstrap JS y Font Awesome se cargan desde un CDN, por lo que requieren conexión a internet.

## Estructura del proyecto

La aplicación está dentro de la carpeta `bookmanager/`:

```text
bookmanager/
├── assets/          # CSS y JavaScript
├── config/
│   ├── config.php            # Ruta base y función de escape h()
│   ├── database.php          # Conexión PDO (credenciales)
│   └── database.example.php  # Plantilla de conexión
├── database/
│   └── dblibreria.sql        # Tablas y datos de ejemplo
├── includes/        # Encabezado y pie comunes
├── models/          # Tienda.php y Titulo.php (consultas SQL)
├── views/
│   ├── tiendas/     # Páginas CRUD de tiendas
│   └── titulos/     # Páginas CRUD de títulos
└── index.php        # Panel de inicio
```

## Base de datos

| Tabla | Contenido | Clave primaria |
|---|---|---|
| `publicadores` | Editoriales | `id_pub` (4 caracteres) |
| `tiendas` | Tiendas | `id_tienda` (hasta 4 caracteres) |
| `titulos` | Libros | `id_titulo` (hasta 6 caracteres) |
