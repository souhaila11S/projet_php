<?php

// Étape 1 : fonction simple
function saluer() {
    echo "Bonjour tout le monde !<br>";
}
saluer();

echo "<br><br>";

// Étape 2 : fonction avec arguments + return
function addition($a, $b) {
    return $a + $b;
}
echo "Somme : " . addition(5, 10) . "<br><br>";

// Étape 3 : paramètre par défaut
function bienvenue($nom = "visiteur") {
    echo "Bienvenue " . $nom . "<br>";
}
bienvenue(); 
bienvenue("Alice");

echo "<br>";

// Étape 4 : portée des variables (static)
function incrementer() {
    static $compteur = 0;
    $compteur++;
    echo "Compteur : $compteur <br>";
}

incrementer();
incrementer();
incrementer();

?>
