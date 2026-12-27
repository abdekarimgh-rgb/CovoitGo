<?php  
  session_start();
  if(!$_SESSION["user_id"]){
    header("location: login.php");
    exit;
  }

  require_once "../config/connexion.php";

  $sql = "SELECT drivers.name AS driver_name, users.name AS passager, trips.departure_city, trips.arrival_city, trips.price, reservations.reservation_date , reservations.id AS reservation_id, reservations.trip_id, reservations.status, reservations.seats_reserved 
  from reservations 
  INNER JOIN trips
  ON reservations.trip_id = trips.id
  INNER JOIN users AS drivers
  ON trips.driver_id = drivers.id
  INNER JOIN users
  ON reservations.user_id = users.id
  WHERE users.id = ?;";

  $passager_id = $_SESSION["user_id"];

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $passager_id);
  $stmt->execute();
  $result = $stmt->get_result();
  
  

  if($_SERVER["REQUEST_METHOD"] === "POST"){
    $reservation_id = (int) $_POST["reservation_id"];
    $sql = "DELETE FROM reservations 
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $reservation_id);
    $stmt->execute();
    header("Location: reservations.php?annuler=1");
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
                <span>👤 Conducteur : <?= htmlspecialchars($reservations["driver_name"]) ?></span>
                <span>💺 <?= htmlspecialchars($reservations["seats_reserved"]) ?> place réservée</span>
              </div>
            </div>
            <div class="trip-side">
              <div class="trip-price"><?= htmlspecialchars($reservations["price"]) ?> DH</div>
              <div style="display:flex; gap:8px;">
                <a href="trip-details.php?id=<?= htmlspecialchars($reservations["trip_id"]) ?>&Conducteur=<?= htmlspecialchars($reservations["driver_name"])?>&reserved=1" class="btn btn-outline btn-sm">Détails</a>
                <form action="reservations.php" method="POST" style="display:inline;">
                  <input type="hidden" name="reservation_id" value="<?= htmlspecialchars($reservations['reservation_id']) ?>" />
                  <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Voulez vous annuler la reservations?')">Annuler</button>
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