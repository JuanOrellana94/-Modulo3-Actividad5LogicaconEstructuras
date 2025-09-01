<?php

namespace Jdmo0\M4a4AlgoritosdeOrdenamiento;

class Ejercicio3{
    private array $names;

    public function __construct(array $names){
        $this->names = $names;
    }

    //ALGORITO DE INSERTION SORT
    public function sort(){
        $arr = $this->names;
        $n=count($arr);

        for($i=1; $i<$n; $i++){
            $key=$arr[$i];
            $j=$i-1;
            //HACER COMPARACION ALFABETICA
            while ($j >=0&& strtolower($arr[$j] > strtolower($key))){
                $array[$j+1]=$arr[$j];
                $j--;
            }
            $arr[$j+1] = $key;
        }
        return $arr;
    }

    // FUNCION QUE MUESTRA RESULTADOS
    public function displayResult(): void {
        echo "Lista antes: " . implode(", ", $this->names) . PHP_EOL;
        echo "<p>";
        echo "Lista despues: " . implode(", ", $this->sort()) . PHP_EOL;
    }


}