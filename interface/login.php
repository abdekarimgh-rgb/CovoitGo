<?php

session_start();

if(isset($_SESSION["user_id"])){
  session_unset();
  session_destroy();
}
$error = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
require_once "../config/connexion.php";

$email = $_POST["email"] ?? '';
$password = $_POST["password"] ?? '';

if(empty($email) || empty($password)){
  $error=  "Email et password sont obligatoire";
  exit;
}

$sql = "SELECT * FROM users WHERE users.email = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();


  if($result->num_rows === 1){
    $user = $result->fetch_assoc();
    if(password_verify($password, $user["password"])){

      $_SESSION["user_id"] = $user["id"];
      $_SESSION["user_name"] = $user["name"];

      header("Location: index.php");
      exit;
      
      echo "connexion reussie.";
    } else {
      $error = "passeord incorrect";
    }
  }else{
    $error = "email introvable";
  }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connexion — CovoitGo</title>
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
      </ul>
      <div class="nav-actions">
        <a href="register.php" class="btn btn-primary btn-sm">Inscription</a>
      </div>
    </div>
  </header>

  <main class="container">
    <div class="form-container">
      <div class="card">
        <h1 style="margin-bottom:6px;">Connexion</h1>
        <p style="color:var(--text-muted); margin-bottom:20px;">Accédez à vos trajets et réservations.</p>

        <div id="login-alert" class="alert" style="display: <?= !empty($error)? 'block' : 'none' ?>;"><?= htmlspecialchars($error)?></div>

        <form id="login-form" action="login.php" method="POST">
          <div class="form-group">
            <label for="login-email">Adresse e-mail</label>
            <input type="email" id="login-email" name="email" class="form-control" placeholder="exemple@email.com" required />
          </div>

          <div class="form-group">
            <label for="login-password">Mot de passe</label>
            <input type="password" id="login-password" name="password" class="form-control" placeholder="Votre mot de passe" required />
          </div>

          <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
        </form>

        <p style="text-align:center; margin-top:18px; font-size:0.9rem; color:var(--text-muted);">
          Pas encore de compte ? <a href="register.php" style="color:var(--primary-dark); font-weight:600;">Créer un compte</a>
        </p>
      </div>
    </div>
  </main>

  <footer class="footer">
    <div class="container footer-content">
      <p>© 2026 CovoitGo. Tous droits réservés.</p>
    </div>
  </footer>

 <!-- <script src="js/main.js"></script>-->
</body>
</html>