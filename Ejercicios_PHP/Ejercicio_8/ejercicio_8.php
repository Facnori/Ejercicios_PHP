<!--Definir tres variables enteras. Luego definir un string que incorpore dichas 
variables y las sustituya en tiempo de ejecución. Recordar que una variable se 
sustituye cuando el string está encerrado por comillas dobles:
$precio = 90;
Echo "La computadora tiene un precio de $precio";-->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Práctica 8</title>
</head>
<body>

    <h1>Dos dos formas de utilizar el string</h1>

    <?php
        $num1 = 26;
        $num2 = 25;
        $num3 = 1;

        echo "Los valores son: $num1, $num2 y $num3 <br>";
        echo "La suma de los tres es: " . ($num1 + $num2 + $num3);
    ?>

</body>
</html>
