<?php

namespace Jdmo0\M4a4AlgoritosdeOrdenamiento;

class Ejercicio2{
    private array $words;

    
    //INICIAR LISTA CON FUNCION PUBLICA
    public function __construct(array $words){
        $this->words = $words;
    }

    //FUNCION PUBLICA PARA LLAMAR AL ORDENADOR PRIVADO WITHIN CLASS
    public function sort(){
        return $this->mergeSort($this->words);
    }

    private function mergeSort(array $arr){
        if (count($arr)<=1){
            return $arr;
        }
        //CALCULAR EL INDICE DE ENMEDIO
        $middle = intdiv(count($arr), 2);

        $left = array_slice($arr, 0, $middle);
        $right = array_slice($arr, $middle);

        return $this->merge(
            $this->mergeSort($left),
            $this->mergeSort($right)
        );
    }

    private function merge (array $left, array $right){
        $result = [];

        while(count($left)>0 && count($right)> 0){
            if (strtolower($left[0]) <= strtolower($right[0])) {
                $result[] = array_shift($left);
            }else{
                $result[] = array_shift($right);
            }
        }

        return array_merge($result, $left,$right);
    }

    public function displayResults(){
        echo "Lista antes: " . implode(", ", $this->words) . PHP_EOL;
        echo "<p>";
        echo "Lista despues: " . implode(", ", $this->sort()) . PHP_EOL;
    }
}


?>