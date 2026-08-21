# A.D.M.I.N

Proyecto de Egreso 3MH (Administracion de Dispositivos Monitoreados Inteligentemente en la Nube)

## Arquitectura

El proyecto utiliza un modelo de tres capas:

- `presentation/`: interfaz de usuario, páginas PHP, JavaScript, CSS y recursos Bootstrap/favicon. Los módulos se mantienen agrupados por rol.
- `business/`: procesamiento de sesión, autenticación, redirecciones y cierre de sesión.
- `data/`: conexión y acceso a los usuarios almacenados en MySQL.

El `index.php` de la raíz conserva el punto de entrada y redirige a `presentation/login/index.php`.

## Base de datos local

El inicio de sesión consulta la tabla `USUARIO` de MySQL mediante `mysqli`. Importá tu script SQL desde phpMyAdmin o con el cliente de MySQL.

La conexión usa los valores básicos de XAMPP: host `localhost`, base `ADMIN`, usuario `root` y contraseña vacía.

La columna `contrasena` debe contener hashes generados con `password_hash()` y `rol` debe usar los valores `docente`, `soporte`, `admin` o `dire` para activar las redirecciones existentes.

El usuario `admin` se crea automáticamente al abrir el login si no existe, usando la contraseña `admin123` hasheada por PHP. Desde Gestión de Usuarios se pueden agregar los demás usuarios cuando sea necesario.
