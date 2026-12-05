# SIS008 E-commerce

Sistema de comercio electrónico desarrollado en PHP para gestionar ventas, inventario, clientes, pedidos y usuarios administradores.

Incluye una tienda pública para explorar productos y crear pedidos mediante WhatsApp, además de un panel administrativo basado en AdminLTE.

## Características

### Tienda pública

- Catálogo de productos por categorías.
- Vista detallada de productos.
- Carrito de compras mediante sesiones PHP.
- Registro e inicio de sesión de clientes.
- Datos de cliente y destinatario.
- Resumen y confirmación de pedidos.
- Generación de comprobantes PDF.
- Formulario de contacto.
- Información sobre privacidad y términos y condiciones.
- Integración con WhatsApp para solicitar pedidos.

### Panel administrativo

- Inicio de sesión de usuarios.
- Gestión de categorías.
- Gestión de productos e imágenes.
- Gestión de clientes.
- Gestión de pedidos y ventas.
- Revisión de mensajes recibidos desde el formulario de contacto.
- Estadísticas y vistas del sistema.

## Tecnologías

- PHP 8
- MySQL/MariaDB
- JavaScript
- HTML5
- CSS y SCSS
- Bootstrap
- AdminLTE
- jQuery
- DataTables
- SweetAlert2
- Dompdf
- PDO
- Sesiones de PHP
- WhatsApp

## Estructura del proyecto

```text
sis008_ecommerce/
├── index.php                 Entrada pública
├── front/
│   ├── Controllers/          Controladores de la tienda
│   ├── Models/               Acceso a datos y lógica
│   ├── Views/
│   │   ├── contenidos/       Páginas públicas
│   │   ├── inc/              Plantillas, navbar y scripts
│   │   └── assets/           CSS, JavaScript e imágenes
│   ├── ajax/                 Operaciones AJAX
│   ├── config/               Configuración local
│   └── dompdf/               Generación de archivos PDF
├── admin/
│   ├── index.php             Entrada del panel administrativo
│   ├── app/
│   │   ├── Controllers/      Controladores administrativos
│   │   ├── Models/           Acceso a datos
│   │   └── Views/            Plantillas y vistas
│   ├── app/ajax/             Operaciones administrativas AJAX
│   ├── config/               Configuración del panel
│   └── sis6 (1).sql          Estructura de base de datos
└── .htaccess
```

## Requisitos

- PHP 8.0 o superior.
- MySQL o MariaDB.
- Extensión PHP PDO MySQL.
- Extensión PHP OpenSSL.
- Extensión PHP DOM.
- Extensión PHP MBString.
- Servidor Apache con `mod_rewrite` habilitado.
- Navegador web moderno.

## Instalación local

### 1. Clonar el repositorio

```bash
git clone https://github.com/pbon7477/sis008_ecommerce.git
cd sis008_ecommerce
```

Coloque el proyecto dentro del directorio público de su servidor, por ejemplo:

```text
htdocs/sis008/
```

### 2. Crear la base de datos

Importe el archivo:

```text
admin/sis6 (1).sql
```

Puede hacerlo desde phpMyAdmin, seleccionando la base de datos `sis6` e importando el archivo SQL.

El esquema incluye tablas para categorías, clientes, destinatarios, productos, usuarios, ventas y detalle de ventas.

### 3. Configurar la conexión

Edite `front/config/SERVER.php`:

```php
const DB_HOST = 'localhost';
const DB_NAME = 'sis6';
const DB_USER = 'tu_usuario';
const DB_PASS = 'tu_contraseña';
```

Si el panel utiliza otra configuración local, revise también:

```text
admin/config/SERVER.php
admin/config/app.php
```

### 4. Configurar la URL del proyecto

Edite `front/config/app.php`:

```php
define('SERVER_URL', 'http://localhost/sis008/');
define('COMPANY', 'Mi Tienda');
define('MONEDA', '$');
```

Adapte la URL al directorio donde se encuentre el proyecto.

### 5. Ejecutar el proyecto

Acceda desde el navegador a:

```text
http://localhost/sis008/
```

Para abrir el panel administrativo:

```text
http://localhost/sis008/admin/
```

## Usuarios de ejemplo

El archivo SQL incluye usuarios de ejemplo. Revise y cambie sus credenciales antes de publicar el sistema:

```text
admin@sis.com
kellyd@sis.com
```

> No publique este sistema con credenciales o contraseñas predeterminadas.

## Seguridad antes de producción

Antes de desplegar el proyecto:

- Cambie todas las credenciales de base de datos.
- Reemplace las claves de cifrado configuradas en `front/config/SERVER.php`.
- Elimine archivos de demostración, información sensible y usuarios de prueba.
- Complete los datos reales en los términos y la política de privacidad.
- Use HTTPS.
- Configure cookies de sesión con `Secure`, `HttpOnly` y `SameSite`.
- Revise los permisos de directorios y archivos.
- Use contraseñas seguras y controles adicionales para el panel administrativo.
- Realice copias de seguridad periódicas de la base de datos.
- Inventarie y revise las cookies y los servicios externos utilizados por el sitio.

## Flujo de compra

1. El usuario visita la tienda.
2. Selecciona una categoría o busca productos.
3. Agrega productos al carrito.
4. Revisa la cantidad y el precio.
5. Se registran o seleccionan los datos del cliente y destinatario.
6. Se genera un resumen del pedido.
7. Se envía la solicitud mediante WhatsApp.
8. La tienda confirma disponibilidad, pago y despacho directamente con el cliente.

## Generación de PDF

El proyecto incluye una copia de Dompdf dentro de:

```text
front/dompdf/
```

Puede utilizarse para descargar comprobantes o documentos asociados a pedidos.

## Licencia

Agregue aquí la licencia correspondiente antes de distribuir el proyecto.

## Autor

Pbon7477

- Repositorio: https://github.com/pbon7477/sis008_ecommerce
