<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Honey HappyBee</title>
  <link rel="stylesheet" href="CSS/Global.css">
  <link rel="stylesheet" href="CSS/Notification.css">
  <script>
    function deconnexion(event) {
      var confirmation = confirm("Êtes-vous sûr de vouloir vous déconnecter ?");
      // Empêche la déconnexion si l'utilisateur annule la confirmation
      if (!confirmation) {
        event.preventDefault();
      }
    }

  </script>
</head>

<body>
  <header>
    <div class='principale'>
      <ul>
        <li>
          <a href="Accueil1.php">Accueil</a>
        </li>
        <li>
          <a href="MesRuches.php">Ruche</a>
        </li>
        <li>
          <a href="Resultat.php">Résultat</a>
        </li>
        <li class="active">
          <a href="Notification.php">Notification</a>
        </li>
        <li>
          <a href="Deconnexion.php" onclick="deconnexion(event)">Déconnexion</a>
        </li>
      </ul>
    </div>
  </header>

  <div class="container">
    <h1>Notifications</h1>
    <div class="notifications">

      <?php
      //Nous n'avons pas pu finir cette page nous recupérons les bonnes données mais la condition n'a pas l'air bonne 
      session_start();
      $connexion = mysqli_connect("p:localhost", "phpmyadmin", "tp","honey_happybee");

      if (!$connexion) {
          die("Échec de la connexion : " . mysqli_connect_error());
      }

      $mail = $_SESSION['email'];
      $idU_result = mysqli_query($connexion, "SELECT IdU FROM Utilisateur WHERE AdresseMailU = '$mail'");
      $idU_row = mysqli_fetch_assoc($idU_result);
      $idU = $idU_row['IdU'];
      $tab_idc = mysqli_query($connexion, "SELECT DISTINCT IdCapteur FROM Capteur c, Ruche r WHERE c.IdR = r.IdR AND r.IdU = $idU");
      $count = 0;

      foreach ($tab_idc as $donne_idc) {
          $count++;
          $idc = $donne_idc['IdCapteur'];
          $resultat_query_temp = mysqli_query($connexion, "SELECT DISTINCT d.Donnee, d.DateDonnee, d.HeureDonnee FROM Donnees d, Capteur c, Ruche r WHERE d.IdCapteur = c.IdCapteur AND d.TypeDonnee = 'Température' AND c.IdCapteur = '$idc' ORDER BY d.DateDonnee DESC, d.HeureDonnee DESC");
          $row_temp = mysqli_fetch_assoc($resultat_query_temp);
          if ($row_temp) {
              // Si une ligne est récupérée
              $temp = $row_temp['Donnee'];
              $date = $row_temp['DateDonnee'];
              $heure = $row_temp['HeureDonnee'];
          } 
          else {
              echo "<p> Aucun résultat pour la température </p>";
          }
          $resultat_query_hum = mysqli_query($connexion, "SELECT DISTINCT d.Donnee FROM Donnees d, Capteur c, Ruche r WHERE d.IdCapteur = c.IdCapteur AND d.TypeDonnee = 'Humidité' AND c.IdCapteur = '$idc' ORDER BY d.DateDonnee DESC, d.HeureDonnee DESC");

          // Vérifier si la requête a réussi
          if (!$resultat_query_hum) {
              die("Erreur dans la requête d'humidité : " . mysqli_error($connexion));
          }
          // Récupérer uniquement la première ligne de résultats
          $row_hum = mysqli_fetch_assoc($resultat_query_hum);
          if ($row_hum) {
              $hum = $row_hum['Donnee'];
          } 
          else {
              echo "<p> Aucun résultat pour l'humidité </p>";
          }
          $resultat_par = mysqli_query($connexion, "SELECT Temperature, Humidite FROM Materiel m, Ruche r WHERE m.IdR = r.IdR AND IdU = $idU ORDER BY m.IdR");
          $row_par = mysqli_fetch_assoc($resultat_par);
          $par_temp = $row_par['Temperature'];
          $par_hum = $row_par['Humidite'];
          if ($temp > ($par_temp + 3.0)) {
              $contenu = "La temperature de votre ruche est trop froide !";
              mysqli_query($connexion, "INSERT INTO Notification (`TypeN`, `DateEnvoieN`, `HeureEnvoieN`, `Contenu`, `IdCapteur`) VALUES ('Temperature', '$date', '$heure', '$contenu', '$idc')");
          }
          if ($temp < ($par_temp - 3.0)) {
              $contenu = "La temperature de votre ruche est trop elevee !";
              mysqli_query($connexion, "INSERT INTO Notification (`TypeN`, `DateEnvoieN`, `HeureEnvoieN`, `Contenu`, `IdCapteur`) VALUES ('Temperature', '$date', '$heure', '$contenu', '$idc')");
          }
          if ($hum > ($par_hum + 5.0)) {
              $contenu = "L'humidité de votre ruche est trop elevee !";
              mysqli_query($connexion, "INSERT INTO Notification (`TypeN`, `DateEnvoieN`, `HeureEnvoieN`, `Contenu`, `IdCapteur`) VALUES ('Humidite', '$date', '$heure', '$contenu', '$idc')");
          }
      $resultat = mysqli_query($connexion, "SELECT TypeN, DateEnvoieN, HeureEnvoieN, Contenu FROM Notification WHERE IdCapteur = '$idc'");
      while ($notification = mysqli_fetch_assoc($resultat)) {
      ?>
        <div class="notification">
          <p class="type">
            <?php 
            echo $notification['TypeN']; 
            ?>
          </p>
          <span class="separator">|</span>
          <p class="date">
            <?php 
            echo $notification['DateEnvoieN']; 
            ?>
          </p>
          <span class="separator">|</span>
          <p class="time">
            <?php 
            echo $notification['HeureEnvoieN']; 
            ?>
          </p>
          <span class="separator">|</span>
          <p class="content">
            <?php 
            echo $notification['Contenu']; 
            ?>
          </p>
          <button class="supprime" >Supprimer</button>
        </div>
      <?php
          }
        }
      mysqli_close($connexion);
      ?>
    </div>
  </div>
</body>

</html>
