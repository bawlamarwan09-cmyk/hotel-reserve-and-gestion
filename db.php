<?php
$host = 'sql101.infinityfree.com';
$dbname = 'if0_39614099_hotel'; // ✅ Le bon nom de base
$user = 'if0_39614099'; // ✅ Le bon nom d'utilisateur
$password = '2Qo3jUAvbIdL9'; // 🔒 Remplace par le vrai mot de passe copié depuis InfinityFree


try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
