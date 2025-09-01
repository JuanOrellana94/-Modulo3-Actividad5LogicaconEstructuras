<?php
require __DIR__ . "/../vendor/autoload.php";

use Jdmo0\M4a4AlgoritosdeOrdenamiento\Ejercicio2;

//Lista de numeros de ejemplos

$words = ["zebra", "gato", "mes", "carro", "año"];

$mergeSort = new Ejercicio2($words);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema de Ordenar Lista con Merge Sort:</title>
</head>
<body>
    <h1><small><a href="./">Regresar</a></small>2. Problema de Ordenar Lista con Merge Sort:</h1>
    <p>Implementa una función que ordene una lista de palabras alfabéticamente utilizando el algoritmo Merge Sort. Muestra la lista antes y después de aplicar el algoritmo.</p>
    

    <?php

        $mergeSort->displayResults();
    ?>
    
</body>
</html>