# Diseño institucional de correos

Actualización visual de la notificación existente de recuperación de contraseña del ciudadano. No cambia el token, la ruta, el broker, las credenciales ni el transporte SMTP. Usa dos vistas reutilizables (HTML y texto plano), con estilos en línea y tablas para clientes de correo. El monograma D y los colores son una propuesta académica; no constituyen un logotipo oficial.

## Instalación
Copiar app/ y resources/ dentro del proyecto, reemplazando solamente los archivos de esta actualización. Conservar .env, vendor, storage y base de datos. Ejecutar `php artisan view:clear` desde Laragon. No necesita migraciones ni Composer.

## Comprobación local
Ingresar como ciudadano, elegir Olvidé mi contraseña y solicitar el enlace para una cuenta de prueba propia. Revisar el correo y comprobar el enlace y que se mantenga la expiración configurada (60 minutos en config/auth.php). Si MAIL_MAILER=log, consultar storage/logs/laravel.log; si usa Mailpit, revisar su bandeja. No compartir enlaces reales de recuperación. La entrega depende de la configuración de correo y no se ha probado en el entorno local del usuario.

Las plantillas pueden reutilizarse pasando etiqueta, titulo, saludo, parrafos (array de cadenas), accion, enlace, aviso y nota. accion/enlace, aviso y nota pueden ser null. No incluir detalles confidenciales de PQRS en futuros mensajes. Las nuevas notificaciones de PQRS no forman parte de esta actualización.
