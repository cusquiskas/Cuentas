Esto es un proyecto personal que pretende realizar un control de los moviementos de una cuenta bancaria.
Seguro que ya hay aplicaciones que lo hacen y seguro que funcionan muy bien, pero es una forma de no olvidar PHP :)

Por cuestiones de Seguridad, el archivo de credenciales está vacío (controler/credencial.php)
Cada uno deberá de rellenarlo con su propia información.

Más adelante, cuando haya terminado de securizar algunas consultas, tengo intención de anotar aquí los scripts para la creación de las tablas.

Gracias.

## Dependencias

La importación de hojas de cálculo usa PhpSpreadsheet. La aplicación requiere
PHP 8.2 o superior y las extensiones PHP indicadas por Composer. Las versiones
quedan fijadas en `composer.lock`.

Las dependencias de `vendor/` se incluyen en el repositorio para que producción
no necesite Composer ni instalaciones durante el despliegue. Si cambias las
dependencias, ejecuta `composer install` en el entorno de desarrollo y sube
`composer.json`, `composer.lock` y `vendor/` junto con los cambios.