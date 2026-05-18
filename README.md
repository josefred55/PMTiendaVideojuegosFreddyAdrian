🎮 GameVault · Sistema de Gestión
Aplicación web CRUD desarrollada en PHP + MySQL para la gestión de una plataforma de compra, venta y alquiler de videojuegos. Incluye gestión de usuarios, catálogo de videojuegos, y un panel de consultas con vistas y procedimientos almacenados.

📋 Requisitos previos

XAMPP / WAMP o cualquier servidor con Apache + PHP 8.x + MariaDB/MySQL
Navegador moderno


🗂️ Estructura del proyecto
gamevault/
├── config/
│   ├── db.php              # Conexión PDO a la base de datos
│   └── db.example.php      # Plantilla de configuración (sin credenciales)
├── css/
│   └── styles.css          # Estilos globales (dark gaming aesthetic)
├── database/
│   └── plataforma.sql      # Dump completo de la base de datos
├── pag/
│   ├── usuario/
│   │   ├── usuarios.php        # Listado de usuarios
│   │   ├── nuevoUsuario.php    # Formulario de alta
│   │   └── editarUsuario.php   # Formulario de edición/eliminación
│   ├── videojuego/
│   │   ├── videojuegos.php     # Listado de videojuegos
│   │   ├── nuevoVideojuego.php # Formulario de alta
│   │   └── editarVideojuego.php# Formulario de edición/eliminación
│   └── consultas.php      # Panel de vistas y procedimientos
└── index.php               # Página principal (catálogo de videojuegos)

⚙️ Instalación
1. Clonar el repositorio
bashgit clone https://github.com/tu-usuario/gamevault.git
Coloca la carpeta dentro de htdocs (XAMPP) o www (WAMP).
2. Configurar la base de datos
Abre phpMyAdmin (http://localhost/phpmyadmin) e importa el archivo:
database/plataforma.sql
O desde terminal:
bashmysql -u root -p < database/plataforma.sql
Esto creará el schema plataforma con todas las tablas, vistas y procedimientos almacenados.
3. Configurar la conexión
Copia el archivo de ejemplo y edítalo con tus credenciales:
bashcp config/db.example.php config/db.php
php// config/db.php
$host   = 'localhost';   // o 127.0.0.1
$dbname = 'plataforma';
$user   = 'root';        // tu usuario de MySQL
$pass   = '';            // tu contraseña
4. Abrir la aplicación
http://localhost/gamevault/

🧩 Funcionalidades
Usuarios

index.php (muestra los usuarios): Listado con búsqueda, filtros y paginación (DataTables)

nuevoUsuario.php: Formulario de alta con validación. 

editarUsuario.php: Edición de datos y eliminación con confirmación

Videojuegos

videojuegos.php: Catálogo completo con badge de disponibilidad

nuevoVideojuego.php: Alta de título. 

editarVideojuego.php: edición de precio, stock, etc. con eliminación

Consultas
Panel unificado para ejecutar directamente desde el navegador:
Vistas disponibles:

Videojuegos en stock
Más vendidos (Top 10)
Top alquilados
Alquileres activos (hoy)
Historial de compras
Ingresos por ventas
Gasto por usuario
Juegos por categoría
Info de usuarios
Usuarios inactivos

Procedimientos almacenados:

sp_buscar_videojuego — Búsqueda por nombre (parcial)
sp_historial_usuario — Historial completo de un usuario (compras, ventas, alquileres)
sp_actualizar_precio_videojuego — Modifica el precio de venta
sp_marcar_sin_stock — Marca un título como no disponible
sp_actualizar_usuario — Actualiza dirección y teléfono


🛠️ Tecnologías utilizadas

PHP 8.x: Backend y lógica de servidor
MySQL / MariaDB: Base de datos relacional
PDO: Acceso seguro a la BD (prepared statements)
Bootstrap 5.3: Framework CSS responsive
Bootstrap Icons: Iconografía
DataTables 1.13: Tablas interactivas (búsqueda, paginación, orden)
SweetAlert2: Alertas y confirmaciones
Google Fonts: Tipografías Rajdhani y Exo 2

🗃️ Base de datos
Tablas principales

usuarios — Clientes de la plataforma
videojuegos — Catálogo de títulos con precios y stock
compras — Registro de compras (usuario → videojuego)
ventas — Registro de ventas de usuarios a la plataforma
alquileres — Registro de alquileres con fechas de inicio y fin

Relaciones
usuarios ──< compras >── videojuegos
usuarios ──< ventas  >── videojuegos
usuarios ──< alquileres >── videojuegos

🔒 Seguridad

Todas las consultas usan prepared statements (PDO) para prevenir inyección SQL.
Las credenciales de la base de datos están en config/db.php, que está en el .gitignore y nunca se sube al repositorio.