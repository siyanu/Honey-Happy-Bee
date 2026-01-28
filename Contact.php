<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Honey HappyBee</title>
    <link rel="stylesheet" href="CSS/Contact.css">
    <link rel="stylesheet" href="CSS/Global.css">
  </head>
  
  <body>
    <div class = 'principale'>
    </div>
    <div class="container">
      <h1>Formulaire de contact</h1>
      <!-- Formulaire de contact utilisant la méthode POST pour envoyer des données au serveur -->
      <form action="" method="POST">
        <!-- Crée un champ de saisie pour le nom et le prénom -->
        <label for="fname">Nom & prénom</label>
        <input type="text" id="fname" name="fname" placeholder="Votre nom et prénom">

        <!-- Crée un champ de saisie pour le sujet du mail -->
        <label for="sujet">Sujet</label>
        <input type="text" id="sujet" name="sujet" placeholder="L'objet de votre message">

        <!-- Crée un champ de saisie pour entrer son email -->
        <label for="emailAddress">Email</label>
        <input id="emailAddress" type="email" name="emailAddress" placeholder="Votre email">
    
        <!-- Crée un champ de saisie pour écrire le message -->
        <label for="subject">Message</label>
        <textarea id="subject" name="subject" placeholder="Votre message" style="height:200px"></textarea>

        <!-- Bouton pour envoyer le formulaire -->
        <input type="submit" value="Envoyer">
      </form>
    </div>
  <?php
    session_start();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      // Connexion à la base de données MySQL
      $conn = mysqli_connect("p:localhost", "phpmyadmin", "tp","honey_happybee");

      if ($conn) {
        // Récupération des données entréer dans le     formulaire
        $nomPrenom = $_POST["fname"]; 
        $sujet = $_POST["sujet"];
        $email = $_POST["emailAddress"];
        $message = $_POST["subject"];
        //Réquète SQL pour insérer les valeurs récupérer du formulaire dans la base de donnée
        $sql = "INSERT INTO Contact (NomPrenomContact, SujetContact, AdresseMailContact, MessageContact) VALUES ('$nomPrenom', '$sujet', '$email', '$message')";

        if (mysqli_query($conn, $sql)){
          echo "Message envoyé avec succès.";  
          header("Location: Contact.php");
        }else {
          // Erreur lors de l'envoie du message
          echo "Le message n'a pas été envoyé." .mysqli_error($conn);
        }        
      }
    }
  ?> 
</body>
</html>
