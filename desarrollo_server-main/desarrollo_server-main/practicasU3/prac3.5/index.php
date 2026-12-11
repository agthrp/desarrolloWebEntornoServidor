<!-- PRÁCTICA 3.5
Crea una pequeña aplicación PHP que permita dar de alta un producto introduciendo su
nombre, su categoría, su precio sin IVA y las unidades en stock. Si el alta es correcta,
mostrará los datos del producto, su precio final con IVA y el mensaje «Producto dado de alta
correctamente».
Indicaciones:
● Sigue las indicaciones comunes.
● Novedad: comprueba con is_numeric() que el precio y las unidades sean
valores numéricos, y que ambos sean mayores que cero.
● Novedad: calcula el precio final aplicando un IVA del 21 % y muéstralo con dos
decimales usando number_format().
● Si hay menos de 5 unidades en stock, muestra el aviso «Quedan pocas unidades».
-->

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pracu3-5</title>
</head>

<body>

    <h1>ALTA DE PRODUCTO</h1>

    <form action="home.php" method="post">
        <label>nombre del producto:</label>
        <input name="nombre" type="text" maxlength="49" required></input>
        <br>

        <label>categoría:</label>
        <select name="categoria">
            <option value="Alimentación">Alimentación</option>
            <option value="Electrónica">Electrónica</option>
            <option value="Ropa">Ropa</option>
            <option value="Hogar">Hogar</option>
        </select>
        <br>

        <label>precio sin IVA (€):</label>
        <input name="precio" type="number" step="0.01" min="0.01" required></input>
        <br>

        <label>unidades en stock:</label>
        <input name="unidades" type="number" step="1" min="1" required></input>
        <br>

        <input type="submit" value="dar de alta">
        <br>
    </form>

</body>

</html>
