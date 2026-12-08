# Gestión de áreas — actualización

## Instalación sobre el proyecto de gestión de casos que ya funciona

1. Haz una copia del proyecto y exporta la base de datos `defensoria` desde tu herramienta MySQL.
2. Copia los archivos de la actualización a las mismas rutas de tu proyecto actual, conservando `.env`, `vendor/`, `storage/` y tus demás archivos. Si editaste alguno de los archivos incluidos, compara antes de reemplazarlo. La versión completa también está disponible, pero es preferible actualizar solo los archivos modificados.
3. Abre la terminal de Laragon en la raíz de tu proyecto (donde está `artisan`). Ejecuta, uno por uno:

```bash
php artisan config:clear
php artisan migrate --path=database/migrations/2026_12_03_000002_agregar_estado_area.php
php artisan db:seed --class=AreaSeeder
php artisan optimize:clear
```

La migración agrega únicamente `Area.Activa`, con valor verdadero por defecto para las áreas existentes. No recrea tablas. El seeder incorpora 13 áreas propuestas (incluida Atención al Ciudadano), y conserva datos y estados de las áreas que coincidan por nombre. Si ya ejecutaste el seeder anterior con esos nombres, no crea duplicados. Si cambiaste un nombre, el seeder podría volver a crear el nombre original: no es necesario volver a ejecutarlo tras editar las áreas.

No ejecutes `migrate:fresh`, `migrate:refresh`, `migrate:reset` ni `migrate` sin `--path` en tu base de datos existente: las migraciones históricas no están sincronizadas. Esta actualización presupone que ya aplicaste la migración del módulo de gestión de casos y puedes entrar al panel.

## Uso

- En el menú del administrador, selecciona Áreas o el botón Gestionar áreas.
- Crea y edita áreas, consulta sus abogados y filtra por nombre/estado.
- Solo se pueden desactivar áreas sin funcionarios vinculados; no se eliminan registros.
- Traslada abogados a otras áreas activas desde el detalle del área. Mantienen especialidad, casos e historial de asignación.
- Las estadísticas corresponden al área actual del responsable de cada caso, no al historial de áreas; no incluyen solicitudes sin responsable.
- Los abogados y ciudadanos no pueden administrar áreas. El registro de abogados solo admite áreas activas.
- Las áreas iniciales son propuestas para el proyecto académico, no un organigrama oficial.

## Pruebas

Se añadió `tests/Feature/GestionAreasTest.php`. Para ejecutar las pruebas, usa un entorno aislado con Composer y SQLite habilitado. `phpunit.xml` de este proyecto configura SQLite en memoria; no uses tu base real para pruebas con RefreshDatabase. En la terminal, con la caché de configuración limpia:

```bash
php artisan test --filter=GestionAreasTest
```

Se validó sintaxis PHP y referencias de rutas de las vistas; las pruebas funcionales no se ejecutaron en el entorno de creación por ausencia de Composer, dependencias Laravel y controlador PDO SQLite/MySQL. No se garantiza funcionamiento en una base real sin verificarlo allí.
