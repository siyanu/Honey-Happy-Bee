<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Honey HappyBee</title>
  <!-- Liens vers les fichiers CSS pour le style de la page -->
  <link rel="stylesheet" href="CSS/Global.css">
  <link rel="stylesheet" href="CSS/MesRuches.css">
  <script>
    // Fonction pour confirmer la déconnexion de l'utilisateur
    function deconnexion(event) {
      var confirmation = confirm("Êtes-vous sûr de vouloir vous déconnecter ?");
      // Empêche la déconnexion si l'utilisateur annule la confirmation
      if (!confirmation) {
        event.preventDefault(); 
      }
    }

    // Fonction pour actualiser les données en utilisant une requête AJAX
    function actualiserDonnees() {
      var donnee = new XMLHttpRequest();
      donnee.open("GET", "appel_donnees.php", true); 
      donnee.onreadystatechange = function() {
        if (donnee.readyState == 4 && donnee.status == 200) {
          document.getElementById("message").innerHTML = donnee.responseText;
        }
      };
      donnee.send();
    }

  </script>
</head>

<body>
  <!-- Menu de navigation principal -->
  <div class = 'principale'>
    <ul>
      <li>
        <a href= "Accueil1.php">Accueil</a>
      </li>
      <li class="active">
        <a href= "MesRuches.php">Ruche</a>
      </li>
      <li>
        <a href= "Resultat.php">Résultat</a>
      </li>
      <li>
        <a href= "Notification.php">Notification</a>
      </li>
      <li>
        <a href= "Accueil.php" onclick= " deconnexion(event)">Déconnexion</a>
      </li>
    </ul>
  </div>

  <div class="btn">
    <a href="Parametre.php">
      <button id="parametre">Paramètres</button>
    </a>
  </div>
  <h1>Mes Ruches</h1>
  <div class="container">
    <div class="btnA">
      <a href="Ajout.php">
        <button id="Ajout">Ajouter ruche</button>
      </a>
    </div>
    <div class="btn2">
      <button id="donnee" onclick="actualiserDonnees()">Actualiser les données</button>
    </div>
  </div>

  <?php
  // Démarrage de la session PHP
  session_start();
  $connexion = mysqli_connect("p:localhost", "phpmyadmin", "tp","honey_happybee");

  // Connexion à la base de données
  if ($connexion) {
    // Récupération de l'email de l'utilisateur depuis la session
    $mail = $_SESSION['email'];
    $idU_result = mysqli_query($connexion, "SELECT IdU FROM Utilisateur where AdresseMailU = '$mail'");
    $idU_row = mysqli_fetch_assoc($idU_result);
    $idU = $idU_row['IdU'];
    // Requête pour obtenir les ruches de l'utilisateur
    $resultat = mysqli_query($connexion, "SELECT r.* FROM Utilisateur u, Ruche r where u.IdU = r.IdU and r.IdU = $idU");
    $count = 0;
    // Requête pour obtenir les capteurs associés aux ruches de l'utilisateur
    $tab_idc = mysqli_query($connexion, "SELECT DISTINCT IdCapteur FROM Capteur c, Ruche r WHERE c.IdR = r.IdR AND r.IdU = $idU");
    while ($resu = mysqli_fetch_assoc($resultat)) {
      $count++;
  ?>
      <div class="ruche">
      <h2>Ruche <?php echo $count ?> </h2>
      <div class="donnee">
        <div class="temp">
          <p>Température de la ruche :</p>
          <?php
          // Affichage de la température de la ruche
          $donne_idc = mysqli_fetch_assoc($tab_idc);
          $idc = $donne_idc['IdCapteur'];
          // Requête pour obtenir la température la plus récente
          $resultat_query_temp = mysqli_query($connexion, "SELECT DISTINCT d.Donnee FROM Donnees d, Capteur c, Ruche r, Utilisateur u WHERE d.IdCapteur = c.IdCapteur AND d.TypeDonnee = 'Température' AND c.IdCapteur = $idc ORDER BY d.DateDonnee DESC, d.HeureDonnee DESC");
          $row_temp = mysqli_fetch_assoc($resultat_query_temp);
          if ($row_temp) {
            echo "<p>" . $row_temp['Donnee'] . "</p>";
          }
          ?>
          </div>
          <div class="humidite">
            <p>Humidité de la ruche :</p>
            <?php
            // Affichage de l'humidité de la ruche
            $resultat_query_hum = mysqli_query($connexion, "SELECT DISTINCT d.Donnee FROM Donnees d, Capteur c, Ruche r, Utilisateur u WHERE d.IdCapteur = c.IdCapteur AND d.TypeDonnee = 'Humidité' AND c.IdCapteur = $idc ORDER BY d.DateDonnee DESC, d.HeureDonnee DESC");
            $row_hum = mysqli_fetch_assoc($resultat_query_hum);
            if ($row_hum) {
              echo "<p>" . $row_hum['Donnee'] . "</p>";
            }
          ?>
        </div>
      </div>
      <div class="paragraphe">
        <p>Plaque chauffante :</p>
        <?php
        // Affichage de l'état de la plaque chauffante
        $resultat_par = mysqli_query($connexion, "SELECT Temperature, Humidite FROM Materiel WHERE IdR = (SELECT IdR FROM Ruche WHERE numR = '$count' AND IdU = '$idU')");
        $row_para = mysqli_fetch_assoc($resultat_par);
        if ($row_temp['Donnee'] < $row_para['Temperature']) {
          echo "<p>" . "On" . "</p>";
        } else {
          echo "<p>" . "Off" . "</p>";
        }
        ?>
      </div>
      <div class="paragraphe">
        <p>Arrosage automatique:</p>
        <?php
        // Affichage de l'état de l'arrosage automatique
        if ($row_temp['Donnee'] > $row_para['Temperature']) {
          echo "<p>" . "On" . "</p>";
        } else {
          echo "<p>" . "Off" . "</p>";
        }
        ?>
      </div>
      <div class="paragraphe">
        <p>Déshumificateur:</p>
        <?php
        // Affichage de l'état du déshumidificateur
        if ($row_hum['Donnee'] > $row_para['Humidite']) {
          echo "<p>" . "On" . "</p>";
        } else {
          echo "<p>" . "Off" . "</p>";
        }
        ?>
      </div>
    </div>
  <?php
      }
    }
  ?>
</body>
</html>
