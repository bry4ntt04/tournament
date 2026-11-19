# Registro de errores corregidos

| N.º | Error encontrado | Cómo se detectó | Causa y solución | Commit |
|---|---|---|---|---|
| 1 | Las migraciones no coincidían con los modelos (equipos.grupo contra delegado, columnas de posiciones y partidos) | Al revisar los controladores y modelos antes de inscribir equipos | Las migraciones tenían otros nombres. Se reescribieron y se recreó la base con migrate:fresh. También se agregó role al Fillable de User | 0a74ebe |
| 2 | Route [cliente.inscribir] not defined | Al revisar el código antes de probar el formulario | La ruta estaba fuera del grupo del cliente. Se movió dentro del grupo | ab69760 |
| 3 | Class "Rute" not found | Pantalla de error de Laravel en routes/web.php, línea 32 | Una letra mal escrita. Se corrigió a Route | 779373c |
| 4 | Composer detected issues: PHP >= 8.3, se ejecutaba 8.2.12 | Al ejecutar php artisan en la terminal | La terminal usaba el PHP de XAMPP. Se cambió el PATH al PHP 8.3 de Laragon | Sin commit (configuración local) |