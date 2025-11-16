<?php


$numeros = array(1, 4, 7, 10, 12, 15, 18, 21, 24, 2);

echo "Los numeros pares son: \n";

for ($i = 0; $i < count($numeros); $i++) {

  
    if ($numeros[$i] % 2 == 0) {

        echo $numeros[$i] . "\n";
    }
}
