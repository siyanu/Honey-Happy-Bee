<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Honey HappyBee</title>
  <link rel="stylesheet" href="CSS/Global.css">
  <link rel="stylesheet" href="CSS/Inscription.css">
</head>
<body>
  <!-- Conteneur principal pour le formulaire d'inscription -->
  <div class="login-container">
    <h1>Inscription</h1>
    <!-- Formulaire d'inscription -->
    <form method="post">
      <div class="form-group">
        <label for="code">Code d'activation :</label>
        <!-- Champ pour le code d'activation, requis -->
        <input type="password" id="code" name="code" required>
      </div>
      <div class="form-group">
        <label for="nom">Nom :</label>
        <!-- Champ pour le prénom, requis -->
        <input type="text" id="nom" name="nom" required>
      </div>
      <div class="form-group">
        <label for="prenom">Prénom :</label>
        <!-- Champ pour le prénom, requis -->
        <input type="text" id="prenom" name="prenom" required>
      </div>
      <div class="form-group">
        <label for="email">Email :</label>
        <!-- Champ pour l'email, requis et avec validation de type email -->
        <input type="email" id="email" name="email" required>
      </div>
      <div class="form-group">
        <label for="password">Mot de passe :</label>
        <!-- Champ pour le mot de passe, requis -->
        <input type="password" id="password" name="password" required>
      </div>
    <div class="button-container">
      <a href="Connexion_Inscription.php">
        <!-- Bouton pour retourner à la page de connexion/inscription -->
        <input id="homeButton" class="btn1" type="button" value="Retour">
      </a>
      <!-- Bouton pour soumettre le formulaire d'inscription -->
      <button type="submit" class="btn btn2">S'inscrire</button>
    </div>
  </div>
  </form>

  <?php 
  // Début du script PHP pour le traitement du formulaire
    // Vérifie si le formulaire a été soumis
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      // Connexion à la base de données
      $connexion = mysqli_connect("p:localhost", "phpmyadmin", "tp","honey_happybee");

      // Vérifie si la connexion à la base de données est établie
      if ($connexion) {
        $activation = $_POST['code'];
        // Initialisation de la variable pour vérifier le code d'activation
        $check = 0; 
        // Exécution de la requête pour obtenir les codes d'activation
        $resultat = mysqli_query($connexion,"SELECT CodeCompte FROM Compte");

        if (!$resultat) {
          // Vérifie si la requête a échoué
          echo "<em>Erreur dans l'exécution de la requête. </em><br/>";
          // Affiche un message d'erreur si il y a un échec de la requête
          echo "<em>Message de mySQL: </em>".mysqli_error($connexion);
          exit();
        } 
          // Si la requête a réussi, vérifie chaque code d'activation
        else {
          foreach($resultat as $resu){
            if ($resu['CodeCompte'] == $activation){
              // Si le code d'activation correspond, passe la variable de vérification à 1
              $check = 1;
              $mail = $_POST['email'];
              $result_mail = mysqli_query($connexion, "SELECT AdresseMailU FROM Utilisateur WHERE AdresseMailU='$mail'");
              // Affiche un message d'erreur si l'email est déjà utilisé
              if (mysqli_num_rows($result_mail) > 0) {
                echo "Erreur : adresse mail déjà utilisée";
              } 
                // Si l'email n'est pas utilisé, insère les nouvelles données de l'utilisateur
              else {
                $nom = $_POST['nom'];
                $prenom = $_POST['prenom'];
                $mdp = $_POST['password'];
                $request = mysqli_query($connexion,"INSERT INTO Utilisateur (NomU,PrenomU,AdresseMailU,MdpU) VALUES ('$nom','$prenom','$mail','$mdp')"); 
                if ($request) {
                  echo "Données insérées avec succès.<br>";
                  mysqli_query($connexion, "DELETE FROM Compte WHERE CodeCompte = '$activation'");
                  // Redirige l'utilisateur vers la page de connexion
                  header("Location: Connexion.php");
                  exit();
                } else {
                  // Affiche un message d'erreur si l'insertion échoue
                  echo "Erreur lors de l'insertion des données : " . mysqli_error($connexion) . "<br>";
                }
              }
            }
          }
          // Si le code d'activation ne correspond à aucun enregistrement, affiche un message d'erreur
          if($check != 1){ 
            echo "Erreur : code d'activation incorrect !";
          }
        }
      }
    }
  ?>
</body>
</html>
