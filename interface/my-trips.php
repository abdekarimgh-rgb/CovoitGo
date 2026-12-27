<?php

require_once "../config/connexion.php";
session_start();

if(empty($_SESSION["user_id"])){
  header("Location: login.php");
  exit;
}
$alert = "";
$id = $_SESSION["user_id"];

$sql = "select users.name, trips.* from trips inner join users on trips.driver_id = users.id where driver_id = $id;";

$result = $conn->query($sql);


//suppremer un trip:

if($_SERVER["REQUEST_METHOD"] === "POST"){

  $tripid = $_POST["delete"];
  $user_id = $_SESSION["user_id"];

  $requetdelete = "DELETE FROM trips where id = ? and driver_id = ?;";
  $stmt = $conn->prepare($requetdelete);
  $stmt->bind_param("ii", $tripid, $user_id);

  if($stmt->execute()){
    $alert = "annelation termine:";
    header("location: my-trips.php");
    exit;
  } else{
    echo $stmt->error;
  }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mes trajets publiés — CovoitGo</title>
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
        <li><a href="my-trips.php" class="active">Mes trajets</a></li>
        <li><a href="reservations.php">Réservations</a></li>
        <li><a href="profile.php">Profil</a></li>
      </ul>
    </div>
  </header>

  <section class="page-header">
    <div class="container" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <h1>Mes trajets publiés</h1>
        <p>Gérez vos annonces en tant que conducteur.</p>
      </div>
      <a href="publish.php?action=ajoute" class="btn btn-primary">+ Nouveau trajet</a>
    </div>
  </section>

  <main class="section">
    <div class="container">
      <div id="my-trips-alert" class="alert" style="display: <?= !empty($alert)? 'block' : 'none' ?>;"><?= $alert ?></div>
      <div id="my-trips-container" class="trips-list">
          <?php while($myTrips = $result->fetch_assoc()): ?>
            
          <article class="trip-card">
              <div>
                <div class="trip-route">
                  <span><?= htmlspecialchars($myTrips["departure_city"]) ?></span>
                  <span class="trip-arrow">→</span>
                  <span><?= htmlspecialchars($myTrips["arrival_city"]) ?></span>
                  <span class="badge badge-available"><?= htmlspecialchars($myTrips["status"]) ?></span>
                </div>
                <div class="trip-meta">
                  <span>📅 <?= htmlspecialchars($myTrips["trip_date"]) ?> à <?= htmlspecialchars($myTrips["trip_time"]) ?></span>
                  <span>💺 <?= htmlspecialchars($myTrips["available_seats"]) ?> restante(s)</span>
                  <span>💰 <?= htmlspecialchars($myTrips["price"]) ?> DH</span>
                </div>
              </div>
              <div class="trip-side" style="flex-direction:row; gap:8px;">
                <a href="trip-details.php?id=<?=(int)$myTrips["id"]?>?name=<?= $myTrips["name"] ?>" class="btn btn-outline btn-sm">Voir</a>
                <a href="publish.php?id=<?=(int)$myTrips["id"]?>&action=Modifier" class="btn btn-outline btn-sm">Modifier</a>
                <form action="my-trips.php" method="post">
                    <input type="hidden" name="delete" value=<?= $myTrips["id"] ?>>
                    <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('Voulez-vous annuler le trajet?')">Annuler</button>
                </form>
              </div>
          </article>
          <?php endwhile; ?>
      </div>
    </div>
  </main>

  <footer class="footer">
    <div class="container footer-content">
      <p>© 2026 CovoitGo. Tous droits réservés.</p>
    </div>
  </footer>

  <!-- <script src="js/main.js"></script> -->
</body>
</html>