<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reservationId = $_POST['id'] ?? null;
    $numeroChambre = $_POST['numero_chambre'] ?? null;

    if (!$reservationId || !$numeroChambre) {
        echo "Invalid input";
        exit;
    }

    // 1. Get reservation details (for date and chambre_id)
    $stmt = $pdo->prepare("SELECT chambre_id, date_debut, date_fin FROM reservations WHERE id = ?");
    $stmt->execute([$reservationId]);
    $res = $stmt->fetch();

    if (!$res) {
        echo "Reservation not found";
        exit;
    }

    $chambreId = $res['chambre_id'];
    $dateDebut = $res['date_debut'];
    $dateFin = $res['date_fin'];

    // 2. Check if the room number is already booked in that date range
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM reservations
        WHERE chambre_id = ? AND numero_chambre = ? AND client_arrived = 1
        AND (
            (date_debut <= ? AND date_fin >= ?) OR
            (date_debut <= ? AND date_fin >= ?) OR
            (date_debut >= ? AND date_fin <= ?)
        )
        AND id != ?
    ");
    $stmt->execute([
        $chambreId, $numeroChambre,
        $dateDebut, $dateDebut,
        $dateFin, $dateFin,
        $dateDebut, $dateFin,
        $reservationId
    ]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        echo "Cette chambre est déjà prise pour cette période";
        exit;
    }

    // 3. Update reservation to mark as arrived and assign the room number
    $stmt = $pdo->prepare("UPDATE reservations SET client_arrived = 1, numero_chambre = ? WHERE id = ?");
    $updated = $stmt->execute([$numeroChambre, $reservationId]);

    echo $updated ? "ok" : "Erreur lors de la mise à jour";
} else {
    echo "Invalid request method";
}
