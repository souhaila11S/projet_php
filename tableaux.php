<?php

$animaux = ["Chat", "Chien", "Lapin"];
echo "Premier animal : " . $animaux[0] . "<br>";

foreach ($animaux as $animal) {
    echo "Animal : $animal <br>";
}

echo "<br>";

$voiture = [
    "marque" => "Toyota",
    "modele" => "Corolla",
    "annee" => 2020
];
echo "Modèle : " . $voiture["modele"] . "<br>";

echo "<br>";

$fruits = ["Pomme", "Banane"];
array_push($fruits, "Mangue");
unset($fruits[1]);

foreach ($fruits as $fruit) {
    echo "Fruit : $fruit <br>";
}

echo "<br>";

echo "Nombre de fruits : " . count($fruits);

?>
