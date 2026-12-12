# TasteLog

Aplicación web en PHP para llevar un registro de lo que ves, juegas y lees: películas, series, anime, juegos, libros y novelas visuales. Permite crear un catálogo, escribir reseñas con calificación de 1 a 5 estrellas, buscar títulos, exportar tu lista y compartirla mediante un enlace de solo lectura.

🌐 **Versión desplegada:** https://tastelog-4yji.onrender.com/index.php

> Nota: el plan gratuito de Render suspende el servicio por inactividad, así que la primera carga puede tardar unos segundos.

## Tecnologías

- PHP 8.x (con extensión `pdo_pgsql`)
- PostgreSQL
- HTML, CSS y JavaScript
- Despliegue con Docker en Render (base de datos en Neon)

## Instalación local

### 1. Clonar el repositorio

```bash
git clone https://github.com/Kier2718/tastelog.git
```

Clónalo dentro de la carpeta `htdocs` de XAMPP para que Apache lo sirva:

```bash
cd C:\xampp\htdocs
git clone https://github.com/Kier2718/tastelog.git
```

### 2. Descargar e instalar XAMPP

1. Descarga XAMPP desde https://www.apachefriends.org/es/download.html (elige una versión con PHP 8.x).
2. Ejecuta el instalador y deja marcados al menos **Apache** y **PHP**.
3. Abre el **Panel de Control de XAMPP** y presiona **Start** en el módulo **Apache**.

### 3. Habilitar PostgreSQL en PHP

TasteLog usa **PostgreSQL** (no MySQL/MariaDB, que es lo que trae XAMPP), por lo que hay dos pasos extra:

1. **Instala PostgreSQL** desde https://www.postgresql.org/download/ y recuerda la contraseña del usuario `postgres` y el puerto (por defecto `5432`).
2. **Activa las extensiones de PHP.** En el Panel de XAMPP, junto a Apache pulsa **Config → PHP (php.ini)** y quita el punto y coma (`;`) de estas líneas:

   ```ini
   extension=pdo_pgsql
   extension=pgsql
   ```

   Guarda el archivo y reinicia Apache.

### 4. Crear la base de datos

Crea una base de datos y carga el esquema con `psql` (o desde pgAdmin):

```bash
psql -U postgres -c "CREATE DATABASE tastelog;"
psql -U postgres -d tastelog -f sql/schema.sql
```

### 5. Crear el archivo `config.local.php`

Dentro de la carpeta `includes/`, crea el archivo `config.local.php` con este formato:

```php
<?php
return [
    'host'   => 'localhost',
    'port'   => port,
    'dbname' => 'nombre_db',
    'user'   => 'usuario_db',
    'pass'   => 'password',
];
```

Reemplaza los valores con los de tu instalación. Por ejemplo:

```php
<?php
return [
    'host'   => 'localhost',
    'port'   => 5432,
    'dbname' => 'tastelog',
    'user'   => 'postgres',
    'pass'   => 'tu_password',
];
```

Este archivo está en `.gitignore`, así que no se sube al repositorio.

### 6. Crear el primer usuario administrador

Desde la carpeta del proyecto ejecuta:

```bash
C:\xampp\php\php.exe crear_usuario.php "Tu Nombre" tu@correo.test "UnaClaveSegura-2026" administrador
```

> Elimina `crear_usuario.php` del servidor cuando termines si vas a desplegar la app.

### 7. Abrir la aplicación

Con Apache encendido, entra a:

```
http://localhost/tastelog/login.php
```

Inicia sesión con el usuario que creaste en el paso anterior.

## Estructura del proyecto

```
tastelog/
├── assets/          # CSS y JavaScript
├── includes/        # Conexión a la BD, consultas, seguridad, header/footer
├── sql/schema.sql   # Esquema de la base de datos (PostgreSQL)
├── *.php            # Páginas y acciones (login, catálogo, reseñas, etc.)
├── Dockerfile       # Imagen para producción
└── render.yaml      # Blueprint de despliegue en Render
```

## Despliegue

El despliegue en Render usa el `Dockerfile` y la variable de entorno `DATABASE_URL` (cadena de conexión de PostgreSQL). Cuando esa variable existe, tiene prioridad sobre `config.local.php`.

## Problemas comunes

- **`could not find driver`**: no están habilitadas `pdo_pgsql` / `pgsql` en `php.ini`, o no reiniciaste Apache.
- **`No pudimos conectar con la base de datos`**: revisa host, puerto, nombre, usuario y contraseña en `includes/config.local.php`, y que el servicio de PostgreSQL esté corriendo.
- **Apache no inicia**: otro programa puede estar usando el puerto 80; cámbialo en la configuración de Apache o ciérralo.
