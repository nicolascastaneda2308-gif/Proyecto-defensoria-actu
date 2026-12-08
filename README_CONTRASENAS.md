# Actualización: mostrar y ocultar contraseñas

Aplicable sobre la versión de Control de Vencimientos. Copiar los archivos de la actualización en la raíz del proyecto, conservando el resto, el archivo .env y vendor de Composer. Si se editó el layout después de esa versión, fusionar únicamente las referencias al CSS y JS.

- public/css/contrasenas.css (nuevo)
- public/js/contrasenas.js (nuevo)
- resources/views/layouts/app.blade.php (modificado)

No requiere migraciones, seeders ni Composer. En la terminal de Laragon ejecutar `php artisan view:clear` y recargar con Ctrl+F5.

El script agrega un botón accesible a todos los inputs de tipo password de las vistas que usan layouts.app; no modifica los nombres, valores, validaciones ni envío de los campos. La contraseña se oculta al restablecer el formulario o recuperar la página del historial. Si JavaScript no está disponible, los inputs originales siguen funcionando.

Comprobación: pruebas en Chromium con los ocho inputs extraídos de las cinco vistas reales, en cuatro tamaños de pantalla (320, 390, 768 y 1920 px). Se verificaron tres ciclos consecutivos de mostrar/ocultar, teclado, datos del formulario, reset y ausencia de desbordamiento horizontal en el formulario de prueba. No se ejecutó Laravel completo ni Microsoft Edge en Windows.
