<?php

namespace Jdmo0\M4a4AlgoritosdeOrdenamiento;

class Ejercicio1{
    
    private array $numbers;
    //METODOS

    //INICIAR LISTA CON FUNCION PUBLICA
    public function __construct(array $numbers){
        $this->numbers = $numbers;
    }

    //MOSTRAR NUMBEROS
    public function display(string $message){
        echo $message.":".implode(",",$this->numbers)."<br>";
    }

    public function sortDescending(){
        $n=count($this->numbers);

        //BUCLE QUE REVISA EL ARREGLO DE N Y CAMBIA EL ORDEN DE CADA DATO COMPARADO
        for($i=0; $i<$n - 1; $i++){
            for($j=0; $j<$n-$i-1; $j++){
                if($this->numbers[$j] < $this->numbers[$j+1]){
                    //IF TRUE CAMBIAR
                    $temp= $this->numbers[$j];
                    $this->numbers[$j]= $this->numbers[$j+ 1];
                    $this->numbers[$j+1] = $temp;

                }
            }
        }
    }

    //OBTENER LISTA ORDENADA
    public function getNumbers(){
        return $this->numbers;
    }

}

?>