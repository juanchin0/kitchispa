# KitChispa

Proyecto de la materia de Negocios Electrónicos.

- **Autor:** Juan Gómez Martínez — Instituto Tecnológico de Tláhuac II
- **Negocio (nombre tentativo):** KitChispa, una tienda en línea de kits y componentes de electrónica para estudiantes, con guías paso a paso.
- **Tecnología:** Laravel (PHP)

## Requisitos

- PHP 8.2 o superior
- Composer
- Un gestor de base de datos (MySQL, MariaDB o SQLite)
- Git

## Instalación desde cero

1. Clona el repositorio:

   ```bash
   git clone https://github.com/juanchin0/kitchispa.git
   cd kitchispa
   ```

2. Instala las dependencias de PHP:

   ```bash
   composer install
   ```

3. Crea tu archivo de configuración a partir del ejemplo (el `.env` **nunca** se sube al repositorio):

   ```bash
   cp .env.example .env
   ```

4. Genera la llave de la aplicación:

   ```bash
   php artisan key:generate
   ```

5. Edita el archivo `.env` y revisa estos valores:

   ```env
   APP_NAME=KitChispa
   APP_DEBUG=true
   APP_URL=http://localhost:8000
   DB_DATABASE=kitchispa
   DB_USERNAME=tu_usuario
   DB_PASSWORD=tu_contraseña
   ```

6. Crea la base de datos `kitchispa` en tu gestor y ejecuta las migraciones:

   ```bash
   php artisan migrate
   ```

7. Levanta el servidor y abre <http://localhost:8000> en el navegador:

   ```bash
   php artisan serve
   ```

## Seguridad

El archivo `.env` contiene contraseñas y llaves, por eso está en `.gitignore` junto con la carpeta `/vendor`.
