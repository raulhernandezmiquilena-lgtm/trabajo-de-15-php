<?php


$tablero = [
    ['-', '-', '-'],
    ['-', '-', '-'],
    ['-', '-', '-']
];


$tablero[1][1] = 'X';


foreach ($tablero as $fila) {
    foreach ($fila as $celda) {
        echo $celda . ' ';
    }
    echo "3x3";
}

?>