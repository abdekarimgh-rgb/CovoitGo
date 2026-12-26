
<?php  
  session_start();
  if(!$_SESSION["user_id"]){
    header("location: login.php");
    exit;
  }

  require_once "../config/connexion.php";

  $sql = "SELECT users.name, trips.departure_city, trips.arrival_city, trips.price, reservations.reservation_date , reservations.id, reservations.trip_id, reservations.status, reservations.seats_reserved 
  from reservations 
  inner join users 
  on user_id = users.id 
  inner join trips 
  on trip_id = trips.id 
  where user_id = ?;";

  $passager_id = $_SESSION["user_id"];

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $passager_id);
  $stmt->execute();
  $result = $stmt->get_result();
  
  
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
        <li><a href="profile.php">Profil</a></li>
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
      <div id="reservations-container" class="trips-list">

        <div class="trips-list">
          <?php while($reservations = $result->fetch_assoc()): ?>
          <article class="trip-card">
            <div>
              <div class="trip-route">
                <span><?= htmlspecialchars($reservations["departure_city"]) ?></span>
                <span class="trip-arrow">→</span>
                <span><?= htmlspecialchars($reservations["arrival_city"]) ?></span>
                <span class="badge badge-available"> <?= htmlspecialchars($reservations["status"]) ?></span>
              </div>
              <div class="trip-meta">
                <span>📅 <?= htmlspecialchars(date("d/m/Y", strtotime($reservations["reservation_date"]))) ?> à <?= htmlspecialchars(date("H:i", strtotime($reservations["reservation_date"]))) ?></span>
                <span>👤 Conducteur : <?= htmlspecialchars($reservations["name"]) ?></span>
                <span>💺 <?= htmlspecialchars($reservations["seats_reserved"]) ?> place réservée</span>
              </div>
            </div>
            <div class="trip-side">
              <div class="trip-price"><?= htmlspecialchars($reservations["price"]) ?> DH</div>
              <div style="display:flex; gap:8px;">
                <a href="trip-details.php?id=<?= htmlspecialchars($reservations["trip_id"]) ?>&Conducteur=<?= htmlspecialchars($reservations["name"]) ?>" class="btn btn-outline btn-sm">Détails</a>
                <form action="cancel-reservation.php" method="POST" style="display:inline;">
                  <input type="hidden" name="reservation_id" value="101" />
                  <button type="submit" class="btn btn-danger btn-sm">Annuler</button>
                </form>
              </div>
            </div>
          </article>
            <?php endwhile; ?>

        </div>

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