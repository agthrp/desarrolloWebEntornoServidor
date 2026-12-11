# Ejercicio 1.6. Ficha de un animal en adopción

## 1. ¿Qué muestra la ficha si $apodo vale "0"? ¿Por qué?

Apareceria "La llamamos: Canela", el ternario corto sustituye cualquier valor que se convierta en false y el valor 0,
es uno. 

## 2. ¿Y si $raza vale "" en lugar de null? ¿Por qué?

Mostraría vacío, porque el operador ?? solo sustituye los valores que no existen o son null y un texto vacio no es nada de eso