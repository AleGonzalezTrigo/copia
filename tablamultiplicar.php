<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla multiplicar</title>
</head>
<body>
    <?php   
        $num= $_GET["num"];
        $resultados = [];
        echo "<table border='1' cellpadding='5'>";
        for ($i = 1; $i <= 10; $i++) {
            $resultados[$i] = $num * $i;
            echo "<tr>";
            echo "<td>$num</td>";
            echo "<td>x</td>";
            echo "<td>$i</td>";
            echo "<td>=</td>";
            echo "<td>$resultados[$i]</td>";
            echo "</tr>";
        } 
        print_r($resultados);
    ?>
</body>
</html>