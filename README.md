# Mis Tareas

Mini-aplicación de gestión de tareas personales desarrollada en Laravel. Permite crear, editar, completar y eliminar tareas, sin necesidad de registrarse.

- **Desarrollador:** Sebastián Castañeda Hoyos
- **Perfil a aplicar:** Desarrollo
- **Demo publica:** https://mis-tareas-3tgg.onrender.com/tareas

## Stack

- PHP 8.3.37
- Laravel 11.57.2, con vistas Blade
- SQLite en local y PostgreSQL (Neon) en la demo
- Bootstrap 5.3 desde CDN
- PHPUnit para las pruebas
- Docker y Render para el despliegue

- - **Render y Neon:** solo se usan para la demo pública. Para correr el proyecto localmente no se necesita ninguno de los dos.

## Cómo correr el proyecto localmente

Se necesita de Git, Composer y PHP 8.3 o superior con las extensiones `fileinfo`, `mbstring`, `openssl`, `pdo_sqlite`, `sqlite3` y `zip`. Se puede si estan con activas con `php -m`. No requiere Node ni instalar un servidor de base de datos.

En caso no esten instaladas en la maquina, realizar lo siguiente desde la terminal de powershell

 1. Instalar Git y PHP:

   ```powershell
   winget install --id Git.Git -e
   winget install --id PHP.PHP.8.3 -e
   ```

2. Cerrar PowerShell y abrirlo de nuevo, para que reconozca los programas instalados

3. Instalar Composer con `Composer-Setup.exe`, desde https://getcomposer.org/download/. Si ofrece crear el archivo `php.ini`, aceptar.

4. Activar las extensiones:

   ```powershell
   $ini = php -r "echo php_ini_loaded_file();"
   Copy-Item $ini "$ini.bak"
   (Get-Content $ini) -replace '^\s*;\s*extension=(fileinfo|mbstring|openssl|pdo_sqlite|sqlite3|zip)\s*$', 'extension=$1' | Set-Content $ini
   ```

5. Comprobar que aparecen las seis extensiones:

   ```powershell
   php -m | Select-String "fileinfo|mbstring|openssl|pdo_sqlite|sqlite3|zip"
   ```


### Pasos para correr el proyecto localmente

1. Clonar el repositorio:

Crear una carpeta con el nombre Prueba_Tecnica_AppPHP en el PC y luego dentro de powershell hacer lo siguiente

   ```bash
   git clone https://github.com/VirtualViking/Prueba_Tecnica_AppPHP.git
   cd Prueba_Tecnica_AppPHP
   code .
   ```

2. Instalar las dependencias desde powershell:

   ```bash
   composer install
   ```

3. Configurar el entorno. El archivo `.env.example` ya viene listo para usar SQLite:

   ```bash
   php -r "copy('.env.example', '.env');"
   php artisan key:generate
   ```

4. Crea la base de datos y sus tablas:

   ```bash
   php -r "touch('database/database.sqlite');"
   php artisan migrate
   ```

5. Inicia el servidor:

   ```bash
   php artisan serve
   ```

6. Abrir http://127.0.0.1:8000/tareas

## Pruebas

```bash
php artisan test
```

Las pruebas usan una base de datos temporal en memoria, así que no modifican las tareas en local.

## Notas

- **Datos locales:** las tareas se guardan en `database/database.sqlite`, en el computador de manera local, y se conservan al reiniciar el servidor. Ese archivo no se sube al repositorio, por lo que cada persona empieza con una lista vacía.
- **Datos de la demo:** la demo usa su propia base de datos y no pide iniciar sesión, así que todos los visitantes ven y pueden modificar las mismas tareas.
- **Primera visita a la demo:** el plan gratuito de Render suspende la aplicación tras 15 minutos sin visitas. La siguiente visita puede tardar cerca de un minuto en cargar.
- **Zona horaria:** la aplicación usa `America/Bogota`. Con UTC, que es el valor por defecto de Laravel, después de las 7:00 p. m. en Colombia se rechazaría la fecha de hoy como fecha límite.
- **Versión de Laravel:** la prueba pide Laravel 10 u 11, que ya no reciben actualizaciones de seguridad, y las versiones recientes de Composer bloquean su instalación. Por eso `composer.json` incluye una excepción solo para `laravel/framework`. En un proyecto real usaría una versión con soporte.

## Otros entregables

- [RESPUESTAS.md](RESPUESTAS.md): teoría
- [CONSULTAS.sql](CONSULTAS.sql): consultas SQL
- [IA.md](IA.md): uso de herramientas de IA
- [QA.md](QA.md): Casos de pruebas y Bugs 
