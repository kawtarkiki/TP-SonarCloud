<?php

// Étape 1 : Déclaration des variables
$nom = "Etudiant";
$age = 22;

// Étape 2 : Création d'une fonction
function afficherMessage($nom, $age)
{
    return "Bonjour $nom, vous avez $age ans.";
}

// Étape 3 : Affichage du résultat
echo afficherMessage($nom, $age);

?>