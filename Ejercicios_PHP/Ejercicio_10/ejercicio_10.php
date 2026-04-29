<!--PRACTICA 10 - Formulario (controles text y submit)
Confeccionar un formulario que solicite la carga de un nombre de persona
y su edad, luego mostrar en otra página si es mayor de edad 
(si la edad es mayor o igual a 18).-->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Práctica 10</title>
</head>
<body>

    <h1>Formulario de edad</h1>

    <!--permite ingresar y enviar los datos-->
    <form method="post" action="">
        <label>Escriba su nombre: </label>
        <input type="text" name="nombre"><br><br>

        <label>Escriba su edad: </label>
        <input type="number" name="edad"> años<br><br>

        <input type="submit" value="Enviar">
        <input type="reset" value="Restablecer">
    </form>

    <hr>

    <?php
    // Se verifica si el formulario fue enviado
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $nombre = $_POST["nombre"];
        $edad = $_POST["edad"];

        echo "Nombre: $nombre <br>";
        echo "Edad: $edad <br>";

        if ($edad >= 18) {
            echo "Es mayor de edad";
        } else {
            echo "Es menor de edad";
        }
    }
    ?>

</body>
</html>
