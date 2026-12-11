# Gestión de productos

Aplicación PHP para administrar productos con MySQL.

## Requisitos

- PHP 8.1 o superior con las extensiones `pdo` y `pdo_mysql`.
- MySQL o MariaDB.

## Configuración

1. Crea la base de datos `practicas` e importa `migrations/tablas.sql`.
2. Si tus credenciales difieren de las locales predeterminadas, define `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASSWORD` en el entorno antes de iniciar PHP.
3. Desde el directorio `php_monolit`, inicia el servidor con:

   ```sh
   php -S 127.0.0.1:8000 -t public public/index.php
   ```

4. Abre <http://127.0.0.1:8000/>.

El directorio `public` es el document root; no inicies el servidor exponiendo la raíz del proyecto.