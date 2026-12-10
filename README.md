# Bitácora

Bitácora es un blog con panel de administración, hecho con PHP y MySQL. Los visitantes leen los artículos, se registran como lectores y gestionan su cuenta. Los editores y administradores escriben y publican artículos, suben archivos y, en el caso de los administradores, gestionan categorías y usuarios. Además, ofrece una API REST documentada con OpenAPI para consultar y gestionar los artículos desde otras aplicaciones.

## Capturas de pantalla

![Portada con el listado de artículos](docs/screenshots/portada.png)
![Artículo abierto](docs/screenshots/articulo.png)
![Acceso de usuarios](docs/screenshots/acceso.png)
![Registro de nuevos usuarios](docs/screenshots/registro.png)
![Tu cuenta](docs/screenshots/cuenta.png)
![Panel de control: artículos](docs/screenshots/panelArticulos.png)
![Panel de control: editor de artículos](docs/screenshots/panelEditor.png)
![Panel de control: archivos](docs/screenshots/panelArchivos.png)
![Panel de control: usuarios](docs/screenshots/panelUsuarios.png)
![Panel de control en modo oscuro](docs/screenshots/panelOscuro.png)

## Usuarios de demostración

Tanto `sql/bitacora.sql` como `sql/schema.sql` crean estos tres usuarios, que comparten la misma contraseña:

| Usuario | Contraseña | Rol | Correo |
|---|---|---|---|
| `admin` | `Bitacora.2026` | Administrador | admin@example.com |
| `editor` | `Bitacora.2026` | Editor | editor@example.com |
| `lector` | `Bitacora.2026` | Lector | lector@example.com |

Son cuentas de prueba con contraseña pública. Antes de usar el proyecto fuera de un entorno local hay que cambiar sus contraseñas, o borrarlas y crear usuarios propios desde el panel.

## Roles y permisos

| Acción | Lector | Editor | Administrador |
|---|:---:|:---:|:---:|
| Leer los artículos publicados | Sí | Sí | Sí |
| Gestionar su cuenta (datos, avatar y contraseña) | Sí | Sí | Sí |
| Entrar al panel de control | No | Sí | Sí |
| Crear artículos | No | Sí | Sí |
| Editar y borrar sus propios artículos | No | Sí | Sí |
| Editar y borrar los artículos de otros | No | No | Sí |
| Subir y gestionar sus propios archivos | No | Sí | Sí |
| Ver los archivos que otros han compartido | No | Sí | Sí |
| Borrar los archivos de otros | No | No | Sí |
| Gestionar categorías | No | No | Sí |
| Gestionar usuarios, sus roles y sus avatares | No | No | Sí |
| Escribir en la API (crear, editar y borrar artículos) | No | Sí | Sí |

Los permisos se comprueban siempre en el servidor, con el rol leído de la base de datos en cada petición. Si un administrador cambia el rol de un usuario con la sesión abierta, el cambio se aplica en su siguiente acción.

## Funcionalidades

### Web pública

1. Portada con el listado de artículos publicados, del más reciente al más antiguo, con paginador de cinco artículos por página.
2. Lectura de cada artículo sin recargar la página, con título, subtítulo, autor con su avatar, fecha y contenido con formato. El botón de volver regresa a la misma página del listado.
3. Menú de categorías con los artículos de cada una.
4. Registro público: cualquier visitante puede crear una cuenta, que siempre se crea con rol de lector. Un administrador puede cambiarle el rol después.
5. Inicio de sesión con la opción de recordar la sesión durante 10 días.
6. Recuperación de la contraseña por correo electrónico, con un enlace de un solo uso válido durante una hora.
7. Cerrar sesión.
8. Avisos en pantalla mediante notificaciones (toasts) en lugar de ventanas emergentes del navegador.
9. Diseño adaptable a pantallas pequeñas.

### Tu cuenta

10. Página de cuenta disponible para todos los roles, incluidos los lectores.
11. Editar el nombre, los apellidos y el correo electrónico.
12. Cambiar la contraseña, pidiendo la contraseña actual.
13. Avatar de usuario: se puede subir una imagen JPG, PNG, GIF o WebP de hasta 5 MB, que se recorta a cuadrado y se reduce a 256 × 256. Hasta que se sube una, se muestra un avatar genérico, y se puede quitar en cualquier momento.
14. El avatar se muestra junto al autor de cada artículo, en el listado y en el detalle, y en la cabecera del panel.

### Panel de control

Solo para administradores y editores.

15. Menú lateral que cambia según el rol, selector de tema (claro, oscuro o automático), pantalla completa, enlace de vuelta al blog y diseño adaptable.
16. **Mi perfil**: los mismos datos y el mismo cambio de contraseña que en la cuenta pública, con avatar.
17. **Artículos**: tabla con ordenación, filtro y paginación, con exportación a CSV y a PDF. Los editores ven todos los artículos, pero solo editan y borran los suyos.
18. Crear y editar artículos con un editor de texto enriquecido (negrita, listas, enlaces, imágenes, alineación y tamaños), con categoría, fecha y estado de publicado o borrador. Los borradores solo se ven en el panel.
19. **Categorías** (administrador): crear, editar y borrar, sin nombres repetidos y con el número de artículos de cada una. No se puede borrar una categoría que tenga artículos.
20. **Archivos**: subida de imágenes y PDF arrastrando y soltando, hasta 5 MB cada uno, con una galería de miniaturas.
21. Renombrar un archivo, compartirlo con otros editores, copiar su enlace, descargarlo con su nombre y borrarlo. Solo el propietario puede renombrarlo o compartirlo, y solo el propietario o un administrador puede borrarlo.
22. **Usuarios** (administrador): crear, editar y borrar, con nombre, apellidos, correo y rol, y con restablecimiento de la contraseña. Un administrador no puede cambiar su propio rol ni borrarse a sí mismo, y no se puede borrar a un usuario que tenga artículos o archivos.
23. El administrador ve el avatar de cada usuario en la tabla y puede quitarlo, por ejemplo si es inapropiado.

### API REST

24. Lectura pública de artículos publicados y de categorías.
25. Creación, edición parcial y borrado de artículos, con autenticación HTTP Basic y los mismos permisos que el panel.
26. Documentación completa en `api/openapi.yaml`.

Los textos de los artículos se guardan tal como se escriben y se escapan o se sanean al mostrarlos.

## Seguridad

- Contraseñas guardadas con hash (bcrypt) y con una política mínima: ocho caracteres, con mayúsculas, minúsculas, un número y un carácter especial, y sin espacios.
- Consultas preparadas con PDO.
- Escape del texto mostrado en pantalla y saneado con DOMPurify del HTML de los artículos, que elimina scripts, manejadores de eventos y otros contenidos peligrosos.
- Validación de todos los datos en el servidor, con respuestas de error en JSON y los códigos HTTP correspondientes.
- Sesiones con identificador regenerado al iniciar y cerrar sesión, y cookies `HttpOnly`, `SameSite=Lax` y `Secure` cuando se usa HTTPS.
- La cookie de "recordar sesión" contiene un valor aleatorio del que en la base de datos solo se guarda el hash. Se invalida al cambiar la contraseña y al desconectar.
- Recuperación de contraseña con un código aleatorio del que solo se guarda el hash, con una hora de vigencia y de un solo uso. La respuesta es la misma exista o no el correo, para no revelar qué correos están registrados.
- Pausa breve tras cada intento de acceso fallido, y el mismo mensaje de error para un usuario inexistente y para una contraseña incorrecta.
- Permisos por rol y por propietario comprobados en el servidor en todas las operaciones, también en la API.
- Los archivos subidos se guardan fuera del alcance directo de la web (`uploads/` bloqueada con `.htaccess`), con un nombre cifrado, y se sirven solo mediante un descargador (`download/downloader.php`) que exige sesión y permisos. El tipo de archivo se comprueba por su contenido real, no por su extensión.
- Los avatares se vuelven a generar con GD: se descartan los metadatos, como la ubicación, y cualquier contenido escondido en la imagen. Se guardan con un nombre aleatorio en una carpeta que solo sirve archivos `.jpg` y no ejecuta PHP.
- Registro público con un campo trampa para bots sencillos y un interruptor en la configuración (`registroAbierto`) para cerrarlo.
- La API no usa sesiones ni cookies, limita el tamaño del cuerpo de las peticiones a 5 MB y exige `Content-Type: application/json` al escribir.
- Los errores técnicos no se muestran al usuario: se registran en el log de PHP y el cliente recibe un mensaje genérico.
- Las credenciales y los datos del servidor se guardan en un archivo `.env` fuera de la carpeta pública, que no se sube al repositorio.

## Limitaciones conocidas

- La protección frente a ataques de fuerza bruta se limita a la pausa tras cada fallo. No hay bloqueo por número de intentos ni por IP.
- El registro no pide confirmar el correo electrónico ni resolver un CAPTCHA. Para un uso real habría que añadir ambos y limitar los registros por IP, o cerrar el registro con `registroAbierto`.
- No hay tokens CSRF: la protección se apoya en las cookies `SameSite=Lax`.
- La autenticación HTTP Basic de la API envía la contraseña sin cifrar. Fuera de un entorno local, la API debe servirse **solo por HTTPS**. Un sistema de tokens sería más adecuado en producción.
- El texto de los artículos es HTML que la API guarda y devuelve tal cual. Quien lo muestre en otra aplicación debe sanearlo antes.
- Los vídeos incrustados con `<iframe>` no se muestran en los artículos, porque DOMPurify los elimina por seguridad.
- La web necesita conexión a internet, porque Bootstrap, las fuentes, los iconos y el resto de librerías se cargan desde CDN.

## Configuración

1. Instalar un entorno de desarrollo local compatible con PHP 8 que incluya Apache y MySQL 8 o superior, como Laragon o XAMPP. Apache debe tener activo `mod_rewrite` y permitir los archivos `.htaccess` (`AllowOverride All`), que usan la API, la carpeta de archivos subidos y la de avatares.
2. Comprobar que PHP tiene activas las extensiones `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `gd` y `exif`. Esta última sirve para respetar la orientación de las fotos de móvil al subir un avatar.
3. Crear una base de datos llamada `bitacora` e importar uno de los dos scripts desde cualquier gestor, como phpMyAdmin:
   - `sql/bitacora.sql`: base de demostración, con 15 categorías y 45 artículos de ejemplo (tres de ellos en borrador). **Borra y vuelve a crear las tablas**, por lo que se puede reimportar para volver al estado inicial.
   - `sql/schema.sql`: la misma estructura sin datos, con solo los tres usuarios de prueba y sin categorías ni artículos, para empezar desde cero.
4. Asegurarse de tener Composer instalado. Desde la carpeta del entorno local, ejecutar `composer require vlucas/phpdotenv phpmailer/phpmailer` para instalar las dependencias necesarias.
5. Crear un archivo `Bitacora.env` fuera de la carpeta pública, una carpeta por encima de la raíz del servidor web y al mismo nivel que la carpeta `vendor` (con el proyecto en `C:\laragon\www\Bitacora`, sería `C:\laragon\Bitacora.env`), y rellenarlo con los datos de la base de datos, la dirección y el correo (abajo hay una plantilla). El nombre debe respetar las mayúsculas, porque en Linux importan.
6. Copiar el proyecto en la carpeta pública del entorno local, como `www` en Laragon, y comprobar que PHP puede escribir en `uploads/` y en `assets/avatares/`, donde se guardan los archivos y los avatares.
7. En `php.ini`, subir los límites de subida a `upload_max_filesize = 8M` y `post_max_size = 10M`, y reiniciar Apache. La aplicación limita los archivos y los avatares a 5 MB, pero necesita que PHP deje pasar la petición para mostrar su propio mensaje de error.
8. Acceder a Bitácora desde el entorno local (por ejemplo, `http://localhost/Bitacora`) e iniciar sesión con uno de los usuarios de demostración.

La recuperación de contraseña necesita un servidor SMTP real. Sin él, el resto de la aplicación funciona, pero el correo con el enlace no se envía.

## Probar con varios usuarios

Para probar los distintos roles a la vez, usar un navegador normal, una ventana de incógnito y otro navegador, con un usuario distinto en cada uno, ya que las ventanas normales del mismo navegador comparten sesión.

## API

La API está en `api/` y la documentación completa, en formato OpenAPI 3, en `api/openapi.yaml`. Se puede ver en [Swagger Editor](https://editor.swagger.io) pegando su contenido.

| Método y ruta | Qué hace | Quién puede |
|---|---|---|
| `GET /api/posts` | Lista los artículos publicados, con paginación y filtro por categoría | Cualquiera |
| `GET /api/posts/{id}` | Devuelve un artículo publicado, con su texto | Cualquiera |
| `POST /api/posts` | Crea un artículo | Editor y administrador |
| `PUT /api/posts/{id}` | Edita un artículo (solo cambian los campos enviados) | Su autor y el administrador |
| `DELETE /api/posts/{id}` | Borra un artículo | Su autor y el administrador |
| `GET /api/categorias` | Lista las categorías | Cualquiera |

La lista admite los parámetros `pagina`, `tamano` (hasta 50) y `categoria`. Las respuestas son JSON en UTF-8, y los errores tienen la forma `{"error": "mensaje"}` con su código HTTP (400, 401, 403, 404, 405, 413, 415 o 500). Al escribir, el autor es siempre el usuario autenticado.

Ejemplos con `curl` (en Windows, `curl.exe`):

```
curl http://localhost/Bitacora/api/posts
curl "http://localhost/Bitacora/api/posts?pagina=2&tamano=5&categoria=3"
curl http://localhost/Bitacora/api/posts/1
curl http://localhost/Bitacora/api/categorias
```

Para escribir hay que identificarse con HTTP Basic y enviar JSON. Lo más cómodo es guardar el cuerpo en un archivo, `nuevo.json`:

```json
{
  "titulo": "Mi primer artículo",
  "subtitulo": "Creado desde la API",
  "texto": "<p>Hola desde la API</p>",
  "idCategoria": 1,
  "publicado": true
}
```

Y otro, `editar.json`, para cambiar solo algunos campos:

```json
{
  "titulo": "Título nuevo",
  "publicado": false
}
```

```
curl -u "editor:Bitacora.2026" -X POST -H "Content-Type: application/json" -d @nuevo.json http://localhost/Bitacora/api/posts
curl -u "editor:Bitacora.2026" -X PUT -H "Content-Type: application/json" -d @editar.json http://localhost/Bitacora/api/posts/46
curl -u "editor:Bitacora.2026" -X DELETE http://localhost/Bitacora/api/posts/46
```

## Estructura del proyecto

```
bitacora/
├── index.php
├── cuenta.php
├── restablecer.php
├── api/
│   ├── .htaccess
│   ├── index.php
│   └── openapi.yaml
├── assets/
│   ├── avatar.png
│   ├── favicon.png
│   ├── avatares/
│   └── img/
├── clases/
├── controladores/
├── controlPanel/
│   ├── controladores/
│   ├── css/
│   ├── includes/
│   ├── js/
│   └── index.php
├── css/
├── docs/
│   └── screenshots/
├── download/
├── includes/
├── js/
├── sql/
└── uploads/
```

La aplicación separa las responsabilidades en tres capas:

| Capa | Dónde | Qué hace |
|---|---|---|
| Vistas | `index.php`, `cuenta.php`, `restablecer.php`, `includes/` y `controlPanel/includes/` | Solo HTML y la lógica de pantalla en JavaScript. La web pública comparte la cabecera, el pie y los modales entre sus páginas, y el panel carga una sección distinta según la dirección |
| Controladores | `controladores/` y `controlPanel/controladores/` | Reciben las peticiones AJAX, comprueban los permisos, validan los datos y responden en JSON. No contienen consultas SQL |
| Clases | `clases/` | Contienen todas las consultas a la base de datos |

| Clase | Responsabilidad |
|---|---|
| `usuario.php` | Registro, inicio de sesión, perfil, contraseña, avatar y cookie de sesión |
| `clasePost.php` | Artículos: listados paginados, detalle, categoría, creación, edición y borrado |
| `claseCategoria.php` | Crear, editar, borrar y listar categorías |
| `claseArchivo.php` | Archivos subidos, su propietario y si están compartidos |
| `claseCodigoRecuperacion.php` | Códigos de recuperación de contraseña |

La carpeta `includes/` contiene la conexión a la base de datos (una única conexión compartida, necesaria para las transacciones), la gestión de la sesión, los permisos por rol, las funciones de respuesta JSON y de gestión de errores, la política de contraseñas, la validación de artículos (compartida por el panel y la API), el procesado de avatares, el envío de correos y el código de la API.

## Tecnologías utilizadas

- PHP 8.3
- MySQL 8
- PDO
- GD
- HTML5
- CSS3
- JavaScript
- jQuery
- AJAX
- Bootstrap
- Bootstrap Icons
- Font Awesome
- Google Fonts (Lora, Open Sans y Source Sans 3)
- Quill
- Tabulator
- Dropzone
- jsPDF
- DOMPurify
- OpenAPI 3
- Composer
- PHP dotenv
- PHPMailer

## Plantilla para Bitacora.env

```env
bDatosServer=""
bDatos="bitacora"
bDatosUser=""
bDatosPass=""
urlBase="http://localhost/Bitacora"
emailHost=""
emailPort=""
emailUsername=""
emailPassword=""
registroAbierto="true"
```

| Variable | Qué es |
|---|---|
| `bDatosServer`, `bDatos`, `bDatosUser`, `bDatosPass` | Servidor, nombre, usuario y contraseña de la base de datos |
| `urlBase` | Dirección de la aplicación, sin barra final. Se usa para las redirecciones, la ruta de las cookies y los enlaces de los correos |
| `emailHost`, `emailPort`, `emailUsername`, `emailPassword` | Servidor SMTP (con STARTTLS, normalmente en el puerto 587) y credenciales para enviar los correos de recuperación. `emailUsername` es también la dirección del remitente |
| `registroAbierto` | `true` para permitir el registro público. Con cualquier otro valor, o sin la variable, el registro está cerrado |

## Créditos

- Diseño de la web pública basado en [Clean Blog](https://startbootstrap.com/theme/clean-blog), de Start Bootstrap (licencia MIT).
- Diseño del panel de control basado en [AdminLTE](https://adminlte.io) 4 (licencia MIT).
- Imagen de fondo (`assets/img/fondo.jpg`): [indicar autor y licencia o enlace].
- Icono de la página (`assets/favicon.png`): [indicar autor y licencia o enlace].

## Datos

Autor: Isaac Espinosa Acevedo.  
Correo electrónico: isaacespi96@gmail.com  

Este proyecto es de uso personal y educativo. Todos los derechos reservados, salvo los componentes de terceros indicados en los créditos, que mantienen sus licencias.
