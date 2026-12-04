# BookManager

Sistema de gestión de librería: inventario de libros (títulos) y red de tiendas de distribución.
Proyecto final de Programación Web — ITLA.

**Demo en línea:** http://tusitio.atwebpages.com

## Funcionalidades

- **Tiendas:** listar, crear, editar y eliminar tiendas.
- **Títulos:** listar, crear, editar y eliminar libros. La editorial se elige en un `<select>` cargado desde la tabla `publicadores`.
- Dashboard con plantilla Bootstrap 5 y sidebar para navegar entre Inicio, Tiendas y Títulos.
- Validaciones en PHP (nombre de tienda obligatorio, precio no negativo).

## Tecnologías

- PHP 8 orientado a objetos, con PDO y sentencias preparadas
- MySQL
- Bootstrap 5 (plantilla de dashboard)

## Estructura del proyecto

```
bookmanager/
├── config/
│   ├── database.php           # credenciales reales (no se sube al repositorio)
│   └── database.example.php   # plantilla de configuración
├── models/
│   ├── Tienda.php
│   └── Titulo.php
├── views/
│   ├── tiendas/               # index, crear, editar, eliminar
│   └── titulos/               # index, crear, editar, eliminar
├── database/
│   └── dblibreria.sql         # script de la base de datos
├── assets/                    # CSS y JS de la plantilla
└── index.php
```

## Instalación local

Requisitos: PHP 8 y MySQL (por ejemplo, con Laragon o XAMPP).

1. Clonar el repositorio:
   ```
   git clone https://github.com/usuario/bookmanager.git
   ```
2. Crear una base de datos llamada `dblibreria` e importar `database/dblibreria.sql`.
3. Copiar `config/database.example.php` como `config/database.php` y completar host, base de datos, usuario y contraseña.
4. Servir la carpeta del proyecto con el servidor web (o con `php -S localhost:8000` dentro de ella) y abrirla en el navegador.

## Despliegue

El proyecto está publicado en AwardSpace (hosting gratuito). La base de datos se importó desde phpMyAdmin y los archivos se subieron por FTP.

## Autor

Carlos Rodríguez — ITLA
