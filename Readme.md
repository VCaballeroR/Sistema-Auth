# Sistema de autenticación en PHP

## Descripción

Este proyecto consiste en un sistema web de autenticación desarrollado con PHP y MySQL utilizando XAMPP y Visual Studio Code.

El sistema permite:

* Registro de usuarios
* Inicio de sesión
* Manejo de sesiones
* Acceso a una zona privada
* Actualización de datos del perfil
* Cambio seguro de contraseña
* Cierre de sesión

El objetivo principal del proyecto fue aplicar conceptos de autenticación, validación de formularios, manejo de sesiones y seguridad básica en aplicaciones web.

---

## Tecnologías utilizadas

* PHP
* MySQL
* XAMPP
* phpMyAdmin
* HTML5
* CSS3
* Visual Studio Code

---

## Estructura del proyecto

El proyecto está organizado por funcionalidades para mantener una estructura clara.

### Archivos principales

* `registro.php` → registro de usuarios
* `login.php` → inicio de sesión
* `perfil.php` → perfil privado del usuario
* `cambiar_password.php` → cambio de contraseña
* `logout.php` → cierre de sesión
* `Include/config/db.php` → conexión a la base de datos
* `Include/assets/style.css` → estilos del sistema
* `database.sql` → estructura de la base de datos

---

## Base de datos

El sistema utiliza una base de datos llamada:

```txt
sistema_auth
```

La tabla principal es:

```txt
usuarios
```

Campos utilizados:

* cedula
* nombre
* correo
* password
* fecha_registro

Se utilizaron restricciones `UNIQUE` para evitar registros repetidos en:

* cédula
* correo electrónico

---

## Funcionalidades implementadas

### Registro de usuario

El sistema permite registrar nuevos usuarios validando:

* campos obligatorios
* formato de correo
* longitud de la cédula
* correos repetidos
* cédulas repetidas

Las contraseñas se almacenan utilizando:

```php
password_hash()
```

---

### Inicio de sesión

El usuario puede iniciar sesión utilizando:

* correo electrónico
* contraseña

Las credenciales se verifican utilizando:

```php
password_verify()
```

Cuando el login es correcto se crea una sesión utilizando:

```php
$_SESSION
```

---

### Perfil privado

La página `perfil.php` solamente puede ser accedida por usuarios autenticados.

El usuario puede actualizar:

* cédula
* nombre
* correo

Antes de actualizar los datos se realizan validaciones en el servidor.

---

### Cambio de contraseña

El sistema solicita:

* contraseña actual
* nueva contraseña
* confirmación de contraseña

La contraseña actual es verificada antes de guardar la nueva contraseña.

---

### Logout

El usuario puede cerrar sesión y el sistema destruye la sesión activa utilizando:

```php
session_destroy()
```

---

## Seguridad implementada

El proyecto incluye medidas básicas de seguridad:

* Uso de `password_hash`
* Uso de `password_verify`
* Manejo de sesiones con `$_SESSION`
* Restricción de acceso a páginas privadas
* Validación de formularios
* Validación de correo electrónico
* Consultas preparadas con PDO
* Prevención de registros duplicados

---

## Requisitos

Para ejecutar el proyecto se necesita:

* XAMPP
* PHP 8 o superior
* MySQL
* Navegador web

---

## Instalación y ejecución local

### Paso 1 — Descargar o copiar el proyecto

Copiar la carpeta del proyecto dentro de:

```txt
C:\xampp\htdocs
```

La estructura debe quedar similar a:

```txt
C:\xampp\htdocs\sistema_auth
```

---

### Paso 2 — Iniciar XAMPP

Abrir XAMPP Control Panel y activar:

* Apache
* MySQL

Ambos módulos deben aparecer activos en color verde.

Apache permitirá ejecutar PHP en el servidor local y MySQL permitirá trabajar con la base de datos.

---

### Paso 3 — Abrir phpMyAdmin

Ingresar desde el navegador a:

```txt
http://localhost/phpmyadmin
```

---

### Paso 4 — Crear la base de datos

Crear una base de datos llamada:

```txt
sistema_auth
```

---

### Paso 5 — Importar el archivo SQL

1. Seleccionar la base de datos `sistema_auth`
2. Ir a la pestaña **Importar**
3. Seleccionar el archivo:

```txt
database.sql
```

4. Presionar el botón **Continuar**

Esto creará automáticamente la tabla `usuarios`.

---

### Paso 6 — Verificar conexión

Verificar que el archivo:

```txt
Include/config/db.php
```

tenga correctamente los datos de conexión:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sistema_auth');
```

---

### Paso 7 — Ejecutar el proyecto

Abrir el navegador y acceder a:

```txt
http://localhost/sistema_auth
```

o directamente:

```txt
http://localhost/sistema_auth/Include/registro.php
```

Desde ahí ya se puede registrar un usuario y probar todas las funcionalidades del sistema.

---

## Prueba local del sistema

Para comprobar el funcionamiento del sistema se puede realizar el siguiente flujo:

1. Registrar un usuario nuevo.
2. Iniciar sesión con el usuario registrado.
3. Acceder al perfil privado.
4. Actualizar nombre, correo o cédula.
5. Cambiar la contraseña.
6. Cerrar sesión.
7. Intentar acceder nuevamente a `perfil.php` para comprobar la protección de sesión.

---

## Seguridad aplicada

Durante el desarrollo se aplicaron medidas básicas de seguridad como:

* Validación de formularios
* Protección de rutas privadas
* Uso de hash para contraseñas
* Validación de sesiones
* Consultas preparadas para evitar SQL Injection
