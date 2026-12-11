<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hola Mundo PHP</title>
</head>
<body>
    <?php

        include_once "config.php";

        include "config.php";

        echo "<h1>$titulo</h1>";

        echo "<h1>hola mundo</h1>";

        $num1 = 99; // num entero
        $texto1 = "hola"; // texto

        echo "<h2>".$texto1."</h2>";
        echo "<h2>$texto1</h2>";
        // con un "." se hace la concanedacion de texto
        
        $num2 = 23;
        $num3 = 53;
        $suma = $num2 + $num3;
        echo $suma;

        
        $saludo = "saludo ";
        $nombre = "Pepe";
        $edad = 34;
        echo $saludo.$nombre;
        

        // condicionales
        if($num2 > 50) {
            echo "Mayor que 50";
        } else if ($num2 <= 50 && $num2 > 40) {
            echo "Mayor que 40 pero menor o igual que 50";
        } else {
            echo "Menor o igual que 40 ";
        }

        $arrai1 = [3, 43, 53];
        // echo $arrai1[3];
        $array2 = array("Carlos" => 27, "Haoming" => 20,  "JoseMaria" => 21);
        echo "<br>";
        foreach($array2 as $nombre) {
            echo $nombre;
            echo "<br>";
        }

        $array1 = ["Carlos", "Haoming", "JoseMaria"];
        foreach($array1 as $nombre) {
            echo $nombre."-".$array2[$nombre];
            echo "<br>";
        }

        foreach($array2 as $nombre=>$edad) {
            echo $nombre."tiene".$edad;
            echo "<br>";
        }

        function suma($sumando1, $sumando2) {
            return $sumando1 + $sumando2;
        }
        $suma = suma(8, 5);

        echo "<br>";
        echo $suma;
    ?>

    <h1>SI LO LEES ERES GAY</h1>

    <form action="home.php" method="post">
        <label>nombre</label>
        <input type="text" maxlength="29"></input>
        <Iinput type="submit" value="confirmar">
    <button type="button">payo</button>

    </form>

</body>
</html>

