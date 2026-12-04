# BookManager

Sistema de Gestión de Librería: CRUD de **Tiendas** y **Títulos** con PHP 8 (POO), PDO con sentencias
preparadas, MySQL (`dblibreria`) y la plantilla Bootstrap 5 **SB Admin v7**.

## Arquitectura POO
- `config/database.php`: clase `Database` (conexión PDO).
- `models/Tienda.php` y `models/Titulo.php`: modelos con propiedad privada `$db` y métodos CRUD.
- `views/`: vistas que consumen los modelos (sin SQL).
- `includes/header.php` y `includes/footer.php`: plantilla (sidebar + scripts).

## Instalación local (Laragon)
1. Copia la carpeta en `C:\laragon\www\bookmanager`.
2. Crea la BD `dblibreria` e importa `database/dblibreria.sql`.
3. Abre `http://localhost/bookmanager`.

## Despliegue (InfinityFree)
1. Importa `database/dblibreria.sql` en el phpMyAdmin de tu BD remota.
2. Edita `config/database.php` con host, BD, usuario y contraseña remotos.
3. Sube el contenido de la carpeta a `htdocs`.

`config/database.php` no se sube a GitHub (ver `.gitignore`); usa `config/database.example.php` como guía.
