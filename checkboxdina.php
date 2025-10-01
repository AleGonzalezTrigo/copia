<?php
    $deportes = array("Futbol", "Baloncestoooooo", "Tenis", "Padel", "Rugby");
    $animales = array("Futbol", "Baloncesto", "Tenis", "Padel", "Rugby");
    /*$animales = array(
        array("1", "Mono"),
        array("2", "Tigre"),
        array("3", "Leon"),
        array("4", "Perro"),
        array("5", "Gato")
    )*/
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>
<body>
    <form action="" method="post">
        <?php
            foreach ($deportes as $deporte) {
                echo '<label>';
                echo '<input type="checkbox" name="deportes[]" value="'.$deporte.'"> '.$deporte;
                echo '</label><br>';
            }
            echo '<br>';
            echo '<select>';
            foreach ($animales as $animal){
                 echo '<option value="'.$animal.'">'.$animal.'</option>';
            }
            echo '</select><br>';
        ?>
        <br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>
