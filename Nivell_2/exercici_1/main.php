<?php

/* Exercici 1

Escriu una funció que determini la quantitat total a pagar per una trucada telefònica segons les següents premisses:

    Tota trucada que duri menys de 3 minuts té un cost de 10 cèntims.
    Cada minut addicional a partir dels 3 primers és un pas de comptador i costa 5 cèntims.
*/
function totalCost($duration) {
    // coste = 10 centimos + (tiempo-3)*5 centimos
    $staticCost = 10;
    $variableCost = ($duration-3)*5;
    $totalCost = $staticCost + $variableCost;
    return $totalCost;
}

$test = readline("Introdueix la duració de la trucada en minuts: ") . PHP_EOL;
$result = totalCost($test);
echo "La trucada ha costat $result cèntims d'euro" . PHP_EOL;