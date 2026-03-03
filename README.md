# Retorno de Material de Empaque

Sistema web para gestionar la solicitud y recolección de sacos vacíos de empaque de cemento.

---

## Requisitos

| Herramienta | Versión mínima |
|---|---|
| PHP | 8.0+ |
| MySQL | 8.0+ |
| Apache/Nginx | Cualquier versión reciente |
| Extensiones PHP | pdo, pdo_mysql, fileinfo, mbstring |

---

## Instalación en XAMPP / WAMP (Apache)

### 1. Clonar / copiar el proyecto

Copiar la carpeta `RETORNO_EMPAQUE` dentro de `htdocs` (XAMPP) o `www` (WAMP):

```
C:\xampp\htdocs\retorno_empaque\
```

### 2. Crear la base de datos

1. Abrir phpMyAdmin → `http://localhost/phpmyadmin`
2. Crear nueva BD llamada `retorno_empaque` (**collation: utf8mb4_unicode_ci**)
3. Importar el archivo `sql/schema.sql`

### 3. Configurar la conexión

Editar `config/env.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'retorno_empaque');
define('DB_USER', 'root');
define('DB_PASS', '');              // tu contraseña MySQL
define('APP_URL', 'http://localhost/retorno_empaque/public');
```

### 4. Permisos de la carpeta uploads

```bash
# Linux/Mac
chmod -R 755 uploads/
```

En Windows: clic derecho → Propiedades → Seguridad → dar control total al usuario del servidor web.

### 5. Habilitar mod_rewrite (Apache)

En el archivo `httpd.conf` verificar que el módulo esté habilitado:

```apache
LoadModule rewrite_module modules/mod_rewrite.so
```

También asegurarse de que `AllowOverride All` esté activo para el directorio del proyecto:

```apache
<Directory "C:/xampp/htdocs/retorno_empaque">
    AllowOverride All
</Directory>
```

Reiniciar Apache.

### 6. Crear la carpeta de imágenes demo

```
uploads/demo/
```

Colocar dos imágenes de prueba: `frente1.jpg`, `frente2.jpg`, `lado1.jpg`, `lado2.jpg`
(o simplemente borrar los registros de solicitudes de la semilla).

---

## Instalación en Nginx

Agregar este bloque al virtualhost:

```nginx
server {
    listen 80;
    server_name retorno.local;
    root /var/www/retorno_empaque/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    # Denegar PHP en uploads
    location ~* ^/uploads/.*\.php$ {
        deny all;
    }
}
```

Ajustar `APP_URL` en `config/env.php` para que refleje tu dominio/IP.

---

## PHP built-in server (desarrollo rápido)

```bash
cd RETORNO_EMPAQUE
php -S localhost:8080 -t public
```

Luego abrir: `http://localhost:8080`

---

## Usuarios de prueba (semilla)

| Rol | Email | Contraseña |
|---|---|---|
| Administrador | admin@retorno.co | Admin1234 |
| Logística | logistica@retorno.co | Log12345 |
| Cliente | cliente@demo.co | Cliente1 |

---

## Configurar notificaciones por email (opcional)

Editar `config/env.php`:

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'tu@gmail.com');
define('SMTP_PASS', 'tu_password_de_app');
define('SMTP_FROM', 'tu@gmail.com');
```

Instalar PHPMailer (elige una opción):

**Opción A – Composer:**
```bash
composer require phpmailer/phpmailer
```

**Opción B – Manual:**
Descargar de https://github.com/PHPMailer/PHPMailer/releases y copiar la carpeta `src/` a:
```
vendor/phpmailer/phpmailer/src/
```

---

## Estructura de carpetas

```
RETORNO_EMPAQUE/
├── app/
│   ├── controllers/     AuthController, AdminController, ...
│   ├── core/            Router, Auth, CSRF, Mailer, Controller, Model
│   ├── models/          Usuario, Cliente, Obra, Vehiculo, Solicitud, Programacion
│   └── views/
│       ├── auth/        login.php
│       ├── cliente/     nueva_solicitud, mis_solicitudes, detalle
│       ├── logistica/   bandeja, detalle, mapa, reportes
│       ├── admin/       clientes, obras, vehiculos
│       ├── layout/      header.php, footer.php
│       └── errors/      403.php
├── config/
│   ├── db.php
│   ├── env.php          ← ajustar credenciales
│   └── env.example
├── public/
│   ├── index.php        ← front controller
│   ├── .htaccess
│   └── assets/
│       ├── css/app.css
│       └── js/app.js
├── sql/
│   └── schema.sql
├── uploads/
│   ├── .htaccess        ← bloquea ejecución PHP
│   └── solicitudes/     ← fotos subidas por clientes
└── README.md
```

---

## Seguridad implementada

- ✅ Prepared statements (PDO) en todas las consultas
- ✅ Validación server-side y client-side
- ✅ CSRF tokens en todos los formularios POST
- ✅ Verificación MIME real de imágenes (PHP `finfo`)
- ✅ Nombres de archivo aleatorizados con `uniqid()`
- ✅ `.htaccess` en `/uploads` bloquea ejecución PHP
- ✅ Sesiones con cookie `httponly` + `samesite=Strict`
- ✅ `password_hash` con BCRYPT cost 12
- ✅ Roles verificados en cada controlador
- ✅ Los clientes solo ven sus propias solicitudes

---

## Soporte

Para dudas o configuraciones específicas, contactar al equipo de IT de Cementos Tequendama.
