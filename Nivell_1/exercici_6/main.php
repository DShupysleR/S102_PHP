<?php
/* Charlie em va mossegar el dit! Charlie et mossegarà el dit exactament el 50% del temps.

Escriu La funció isBitten() que retorna TRUE amb un 50% de probabilitat i FALSE en cas contrari.

Important

Consell: pot ser que la funció rand () et resulti útil.
*/

function isBitten() {
    $doesHeBite = rand(0, 1);
    if ($doesHeBite == 1) {
        echo "Charlie t'ha mossegat!" . PHP_EOL;
        return true;
    } else {
        echo "Charlie no t'ha mossegat!" . PHP_EOL;
        return false; 
    }
}

isBitten();