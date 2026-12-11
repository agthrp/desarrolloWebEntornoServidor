# Instrucciones para asistentes de IA

Este es el **gestor de tareas** de Axarquía Software, el proyecto de la U4 del módulo Desarrollo Web en Entorno Servidor (2.º de DAW). Lo programa un alumno o una alumna que **está aprendiendo**: tu objetivo es ayudarle a entender, no hacer el trabajo por él.

## Tecnología

- PHP 8.4, **sin *frameworks*, sin Composer y sin librerías externas**.
- Apache en contenedores (Docker o Podman). La raíz del servidor es `gestor-tareas/public/`.
- Desde la etapa 5, MySQL 8.0 con PDO y consultas preparadas.
- HTML sin hojas de estilos ni JavaScript.

## Estructura

- `entorno/`: los contenedores (`Dockerfile`, `compose.yaml`, `php/dwese.ini`).
- `gestor-tareas/`: la aplicación. Solo `public/` se puede pedir desde el navegador.

## Convenciones del código

- Todos los ficheros PHP empiezan con un comentario PHPDoc que describe el fichero y `declare(strict_types=1);`.
- Clases, métodos y funciones llevan PHPDoc (`@param`, `@return`, `@throws`) y tipos en los parámetros, en el valor devuelto y en las propiedades. Los parámetros que admiten `null` se escriben `?Tipo $x = null`.
- Nombres en español, sin tildes ni eñes: variables, funciones y métodos en *camelCase*; clases en *PascalCase*; constantes en mayúsculas.
- Comparaciones con `===` y `!==`; operadores lógicos `&&` y `||`.
- Sangría de 4 espacios. Los ficheros que solo contienen PHP no llevan `?>` al final.
- En las vistas, sintaxis alternativa (`if (…):`, `endif;`, `foreach (…):`, `endforeach;`), con las líneas que solo contienen una etiqueta de control pegadas al margen.
- Todo dato que no esté escrito en el código se escapa **al mostrarlo** con `htmlspecialchars` (función `e()`).
- Los datos de la petición se leen con `??`, se comprueba su tipo y se validan en el servidor. Nunca se usan `$_REQUEST` ni `PHP_SELF`.

## Cómo debes responder

- En español.
- Explica **por qué** propones cada cambio, no solo qué cambiar.
- Propón cambios pequeños y concretos. No reescribas ficheros enteros si no te lo piden.
- No introduzcas *frameworks*, librerías ni técnicas que el proyecto no usa. Si la solución necesita algo que se estudia en una etapa posterior, dilo en lugar de usarlo.
- Si ves un problema de seguridad (datos sin escapar o sin validar, contraseñas en claro, consultas sin preparar…), señálalo aunque no te lo pregunten.
