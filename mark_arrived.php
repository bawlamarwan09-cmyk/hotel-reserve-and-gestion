<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $nb_chambres = intval($_POST['nb_chambres']);

    $stmt = $pdo->prepare("UPDATE reservations SET client_arrived = 1, nb_chambres = ? WHERE id = ?");
    if ($stmt->execute([$nb_chambres, $id])) {
        echo 'ok';
    } else {
        echo 'error';
    }
}
?>

