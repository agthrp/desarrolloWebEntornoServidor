<?php

/*
Supuesto 12. El pedido en el vivero

Entrega: s12-pedido-vivero · Ficheros: datos.php, funciones.php, catalogo.php, pedido.php · Conceptos: campos con nombre cantidad[código], validar un array de valores, factura con condiciones, filtro GET y formulario POST en la misma página.

El Vivero El Trapiche vende plantas por internet (precios con IVA incluido):
Código 	Planta 	Tipo 	Precio
P01 	Potus 	interior 	7,50 €
P02 	Monstera 	interior 	18,90 €
P03 	Buganvilla 	exterior 	12,00 €
P04 	Jazmín 	exterior 	9,25 €
P05 	Romero 	aromatica 	3,40 €
P06 	Albahaca 	aromatica 	2,95 €

Escribe:

    catalogo.php, con enlaces para filtrar por tipo (parámetro tipo) y un formulario que se envía con POST a pedido.php. El formulario tiene, para cada planta mostrada, un campo numérico de unidades llamado cantidad[P01], cantidad[P02]…, y además el nombre del cliente, la forma de entrega (recogida en el vivero o a domicilio) y el código postal.
    pedido.php, que valide el pedido y muestre la factura:
        Las unidades de cada planta son un entero de 0 a 20, y el código debe ser de una planta que existe.
        Hay que pedir al menos una planta.
        El nombre es obligatorio y la entrega, una de las dos opciones.
        A domicilio, el código postal es obligatorio y tiene 5 cifras. El envío cuesta 6,95 €, y es gratis si el pedido llega a 50 €.
        Si hay errores, se muestran todos con un enlace para volver al catálogo.
*/

// Obliga a PHP a ser estricto con los tipos (un texto no se confunde con un número).
// Va al principio de todos los ficheros.
declare(strict_types=1);

// Catálogo de plantas. La CLAVE es el código ("P01") y el VALOR es otro array con los datos.
// Es una constante (const) porque los datos no cambian mientras se ejecuta la página.
const PLANTAS = [
    "P01" => ["nombre" => "Potus",      "tipo" => "interior",  "precio" => 7.50],
    "P02" => ["nombre" => "Monstera",   "tipo" => "interior",  "precio" => 18.90],
    "P03" => ["nombre" => "Buganvilla", "tipo" => "exterior",  "precio" => 12.00],
    "P04" => ["nombre" => "Jazmín",     "tipo" => "exterior",  "precio" => 9.25],
    "P05" => ["nombre" => "Romero",     "tipo" => "aromatica", "precio" => 3.40],
    "P06" => ["nombre" => "Albahaca",   "tipo" => "aromatica", "precio" => 2.95],
];

// Tipos válidos para el filtro. Clave = lo que va en la URL (?tipo=interior),
// valor = el texto que se ve en el enlace.
const TIPOS = ["interior" => "De interior", "exterior" => "De exterior", "aromatica" => "Aromáticas"];

// Cada dato suelto va en una constante para no escribir "20" o "6.95" a mano en varios sitios.
// Si cambia el precio del envío, se cambia solo aquí.
const MAX_UNIDADES = 20;
const COSTE_ENVIO = 6.95;
const ENVIO_GRATIS_DESDE = 50.0;
