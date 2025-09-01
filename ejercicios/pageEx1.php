<?php
require __DIR__ . "/../vendor/autoload.php";

use Jdmo0\M4a4AlgoritosdeOrdenamiento\ejercicio1;

//Lista de numeros de ejemplos

$numbers = [76, 44, 85, 20, 55, 10, -12];

$bubbleSort = new ejercicio1($numbers);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema de Ordenar Lista con Bubble Sort:</title>
</head>
<body>
    <h1>1. Problema de Ordenar Lista con Bubble Sort:<small><a href="./">Regresar</a></small></h1>
    <p>Escribe un programa que ordene una lista de números de forma descendente utilizando el algoritmo Bubble Sort. La lista puede contener duplicados y valores negativos. Asegúrate de manejar estos casos y muestra la lista antes y después de aplicar el algoritmo.</p>
    

    <?php

        // MOSTAR SIN ORDENAR
        $bubbleSort->display("Lista original");

        // ORDENAR CON LA CLASSE
        $bubbleSort->sortDescending();

        // MOSTAR LISTA ORDENADA
        $bubbleSort->display("Lista ordenada (descendente)");
    ?>
    
</body>
</html>