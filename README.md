# A.D.M.I.N

Proyecto de Egreso 3MH (Administracion de Dispositivos Monitoreados Inteligentemente en la Nube)

## Arquitectura

El proyecto utiliza un modelo de tres capas:

- `presentation/`: interfaz de usuario, páginas PHP, JavaScript, CSS y recursos Bootstrap/favicon. Los módulos se mantienen agrupados por rol.
- `business/`: procesamiento de sesión, autenticación, redirecciones y cierre de sesión.
- `data/`: almacenamiento/configuración de usuarios. Actualmente es un archivo PHP; puede reemplazarse por un repositorio de base de datos sin mover las vistas.

El `index.php` de la raíz conserva el punto de entrada y redirige a `presentation/login/index.php`.
