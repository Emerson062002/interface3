#  Proyecto local

Instrucciones para ejecutar el proyecto PHP localmente en Windows (PowerShell).

Requisitos
- PHP instalado y disponible en la variable PATH (PHP 7.4+ recomendado).
- Acceso de escritura en la carpeta del proyecto (para subir imágenes y modificar `data/platos.json`).

Archivos importantes
- `index.php` — página principal
- `platos.php`, `detalle_plato.php` — listado y detalle de platos
- `admin.php` — panel para agregar platos (requiere login como admin)
- `includes/auth.php` — usuarios en código (admin@example.com/adminpass)
- `data/platos.json` — datos de platos (se actualiza cuando agregas platos desde admin)
- `assets/images/` — imágenes (las subidas se almacenan aquí)

Usuarios por defecto
- Admin: email `admin@example.com`, password `adminpass`
- Usuario: email `user@example.com`, password `userpass`

Cómo ejecutar (PowerShell)
1. Abrir PowerShell en la carpeta del proyecto:

```powershell
cd c:\Users\johan\Desktop\interfaces
```

2. Iniciar servidor integrado de PHP (escuchará en http://localhost:8000):

```powershell
php -S localhost:8000
```

3. Abrir en el navegador: http://localhost:8000

Notas
- El registro es simulado y no crea usuarios persistentes. Para agregar usuarios permanentes edita `includes/auth.php`.
- Asegúrate de que PHP tenga permisos de escritura en `assets/images` y `data` para que la subida funcione correctamente.
- Si usas WSL o un entorno distinto, adapta la ruta del `cd`.

Uso con Laragon
----------------
Si prefieres usar Laragon (recomendado en Windows):

1. Copia este proyecto a `C:\laragon\www\interfaces` (ya puedo hacerlo por ti).
2. Abre Laragon y pulsa "Start" para iniciar Apache/Nginx y servicios.
3. Accede en el navegador a `http://localhost/interfaces` o, si Laragon crea virtual hosts automáticamente, `http://interfaces.test`.

Si el sitio no carga, revisa que Laragon esté corriendo y que los archivos estén en `C:\laragon\www\interfaces`.

Problemas comunes
- Si `php` no se reconoce: instala PHP y añade su carpeta al PATH. Reinicia PowerShell.
- Permisos: si no se pueden guardar imágenes, revisa permisos de carpeta.

Siguientes mejoras sugeridas
- Persistir usuarios en `data/users.json` o una base de datos.
- Mejorar validación y seguridad de subidas.
- Añadir paginación y búsqueda en `platos.php`.