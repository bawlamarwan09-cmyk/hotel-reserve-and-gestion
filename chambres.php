<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Nos Chambres</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2 class="text-center mb-5">Nos Chambres</h2>
  <div class="row g-4">
    <?php
    $stmt = $pdo->query("SELECT * FROM chambres");
    while ($chambre = $stmt->fetch(PDO::FETCH_ASSOC)):
    ?>
      <div class="col-md-4">
        <div class="card h-100">
          <img src="<?= $chambre['image'] ?>" class="card-img-top" alt="<?= $chambre['titre'] ?>">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($chambre['titre']) ?></h5>
            <p class="card-text"><?= htmlspecialchars($chambre['description']) ?></p>
            <h6 class="text-primary">$<?= $chambre['prix'] ?> / Nuit</h6>
            <a href="reservation.php?id=<?= $chambre['id'] ?>" class="btn btn-primary mt-2">Réserver</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
</body>
</html>
