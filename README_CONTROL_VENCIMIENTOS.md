# Control de vencimientos — actualización 3

Basado en Defensoria-gestion-areas.zip. Conserva el módulo de áreas, permisos, asignaciones y diseño Bootstrap. No cambia las migraciones anteriores ni instala dependencias nuevas.

## Instalación sobre la copia que ya funciona (Laragon)

1. Realice una copia de seguridad de los archivos del proyecto, de los adjuntos privados, del archivo .env y de la base MySQL. Si modificó archivos por su cuenta, compare antes de reemplazarlos.
2. Extraiga Actualizacion-control-vencimientos.zip en la raíz de su proyecto (donde está artisan). Combine las carpetas y reemplace exclusivamente los archivos de la actualización. No sustituya .env, vendor ni storage.
3. En la terminal de Laragon, dentro del proyecto, ejecute:

```sh
php artisan config:clear
php artisan migrate --path=database/migrations/2026_12_03_000003_agregar_control_vencimientos.php
php artisan optimize:clear
```

Si la nueva clase no se encuentra por una configuración de autoload autoritativa, ejecute `composer dump-autoload` y repita el comando. No ejecute migrate sin --path sobre la base existente: sus migraciones antiguas no están sincronizadas. Nunca use migrate:fresh, migrate:refresh o migrate:reset en esa base. Si aparece un error, deténgase y conserve el respaldo. Si ya se ejecutó la migración específica, no necesita repetirla.

## Funcionamiento

- Ciudadano: selecciona modalidad al radicar; si no selecciona, se aplica General. Consulta fecha estimada en el listado y detalle de sus propias PQRS.
- Administrador: verifica modalidad y confirma o corrige el plazo desde el detalle. Debe justificar la revisión; se registra en el historial. Se recalcula desde la fecha original, no desde la fecha de clasificación.
- Abogado: visualiza exclusivamente los casos asignados, con indicador de plazo; puede aceptar o remitir como antes. No puede confirmar ni cambiar modalidad.
- Panel: contadores enlazados a filtros de vencidas, vencen hoy, próximas (1–3 días hábiles) y pendientes de confirmar. Alertas internas de urgencia; refresco del panel cada 30 segundos. La bandeja ordena por prioridad y luego por fecha límite.
- Las solicitudes respondidas o cerradas dejan de aparecer en alertas abiertas. No se calcula retrospectivamente el cumplimiento de respuesta; no hay una fecha de primera respuesta fiable para todos los datos antiguos.
- Las solicitudes anteriores reciben un cálculo inicial de 15 días hábiles desde la fecha de radicación almacenada y permanecen pendientes de confirmar. No se modifican responsables, respuestas ni estados. La fecha local se utiliza para nuevas radicaciones; las fechas históricas se interpretan tal como están registradas.

## Alcance jurídico y supuestos

Ley 1755 de 2015, arts. 14 y 20: términos generales de 15 días, 10 para información/documentos y 30 para consultas; atención prioritaria cuando corresponda. Ley 51 de 1983: festivos nacionales y traslados al lunes. Se presume calendario institucional de lunes a viernes; el conteo comienza después de la radicación y usa la fecha de Colombia. No se incluyen cierres extraordinarios, festivos locales, reglas especiales, prórrogas, suspensiones, radicación ante autoridad incompetente ni efectos jurídicos del vencimiento. Estas situaciones deben revisarse aparte por el administrador. La prioridad urgente no sustituye la atención inmediata ni es un plazo legal fijo. Este módulo académico no certifica cumplimiento normativo.

Fuentes:
- https://www.funcionpublica.gov.co/eva/gestornormativo/norma.php?i=65334
- https://www.funcionpublica.gov.co/eva/gestornormativo/norma.php?i=4954

## Pruebas

`php tests/manual/calendario.php` ejecuta pruebas autónomas sin Composer ni base de datos (festivos, Semana Santa, cambio de año, plazos y estados; verificación de Pascua si está disponible la extensión calendar). Se ejecutó correctamente en PHP 8.4.24: 113 comprobaciones. Se realizó análisis de sintaxis PHP; las pruebas de integración Laravel se añadieron pero no pudieron ejecutarse en el entorno de preparación por falta de Composer y controladores de BD.

Con dependencias de desarrollo instaladas y SQLite habilitado, y nunca sobre su base de datos real, revise que phpunit.xml fuerce DB_CONNECTION=sqlite y DB_DATABASE=:memory: (incluido en esta versión). Ejecute `php artisan config:clear` y `php artisan test --filter=CalendarioColombianoTest` y luego `php artisan test --filter=GestionCasosTest`. Las pruebas de integración emplean RefreshDatabase: no cambie las variables de aislamiento ni ejecute sobre MySQL de trabajo.

Prueba manual sugerida: radicar solicitud de información; revisar fecha límite de 10 días hábiles; confirmar modalidad desde administrador; asignar a un abogado, aceptar y remitir a otro; comprobar que el plazo no cambia y que el anterior ya no puede acceder; responder y verificar que sale de alertas abiertas. Comprobar que el módulo de áreas sigue accesible.
