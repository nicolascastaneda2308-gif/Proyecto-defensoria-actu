# Defensoría del Pueblo — gestión jurídica de PQRS

Proyecto académico. Esta versión parte del ZIP completo revisado, conserva la página inicial responsive y amplía el módulo PQRS.

## Actualizar desde Laragon sin borrar datos

1. Guarda una copia del proyecto actual y exporta una copia de la base de datos MySQL/MariaDB. Conserva también los adjuntos existentes en `storage/app/private` y cualquier otro archivo local de configuración. El ZIP no contiene tus datos reales, `.env`, dependencias Composer ni adjuntos locales.
2. Extrae el ZIP en una carpeta nueva de `C:\laragon\www`. No sustituyas el único ejemplar de tu proyecto original. Copia el `.env` original a la raíz nueva; conserva el `APP_KEY` original. Verifica los valores `DB_*` y utiliza preferiblemente una copia de la base de datos para probar. Si las tablas `sessions`, `cache` o `jobs` no existen, usa `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync` en la copia de prueba.
3. Abre **Terminal** desde Laragon (no PowerShell si PHP aún no está en PATH). Entra en la carpeta que contiene `artisan` y `composer.json`.

```bat
php -v
composer install
php artisan config:clear
php artisan migrate:status
```

4. Si las migraciones originales constan como ejecutadas, aplica la nueva migración:

```bat
php artisan migrate
php artisan optimize:clear
php artisan serve
```

Si `migrate:status` no reconoce las migraciones antiguas pero la base ya tiene las tablas, detente antes de migrar y revisa el historial; no ejecutes `migrate:fresh`, `migrate:reset`, `db:wipe` ni `--seed` en la base real. Los cambios nuevos son aditivos: tres columnas en PQRS, una columna de especialidad en Funcionario y la tabla HistorialCaso. Las solicitudes existentes conservan su responsable y estado; los casos abiertos ya asignados requieren revisar su aceptación. Los responsables que eran administradores pueden reasignarse a abogados. No se borran filas.

5. Abre http://127.0.0.1:8000. El acceso interno es http://127.0.0.1:8000/funcionarios/iniciar-sesion. Inicia sesión con el administrador que ya tenías (Cargo = Administrador o Administradora). No se cambian tus credenciales.

## Instalación en una base nueva y vacía (solo si no tienes un proyecto configurado)

Crea una base vacía en MySQL, copia `.env.example` a `.env`, ajusta `DB_DATABASE`, usuario y contraseña. Instala Composer y ejecuta `php artisan key:generate`, `php artisan migrate`, `php artisan db:seed --class=CiudadSeeder`, `php artisan casos:crear-admin` (pide credenciales propias) y `php artisan serve`. El comando de administración es opcional si ya tienes administrador. No uses cuentas demo en una instalación real. Bootstrap es local y no requiere npm para estas vistas.

## Probar la funcionalidad

- Como administrador, abre Abogados y registra al menos dos abogados, por ejemplo uno de Derecho de familia y otro de Derecho penal. Usa cuentas de prueba con contraseñas propias. El administrador puede cambiar su especialidad. Los abogados ingresan por la misma ruta interna que el administrador; el cargo de su cuenta determina sus permisos.
- Cierra sesión y entra como ciudadano. Radica una queja de prueba, seleccionando Violencia intrafamiliar. El caso se registra como Recibida, Sin asignar y Urgente. El tema es opcional para el ciudadano.
- Entra como administrador y abre Por asignar. Guarda la clasificación si deseas cambiar el tema; los abogados de la especialidad correspondiente aparecerán sugeridos primero. Elige un abogado. Una especialidad distinta o la reasignación requiere justificación.
- Entra como abogado asignado. Su panel muestra los casos pendientes de aceptación y solo sus propios casos. Puede aceptar y gestionar el caso o remitirlo a otro abogado con motivo obligatorio. Tras remitir, pierde acceso a la solicitud y a sus adjuntos; el nuevo abogado debe aceptarla.
- Registra una respuesta, marca Respondida y después Cerrada. El ciudadano puede consultar el estado y la respuesta. El administrador puede revisar el historial interno y ver todas las solicitudes. El historial no se muestra a ciudadanos.

El panel se actualiza cada 30 segundos; las bandejas se actualizan al abrirlas o recargarlas. No se implementaron notificaciones por correo ni push. Las categorías y prioridades son reglas de ejemplo para el proyecto académico, no un sistema oficial de triaje; la asignación final es manual.

## Verificación

Se verificó la sintaxis de PHP y se añadieron pruebas Feature en `tests/Feature/GestionCasosTest.php`. No se pudieron ejecutar las pruebas de Laravel en el entorno de edición porque no dispone de Composer, vendor ni controladores PDO para la base de datos y no tiene acceso a los repositorios de paquetes.

En Laragon, después de instalar dependencias, activa `pdo_sqlite` y `sqlite3` si es necesario. Ejecuta `php artisan config:clear` y `php artisan test --filter=GestionCasosTest`. Las pruebas tienen configuración SQLite en memoria (`phpunit.xml`); no las ejecutes con configuración de producción en caché. Luego prueba manualmente en una copia de MySQL.

## Archivos principales

- `app/Http/Controllers/ControladorAsignacion.php`, `ControladorAbogado.php`, `ControladorPqrs.php`, `ControladorCiudadano.php`.
- `app/Models/HistorialCaso.php`, `Funcionario.php`, `Pqrs.php`.
- `config/casos.php`, `routes/web.php`, `routes/console.php`.
- `database/migrations/2026_12_03_000001_agregar_gestion_casos.php`.
- `resources/views/funcionarios`, `resources/views/pqrs`, `resources/views/layouts/app.blade.php`.

No se requieren cambios manuales en tablas, ni migraciones destructivas.
