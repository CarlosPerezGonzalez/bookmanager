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

`titulos.id_pub` es una clave foránea hacia `publicadores`. El script SQL incluye datos de ejemplo. Las editoriales no se administran desde la aplicación.

## Instalación local (Laragon)

1. Clona el repositorio:

   ```bash
   git clone https://github.com/CarlosPerezGonzalez/bookmanager.git
   ```

2. Copia la carpeta interna `bookmanager/` a `C:\laragon\www\`.
3. Inicia Apache y MySQL desde Laragon.
4. Crea una base de datos llamada `dblibreria` e importa `database/dblibreria.sql`. El script no crea la base de datos.
5. Revisa las credenciales en `config/database.php`. Por defecto usa `localhost`, usuario `root` y contraseña vacía. Si el archivo no existe, copia `config/database.example.php` como `config/database.php`.
6. Abre `http://localhost/bookmanager`.

## Despliegue (InfinityFree)

1. Crea una base de datos desde **MySQL Databases** e importa `database/dblibreria.sql` con phpMyAdmin.
2. En `config/database.php`, cambia el host, el nombre de la base de datos, el usuario y la contraseña.
3. Sube el contenido de la carpeta `bookmanager/` a `htdocs`.

No subas las credenciales de producción al repositorio.

## Limitaciones

- No hay inicio de sesión: cualquiera con acceso a la URL puede modificar los datos.
- Los formularios no tienen protección CSRF.
- Algunos mensajes de error muestran detalles internos de la base de datos.

Antes de usarlo con datos reales conviene resolver estos puntos.

## Créditos

La interfaz usa [SB Admin](https://github.com/StartBootstrap/startbootstrap-sb-admin) de Start Bootstrap, con licencia MIT.
