
<?php

require_once "../config/connexion.php";

  $sql = "SELECT users.name, trips.id, trips.departure_city, trips.arrival_city, trips.trip_date, trips.trip_time, trips.price, available_seats, trips.status
          FROM trips INNER JOIN users on driver_id = users.id;";

      $result = $conn->query($sql);
      
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Trajets disponibles — CovoitGo</title>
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

  <section class="page-header">
    <div class="container">
      <h1>Rechercher un trajet</h1>
      <p>Filtrez par ville, date ou statut pour trouver le covoiturage idéal.</p>
    </div>
  </section>

  <main class="section">
    <div class="container">
      <!-- Formulaire de filtres -->
      <form id="filter-form" class="filters-bar">
        <div class="form-group" style="margin-bottom:0;">
          <label for="filter-departure">Ville de départ</label>
          <input type="text" id="filter-departure" class="form-control" placeholder="Ex : Rabat" />
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label for="filter-arrival">Ville d'arrivée</label>
          <input type="text" id="filter-arrival" class="form-control" placeholder="Ex : Casablanca" />
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label for="filter-date">Date</label>
          <input type="date" id="filter-date" class="form-control" />
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label for="filter-status">Statut</label>
          <select id="filter-status" class="form-control">
            <option value="">Tous les statuts</option>
            <option value="available">Disponible</option>
            <option value="full">Complet</option>
            <option value="cancelled">Annulé</option>
          </select>
        </div>
        <div style="display:flex; gap:8px;">
          <button type="submit" class="btn btn-primary">Filtrer</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form>

      <p id="results-count" style="font-weight:600; color:var(--text-muted); margin-bottom:14px;"></p>


      <div id="trips-container" class="trips-list">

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
                  <span>📅 <?= $trips["trip_date"] ?> à <?=htmlspecialchars($trips["trip_time"]) ?></span>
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
  </main>

  <footer class="footer">
    <div class="container footer-content">
      <p>© 2026 CovoitGo. Tous droits réservés.</p>
    </div>
  </footer>

  <!-- <script src="js/main.js"></script> -->
</body>
</html>