<?php

require_once "../config/connexion.php";
session_start();
if(empty($_SESSION["user_id"])){
  header("Location: login.php");
  exit;
} 

$trip = null;
if(isset($_GET["id"])){
      $sqlget = "SELECT * FROM trips where id = ? and driver_id = ?";

      $trip_id = $_GET["id"];
      $user_id = $_SESSION["user_id"];
      $stmt = $conn->prepare($sqlget);
      $stmt->bind_param("ii",$trip_id , $user_id);
      $stmt->execute();
      $result = $stmt->get_result();
      $trip = $result->fetch_assoc();
      
}
if($_SERVER["REQUEST_METHOD"] === "POST"){

  $driver_id = $_SESSION["user_id"] ?? "";
  $departure = $_POST["departure"] ?? "";
  $arrival = $_POST["arrival"] ?? "";
  $date = $_POST["date"] ?? "";
  $time = $_POST["time"] ?? "";
  $price = $_POST["price"] ?? "";
  $seats = $_POST["seats"] ?? "";


  

  if(!isset($_GET["id"])){
    echo "insert";
    $sql = "INSERT INTO trips(driver_id, departure_city, arrival_city, trip_date, trip_time, price, available_seats)
          VALUES (?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("issssdi", $driver_id, $departure, $arrival, $date, $time, $price, $seats);

    if($stmt->execute()){
      header("location: publish.php?succes=1");
      exit;
    }
    else{
      header("Location: publish.php?error=1");
      exit;
    }
  }
  else{
      echo "update";
  
    $sqlmodifier = "UPDATE trips SET 
        departure_city = ?,
        arrival_city = ?,
        trip_date = ?,
        trip_time = ?,
        price = ? ,
        available_seats = ?
        WHERE id = ? and driver_id = ?";

    $stmt = $conn->prepare($sqlmodifier);
    $stmt->bind_param("ssssdiii", $departure, $arrival, $date, $time, $price, $seats, $_GET["id"], $driver_id);
    $stmt->execute();

    header("location: my-trips.php?modification=succes");
    exit;
  }
}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Publier un trajet — CovoitGo</title>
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
        <li><a href="publish.php" class="active">Publier</a></li>
        <li><a href="my-trips.php">Mes trajets</a></li>
        <li><a href="reservations.php">Réservations</a></li>
        <li><a href="profile.html">Profil</a></li>
      </ul>
    </div>
  </header>

  <section class="page-header">
    <div class="container">
      <?php if(!empty($_GET["id"])): ?>
      <h1>Modifier un trajet</h1>
      <?php else: ?>
      <h1>Publish un trajet</h1>
      <?php endif ?>
      <p>Proposez vos places libres et partagez vos frais de route.</p>
    </div>
  </section>

  <main class="container">
    <div class="form-container-wide">
      <div class="card">
        <?php if(isset($_GET["success"])): ?>
        <div id="publish-alert" class="alert" style="display: block"> trajet Publier avec succes.</div>
          <?php elseif(isset($_GET["error"])): ?>
        <div id="publish-alert" class="alert" style="display: block">Error: ajoute un trajet echue.</div>
            <?php endif; ?>

        <form id="publish-form" action="publish.php?<?= isset($_GET["id"])? "?id=". (int)$_GET["id"] : ""?>" method="POST">
          <div class="form-row">
            <div class="form-group">
              <label for="pub-departure">Ville de départ</label>
              <input type="text" id="pub-departure" name="departure" class="form-control" value="<?= htmlspecialchars($trip["departure_city"]) ?>" placeholder="Ex : Rabat" required />
            </div>
            <div class="form-group">
              <label for="pub-arrival">Ville d'arrivée</label>
              <input type="text" id="pub-arrival" name="arrival" class="form-control" value="<?= htmlspecialchars($trip["arrival_city"]) ?>" placeholder="Ex : Casablanca" required />
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="pub-date">Date de départ</label>
              <input type="date" id="pub-date" name="date" class="form-control" value="<?= htmlspecialchars($trip['trip_date']) ?>" required />
            </div>
            <div class="form-group">
              <label for="pub-time">Heure de départ</label>
              <input type="time" id="pub-time" name="time" class="form-control" value="<?= htmlspecialchars($trip['trip_time']) ?>" required />
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="pub-price">Prix par place (DH)</label>
              <input type="number" id="pub-price" name="price" class="form-control" min="10" value="<?= htmlspecialchars($trip['price']) ?>" placeholder="Ex : 45" required />
            </div>
            <div class="form-group">
              <label for="pub-seats">Nombre de places disponibles</label>
              <input type="number" id="pub-seats" name="seats" class="form-control" min="1" max="8" value="<?= $trip['available_seats'] ?? 3 ?>" required />
            </div>
          </div>

          <!-- <div class="form-group">
            <label for="pub-desc">Informations complémentaires</label>
            <textarea id="pub-desc" name="description" class="form-control" placeholder="Point de rendez-vous, taille des bagages, pauses prévues..."></textarea>
          </div> -->

          <button type="submit" class="btn btn-primary btn-block">Publier le trajet</button>
        </form>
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