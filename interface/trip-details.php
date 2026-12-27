<?php

require_once "../config/connexion.php";
session_start();
$id = $_GET["id"] ?? 0;
echo $id;
$spl ="SELECT drivers.name AS driver_name,
        trips.driver_id,
        trips.id,
        trips.available_seats,
        trips.departure_city,
        trips.arrival_city,
        trips.trip_date,
        trips.trip_time,
        trips.status,
        trips.price
        FROM trips
        INNER JOIN users AS drivers
            ON trips.driver_id = drivers.id
        WHERE trips.id = ?";

$stmt = $conn->prepare($spl);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$trip = $result->fetch_assoc();

if(!$trip){
  die("Trajet introvable.");
}


//partie reservations;
$user_id = $_SESSION["user_id"];

echo $user_id . "userid";
echo $trip["driver_id"]. "driver";


if($_SERVER["REQUEST_METHOD"] === "POST"){
  $passager_id = $user_id;
  $trip_id = $_POST["trip_id"];
  $seats_reserved = $_POST['seats'];

  $reservSql = "INSERT INTO reservations (user_id, trip_id, seats_reserved)
  VALUES (?, ?, ?);";

  $stmt = $conn->prepare($reservSql);
  $stmt->bind_param("iii", $passager_id, $trip_id, $seats_reserved);
  if(!$stmt->execute()){
    die ("Error reservation" . $stmt->error);
  }
   echo "Reservation ajoutée avec succès !";
}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Détails du trajet — CovoitGo</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <header class="navbar">
    <div class="container nav-wrapper">
      <a href="index.php" class="logo">🚗 Covoit<span>Go</span></a>
      <button class="menu-toggle" aria-label="Ouvrir le menu">☰</button>
      <ul class="nav-links">
        <li><a href="index.php">Accueil</a></li>
        <li><a href="trips.php" class="active">Trajets</a></li>
        <li><a href="publish.php">Publier</a></li>
        <li><a href="my-trips.php">Mes trajets</a></li>
        <li><a href="reservations.php">Réservations</a></li>
        <li><a href="profile.php">Profil</a></li>
      </ul>
    </div>
  </header>

  <section class="page-header">
    <div class="container">
      <a href="trips.php" style="color:var(--primary-dark); font-size:0.9rem; font-weight:600;">← Retour aux trajets</a>
      <h1 style="margin-top:6px;">Détails du trajet</h1>
    </div>
  </section>

  <main class="section">
    <div class="container" id="trip-details-content">

        <div class="details-layout">
          <!-- Partie gauche : Informations du trajet -->
          <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
              <h2 style="font-size:1.6rem;"><?= htmlspecialchars($trip["departure_city"]) ?> <span class="trip-arrow">→</span> <?= htmlspecialchars($trip["arrival_city"]) ?> </h2>
              <span class="badge badge-available"><?= htmlspecialchars($trip["status"]) ?></span>
            </div>

            <h3>Informations du trajet</h3>
            <ul class="detail-list">
              <li><span>Date de départ</span><strong><?= htmlspecialchars($trip["trip_date"]) ?></strong></li>
              <li><span>Heure de départ</span><strong><?= htmlspecialchars($trip["trip_time"]) ?></strong></li>
              <li><span>Places disponibles</span><strong><?= htmlspecialchars($trip["available_seats"]) ?></strong></li>
              <li><span>Véhicule</span><strong>Dacia Logan 2022 - Blanche</strong></li>
              <li><span>Prix par passager</span><strong style="color:var(--primary-dark);"><?= htmlspecialchars($trip["price"]) ?> DH</strong></li>
            </ul>
          </div>

          <!-- Partie droite : Conducteur + Formulaire de réservation -->
          <div style="display:flex; flex-direction:column; gap:20px;">
            <div class="card">
              <h3>Conducteur</h3>
              <div class="trip-driver" style="margin-top:14px;">
                <div class="avatar avatar-lg"></div>
                <div>
                  <strong style="font-size:1.05rem;"><?= htmlspecialchars($trip["driver_name"]) ?></strong>
                  <div style="color:var(--text-muted); font-size:0.9rem;">Note : ⭐ 4.8 / 5</div>
                </div>
              </div>
            </div>

            <div class="card">
              <h3>Réserver ce trajet</h3>
              <div id="booking-alert" class="alert" style="margin-top:12px;"></div>
              <form id="booking-form" action="trip-details.php?id=<?= htmlspecialchars($trip["id"]) ?>" method="POST" style="margin-top:14px;">
                <input type="hidden" name="trip_id" value="<?= htmlspecialchars($trip["id"]) ?>" />
                <div class="form-group">
                  <label for="booking-seats">Nombre de places</label>
                  <input type="number" id="booking-seats" name="seats" class="form-control" min="1" max="3" required />
                </div>
                <?php if($user_id !== $trip['driver_id'] && empty($_GET["reserved"] ?? 0)): ?>
                <button type="submit" class="btn btn-primary btn-block">
                  Réserver (<?= htmlspecialchars($trip["price"]) ?> DH / place)
                </button>
                
                <?php endif ?>
              </form>
            </div>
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