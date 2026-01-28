<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Honey HappyBee</title>
  <link rel="stylesheet" href="CSS/Parametre.css">
  <link rel="stylesheet" href="CSS/Global.css">
</head>

<body>
  <div class="button">
    <a href="MesRuches.php">
      <button>Retour</button>
    </a>
  </div>
  <h1>Paramètres</h1>
   <!-- Paragraphe d'instructions pour l'utilisateur -->
  <div class="paragraphe">
    <p>Entrer les données que vous souhaitez pour vos ruches. Celles-ci s'appliqueront à nos capteurs pour permettre la régulation automatique directement par notre site web.</p>
  </div>
  <div class="ruche">
    <div class="ruche-info">
      <h2>Ruche </h2>
      <form method="post">
        <div class="donnee">
          <!-- Crée un champ de saisie pour la température de la ruche -->
          <p class="temp">Température de la ruche : <input id="temperature" name="temperature" class="temperature" required></p>
          <!-- Crée un champ de saisie pour l'humidité de la ruche -->
          <p class="humidite">Humidité de la ruche : <input id="humidite" name="humidite" class="humi" required></p>
           <!-- Crée un champ de saisie pour le numéro de la ruche à modifier -->
          <p class="numRuche">Numéro de la ruche à modifié : <input id="numRuche" name="numRuche" class="numR" required></p>
        </div>
         <!-- Bouton pour valider les changements des paramètres -->
        <button type="submit">Enregistrer</button>
      </form>
    </div>
  </div>

<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // Établit une connexion à la base de données MySQL
  $conn = mysqli_connect("p:localhost", "phpmyadmin", "tp","honey_happybee");
  if ($conn) {
    // Récupère l'email de l'utilisateur connecté à partir de la   session
    $mail = $_SESSION['email'];
    // Exécute une requête sql pour obtenir l'ID de l'utilisateur à partir de l'email
    $idU_result = mysqli_query($conn, "SELECT IdU FROM Utilisateur WHERE AdresseMailU = '$mail'");
    $idU_row = mysqli_fetch_assoc($idU_result); // Récupère la ligne de résultats
    $idU = $idU_row['IdU']; // Récupère l'ID de l'utilisateur

    // Récupère les données entrer dans le formulaire
    $temp = $_POST["temperature"];
    $hum = $_POST["humidite"];
    $num = $_POST["numRuche"];

    // Exécute une requête sql pour mettre à jour les données de la ruche dans la base de données
    $update_sql = mysqli_query($conn, "UPDATE Materiel SET Temperature = '$temp', Humidite = '$hum' WHERE IdR = (SELECT IdR FROM Ruche WHERE NumR = '$num' AND IdU = '$idU')");
    if ($update_sql){
      echo "<p>Les données ont été mises à jour avec succès.</p>";
    } else {
      echo "<p>Il y a une erreur lors de la mise à jour des données: " . mysqli_error($conn) . "</p>";
    }
  }
// Ferme la connexion à la base de données
$conn->close();
}
?>