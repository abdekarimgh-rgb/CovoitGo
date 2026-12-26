<?php

require_once "../config/connexion.php";

  $sql = "SELECT users.name, trips.id, trips.departure_city, trips.arrival_city, trips.trip_date, trips.trip_time, trips.price, available_seats, trips.status
          FROM trips INNER JOIN users on driver_id = users.id;";

      $result = $conn->query($sql);


    $departure = $_GET["departure"] ?? "";
    $arrival = $_GET["arrival"] ?? "";

  if(!empty($departure) && !empty($arrival)){
      

    $sql1 = "SELECT users.name, trips.id, trips.departure_city, trips.arrival_city, trips.trip_date, trips.trip_time, trips.price, trips.status
              FROM trips 
              INNER JOIN users 
              on driver_id = users.id
              WHERE trips.departure_city = ? and trips.arrival_city = ?;";
    
    $stmt = $conn->prepare($sql1);
    $stmt->bind_param("ss", $departure, $arrival);
    $stmt->execute();

    $result = $stmt->get_result();

    
  }

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CovoitGo — Voyagez ensemble, malin et économique</title>
  <link rel="stylesheet" href="css/style.css"/>
</head>
<body>
  <!-- Barre de navigation -->
  <header class="navbar">
    <div class="container nav-wrapper">
      <a href="index.php" class="logo">🚗 Covoit<span>Go</span></a>
      <button class="menu-toggle" aria-label="Ouvrir le menu">☰</button>
      <ul class="nav-links">
        <li><a href="index.php" class="active">Accueil</a></li>
        <li><a href="trips.php">Trajets</a></li>
        <li><a href="publish.php">Publier</a></li>
        <li><a href="my-trips.php">Mes trajets</a></li>
        <li><a href="reservations.php">Réservations</a></li>
        <li><a href="profile.php">Profil</a></li>
      </ul>
      <div class="nav-actions">
        <?php if(!empty($_SESSION["user_id"])): ?>
        <a href="login.php" class="btn btn-outline btn-sm">Connexion</a>
        <?php endif; ?>
        <?php if(!empty($_SESSION["user_id"])): ?>
        <a href="register.php" class="btn btn-primary btn-sm">Inscription</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main>
    <!-- Section Hero -->
    <section class="hero">
      <div class="container hero-content">
        <h1>Voyagez partout au Maroc à <span>petit prix</span></h1>
        <p>Partagez vos trajets en toute sécurité entre conducteurs et passagers de confiance.</p>

        <form action="index.php" method="GET" class="search-bar">
          <div class="search-field">
            <label for="search-dep">Départ</label>
            <input type="text" id="search-dep" name="departure" placeholder="Ex : Rabat" />
          </div>
          <div class="search-field">
            <label for="search-arr">Arrivée</label>
            <input type="text" id="search-arr" name="arrival" placeholder="Ex : Casablanca" />
          </div>
          
          <button type="submit" class="btn btn-primary">Rechercher</button>
        </form>
      </div>
    </section>

    <!-- Trajets populaires -->
    <section class="section">
      <div class="container">
        <div class="section-header">
          <div>
            <h2 class="section-title">Trajets disponibles prochainement</h2>
            <p class="section-subtitle">Réservez votre place en quelques clics.</p>
          </div>
          <a href="trips.php" class="btn btn-outline btn-sm">Voir tous les trajets →</a>
        </div>
        <div id="featured-trips" class="trips-list">


            <?php while($trips = $result->fetch_assoc()): ?>
              <article class="trip-card">
              <div>
                <div class="trip-route">
                  <span><?= htmlspecialchars($trips["departure_city"]) ?></span>
                  <span class="trip-arrow">→</span>
                  <span><?= htmlspecialchars($trips["arrival_city"]) ?></span>
                  <span class="badge badge-available"><?= htmlspecialchars($trips["status"]) ?></span>
                </div>
                <div class="trip-meta">
                  <span>📅 <?= htmlspecialchars($trips["trip_date"]) ?> à <?=htmlspecialchars($trips["trip_time"]) ?></span>
                  <span>💺 <?= htmlspecialchars($trips["available_seats"]) ?> place(s) disponible(s)</span>
                </div>
                <div class="trip-driver">
                  <div class="avatar"></div>
                  <span><?= htmlspecialchars($trips["name"]) ?> · ⭐ 4.8</span>
                </div>
              </div>
              <div class="trip-side">
                <div class="trip-price"><?=  htmlspecialchars($trips["price"])?> DH <span>/ place</span></div>
                <a href="trip-details.php?id=<?=htmlspecialchars((int)$trips["id"]) ?>" class="btn btn-primary btn-sm">Voir les détails</a>
              </div>
            </article>
            <?php endwhile; ?>
            </div>
          </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-content">
      <p>© 2026 CovoitGo. Tous droits réservés.</p>
      <div class="footer-links">
        <a href="trips.php">Trajets</a>
        <a href="publish.php">Publier</a>
        <a href="profile.php">Mon profil</a>
      </div>
    </div>
  </footer>

  <!--<script src="js/main.js"></script>-->
</body>
</html>