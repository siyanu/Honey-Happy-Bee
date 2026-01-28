<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Honey HappyBee</title>
  <!-- Liens vers les fichiers CSS pour le style de la page -->
  <link rel="stylesheet" href="CSS/Resultat.css">
  <link rel="stylesheet" href="CSS/Global.css">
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
  <div class='principale'>
    <ul>
      <li>
        <a href="Accueil1.php">Accueil</a>
      </li>
      <li>
        <a href="MesRuches.php">Ruche</a>
      </li>
      <li class="active">
        <a href="Resultat.php">Résultat</a>
      </li>
      <li>
        <a href="Notification.php">Notification</a>
      </li>
      <li>
        <a href="Deconnexion.php" onclick="deconnexion(event)">Déconnexion</a>
      </li>
    </ul>
  </div>

  <!-- Menu de navigation secondaire -->
  <div class="secondaire">
    <ul>
      <li>
        <a href="Resultat.php">Production de miel</a>
      </li>
      <li>
        <a href="Resultat1.php">Miel jeté</a>
      </li>
    </ul>
  </div>

  <div class="titre">
    <h1>Représentation de vos résultats : (miel produit)</h1>
  </div>
  <!-- Conteneur pour le graphique -->
  <div class="graphique">
    <!-- Script pour inclure Chart.js et dessiner le graphique -->
    <canvas id="myChart" width="400" height="200"></canvas>
    <script src="import/js.js"></script>
    <script>
      <?php
        // Démarrage de la session PHP
        session_start();
        // Connexion à la base de données
        $connexion = mysqli_connect("p:localhost", "phpmyadmin", "tp","honey_happybee");
        if ($connexion) {
          // Récupération de l'email de l'utilisateur depuis la session
          $mail = $_SESSION['email'];
          // Requête pour obtenir l'ID utilisateur correspondant à l'email
          $idU_result = mysqli_query($connexion, "SELECT IdU FROM Utilisateur WHERE AdresseMailU = '$mail'");
          $idU_row = mysqli_fetch_assoc($idU_result);
          $idU = $idU_row['IdU'];

          // Requête pour obtenir la quantité de miel produit par année pour l'utilisateur
          $tab_kgmiel = mysqli_query($connexion, "SELECT DISTINCT Annee, QteMielProduit FROM Miel WHERE IdU = $idU ORDER BY Annee ASC");
          $labels = "const labels = [";
          $data = "const data = [";
          $firstRow = true;
          // Construction des données pour le graphique
          while ($kgmiel = mysqli_fetch_assoc($tab_kgmiel)) {
            $annee = $kgmiel["Annee"];
            $produit = $kgmiel["QteMielProduit"];
            if (!$firstRow) {
              $labels .= ",";
              $data .= ",";
            } else {
              $firstRow = false;
            }
            $labels .= "'$annee'";
            $data .= "'$produit'";
          }
          $labels .= "];\n";
          $data .= "];\n";
          echo $labels;
          echo $data;
        }
      ?>

      // Configuration et création du graphique avec Chart.js
      const ctx = document.getElementById('myChart').getContext('2d');
      const myChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [{
            label: 'Quantité de miel collecté en fonction du temps',
            data: data,
            fill: false,
            borderColor: 'rgb(75, 192, 192)',
            tension: 0.1
          }]
        },
        options: {
          scales: {
            x: {
              display: true,
              title: {
                display: true,
                text: 'Temps (en année)'
              }
            },
            y: {
              display: true,
              title: {
                display: true,
                text: "Quantité de miel récolté (en kg)"
              }
            }
          }
        }
      });
    </script>
  </div>

  <!-- Formulaire pour ajouter de nouvelles données de miel -->
  <form method="post">
    <div class="container">
      <label for="kgMiel">Entrez la quantité de miel récoltée en kilogrammes :</label>
      <input id="kgMiel" class="kgMiel" type="input" name="kgMiel">
      <label for="annee">Entrez l'année de la récolte :</label>
      <input id="annee" class="annee" type="input" name="annee">
    </div>
    <div class="button">
      <button id="ajouter" type="submit" name="submit">Ajouter au graphe</button>
    </div>
  </form>

  <?php
  // Traitement des données soumises via le formulaire
  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $miel = $_POST['kgMiel'];
    $an = $_POST['annee'];
    $an_existe = false;
    $existe = false;
    // Vérification de l'existence de l'année dans la base de données
    $tab_kgmiel = mysqli_query($connexion, "SELECT DISTINCT Annee, QteMielProduit FROM Miel WHERE IdU = $idU ORDER BY Annee ASC");
    while ($kgmiel = mysqli_fetch_assoc($tab_kgmiel)){
      if ($kgmiel["Annee"] == $an){
        $an_existe = true;
      }
      if ($kgmiel["Annee"] == $an && $kgmiel["QteMielProduit"] != NULL){
        $existe = true;
        echo "<p>L'année fournie possède déjà des résultats.</p>";
        break;
      }
    }
    // Insertion ou mise à jour des données selon l'existence de l'année
    if (!$existe) {
      if (!$an_existe){
        mysqli_query($connexion,"INSERT INTO `Miel`(`Annee`, `QteMielProduit`,`IdU`) VALUES ('$an', '$miel', '$idU')");
      }
      else {
        mysqli_query($connexion,"UPDATE Miel SET QteMielProduit = '$miel' WHERE Annee = '$an' AND IdU = $idU");
      }
    }
  }
  ?>
</body>
</html>
