<?php
  session_start();
  if(!isset($_SESSION["user_id"])){
    header("LOcation: login.php");
    exit;
  }
  $alter = "";
  require_once "../config/connexion.php";
  $sql = "SELECT * FROM users WHERE id = ?";

  $user_id = (int)$_SESSION["user_id"];
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $Result = $stmt->get_result();
  $infoUser = $Result->fetch_assoc();


  if($_SERVER["REQUEST_METHOD"] === "POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];

    $sql = "UPDATE users SET name = ?, email = ? where id = ?; ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $name, $email, $user_id);
    if($stmt->execute()){
      $alter = "modification success.";
    }
  }
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mon profil — CovoitGo</title>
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
        <li><a href="reservations.php">Réservations</a></li>
        <li><a href="profile.php" class="active">Profil</a></li>
      </ul>
    </div>
  </header>

  <section class="page-header">
    <div class="container">
      <h1>Mon profil</h1>
      <p>Mettez à jour vos informations personnelles et vos préférences.</p>
    </div>
  </section>

  <main class="container">
    <div class="form-container-wide">
      <div class="card">
        <div class="trip-driver" style="margin-bottom:24px; padding-bottom:20px; border-bottom:1px solid var(--border);">
          <div class="avatar avatar-lg">YB</div>
          <div>
            <h2 style="font-size:1.3rem;">Youssef Benali</h2>
            <p style="color:var(--text-muted); font-size:0.9rem;">Membre depuis 2026 · Conducteur &amp; Passager</p>
          </div>
        </div>

        <div id="profile-alert" class="alert" style="display: <?= !empty($alter)? 'block' : 'none'?>;"><?= htmlspecialchars($alter) ?></div>

        <form id="profile-form" action="profile.php" method="POST">
          <div class="form-row">
            <div class="form-group">
              <label for="prof-name">Nom complet</label>
              <input type="text" id="prof-name" name="name" class="form-control" value="<?= htmlspecialchars($infoUser["name"])?>" required />
            </div>
            <div class="form-group">
              <label for="prof-email">Adresse e-mail</label>
              <input type="email" id="prof-email" name="email" class="form-control" value="<?= htmlspecialchars($infoUser["email"]) ?>" required />
            </div>
          </div>

          <div class="form-group">
            <label for="prof-role">Rôle par défaut</label>
            <select id="prof-role" name="role" class="form-control">
              <option value="driver" selected>Conducteur</option>
              <option value="passenger">Passager</option>
            </select>
          </div>

          <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <button type="submit" class="btn btn-primary" onclick="return confirm('Voulez-vous enregestrer les modification?')">Enregistrer les modifications</button>
            <a href="login.php" class="btn btn-danger" onclick="return confirm('Voulez-vous ce déconnecter?')">Se déconnecter</a>
          </div>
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