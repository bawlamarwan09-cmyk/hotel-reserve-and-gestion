<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// db.php — à inclure pour connexion PDO
include 'db.php';
require 'vendor/autoload.php'; // Important for PHPMailer autoload
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$where = "";
$params = [];

if (isset($_GET['arrived'])) {
    $where = "WHERE r.client_arrived = ?";
    $params[] = $_GET['arrived'];
} elseif (isset($_GET['today'])) {
    $where = "WHERE DATE(r.date_debut) = CURDATE()";
}

$sql = "SELECT r.*, c.titre AS chambre_nom 
        FROM reservations r 
        JOIN chambres c ON r.chambre_id = c.id 
        $where 
        ORDER BY r.date_debut DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reservations = $stmt->fetchAll();
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['form_type'] === 'reservation') {
    // Collect form data
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $chambre_id = $_POST['chambre_id'];

    // Get chambre title
   // 1. Fetch total number of rooms for the selected chambre
$stmt = $pdo->prepare("SELECT nb_total FROM chambres WHERE id = ?");
$stmt->execute([$chambre_id]);
$totalRooms = (int) $stmt->fetchColumn();
$numero_chambre = $_POST['numero_chambre'];

// 2. Get how many rooms are already booked for the given date range
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM reservations
    WHERE chambre_id = ? AND numero_chambre = ?
      AND (
        (date_debut <= ? AND date_fin >= ?) OR
        (date_debut <= ? AND date_fin >= ?) OR
        (date_debut >= ? AND date_fin <= ?)
      )
");

$stmt->execute([
    $chambre_id,
    $numero_chambre,
    $date_debut, $date_debut,
    $date_fin, $date_fin,
    $date_debut, $date_fin
]);

$occupiedCount = $stmt->fetchColumn();

if ($occupiedCount > 0) {
    echo "<script>alert('❌ Cette chambre ($numero_chambre) est déjà réservée du $date_debut au $date_fin');</script>";
    exit;
}


    // Insert into DB
    $stmt = $pdo->prepare("INSERT INTO reservations 
    (nom_client, email, telephone, date_debut, date_fin, chambre_id, chambre_nom, nb_chambres, numero_chambre) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->execute([$nom, $email, $telephone, $date_debut, $date_fin, $chambre_id, $chambre, $nb_chambres, $numero_chambre]);



    // ✅ SEND EMAIL
    

  

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'erinff54@gmail.com';
        $mail->Password = 'mbebrmemejtdjxsw'; // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->SMTPDebug = 2;
        $mail->Debugoutput = 'html'; // nicely formatted output


        $mail->setFrom('erinff54@gmail.com', 'Hotel Site');
        $mail->addAddress('erinff54@gmail.com'); // To yourself

        $mail->Subject = 'Nouvelle réservation';
        $mail->Body = "Nom: $nom\nEmail: $email\nTéléphone: $telephone\nChambre: $chambre\nDu: $date_debut au $date_fin";

        $mail->send();
        if ($mail->send()) {
    echo "✅ Mail sent";
} else {
    echo "❌ Mail failed: " . $mail->ErrorInfo;
}

    } catch (Exception $e) {
        error_log("Erreur envoi mail: " . $mail->ErrorInfo);
    }

    header("Location: confirmation.php"); // Or success page
    exit;
};
$stmt = $pdo->query("
    SELECT r.*, c.titre AS chambre_nom 
    FROM reservations r 
    JOIN chambres c ON r.chambre_id = c.id 
    WHERE r.client_arrived = 1
    ORDER BY r.date_debut DESC
");
$confirmed = $stmt->fetchAll();


?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Informations de la base de données</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      padding: 2rem;
      background: #f4f9ff;
      font-family: 'Segoe UI', sans-serif;
    }
    h2 {
      margin-top: 40px;
      color: #2c3e50;
    }
  </style>
</head>
<body>



  <!-- 2. Liste des réservations -->
  <h2>📅 Réservations</h2>
  <div class="mb-3">
  <button class="btn btn-secondary filter-btn" data-filter="all">📋 Tous</button>
  <button class="btn btn-success filter-btn" data-filter="arrived">✅ Arrivés</button>
  <button class="btn btn-danger filter-btn" data-filter="not-arrived">❌ Non arrivés</button>
</div>


  <table class="table table-bordered table-hover">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Client</th>
        <th>Email</th>
        <th>Téléphone</th>
        <th>Début</th>
        <th>Fin</th>
        <th>Chambre</th>
        <th>Arrivé ?</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
     <?php

$stmt = $pdo->query("SELECT r.*, c.titre AS chambre_nom FROM reservations r JOIN chambres c ON r.chambre_id = c.id");

// before: inside your loop over reservations
while ($res = $stmt->fetch()) {
    // Calculate if today is the arrival date
    $isToday = ($res['date_debut'] == date('Y-m-d')) ? 'true' : 'false';
    ?>
    <tr data-arrived="<?= $res['client_arrived'] ? 'yes' : 'no' ?>">
  <td><?= $res['id'] ?></td>
  <td><?= htmlspecialchars($res['nom_client']) ?></td>
  <td><?= htmlspecialchars($res['email']) ?></td>
  <td><?= htmlspecialchars($res['telephone']) ?></td>
  <td><?= htmlspecialchars($res['date_debut']) ?></td>
  <td><?= htmlspecialchars($res['date_fin']) ?></td>
  <td><strong><?= htmlspecialchars($res['chambre_nom']) ?></strong></td>
  <td><?= $res['client_arrived'] ? '✅ Oui' : '❌ Non' ?></td>
  <td>
    <?php if (!$res['client_arrived']): ?>
      <form class="confirm-form" method="POST" style="display: flex; gap: 5px; flex-wrap: wrap;">
        <!-- Number of rooms used -->

        <!-- Room number dropdown -->
        <select name="numero_chambre" class="form-select form-select-sm" required>

          <?php
          $stmtRooms = $pdo->prepare("SELECT numero FROM chambre_numeros WHERE chambre_id = ?");
          $stmtRooms->execute([$res['chambre_id']]);
          while ($room = $stmtRooms->fetch()) {
              echo "<option value=\"{$room['numero']}\">{$room['numero']}</option>";
          }
          ?>
        </select>

        <!-- Hidden reservation ID -->
        <input type="hidden" name="id" value="<?= $res['id'] ?>">

        <button type="submit" class="btn btn-success btn-sm">✅ Confirmer</button>
      </form>
    <?php else: ?>
		🛏️ Chambre <?= htmlspecialchars($res['numero_chambre'] ?? '') ?>
    <?php endif; ?>
  </td>
</tr>

<?php
}

$where = "";
$params = [];

if (isset($_GET['arrived'])) {
    $where = "WHERE r.client_arrived = ?";
    $params[] = $_GET['arrived'];
}

if (isset($_GET['today'])) {
    $where = "WHERE DATE(r.date_debut) = CURDATE()";
}

$sql = "SELECT r.*, c.titre AS chambre_nom FROM reservations r 
        JOIN chambres c ON r.chambre_id = c.id 
        $where 
        ORDER BY r.date_debut DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

?>

    </tbody>
  

  </table>
  <h2 class="mt-5">✔️ Clients Confirmés</h2>
<table class="table table-bordered table-striped">
  <thead class="table-success">
    <tr>
      <th>ID</th>
      <th>Nom</th>
      <th>Email</th>
      <th>Téléphone</th>
      <th>Chambre</th>
      <th>Nombre de Chambres</th>
      <th>Début</th>
      <th>Fin</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($confirmed as $client): ?>
      <tr>
        <td><?= $client['id'] ?></td>
        <td><?= htmlspecialchars($client['nom_client']) ?></td>
        <td><?= htmlspecialchars($client['email']) ?></td>
        <td><?= htmlspecialchars($client['telephone']) ?></td>
        <td><?= htmlspecialchars($client['chambre_nom']) ?></td>
        <td><?= htmlspecialchars($client['numero_chambre']) ?></td>
        <td><?= $client['date_debut'] ?></td>
        <td><?= $client['date_fin'] ?></td>

      </tr>
    <?php endforeach; ?>
  </tbody>
</table>


  <!-- 3. Messages de contact -->
  <h2>✉️ Messages de Contact</h2>
  <table class="table table-striped table-bordered">
    <thead class="table-info">
      <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Email</th>
        <th>Message</th>
        <th>Date d'envoi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $stmt = $pdo->query("SELECT * FROM contacts ORDER BY date_envoi DESC");
      while ($msg = $stmt->fetch()) {
        echo "<tr>";
        echo "<td>{$msg['id']}</td>";
        echo "<td>{$msg['nom']}</td>";
        echo "<td>{$msg['email']}</td>";
        echo "<td>{$msg['message']}</td>";
        echo "<td>{$msg['date_envoi']}</td>";
        echo "</tr>";
      }
      ?>
    </tbody>
  </table>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const confirmButtons = document.querySelectorAll('.confirm-btn');

  confirmButtons.forEach(button => {
    button.addEventListener('click', function () {
      const reservationId = this.dataset.id;

      if (confirm("Confirmer l'arrivée du client ?")) {
        fetch('confirm_arrival.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          body: `id=${reservationId}`
        })
        .then(response => response.text())
        .then(data => {
          if (data === 'ok') {
            alert("✅ Client marqué comme arrivé !");
            location.reload();
          } else {
            alert("❌ Une erreur s'est produite !");
          }
        });
      }
    });
  });
});

  document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);

    // Highlight active filter button
    const buttons = document.querySelectorAll(".btn");
    buttons.forEach(btn => {
      if (btn.href && btn.href.includes(window.location.search)) {
        btn.classList.add("active");
      }
    });
  });
  document.querySelectorAll('.filter-btn').forEach(button => {
  button.addEventListener('click', () => {
    const filter = button.getAttribute('data-filter');
    const rows = document.querySelectorAll('table tbody tr');

    rows.forEach(row => {
      switch(filter) {
        case 'all':
          row.style.display = '';
          break;
        case 'arrived':
          row.style.display = row.dataset.arrived === 'yes' ? '' : 'none';
          break;
        case 'not-arrived':
          row.style.display = row.dataset.arrived === 'no' ? '' : 'none';
          break;
        case 'today':
          row.style.display = row.dataset.today === 'true' ? '' : 'none';
          break;
      }
    });

    // Optional: update active button styles
    document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
    button.classList.add('active');
  });
});
document.querySelectorAll('.confirm-form').forEach(form => {
  form.addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(form);

    fetch('confirm_arrival.php', {
      method: 'POST',
      body: formData
    })
    .then(r => r.text())
    .then(res => {
      if (res.trim() === 'ok') {
        alert("✅ Client confirmé !");
        location.reload();
      } else {
        alert("❌ Erreur: " + res);
      }
    });
  });
});




</script>

</body>
</html>