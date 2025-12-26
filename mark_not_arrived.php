<?php
include 'db.php';
$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("UPDATE reservations SET client_arrived = 0 WHERE id = ?");
    $stmt->execute([$id]);
}
header('Location: reservations.php');
exit;
?>
