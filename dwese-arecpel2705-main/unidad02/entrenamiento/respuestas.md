¿Qué muestra <?= ?> con true, con false y con null? 
Con true muestra "1", con false y null cadena vacia
¿Por qué es útil la conversión con (int) para comprobar un bool?
Porque sin convertirlo, false muestra en blanco igual que null o que una cadena vacia, al convertirlo con int, true siempre sale como 1 y false como 0, asi se distinguen que valor es falso