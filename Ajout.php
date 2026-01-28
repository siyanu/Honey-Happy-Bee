<!DOCTYPE html>
<html lang="fr">
<head>
  <!-- Définition de l'encodage des caractères pour le document -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Titre de la page -->
  <title>Ajouter une Ruche</title>
  <!-- Liens vers les feuilles CSS -->
  <link rel="stylesheet" href="CSS/Global.css">
  <link rel="stylesheet" href="CSS/AjouterRuche.css">
</head>
<body>
  <!-- Bouton de retour vers la page MesRuches.php -->
  <div class="button">
    <a href="MesRuches.php">
      <button>Retour</button>
    </a>
  </div>
  <!-- Titre de la page -->
  <h1>Ajouter une Ruche</h1>
  <!-- Formulaire pour ajouter une ruche -->
  <div class="button">
    <form action="Ajout.php" method="post">
      <button type="submit">Ajouter</button>
    </form>
  </div>
</body>
</html>
<?php
// Démarrage de la session
session_start();

// Vérification que la requête est bien une requête POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Connexion à la base de données
    $conn = mysqli_connect("p:localhost", "phpmyadmin", "tp", "honey_happybee");

    // Si la connexion est réussie
    if ($conn) {
        // Récupération de l'email de l'utilisateur à partir de la session
        $mail = $_SESSION['email'];
        // Récupération de l'ID utilisateur à partir de l'email
        $idU_result = mysqli_query($conn, "SELECT IdU FROM Utilisateur WHERE AdresseMailU = '$mail'");
        $idU_row = mysqli_fetch_assoc($idU_result);
        $idU = $idU_row['IdU'];

        // Définition des valeurs de température et d'humidité
        $temp = 35.0;
        $hum = 17.5;
        // Début de la transaction
        mysqli_begin_transaction($conn);

        try {
            // Récupération du plus grand numéro de ruche
            $numR_result = mysqli_query($conn, "SELECT MAX(numR) AS maxNumR FROM Ruche");
            $numR_row = mysqli_fetch_assoc($numR_result);
            $numR = $numR_row['maxNumR'] + 1;
            // Insertion de la nouvelle ruche dans la table Ruche
            $insert_ruche = "INSERT INTO Ruche (NumR, IdU) VALUES ('$numR', '$idU')";
            mysqli_query($conn, $insert_ruche);
            // Récupération de l'ID de la ruche nouvellement insérée
            $idRuche = mysqli_insert_id($conn);
            // Insertion des données de température et d'humidité dans la table Donnees
            $insert_donnees = "INSERT INTO Donnees (TypeDonnee, Donnee, IdCapteur) VALUES ('Humidité', '55', '$idRuche'), ('Température', '36', '$idRuche')";
            mysqli_query($conn, $insert_donnees);
            // Insertion du matériel associé à la nouvelle ruche dans la table Materiel
            $insert_materiel = "INSERT INTO Materiel (TypeMateriel, IdR, Température, Humidité) VALUES ('Plaque chauffante', '$idRuche', '36.0', '55.0'), ('Déshumidificateur', '$idRuche', '36.0', '55.0'), ('Arrosage automatique', '$idRuche', '36.0', '55.0')";
            mysqli_query($conn, $insert_materiel);
            // Validation de la transaction
            mysqli_commit($conn);
            // Message de succès
            echo "<p>Nouvelle ruche ajoutée avec succès.</p>";
        } catch (Exception $e) {
            // Annulation de la transaction en cas d'erreur
            mysqli_rollback($conn);
            // Affichage d'un message d'erreur
            echo "<p>Erreur lors de l'ajout de la ruche: " . $e->getMessage() . "</p>";
        }
        // Fermeture de la connexion à la base de données
        mysqli_close($conn);
    } else {
        // Affichage d'un message d'erreur en cas de problème de connexion
        echo "<p>Erreur de connexion à la base de données: " . mysqli_connect_error() . "</p>";
    }
}
?>