<?php
/* a) Declara dues variables X i Y de tipus int, dues variables N i M de tipus double i assigna a cadascuna un valor. A continuació, mostra per pantalla per a X i Y:

    El valor de cada variable.
    La suma.
    La resta.
    El producte.
    El mòdul.

Per N i M realitzaràs el mateix.

I per a totes les variables (X, Y, N, M):

    El doble de cada variable.
    La suma de totes les variables.
    El producte de totes les variables.

b) Crea un programa que tingui una funció que rebi dos nombres per paràmetre, i en un tercer paràmetre que indiqui una operació aritmética(suma,resta,multiplicació o divisió dels dos nombres).

Pensa en tots els casos possibles que ha de tenir aquest programa abans de fer-lo!
*/

$X = 2;
$Y = 5;

$N = 1.5;
$M = 3.3;

$sum = $X + $Y;
$sub = $X - $Y;
$prod = $X * $Y;
$mod = $X % $Y;

echo $X . PHP_EOL;
echo $Y . PHP_EOL;
echo $sum . PHP_EOL;
echo $sub . PHP_EOL;
echo $prod . PHP_EOL;
echo $mod . PHP_EOL;

$sum = $N + $Y;
$sub = $N - $Y;
$prod = $N * $Y;
$mod = $N % $Y;

echo $X . PHP_EOL;
echo $Y . PHP_EOL;
echo $sum . PHP_EOL;
echo $sub . PHP_EOL;
echo $prod . PHP_EOL;
echo $mod . PHP_EOL;