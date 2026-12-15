# Sistema de notificaciones en Laravel

Proyecto de ejemplo que muestra cómo crear un sistema de notificaciones en Laravel con el sistema
nativo del framework: campana con contador de no leídas, notificaciones guardadas en base de datos,
avisos por email, envío en cola y preferencias de canal por usuario. Funciona con SQLite y no
necesita SMTP, Redis ni WebSockets.

![Cómo viaja una notificación en Laravel](docs/img/flujo-notificaciones-laravel.png)

## Características

- Login sencillo con 3 usuarios de prueba (uno administrador).
- Tres notificaciones reales: `PedidoCreado` (a los administradores), `MensajeRecibido` (al destinatario) y `AvisoSistema` (enviada desde el panel de administración).
- Canales `database` y `mail`; todas las notificaciones se envían en cola (`ShouldQueue`).
- Campana en la barra superior con contador de no leídas y las 5 últimas; se actualiza sola cada 15 segundos (polling con `fetch`) y muestra el contador en el título de la pestaña.
- Página «Mis notificaciones»: filtro todas / no leídas / leídas, marcar una o todas como leídas y eliminar.
- Panel del administrador para enviar avisos a un usuario o a todos (título, mensaje, tipo y enlace opcional).
- Preferencias por usuario: qué tipos de notificación recibe y por qué canal (campana, email).
- Cada usuario solo puede ver y modificar sus propias notificaciones.
- Seeder con usuarios, pedidos, mensajes y 15 notificaciones leídas y no leídas.
- Interfaz en español con Blade y Bootstrap 5 (por CDN, sin compilar nada).
- 16 tests de Feature.

## Requisitos

- PHP 8.3 o superior (lo exige Laravel 13)
- Composer
- Extensión SQLite (`pdo_sqlite`)

## Instalación

1. Clona el repositorio:
   ```bash
   git clone https://github.com/Baulcode/sistema-notificaciones-laravel.git
   ```
2. Entra en la carpeta:
   ```bash
   cd sistema-notificaciones-laravel
   ```
3. Instala las dependencias:
   ```bash
   composer install
   ```
4. Crea el archivo de entorno:
   ```bash
   cp .env.example .env
   ```
5. Genera la clave de la aplicación:
   ```bash
   php artisan key:generate
   ```
6. Crea la base de datos SQLite (si no existe):
   ```bash
   touch database/database.sqlite
   ```
7. Ejecuta las migraciones y carga los datos de ejemplo:
   ```bash
   php artisan migrate --seed
   ```
8. Arranca el servidor:
   ```bash
   php artisan serve
   ```
9. En otra terminal, arranca el worker de la cola (procesa las notificaciones nuevas):
   ```bash
   php artisan queue:work
   ```
10. Abre http://127.0.0.1:8000 en el navegador.

Usuarios de prueba (contraseña `password` en todos):

| Email | Rol |
|---|---|
| admin@example.com | Administrador |
| ana@example.com | Usuario |
| luis@example.com | Usuario |

Los emails no se envían de verdad: con `MAIL_MAILER=log` se guardan en `storage/logs/laravel.log`.

Para ejecutar los tests: `php artisan test`

## Uso

- **Inicio** (`/`): crea un pedido (notifica a los administradores) o envía un mensaje a otro usuario (le notifica a él). Entra con dos usuarios en navegadores distintos y verás llegar la notificación a la campana sin recargar.
- **Campana**: contador de no leídas y las 5 últimas. Al pulsar una, se marca como leída y abre su enlace.
- **Mis notificaciones** (`/notificaciones`): listado paginado con filtro, marcar como leída y eliminar.
- **Preferencias** (`/preferencias`): elige qué notificaciones recibir en la campana y por email.
- **Enviar aviso** (`/admin/avisos`, solo administradores): aviso del sistema a un usuario o a todos.

Así llega la notificación por email (canal `mail`):

![Email de una notificación en Laravel](docs/img/email-notificacion-laravel.png)

Y esto es lo que guarda el canal `database` en la tabla `notifications`:

![Fila de la tabla notifications en Laravel](docs/img/tabla-notifications-laravel.png)

## Artículos relacionados

| Artículos relacionados | |
|---|---|
| [Sistema de notificación push PHP y MySQL: Ejemplo Completo](https://www.baulphp.com/blog/sistema-de-notificacion-push-php-y-mysql/) | [Notificaciones Web Push en PHP](https://www.baulphp.com/blog/notificaciones-web-push-en-php/) |
| [Push Notificacion PHP Descarga](https://www.baulphp.com/download/push-notificacion-php-descarga/) | [jQuery Facebook Notificaciones con sonido](https://www.baulphp.com/blog/jquery-facebook-notificaciones-con-sonido/) |
| [Laravel 5 enviar emails al registrarse](https://www.baulphp.com/blog/laravel-5-enviar-emails-al-registrarse/) | [¿Cómo proteger rutas en Laravel?](https://www.baulphp.com/laravel-tutorial/como-proteger-rutas-en-laravel/) |
| [Búsqueda en vivo con Laravel usando AJAX](https://www.baulphp.com/blog/busqueda-en-vivo-con-laravel-usando-ajax/) | [Laravel: cómo registrar y auditar las acciones de los usuarios paso a paso](https://www.baulphp.com/blog/registrar-auditar-acciones-usuarios-laravel/) |

## Licencia

Este proyecto se distribuye bajo la licencia [MIT](https://opensource.org/licenses/MIT).
