# Rediseño institucional

Base: Defensoria-diseno-correos.zip. No se cambian controladores, modelos, rutas, migraciones, archivos de correo, ni dependencias. El CSS compartido se aplica a todas las vistas web que extienden layouts.app.

## Actualización sobre tu instalación actual
1. Haz una copia de los archivos existentes y conserva tu .env, vendor de Composer y storage (incluidos adjuntos).
2. Extrae Actualizacion-rediseno-integral.zip en la raíz de tu proyecto, donde está artisan. Si aún no has instalado las mejoras de contraseña y correo, instala esas actualizaciones primero; este parche presupone la versión de correos.
3. Desde la terminal de Laragon ejecuta `php artisan view:clear`.
4. Actualiza el navegador con Ctrl+F5.
5. No se requiere ejecutar migraciones, seeders ni composer install para este cambio visual.

## Cambios
Portada institucional, formularios de acceso y registro con diseño dividido, navegación lateral por rol (menú móvil offcanvas), modo claro/oscuro con preferencia local, indicadores del panel con datos existentes, seguimiento visual por estado actual, estilos de tablas, formularios y controles de contraseña. Los gráficos no añaden consultas ni historial; las categorías pueden solaparse. El escudo es un icono genérico, no el logotipo oficial. No se añaden estadísticas históricas ni notificaciones por correo de nuevos eventos.

## Pruebas
Se generaron representaciones HTML de 5 vistas con datos ilustrativos, sin ejecutar Laravel: inicio, login, administrador, abogado y detalle ciudadano. 70 combinaciones (7 anchos de 320 a 3840 px y 2 temas) sin desbordamiento horizontal de página ni errores JS. Se probó menú móvil, alternancia de contraseña y selector de tema. La persistencia en localStorage y el envío de formularios requieren comprobarse en una instalación real. Los permisos del servidor se mantienen sin cambios. Prueba autenticación, asignación, remisión, plazos, áreas, adjuntos, recuperación de contraseña y tema en Laragon. Los datos de las capturas son de demostración y no se incluyen en el proyecto.
