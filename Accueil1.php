<!DOCTYPE html>

<head>
  <title>Honey HappyBee</title>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="CSS/Global.css">
  <link rel="stylesheet" href="CSS/Accueil1.css">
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
        <li class="active">
          <a href="Accueil1.php">Accueil</a>
        </li>
        <li >
          <a href="MesRuches.php">Ruche</a>
        </li>
        <li>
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
  </header>
  <div class= "titre">
    <h1>Honey HappyBee</h1>
  </div>    
  
  </body>

</html>
