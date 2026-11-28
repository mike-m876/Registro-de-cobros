# Sistema de Registro de Cobros Escolares
 
## 1. Descripción general
 
El presente sistema es una aplicación web desarrollada en PHP para la administración de colegiaturas, ventas (conceptos generales, uniformes y servicio de lunch), usuarios y reportes en formato PDF. La información se almacena en un archivo JSON (`data/db.json`), por lo que no se requiere un gestor de base de datos como MySQL.
 
## 2. Requisitos
 
Para su correcto funcionamiento se requiere un servidor web con PHP 8.0 o superior y las extensiones `curl`, `gd`, `mbstring` y `zip` habilitadas. En sistemas Windows se recomienda el uso de XAMPP, el cual incluye dichos componentes.
 
El envío de correos electrónicos de activación de cuentas requiere, adicionalmente, un archivo de configuración `.env` con las credenciales de una cuenta de correo (véase el paso 4 de la sección 3).
 
## 3. Instalación en Windows mediante XAMPP
 
1. **Instalación de XAMPP.** Descargue el instalador desde https://www.apachefriends.org, seleccionando una versión con PHP 8.x, e instálelo en la ruta `C:\xampp`.
2. **Copia del proyecto.** Coloque la carpeta del proyecto en `C:\xampp\htdocs\SRC`. Dentro de esta ruta deben encontrarse directamente los directorios `includes`, `interfaces`, `data` y `vendor`, entre otros. Debe evitarse que se genere una carpeta duplicada del tipo `SRC\SRC`.
3. **Inicio del servidor.** Abra el Panel de Control de XAMPP y presione el botón "Start" correspondiente al módulo Apache. No es necesario iniciar MySQL. Si Apache no logra iniciar debido a que el puerto 80 se encuentra ocupado, modifique el puerto a 8080 mediante la opción "Config" (archivo `httpd.conf`) y agregue `:8080` a las direcciones indicadas en este documento.
4. **Configuración del correo electrónico.** Copie el archivo `.env.example` con el nombre `.env`, dentro del directorio raíz del proyecto, y complete los siguientes valores:
```
MAIL_USERNAME=su-correo@gmail.com
MAIL_PASSWORD=su-contraseña-de-aplicacion
```
 
   Estas credenciales se emplean exclusivamente para el envío de los enlaces de activación de contraseña a los usuarios nuevos. En ausencia de este archivo, el sistema opera con normalidad, aunque no se envían correos electrónicos. El archivo `.env` contiene información confidencial y no debe incorporarse a ningún repositorio.
 
5. **Verificación de la instalación.** Acceda desde el navegador a `http://localhost/SRC/diagnostico.php`. La página indica la ruta servida, los permisos de escritura sobre el directorio `data`, el estado de la base de datos y las extensiones de PHP habilitadas. En caso de que alguna extensión no se encuentre activa, edite el archivo `C:\xampp\php\php.ini`, elimine el punto y coma inicial de las líneas `extension=curl`, `extension=gd`, `extension=zip` y `extension=mbstring`, y reinicie Apache.
6. **Inicio de sesión.** Acceda a `http://localhost/SRC/interfaces/login.php` con las credenciales del usuario inicial:
   Correo electrónico: `admin@colegio.local`
   Contraseña: `admin123`
   Se debe utilizar siempre la dirección `localhost` y no `127.0.0.1`, con el fin de evitar inconvenientes con la cookie de sesión.
7. **Eliminación del archivo de diagnóstico.** Una vez confirmada la instalación, elimine el archivo `diagnostico.php`, ya que este presenta los correos electrónicos de los usuarios registrados.
## 4. Instalación sin XAMPP
 
Si se dispone de PHP 8 con las extensiones requeridas habilitadas en su archivo `php.ini`, ejecute el siguiente comando desde el directorio del proyecto:
 
```
php -S localhost:8000
```
 
Posteriormente, acceda a `http://localhost:8000/interfaces/login.php`.
 
## 5. Instalación desde un repositorio de GitHub
 
Cuando el proyecto se obtiene desde un repositorio, el directorio `vendor` y el archivo `.env` no se encuentran incluidos. Con Git y Composer instalados, ejecute los siguientes comandos dentro de `C:\xampp\htdocs`:
 
```
git clone https://github.com/usuario/repositorio.git SRC
cd SRC
composer install
```
 
A continuación, realice los pasos 3 a 7 de la sección 3. El archivo `data\db.json` se genera automáticamente la primera vez que se accede a cualquier página del sistema.
 
## 6. Datos de muestra
 
El proyecto puede incluir datos de ejemplo: doce alumnos (cuatro por cada área), colegiaturas con pagos y atrasos, y ventas de todos los tipos. Los alumnos de muestra poseen correos electrónicos con terminación `@ejemplo.com` y la contraseña `alumno123`; por ejemplo, `sofia.hernandez@ejemplo.com`.
 
Para incorporar estos datos a una base existente sin eliminar información, ejecute desde el directorio del proyecto:
 
```
C:\xampp\php\php.exe tools\cargar_muestra.php
```
 
Para restablecer el sistema a su estado inicial, elimine el archivo `data\db.json`; este se regenerará con el administrador inicial y los catálogos básicos.
 
## 7. Verificación del funcionamiento
 
Se recomienda realizar el siguiente procedimiento para comprobar el correcto funcionamiento del sistema:
 
1. En el módulo Usuarios, revisar los alumnos de muestra y registrar un usuario nuevo.
2. En el módulo Colegiaturas, seleccionar un área y el mes en curso, y verificar que se muestren los alumnos con sus respectivos estados de pago y multas.
3. Marcar una colegiatura como pagada y confirmar el cambio de estado.
4. En el módulo Ventas, registrar una venta con abono parcial y verificar que quede un saldo pendiente.
5. Registrar una venta de uniforme y una de lunch, y editar cada una de ellas.
6. Generar los tres reportes en formato PDF.
7. Cerrar la sesión e ingresar como alumno para consultar su historial y sus colegiaturas.
8. Abrir el archivo `data\db.json` con un editor de texto y confirmar que los cambios realizados se encuentran registrados.
## 8. Solución de problemas de acceso
 
En caso de no poder iniciar sesión, consulte la página `diagnostico.php` e identifique los elementos marcados como incorrectos. Si la sesión no se conserva, elimine las cookies correspondientes a `localhost` o utilice una ventana de incógnito. Los errores de autenticación se registran, además, en el archivo `includes/login/login_errors.log`.
 
Para crear un usuario administrador o restablecer una contraseña, ejecute desde el directorio del proyecto:
 
```
C:\xampp\php\php.exe tools\reset_admin.php correo@ejemplo.com NuevaContraseña
```
 
Si el correo electrónico ya existe, se actualiza su contraseña y se le asigna el rol de administrador activo; en caso contrario, se crea un nuevo administrador con dicho correo.
 
## 9. Almacenamiento y seguridad
 
Toda la información del sistema se conserva en el archivo `data/db.json`, por lo que se recomienda realizar respaldos periódicos del mismo. El directorio `data` incluye un archivo `.htaccess` que impide la descarga directa del archivo desde el navegador en servidores Apache; si se utiliza otro servidor web, dicho acceso debe restringirse manualmente.
 
Antes de emplear el sistema con información real, deberá modificarse la contraseña del administrador inicial. Para ello, puede editarse su correo electrónico en el módulo Usuarios y utilizarse el botón correspondiente al envío de correo para que el usuario defina su propia contraseña, o bien emplearse el script `tools\reset_admin.php`.
 
Los precios del servicio de lunch (concepto 5) y de las prendas de uniforme (conceptos 7 a 10) corresponden a valores de ejemplo y deben ajustarse en la sección "Conceptos de Venta".
 
## 10. Estructura del proyecto
 
El directorio `interfaces` contiene las pantallas del sistema; `includes`, la lógica de la aplicación, organizada por módulos con su respectivo modelo, controlador y vista; `includes/jsondb.php`, la capa de almacenamiento en JSON; `data`, la base de datos; `tools`, los scripts de administración; y `mysql_model`, los scripts de la versión anterior basada en MySQL, los cuales ya no se utilizan.
