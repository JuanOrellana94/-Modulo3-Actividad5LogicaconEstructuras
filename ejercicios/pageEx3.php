<?php
require __DIR__ . "/../vendor/autoload.php";

use Jdmo0\M4a4AlgoritosdeOrdenamiento\Ejercicio3;

//Lista de numeros de ejemplos

$names = ["dariel", "juan", "jose", "manuel"];

$insertionSort  = new Ejercicio3($names);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema de Ordenar Lista con Insertion Sort:</title>
</head>
<body>
    <h1><small><a href="./">Regresar</a></small>3. Problema de Ordenar Lista con Insertion Sort:</h1>
    <p>Crea un script que ordene una lista de nombres en orden alfabético utilizando el algoritmo Insertion Sort. Muestra la lista antes y después de aplicar el algoritmo.</p>
    

    <?php

        $insertionSort->displayResult();
    ?>
    
</body>
</html>