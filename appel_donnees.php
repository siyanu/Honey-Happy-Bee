<?php
include 'recuperer_donnees.php';

$ids_capteurs = [19]; //liste des capteurs (Rajouter ici l'id d'un capteur pour lequel on veut recuperer les donnees)

// Récupération des données
foreach ($ids_capteurs as $id) {
    recuperer_et_stocker_donnees($id);
}

echo "\nFin de script principal\n";
?>
