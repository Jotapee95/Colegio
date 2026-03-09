# Gestión de Colegio - Práctica Evaluables

Aplicación WEB para gestionar alumnos, profesores, aulas y asignaturas de un colegio, desarrollada en PHP, MySQL, HTML y Javascript.

## 🛠️ Instrucciones de Instalación

Para evaluar esta práctica en un entorno local, sigue estos pasos:

1. **Clonar el repositorio:** Descarga o clona este repositorio dentro de la carpeta pública de tu servidor web (por ejemplo, `/var/www/html/colegio` en Linux/Ubuntu o `C:\xampp\htdocs\colegio` en XAMPP para Windows).
2. **Base de Datos:**
   - Abre phpMyAdmin (o tu gestor de MySQL).
   - Crea una base de datos llamada `colegio`.
   - Importa el archivo SQL proporcionado en los entregables para generar la estructura de tablas y los datos de prueba (100 alumnos, 10 profesores, etc.).
3. **Configuración de credenciales:**
   - Abre el archivo `db.php`.
   - Verifica que las variables `$user` y `$pass` coinciden con las credenciales de tu servidor MySQL local (actualmente configurado como root/root).
4. **Ejecución:**
   - Abre un navegador web y accede a la URL: `http://localhost/colegio/index.php` (o la IP correspondiente a tu servidor local).

## 📝 Notas sobre el funcionamiento
- El sistema incluye un **borrado lógico** (los registros no se eliminan físicamente de la base de datos, sino que se marcan como borrados mediante un campo `borrado = 1`).
- Los estilos se han implementado con CSS puro en el propio documento para facilitar su portabilidad sin dependencias externas.
