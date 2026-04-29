<!--Solicitar que se ingrese por teclado el nombre de una persona y 
disponer tres controles de tipo radio que nos permitan seleccionar si la persona:
1) no tiene estudios
2) estudios primarios
3) estudios secundarios
En la página que procesa el formulario mostrar el nombre de la persona y un mensaje 
indicando el tipo de estudios que posee.
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Práctica 11</title>
</head>
<body>

    <h1>Formulario de estudios</h1>
    <!--permite ingresar y enviar los datos-->
        <form method="post" action="">
            <label>Escriba su nombre: </label>
            <input type="text" name="nombre"><br><br>

            <label>Escriba su nivel de estudio: </label><br>
            
            <input type="radio" name="estudios" value="sin"> No tiene estudios <br>
            <input type="radio" name="estudios" value="primaria"> Primarios <br>
            <input type="radio" name="estudios" value="secundaria"> Secundarios <br><br>

            <input type="submit" value="Enviar">
            <input type="reset" value="Restablecer">
        </form>

    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $nombre = $_POST["nombre"];
        $estudios = $_POST["estudios"];

        echo "Nombre: $nombre <br>";

        if ($estudios == "sin") {
            echo "Nivel de estudios: No tiene estudios";
        } elseif ($estudios == "primaria") {
            echo "Nivel de estudios: Primarios";
        } elseif ($estudios == "secundaria") {
            echo "Nivel de estudios: Secundarios";
        }
    }
    ?>

</body>
</html>
