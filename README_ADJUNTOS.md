> **Actualización:** Para instalar o actualizar la gestión de casos sin borrar datos, sigue [README_GESTION_CASOS.md](README_GESTION_CASOS.md). Las instrucciones anteriores de demostración no deben ejecutarse sobre una base existente.

# Requerimiento funcional: archivos adjuntos en PQRS

El ciudadano puede adjuntar hasta 5 archivos al radicar una PQRS. Se aceptan JPG, JPEG, PNG, WEBP, PDF, DOC, DOCX, XLS y XLSX, con un máximo de 10 MB por archivo.

Los archivos se almacenan de forma privada en `storage/app/pqrs/<RADICADO>/` y se descargan mediante una ruta protegida. Un ciudadano solo puede descargar adjuntos de sus propias PQRS; un funcionario autenticado puede consultar los adjuntos desde la gestión de PQRS.

## Instalación
Después de copiar esta versión, ejecuta:

```bash
php artisan migrate
php artisan optimize:clear
```

No es necesario ejecutar `composer install` si el proyecto ya tenía sus dependencias instaladas.

## Prueba
1. Entra como ciudadano.
2. Crea una PQRS.
3. Selecciona uno o varios archivos en "Archivos de soporte".
4. Radica la solicitud.
5. Abre el radicado y verifica que aparezcan los archivos.
6. Entra como funcionario y abre la misma PQRS.
7. Comprueba que puede descargar los soportes.

## Si PHP rechaza archivos grandes
Revisa `upload_max_filesize` y `post_max_size` en el `php.ini` que usa Laragon. Para este requisito se recomienda como mínimo:
`upload_max_filesize=10M`
`post_max_size=60M`
