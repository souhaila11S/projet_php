<?php

// Étape 1 : condition if / else
$age = 17;
if ($age >= 18) {
    echo "Vous êtes majeur.<br>";
} else {
    echo "Vous êtes mineur.<br>";
}

// Étape 2 : else if
$note = 14;
if ($note >= 16) {
    echo "Très bien<br>";
} elseif ($note >= 10) {
    echo "Passable<br>";
} else {
    echo "Échec<br>";
}

// Étape 3 : switch
$jour = "Vendredi";
switch ($jour) {
    case "Lundi":
        echo "Début de semaine";
        break;
    case "Vendredi":
        echo "Dernier jour avant le week-end";
        break;
    default:
        echo "Jour normal";
}

?>
