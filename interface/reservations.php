
<?php  
session_start();
if(!$_SESSION["user_id"]){
  header("location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mes réservations — CovoitGo</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <header class="navbar">
    <div class="container nav-wrapper">
      <a href="index.php" class="logo">🚗 Covoit<span>Go</span></a>
      <button class="menu-toggle" aria-label="Ouvrir le menu">☰</button>
      <ul class="nav-links">
        <li><a href="index.php">Accueil</a></li>
        <li><a href="trips.php">Trajets</a></li>
        <li><a href="publish.php">Publier</a></li>
        <li><a href="my-trips.php">Mes trajets</a></li>
        <li><a href="reservations.php" class="active">Réservations</a></li>
        <li><a href="profile.html">Profil</a></li>
      </ul>
    </div>
  </header>

  <section class="page-header">
    <div class="container">
      <h1>Mes réservations</h1>
      <p>Retrouvez l'ensemble des trajets que vous avez réservés en tant que passager.</p>
    </div>
  </section>

  <main class="section">
    <div class="container">
      <div id="reservations-alert" class="alert"></div>
      <div id="reservations-container" class="trips-list"></div>
    </div>
  </main>

  <footer class="footer">
    <div class="container footer-content">
      <p>© 2026 CovoitGo. Tous droits réservés.</p>
    </div>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>