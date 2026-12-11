# Ejercicio 1.3. Cada cosa en su época

## 1. Orden cronológico

1. Un programa en Perl escribe todo el HTML como texto.
2. La lógica va en un controlador y el HTML en una plantilla que solo muestra datos.
3. El servidor ofrece una API que devuelve datos en JSON, y el navegador construye la página.
4. El código se escribe dentro del HTML, entre delimitadores.

## 2. Enfoque de cada aplicación

- a) API (JSON): El servidor solo provee datos; la app dibuja la interfaz.
- b) Código embebido: Mezcla la lógica PHP y HTML directamente en los archivos.
- c) MVC con plantillas: Separa la lógica (Laravel) de la presentación visual (Blade).
- d) AJAX / Renderizado parcial: El servidor envía solo trozos de HTML para actualizar la vista sin recargar.

## 3. ¿Por qué aprender código embebido?

Sirve para entender las bases de la web dinámica, es el fundamento de los motores de plantillas actuales (Blade, JSX) y es necesario para mantener sistemas legacy (como gran parte del ecosistema WordPress).