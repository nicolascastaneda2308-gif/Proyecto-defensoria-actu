> **Actualización:** Para instalar o actualizar la gestión de casos sin borrar datos, sigue [README_GESTION_CASOS.md](README_GESTION_CASOS.md). Las instrucciones anteriores de demostración no deben ejecutarse sobre una base existente.

# Defensoría del Pueblo — versión para demostración

Esta versión incluye autenticación separada, registro de ciudadanos, gestión de ciudadanos y un módulo funcional de PQRS.

## Requisitos
- PHP 8.3 o superior
- Composer
- MySQL 8+ / MariaDB
- Node.js y npm

## Instalación
1. Crea la base de datos:
   ```sql
   CREATE DATABASE defensoria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Abre el proyecto en VS Code.
3. Revisa `.env`: `DB_DATABASE=defensoria`, `DB_USERNAME=root` y la contraseña de tu MySQL.
4. Ejecuta:
   ```bash
   composer install
   npm install
   php artisan key:generate
   php artisan migrate # no borra datos
   npm run build
   php artisan serve
   ```
5. Abre `http://127.0.0.1:8000`.

## Usuarios de demostración
### Funcionario
- Correo: `admin@defensoria.test`
- Contraseña: `password123`

### Ciudadano
- Correo: `ciudadano@defensoria.test`
- Contraseña: `password123`

## Recorrido recomendado para la exposición
1. Entrar a `/ciudadanos/registro` y mostrar las validaciones.
2. Entrar como ciudadano en `/ciudadanos/login`.
3. Abrir **Mis PQRS** y crear una nueva solicitud.
4. Mostrar el número de radicado y el estado `Recibida`.
5. Cerrar sesión.
6. Entrar como funcionario en `/funcionarios/login`.
7. Mostrar el dashboard con los indicadores.
8. Abrir **PQRS**, buscar el radicado, asignar funcionario, cambiar estado y escribir una respuesta.
9. Cerrar sesión y volver a entrar como ciudadano para comprobar que la respuesta y el estado se reflejan.
10. Desde **Ciudadanos**, abrir el detalle de un ciudadano.

## Módulos incluidos
- Login y logout de funcionario.
- Login, registro y logout de ciudadano.
- Perfil del ciudadano.
- Consulta de ciudadanos por funcionario.
- Radicación de PQRS con radicado automático.
- Consulta de PQRS del ciudadano.
- Filtros de PQRS para funcionarios.
- Asignación de funcionario responsable.
- Cambio de estado.
- Respuesta/observación.
- Dashboard con estadísticas.
- Datos de demostración mediante seeders.

## Pruebas automáticas
Ejecuta:
```bash
php artisan test
```
