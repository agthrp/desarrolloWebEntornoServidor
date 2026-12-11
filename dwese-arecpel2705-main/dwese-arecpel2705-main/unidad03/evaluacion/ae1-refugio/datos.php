<?php
/**
 * Datos del refugio de animales Huellas del Sur: los animales y las opciones del formulario de adopción.
 */

declare(strict_types=1);

const EDAD_MINIMA = 18;
const VIVIENDAS = [
    "piso" => "Piso",
    "casa" => "Casa sin jardín",
    "casa-jardin" => "Casa con jardín",
];

// Cada animal, con su identificador como clave. La edad va en meses.
$animales = [
    "thor" => ["nombre" => "Thor", "especie" => "Perro", "edad" => 36, "sexo" => "macho", "tamanio" => "grande", "disponible" => true],
    "luna" => ["nombre" => "Luna", "especie" => "Gato", "edad" => 8, "sexo" => "hembra", "tamanio" => "pequeño", "disponible" => true],
    "canela" => ["nombre" => "Canela", "especie" => "Perro", "edad" => 14, "sexo" => "hembra", "tamanio" => "mediano", "disponible" => false],
    "bigotes" => ["nombre" => "Bigotes", "especie" => "Gato", "edad" => 60, "sexo" => "macho", "tamanio" => "mediano", "disponible" => true],
    "copo" => ["nombre" => "Copo", "especie" => "Conejo", "edad" => 10, "sexo" => "macho", "tamanio" => "pequeño", "disponible" => true],
    "lola" => ["nombre" => "Lola", "especie" => "Perro", "edad" => 96, "sexo" => "hembra", "tamanio" => "pequeño", "disponible" => true],
    "misi" => ["nombre" => "Misi", "especie" => "Gato", "edad" => 12, "sexo" => "hembra", "tamanio" => "pequeño", "disponible" => false],
    "tambor" => ["nombre" => "Tambor", "especie" => "Conejo", "edad" => 24, "sexo" => "macho", "tamanio" => "pequeño", "disponible" => true],
];
