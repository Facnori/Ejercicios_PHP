<!--Confeccionar un formulario que solicite la carga del nombre de una persona y
que permita seleccionar una serie de deportes que practica (futbol, basket, tennis, voley).-->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Práctica 11</title>
</head>
<body>

    <h1>Formulario de deportes</h1>
    <!--permite ingresar y enviar los datos-->
        <form method="post" action="">
            <label>Escriba su nombre: </label>
            <input type="text" name="nombre"><br><br>

            <label>Escriba el deporte que practica: </label><br>
            
            <input type="radio" name="deporte" value="Futbol"> Futbol <br>
            <input type="radio" name="deporte" value="Basketball"> Basketball <br>
            <input type="radio" name="deporte" value="Voleibol"> Voleibol <br><br>

            <input type="submit" value="Enviar">
            <input type="reset" value="Restablecer">
        </form>

    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $nombre = $_POST["nombre"];
        $deporte = $_POST["deporte"];

        echo "Nombre: $nombre <br>";

        if ($deporte == "Futbol") {
            echo "Deporte que practica: Futbol";
        } elseif ($deporte == "Basketball") {
            echo "Deporte que practica: Basketball";
        } elseif ($deporte == "Voleibol") {
            echo "Deporte que practica: Voleibol";
        }
    }
    ?>

</body>
</html>
