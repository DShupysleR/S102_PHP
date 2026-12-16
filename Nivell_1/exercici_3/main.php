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
$mod = fmod($X, $Y);

echo $X . PHP_EOL;
echo $Y . PHP_EOL;
echo $sum . PHP_EOL;
echo $sub . PHP_EOL;
echo $prod . PHP_EOL;
echo $mod . PHP_EOL;

$sum = $N + $M;
$sub = $N - $M;
$prod = $N * $M;
$mod = fmod($N, $M);

echo $X . PHP_EOL;
echo $Y . PHP_EOL;
echo $sum . PHP_EOL;
echo $sub . PHP_EOL;
echo $prod . PHP_EOL;
echo $mod . PHP_EOL;

echo 2*$X . PHP_EOL;
echo 2*$Y . PHP_EOL;
echo 2*$N . PHP_EOL;
echo 2*$M . PHP_EOL;

echo $X+$Y+$N+$M . PHP_EOL;
echo $X*$Y*$N*$M . PHP_EOL;

/* B Calculadora */

// Funciones auxiliares

function sum($a, $b) {
    echo $a + $b . PHP_EOL;
}

function sub($a, $b) {
    echo $a - $b . PHP_EOL;
}

function prod($a, $b) {
    echo $a * $b . PHP_EOL;
}

function div($a, $b) {
    echo ($a / $b) . PHP_EOL;
}

// Programa principal

$firstNum = readline("Enter the first number: ");
$secondNum = readline("Enter the second number: ");
$operator = readline("Enter the desired operator: + - * / ");

switch($operator) {
    case "+":
        sum($firstNum, $secondNum);
        break;
    case "-":
        sub($firstNum, $secondNum);
        break;
    case "*":
        prod($firstNum, $secondNum);
        break;
    case "/":
        if ($secondNum == 0) {
            echo "Cannot divide by 0 without magic powers.". PHP_EOL;
            break;
        } else {
            div($firstNum, $secondNum);
            break;
        }
    default:
        echo "Not a supported operator, try again.". PHP_EOL;
        break;
}


