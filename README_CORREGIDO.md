> **Actualización:** Para instalar o actualizar la gestión de casos sin borrar datos, sigue [README_GESTION_CASOS.md](README_GESTION_CASOS.md). Las instrucciones anteriores de demostración no deben ejecutarse sobre una base existente.

# Proyecto Defensoría - versión corregida

## Requisitos
- PHP 8.3+
- Composer
- MySQL
- Node.js y npm

## Instalación
1. Crear la base de datos MySQL:
   `CREATE DATABASE defensoria;`
2. Revisar `.env` y colocar usuario/contraseña de MySQL.
3. Ejecutar:
   `composer install`
4. Ejecutar:
   `npm install`
5. Ejecutar:
   `php artisan key:generate`
6. Ejecutar:
   `php artisan migrate`
7. Ejecutar:
   `php artisan db:seed`
8. Ejecutar:
   `npm run build`
9. Iniciar:
   `php artisan serve`

## Pruebas
- Página principal: http://127.0.0.1:8000
- Login funcionario: http://127.0.0.1:8000/funcionarios/login
- Login ciudadano: http://127.0.0.1:8000/ciudadanos/login
- Registro ciudadano: http://127.0.0.1:8000/ciudadanos/registro

Funcionario de prueba (si el seeder original lo conserva):
- Correo: admin@defensoria.test
- Contraseña: password123

## Cambios realizados
- Se agregaron las vistas `ciudadanos/index.blade.php`, `show.blade.php` y `perfil.blade.php`.
- Se agregó un seeder básico para ciudades, respetando si la tabla se llama `ciudades` o `ciudads`.
- Se agregó esta guía de ejecución y prueba.
