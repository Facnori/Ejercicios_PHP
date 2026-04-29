<!--Generar un valor aleatorio entre 1 y 5. Luego imprimir en castellano el numero 
(Ej. Si se genera el 3 luego mostrar en la página el string "tres"). Para ver si 
una variable es igual a cierto valor debemos plantear una condición similar a:
If ($valor==3)
{
//algorimo.
}-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Práctica 9</title>
</head>
<body>

    <h1>Conversión de números</h1>

    <?php
        $numeros = [
            0 => "cero",
            1 => "uno",
            2 => "dos",
            3 => "tres",
            4 => "cuatro",
            5 => "cinco",
            6 => "seis",
            7 => "siete",
            8 => "ocho",
            9 => "nueve",
            10 => "diez"
        ];

        //Simulando el número ingresado
        $numero = 3;

        //Número a texto
        echo "El número en texto es: " . $numeros[$numero] . "<br>";

        //Texto a número
        $texto = "tres";
        $resultado = array_search(strtolower($texto), $numeros);

        echo "El texto en número es: " . $resultado;
    ?>

</body>
</html>
