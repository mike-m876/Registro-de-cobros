# Sistema de registro de cobros escolares

Aplicación web en PHP para administrar colegiaturas, ventas (conceptos generales, uniformes y lunch), usuarios y reportes en PDF. Los datos se guardan en un archivo JSON (`data/db.json`), por lo que no necesita MySQL ni ningún servidor de base de datos.

## Requisitos

Un servidor web con PHP 8.0 o superior y las extensiones `curl`, `gd`, `mbstring` y `zip`. La forma más sencilla en Windows es XAMPP, que ya las incluye. Para enviar correos de activación de cuentas se necesita además un archivo `.env` con credenciales de correo (ver paso 4).

## Instalación en Windows con XAMPP

1. **Instala XAMPP.** Descárgalo de https://www.apachefriends.org (versión con PHP 8.x) e instálalo en `C:\xampp`.

2. **Copia el proyecto.** Coloca la carpeta del proyecto en `C:\xampp\htdocs\SRC`. Dentro deben quedar directamente las carpetas `includes`, `interfaces`, `data`, `vendor`, etc. Evita que quede una carpeta repetida del tipo `SRC\SRC`.

3. **Enciende Apache.** Abre el Panel de Control de XAMPP y pulsa "Start" solo en Apache (MySQL no hace falta). Si Apache no arranca porque el puerto 80 está ocupado, cambia el puerto a 8080 desde "Config", en `httpd.conf`, y agrega `:8080` a todas las direcciones de este documento.

4. **Crea el archivo `.env`.** Copia `.env.example` como `.env` en la raíz del proyecto y escribe tus datos de correo:

   ```
   MAIL_USERNAME=tu-correo@gmail.com
   MAIL_PASSWORD=tu-contraseña-de-aplicacion
   ```

   Se usa únicamente para enviar los enlaces de activación de contraseña a los alumnos nuevos. Sin este archivo el sistema funciona igual, pero no envía correos. Nunca subas el `.env` a un repositorio.

5. **Verifica la instalación.** Abre en el navegador `http://localhost/SRC/diagnostico.php`. Debe indicar la carpeta correcta, que `data` tiene permiso de escritura, que la base se puede leer y que las extensiones están activas. Si falta una extensión, abre `C:\xampp\php\php.ini`, quita el punto y coma al inicio de las líneas `extension=curl`, `extension=gd`, `extension=zip` y `extension=mbstring`, y reinicia Apache.

6. **Inicia sesión.** Entra a `http://localhost/SRC/interfaces/login.php` con el usuario inicial:

   Correo: `admin@colegio.local`
   Contraseña: `admin123`

   Usa siempre `localhost` en la dirección y no `127.0.0.1`, para evitar problemas con la cookie de sesión.

7. **Borra `diagnostico.php`.** Cuando la instalación esté confirmada, elimina ese archivo porque muestra los correos de los usuarios.

## Instalación sin XAMPP

Con PHP 8 instalado y las extensiones activas en su `php.ini`, abre una terminal en la carpeta del proyecto y ejecuta:

```
php -S localhost:8000
```

Luego entra a `http://localhost:8000/interfaces/login.php`.

## Instalación desde GitHub

Si el proyecto viene de un repositorio, la carpeta `vendor` y el archivo `.env` no están incluidos. Con Git y Composer instalados, ejecuta dentro de `C:\xampp\htdocs`:

```
git clone https://github.com/tu-usuario/tu-repositorio.git SRC
cd SRC
composer install
```

Después sigue los pasos 3 a 7 de la instalación con XAMPP. El archivo `data\db.json` se crea solo la primera vez que se abre cualquier página del sistema.

## Datos de muestra

El proyecto puede incluir datos de ejemplo: 12 alumnos (cuatro por área), colegiaturas con pagos y atrasos, y ventas de todos los tipos. Los alumnos de muestra tienen correos terminados en `@ejemplo.com` y la contraseña `alumno123`; por ejemplo, `sofia.hernandez@ejemplo.com`.

Para cargarlos en una base existente sin borrar nada, ejecuta desde la carpeta del proyecto:

```
C:\xampp\php\php.exe tools\cargar_muestra.php
```

Para empezar de cero, borra `data\db.json`; se regenera con el administrador inicial y los catálogos básicos.

## Prueba rápida del sistema

1. En Usuarios, revisa los alumnos de muestra y crea uno nuevo.
2. En Colegiaturas, elige un área y el mes actual; verifica que aparezcan los alumnos, unos pagados y otros con multa.
3. Marca una colegiatura como pagada y confirma que cambia de estado.
4. En Ventas, registra una venta con abono parcial y revisa que quede con deuda.
5. Registra un uniforme y un lunch, y edita uno de cada uno.
6. Genera los tres reportes en PDF.
7. Cierra sesión e ingresa como alumno para revisar su historial y sus colegiaturas.
8. Abre `data\db.json` con el Bloc de notas y confirma que ahí aparecen los cambios.

## Si no puedes entrar

Abre `diagnostico.php` y revisa qué marca como incorrecto. Si la sesión no se conserva, borra las cookies de `localhost` o usa una ventana de incógnito. Los errores de inicio de sesión también se anotan en `includes/login/login_errors.log`.

Para crear un administrador o restablecer una contraseña, ejecuta desde la carpeta del proyecto:

```
C:\xampp\php\php.exe tools\reset_admin.php correo@ejemplo.com NuevaContraseña
```

Si el correo ya existe, cambia su contraseña y lo deja como administrador activo; si no existe, lo crea.

## Datos y seguridad

Toda la información vive en `data/db.json`. Haz copias de ese archivo para respaldar el sistema. La carpeta `data` incluye un `.htaccess` que impide descargarlo desde el navegador en Apache; si usas otro servidor web, bloquea ese acceso por tu cuenta. Cambia la contraseña del administrador inicial antes de usar el sistema con datos reales: edita su correo en la pantalla de Usuarios y usa el botón del sobre para que reciba un enlace y fije su propia contraseña, o usa `tools\reset_admin.php`.

Los precios de Lunch (concepto 5) y de las prendas de uniforme (conceptos 7 a 10) son valores de ejemplo; edítalos en "Conceptos de Venta".

## Estructura

La carpeta `interfaces` contiene las pantallas, `includes` la lógica (cada módulo tiene su modelo, controlador y vista), `includes/jsondb.php` el almacenamiento en JSON, `data` la base de datos, `tools` los scripts de administración y `mysql_model` los scripts de la versión anterior con MySQL, que ya no se usan.
