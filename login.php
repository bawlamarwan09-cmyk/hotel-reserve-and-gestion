<?php
session_start();
require 'db.php';

if (isset($_POST["cnx"])) {
    $login = $_POST['login'];
    $password = $_POST['password'];

    // Utilisation de requêtes préparées pour éviter les injections SQL
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();

    // Vérifier si l'utilisateur existe et si le mot de passe est correct
    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['login'] = $login;
        
        // Régénérer l'ID de session pour prévenir la fixation de session
        session_regenerate_id(true);

        if (isset($_POST['remember'])) {
            setcookie("nom", $login, time() + 86400); // 1 jour
        }
        
        header("Location: reservation.php");
        exit();
    } else {
        echo "<div class='error'>❌ Nom ou mot de passe incorrect.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion - hotelelmarsalaplaya</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #2c3e50, #3498db);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .login-box {
      background-color: #fff;
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
      width: 350px;
    }
    .login-box h2 {
      margin-bottom: 25px;
      text-align: center;
      color: #2c3e50;
    }
    .login-box input[type="text"],
    .login-box input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    .login-box input[type="checkbox"] {
      margin-right: 5px;
      margin-bottom: 20px;
    }
    .login-box input[type="submit"] {
      width: 100%;
      padding: 12px;
      background-color: #3498db;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .login-box input[type="submit"]:hover {
      background-color: #2980b9;
    }
    .error {
      color: red;
      text-align: center;
      margin-top: 10px;
    }
  </style>
</head>
<body>

<div class="login-box">
  <h2>Connexion</h2>
  <form method="post">
    <input type="text" name="login" placeholder="Nom d'utilisateur" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <label><input type="checkbox" name="remember"> Se souvenir de moi</label>
    <input type="submit" name="cnx" value="Se connecter">
  </form>

 
</div>

</body>
</html>
