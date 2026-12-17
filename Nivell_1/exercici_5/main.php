<?php
/* Escriure una funció per verificar el grau d'un/a estudiant d'acord amb la nota.

Condicions:

    Si la nota és 60% o més, el grau hauria de ser Primera Divisió.
    Si la nota està entre 45% i 59%, el grau hauria de ser Segona Divisió.
    Si la nota està entre 33% to 44%, el grau hauria de ser Tercera Divisió.
    Si la nota és menor a 33%, l'estudiant reprovarà.
*/

function checkGrade() {

    $grade = readline("Introdueix el % de la teva nota: ");
        if (is_numeric($grade)) {

            switch($grade) {
                case $grade >= 60:
                    echo "El teu grau és Primera Divisió" . PHP_EOL;
                    break;
                case $grade >= 45:
                    echo "El teu grau és Segona Divisió" . PHP_EOL;
                    break;
                case $grade >= 33:
                    echo "El teu grau és Tercera Divisió" . PHP_EOL;            
                    break;
                case $grade >= 0:
                    echo "El teu resultat és: reprovat." . PHP_EOL;
                    break;
                default:
                    echo "Nota erronea. Si us plau, introdueixi una nota vàlida (0-100)" . PHP_EOL;
                    break;
            }
            
        } else {
            echo "Has d'introduir una nota vàlida (0-100)" . PHP_EOL;
        }
    }

checkGrade();