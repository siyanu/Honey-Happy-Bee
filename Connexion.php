<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Honey HappyBee</title>
  <link rel="stylesheet" href="CSS/Global.css">
  <link rel="stylesheet" href="CSS/Connexion.css">

</head>
<body>
  <div class="login-container">   
    <h1>Connexion</h1>
    <form method="post">
      <div class="form-group">
        <!-- Crée un champ de saisie pour écrire le mail -->
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>
      </div>
      <div class="form-group">
        <!-- Crée un champ de saisie pour écrire son mot de passe -->
        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>
      </div>
      <div class="button-container">
          <!-- Lien vers la page de connexion/inscription -->
          <a href="Connexion_Inscription.php" class="button-link">
              <!-- Bouton de retour -->
              <input id="homeButton" class="btn1" type="button" value="Retour">
          </a>
          <!-- Bouton pour se connecter -->
          <button type="submit" class="btn btn2">Se connecter</button>
      </div>
    </form>
  </div>

<?php
  session_start(); // Démare une nouvelle session
  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //Connexion à la base de donnée
    $conn = mysqli_connect("p:localhost", "phpmyadmin", "tp","honey_happybee");

    // Vérifie si la connexion à la base de donnée à fonctionné
    if ($conn) {
      // Récupération des données envoyé par le formulaire
      $email = $_POST["email"]; 
      $mdp = $_POST["password"];
      //Requète sql pour séléctionner l'utilisateur par rapport aux données du formulaire
      $sql = "SELECT * FROM Utilisateur WHERE AdresseMailU='$email' AND MdpU='$mdp'";
      $result = $conn->query($sql);
      // Vérifie si la connexion a fonctionné
      if ($result->num_rows > 0) {
        $_SESSION['email'] = $email; 
        header("Location: Accueil1.php");
        exit(); 
        // Si la connexion a échoué pas alors un message d'erreur s'affiche
      } else {
        echo "Email ou mot de passe incorrect.";
      }
      // Renvoie un message d'erreur si la connexion à la base de donnée a échoué
    } else {
      echo "Erreur de connexion à la base de données.";
    }
    //Ferme la connexion à la base de donnée
    $conn->close();
  }
?> 
</body>
</html>
