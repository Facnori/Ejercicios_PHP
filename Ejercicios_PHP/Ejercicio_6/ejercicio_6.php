<!--Sabiendo que la función RAND nos retorna un valor aleatorio entre un rango de dos enteros:
$num = rand(1,100);
En la variable $num se almacena un valor entero que la computadora genera en forma aleatoria 
entre 1 y 100. Hacer un programa que lo muestre por pantalla al valor generado. Mostrar además 
si es menor o igual a 50 o si es mayor. Para imprimir el contenido de una variable también 
utilizamos el comando ECHO-->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Práctica 6</title>
</head>
<body>

    <h1>Generador de número aleatorio</h1>

    <?php
        $num = rand(1,100);

        echo "El número generado es $num <br>";

        if ($num <= 50) {
            echo "El número es menor o igual a 50";
        } else {
            echo "El número es mayor a 50";
        }
    ?>

</body>
</html>
