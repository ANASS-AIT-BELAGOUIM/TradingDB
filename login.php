<?php
session_start();
$_SESSION['oauth2state'] = bin2hex(random_bytes(16));
 
 $auth_url = "https://accounts.google.com/o/oauth2/auth?" . http_build_query([
  'response_type' => 'code',  
  'client_id' => '706134818290-4k3rl07vvqlupnsoha2ln8aba5t88gj6.apps.googleusercontent.com',
  'redirect_uri'  => 'http://localhost/trading/google-callback.php',
  'scope'=> 'openid email profile',
  'state' => $_SESSION['oauth2state'] 
  ]); 
?>
<!doctype html>
<html lang="ar">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connectez-vous</title>
  <link rel="stylesheet" href="css/style_login.css">
</head>

<body>
  <div class="container">
    <div class="form-toggle">
      <button class="toggle-btn active" onclick="showLogin()">Connexion</button>
      <button class="toggle-btn" onclick="showRegister()">Inscription</button>
    </div>

    <!-- Login Form -->
    <div class="form-container">
      <form class="form active" id="loginForm" onsubmit="tests(event)">
        <h2>Connectez-vous</h2>
        
        <div class="input-group">
          <input type="email" name="email" id="email" placeholder="Adresse email" required>
        </div>
        
        <div class="input-group">
          <input type="password" name="password" class="password" placeholder="Mot de passe" class = "password" required>
        </div>
        
        <div class="checkbox-group">
          <input type="checkbox" id="remember" class="box">
          <label for="remember">Se souvenir de moi</label>
        </div>
        
        <button type="submit" class="btn btn-primary">Se connecter</button>
        
        <div class="divider">
          <span>ou</span>
        </div>
        
        <a href="<?= htmlspecialchars($auth_url) ?>" class="google-btn">
          <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google">
          Continuer avec Google
        </a>
      </form>

      <!-- Register Form -->
      <form class="form" id="registerForm" onsubmit="handleRegister(event)">
        <h2>Créer un compte</h2>
        
        <div class="input-group">
          <input type="text" name="name" placeholder="Nom complet" required id="name">
        </div>
        
        <div class="input-group">
          <input type="email" name="email" placeholder="Adresse email" required id ="email1">
        </div>
        
        <div class="input-group">
          <input type="password" name="password" placeholder="Mot de passe" class="password" required>
        </div>
        
        <div class="input-group">
          <input type="password" placeholder="Confirmer le mot de passe" class="password" required>
        </div>
        
        <div class="checkbox-group">
          <input type="checkbox" id="terms" class="box" >
          <label for="terms">J'accepte les conditions d'utilisation</label>
        </div>
        
        <button type="submit" class="btn btn-primary">Créer le compte</button>
        
        <div class="divider">
          <span>ou</span>
        </div>
        
        <a href="<?= htmlspecialchars($auth_url) ?>" class="google-btn">
          <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google">
          S'inscrire avec Google
        </a>
      </form>
    </div>
  </div>

  <script src="js/script_login.js"></script>
</body>
</html>