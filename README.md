# Herramientas gratuitas para modelos y monitores webcam

Dos herramientas libres (licencia MIT), creadas por El Monitor WC.

## 1. Checklist de turno del monitor
Carpeta: `checklist-turno-monitor/`
Abre `index.html` en tu navegador. Marca cada tarea; el progreso se guarda en tu propio navegador y no se envía a ningún servidor.

Versión completa y guía: https://elmonitorwc.com/checklist-turno-monitor-webcam/

## 2. Test de velocidad
Carpeta: `test-velocidad/`
Necesita un servidor con PHP (por ejemplo, cualquier hosting compartido o XAMPP en tu PC). No funciona abriendo el archivo directamente, porque la subida necesita `up.php`.

- `index.html`: interfaz y medición en el navegador.
- `up.php`: recibe los datos de subida, los descarta y responde con el número de bytes. No guarda nada.
- `blob.bin`: archivo de 8 MB para medir la bajada.

Guía completa: https://elmonitorwc.com/test-velocidad-modelo-webcam/

## Notas
- Esta versión no usa analítica, formularios ni enlaces de contacto. Si la montas en tu servidor, revisa que no agregues código de rastreo sin avisar a tus visitantes.
- Los resultados dependen de tu conexión, de tu equipo y de la hora. Repite el test varias veces para tener un promedio.
