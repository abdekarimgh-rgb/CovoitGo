<?php

require_once "../config/connexion.php";

if($_SERVER["REQUEST_METHOD"] === "POST"){
  
  $name = $_POST["name"] ?? '';
  $email = $_POST["email"] ?? '';
  $password = $_POST["password"] ?? '';
  $password_confirm = $_POST["password_confirm"] ?? '';

 $hash_password = password_hash($password , PASSWORD_DEFAULT);
  
  $sql = "INSERT INTO users (name, email, password)
          VALUES (?, ?, ?)";

  $stmt  = $conn->prepare($sql);
  if(!$stmt){
    "Error prepare " . $conn->error;
  }

  $stmt->bind_param("sss", $name, $email, $hash_password);

  if($stmt->execute()){
    echo "insreption reussie.";
  } else{
    echo "inscreption echue ". $stmt->error;
    
  }
  // header("Location: register.php");
  // exit;
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inscription — CovoitGo</title>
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
        <a href="login.php" class="btn btn-outline btn-sm">Connexion</a>
      </div>
    </div>
  </header>

  <main class="container">
    <div class="form-container">
      <div class="card">
        <h1 style="margin-bottom:6px;">Créer un compte</h1>
        <p style="color:var(--text-muted); margin-bottom:20px;">Rejoignez la communauté CovoitGo gratuitement.</p>

        <div id="register-alert" class="alert"></div>

        <form id="register-form" action="register.php" method="POST">
          <div class="form-group">
            <label for="reg-name">Nom complet</label>
            <input type="text" id="reg-name" name="name" class="form-control" placeholder="Ex : Abdelkarim Ghandour" required />
          </div>

          <div class="form-group">
            <label for="reg-email">Adresse e-mail</label>
            <input type="email" id="reg-email" name="email" class="form-control" placeholder="exemple@email.com" required />
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="reg-password">Mot de passe</label>
              <input type="password" id="reg-password" name="password" class="form-control" placeholder="Min. 6 caractères" required />
            </div>
            <div class="form-group">
              <label for="reg-confirm">Confirmer</label>
              <input type="password" id="reg-confirm" name="password_confirm" class="form-control" placeholder="Répéter le mot de passe" required />
              
            </div>
          </div>

          <button type="submit" class="btn btn-primary btn-block">S'inscrire</button>
        </form>

        <p style="text-align:center; margin-top:18px; font-size:0.9rem; color:var(--text-muted);">
          Vous avez déjà un compte ? <a href="login.php" style="color:var(--primary-dark); font-weight:600;">Se connecter</a>
        </p>
      </div>
    </div>
  </main>

  <footer class="footer">
    <div class="container footer-content">
      <p>© 2026 CovoitGo. Tous droits réservés.</p>
    </div>
  </footer>

  <!--<script src="js/main.js"></script>-->
</body>
</html>