 <?php
include 'db.php';
require 'vendor/autoload.php'; // PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Charger chambre si ID est passé
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM chambres WHERE id = ?");
    $stmt->execute([$id]);
    $chambre = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$chambre) die("Chambre introuvable.");
}

// ✅ Si formulaire de réservation soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'reservation') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $tel = $_POST['telephone'];
    $debut = $_POST['date_debut'];
    $fin = $_POST['date_fin'];
    $chambre_id = $_POST['chambre_id'];
    $room_name = $_POST['room_name'];
    $room_price = $_POST['room_price'];

    // Enregistrer dans base de données
    $stmt = $pdo->prepare("INSERT INTO reservations (
        nom_client, email, telephone, date_debut, date_fin, chambre_id, chambre_nom, prix
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $email, $tel, $debut, $fin, $chambre_id, $room_name, $room_price]);

    // ✅ Envoyer l'email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'erinff90@gmail.com';        // Remplace par ton email
        $mail->Password = 'mbebrmemejtdjxsw';          // App Password (pas ton mot de passe normal)
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('erinff54@gmail.com', 'Hotel Website');
        $mail->addAddress('erinff90@gmail.com'); // Envoie à toi-même

        $mail->Subject = 'Nouvelle réservation client';
        $mail->Body = "📅 Nouvelle réservation reçue:\n\n"
                    . "👤 Nom: $nom\n"
                    . "📧 Email: $email\n"
                    . "📞 Téléphone: $tel\n"
                    . "🏨 Chambre: $room_name\n"
                    . "💶 Prix: $room_price MAD\n"
                    . "📆 Du $debut au $fin";

        if ($mail->send()) {
            echo "✅ Email envoyé avec succès.";
        } else {
            echo "❌ Échec de l'envoi: " . $mail->ErrorInfo;
        }
    } catch (Exception $e) {
        echo "❌ Exception: " . $mail->ErrorInfo;
    }

    exit; // ou redirige vers une page de confirmation
};

// ✅ Si formulaire de contact
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'contact') {
    $nom = trim($_POST['nomM']);
    $email = trim($_POST['emailL']);
    $message = trim($_POST['messageE']);

    if ($nom && $email && $message) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contacts (nom, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $email, $message]);
            echo "<script>alert('✅ Merci pour votre message.');</script>";
        } catch (PDOException $e) {
            echo "<script>alert('❌ Erreur lors de l\'envoi.');</script>";
        }
    } else {
        echo "<script>alert('❗ Remplissez tous les champs.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nom Hôtel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/styles.css" rel="stylesheet">
  <style>
    /* General styles */
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #ffffff;
      color: #003366;
      padding-top: 80px; /* space for fixed navbar */
    }

    section {
      padding: 60px 0;
    }

    h1, h2, h3, h4, p {
      color: #000000ff;
    }

    .bg-blue-light {
      background-color: #e6f0ff;
    }

    .bg-blue-dark {
      background-color: #003366;
      color: white;
    }

    .btn-primary {
      background-color: #007bff;
      border-color: #007bff;
    }

    .btn-primary:hover {
      background-color: #0056b3;
      border-color: #004a99;
    }

    .card {
      border: none;
      background-color: #ffffff;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
    }

    /* Navbar styles */
    .custom-logo {
      height: 60px;
      object-fit: contain;
    }

    .navbar {
      background-color: #ffffff;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .navbar-nav .nav-link {
      color: #003366 !important;
      font-weight: 500;
      transition: color 0.3s ease;
      padding: 0.5rem 1rem;
    }

    .navbar-nav .nav-link:hover {
      color: #66b3ff !important;
      background-color: #f0f8ff;
      border-radius: 5px;
    }

    .navbar-nav .nav-link.active {
      color: #007bff !important;
      border-bottom: 2px solid #007bff;
    }

    .navbar-toggler {
      border-color: #003366;
    }

    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%280, 51, 102, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    /* Hero section */
    .hero {
      position: relative;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('f.jpg');
      background-size: cover;
      background-position: center;
      opacity: 0.6;
      z-index: 1;
    }

    .content {
      position: relative;
      z-index: 2;
    }
    
    .hero h1, .hero p {
        color: #000;
    }

    /* About section */
    .about-img {
        max-width: 100%;
        height: auto;
    }

    /* Rooms section */
    .card-img-top {
        height: 200px;
        object-fit: cover;
    }

    .room-icons img {
      width: 30px;
    }

    /* Gallery section */
    .gallery-img {
      height: 250px;
      object-fit: cover;
      width: 100%;
    }

    /* Contact section */
    .map-container {
        height: 100%;
        min-height: 300px;
    }

    .card-contact {
        height: 100%;
    }

    /* Footer */
    footer ul li {
      margin-bottom: 8px;
    }
    footer a:hover {
      text-decoration: underline;
      color: #ffc107;
    }
    
    @media (max-width: 768px) {
        .custom-logo {
            height: 50px;
        }
        .header-section h2 {
            font-size: 1.5rem;
        }
    }
    
  </style>
</head>
<body>
    
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#">
      <img src="EL MARSA HOTEL.png" alt="Hotel Logo" class="custom-logo">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="#">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="#rooms">Chambres</a></li>
        <li class="nav-item"><a class="nav-link" href="#gallery">Galerie</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<header class="hero d-flex align-items-center justify-content-center">
  <div class="overlay"></div>
  <div class="content text-black">
    <h1>Bienvenue à notre Hôtel</h1>
    <p><b>Le confort et l’élégance à petit prix.</b></p>
    <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#reservationModal">
      Réserver maintenant
    </button>
  </div>
</header>

<section id="about" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">À propos de nous</h2>
    <p class="text-center mb-5 text-muted"><b>Notre tradition d’hospitalité de qualité</b></p>

    <div class="row align-items-center">
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="1.jpg" class="img-fluid rounded shadow-sm about-img" alt="Hotel bar">
      </div>
      <div class="col-md-6">
        <h3>25 ans de chaleureux accueil...</h3>
        <p>Depuis l'an 2000, notre hôtel vous accueille avec passion et professionnalisme. Situé dans un cadre agréable, notre établissement est reconnu pour la qualité de ses services et l’attention portée à chaque détail. Que ce soit pour un séjour d'affaires ou de loisirs, nos clients apprécient particulièrement notre accueil chaleureux, la propreté irréprochable des chambres, ainsi que notre service client toujours à l’écoute. Grâce à plus de deux décennies d’expérience, nous avons su bâtir une solide réputation basée sur la satisfaction de notre clientèle. Les avis positifs que nous recevons régulièrement témoignent de notre engagement à offrir un séjour confortable, agréable et inoubliable.</p>
      </div>
    </div>
  </div>
</section>

<section id="rooms" class="py-5">
  <div class="container">
    <h2 class="text-center mb-5">Nos Chambres</h2>
    <div class="row g-4 justify-content-center">

      <div class="col-lg-4 col-md-6 col-sm-10">
        <div class="card h-100 shadow-sm position-relative">
          <img src="d1.jpg" class="card-img-top" alt="Chambre double">
          <span class="badge bg-success position-absolute top-0 start-0 m-2">Disponible</span>
          <div class="card-body">
            <h6 class="text-primary">$125 / Nuit</h6>
            <h4 class="card-title">Chambre double</h4>
            <p class="card-text">Vue sur mer/boulevard avec tous les services</p>
            <div class="d-flex gap-2 mt-2 mb-3 room-icons">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/room-service.svg" alt="Service en chambre">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/wifi-connection.svg" alt="Wi-Fi">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/car-rental.svg" alt="Location de voiture">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/beer.svg" alt="Bar">
            </div>
            <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#reservationModal" data-id="1" data-room="Chambre double" data-price="125">
              Réserver
            </button>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 col-sm-10">
        <div class="card h-100 shadow-sm position-relative">
          <img src="d5.jpg" class="card-img-top" alt="Chambre familiale">
          <span class="badge bg-success position-absolute top-0 start-0 m-2">Disponible</span>
          <div class="card-body">
            <h6 class="text-primary">$255 / Nuit</h6>
            <h4 class="card-title">Chambre grand lit + petit lit</h4>
            <p class="card-text">Idéale pour les familles, avec vue sur mer ou boulevard.</p>
            <div class="d-flex gap-2 mt-2 mb-3 room-icons">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/room-service.svg" alt="Service en chambre">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/wifi-connection.svg" alt="Wi-Fi">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/car-rental.svg" alt="Location de voiture">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/beer.svg" alt="Bar">
            </div>
            <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#reservationModal" data-id="2" data-room="Chambre grand lit + petit lit" data-price="255">
              Réserver
            </button>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 col-sm-10">
        <div class="card h-100 shadow-sm position-relative">
          <img src="g1.jpg" class="card-img-top" alt="Chambre single">
          <span class="badge bg-success position-absolute top-0 start-0 m-2">Disponible</span>
          <div class="card-body">
            <h6 class="text-primary">$375 / Nuit</h6>
            <h4 class="card-title">Chambre single grand lit</h4>
            <p class="card-text">Parfaite pour une personne avec vue sur cour.</p>
            <div class="d-flex gap-2 mt-2 mb-3 room-icons">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/room-service.svg" alt="Service en chambre">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/wifi-connection.svg" alt="Wi-Fi">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/car-rental.svg" alt="Location de voiture">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/beer.svg" alt="Bar">
            </div>
            <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#reservationModal" data-id="3" data-room="Chambre single grand lit" data-price="375">
              Réserver
            </button>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 col-sm-10">
        <div class="card h-100 shadow-sm position-relative">
          <img src="e.jpg" class="card-img-top" alt="Chambre triple ou suite familiale">
          <span class="badge bg-success position-absolute top-0 start-0 m-2">Disponible</span>
          <div class="card-body">
            <h6 class="text-primary">$425 / Nuit</h6>
            <h4 class="card-title">Chambre triple ou suite familiale</h4>
            <p class="card-text">Suite spacieuse avec tous les services inclus.</p>
            <div class="d-flex gap-2 mt-2 mb-3 room-icons">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/room-service.svg" alt="Service en chambre">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/wifi-connection.svg" alt="Wi-Fi">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/restaurant-icon.svg" alt="Restaurant">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/beer.svg" alt="Bar">
            </div>
            <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#reservationModal" data-id="4" data-room="Chambre triple ou suite familiale" data-price="425">
              Réserver
            </button>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 col-sm-10">
        <div class="card h-100 shadow-sm position-relative">
          <img src="s1.jpg" class="card-img-top" alt="Chambre 1 lit">
          <span class="badge bg-success position-absolute top-0 start-0 m-2">Disponible</span>
          <div class="card-body">
            <h6 class="text-primary">$475 / Nuit</h6>
            <h4 class="card-title">Chambre 1 lit</h4>
            <p class="card-text">Suite luxueuse avec salon privé, idéale pour un séjour haut de gamme.</p>
            <div class="d-flex gap-2 mt-2 mb-3 room-icons">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/room-service.svg" alt="Service en chambre">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/wifi-connection.svg" alt="Wi-Fi">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/restaurant-icon.svg" alt="Restaurant">
              <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/beer.svg" alt="Bar">
            </div>
            <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#reservationModal" data-id="5" data-room="Chambre 1 lit" data-price="475">
              Réserver
            </button>
          </div>
        </div>
      </div>
      
    </div>
  </div>
</section>


<section id="services" class="bg-blue-light py-4">
  <div class="container">
    <h2 class="mb-4 text-center">Nos Services</h2>
    <div class="d-flex flex-wrap justify-content-center align-items-center gap-4">

      <div class="text-center">
        <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/beer.svg" width="60" alt="Home Brewery">
        <p class="small mt-2 mb-0">Home Brewery</p>
      </div>

      <div class="text-center">
        <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/coffee.svg" width="60" alt="Coffee Bar">
        <p class="small mt-2 mb-0">Coffee Bar</p>
      </div>

      <div class="text-center">
        <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/restaurant-icon.svg" width="60" alt="Restaurant">
        <p class="small mt-2 mb-0">Restaurant</p>
      </div>

      <div class="text-center">
        <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/room-service.svg" width="60" alt="Room Service">
        <p class="small mt-2 mb-0">Room Service</p>
      </div>

      <div class="text-center">
        <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/reception.svg" width="60" alt="24x7 Reception">
        <p class="small mt-2 mb-0">24x7 Reception</p>
      </div>

      <div class="text-center">
        <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/car-rental.svg" width="60" alt="Car Rental">
        <p class="small mt-2 mb-0">Car Rental</p>
      </div>
      
      <div class="text-center">
        <img src="https://websitedemos.net/hotel-02/wp-content/uploads/sites/42/2021/03/wifi-connection.svg" width="60" alt="Secure Wi-Fi">
        <p class="small mt-2 mb-0">Secure Wi-Fi</p>
      </div>
      
    </div>
  </div>
</section>

<section id="gallery" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Galerie de l'Hôtel</h2>
    <div class="row g-3">
      <div class="col-md-4 col-sm-6"><div class="card border-0 shadow-sm"><img src="i1.jpg" class="gallery-img card-img-top" alt="Image 1"></div></div>
      <div class="col-md-4 col-sm-6"><div class="card border-0 shadow-sm"><img src="i2.jpg" class="gallery-img card-img-top" alt="Image 2"></div></div>
      <div class="col-md-4 col-sm-6"><div class="card border-0 shadow-sm"><img src="i3.jpg" class="gallery-img card-img-top" alt="Image 3"></div></div>
      <div class="col-md-4 col-sm-6"><div class="card border-0 shadow-sm"><img src="i4.jpg" class="gallery-img card-img-top" alt="Image 4"></div></div>
      <div class="col-md-4 col-sm-6"><div class="card border-0 shadow-sm"><img src="i5.jpg" class="gallery-img card-img-top" alt="Image 5"></div></div>
      <div class="col-md-4 col-sm-6"><div class="card border-0 shadow-sm"><img src="i6.jpg" class="gallery-img card-img-top" alt="Image 6"></div></div>
      <div class="col-md-4 col-sm-6"><div class="card border-0 shadow-sm"><img src="i7.jpg" class="gallery-img card-img-top" alt="Image 7"></div></div>
      <div class="col-md-4 col-sm-6"><div class="card border-0 shadow-sm"><img src="i8.jpg" class="gallery-img card-img-top" alt="Image 8"></div></div>
      <div class="col-md-4 col-sm-6"><div class="card border-0 shadow-sm"><img src="i10.jpg" class="gallery-img card-img-top" alt="Image 10"></div></div>
    </div>
  </div>
</section>

<section id="testimonials" class="bg-blue-light py-5">
  <div class="container">
    <h2 class="mb-4 text-center">Avis Clients</h2>
    <div class="row g-4 justify-content-center">

      <div class="col-md-4 col-sm-8">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <p class="card-text">"Accueil chaleureux et chambres très propres. On reviendra sûrement !"</p>
          </div>
          <div class="card-footer text-end text-muted">
            — Fatima E.
          </div>
        </div>
      </div>

      <div class="col-md-4 col-sm-8">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <p class="card-text">"Hôtel calme avec une vue magnifique. Le personnel est très serviable."</p>
          </div>
          <div class="card-footer text-end text-muted">
            — Youssef B.
          </div>
        </div>
      </div>

      <div class="col-md-4 col-sm-8">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <p class="card-text">"Excellent rapport qualité/prix. Je recommande fortement."</p>
          </div>
          <div class="card-footer text-end text-muted">
            — Sarah M.
          </div>
        </div>
      </div>

      <div class="col-md-4 col-sm-8">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <p class="card-text">"Séjour très agréable, la localisation est parfaite pour profiter de la ville."</p>
          </div>
          <div class="card-footer text-end text-muted">
            — David L.
          </div>
        </div>
      </div>
      
      <div class="col-md-4 col-sm-8">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <p class="card-text">"Les chambres sont spacieuses et très confortables. Un vrai havre de paix !"</p>
          </div>
          <div class="card-footer text-end text-muted">
            — Amina R.
          </div>
        </div>
      </div>
      
      <div class="col-md-4 col-sm-8">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <p class="card-text">"Un service impeccable et une propreté irréprochable. Nous reviendrons sans hésiter."</p>
          </div>
          <div class="card-footer text-end text-muted">
            — Jean P.
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section id="contact" class="py-5 bg-light">
  <div class="container">
    <h2 class="mb-4 text-center">Contactez-Nous</h2>
    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100 card-contact">
          <div class="card-body">
            <h4 class="card-title mb-4">Formulaire de Contact</h4>
            <form action="" method="POST" id="reservationFormm">
              <div class="mb-3">
                <input name="nomM" class="form-control" placeholder="Nom" required>
              </div>
              <div class="mb-3">
                <input name="emailL" type="email" class="form-control" placeholder="Email" required>
              </div>
              <div class="mb-3">
                <textarea name="messageE" class="form-control" placeholder="Message" rows="4" required></textarea>
              </div>
              <input type="hidden" name="form_type" value="contact">
              <button type="submit" class="btn btn-primary w-100">Envoyer</button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100 card-contact">
          <div class="card-body p-0">
            <div id="map" class="map-container">
              <iframe
                src="https://www.google.com/maps?q=Hotel+El+Marsa+La+Playa,+Laayoune,+Morocco&output=embed"
                width="100%" height="100%" style="border:0;" loading="lazy" allowfullscreen>
              </iframe>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="bg-blue-dark text-white text-center py-4">
  <div class="container">
    <div class="row">

      <div class="col-md-6 mb-4">
        <h5 class="text-uppercase mb-3">HOTEL ELMARSA LA PLAYA</h5>
        <ul class="list-unstyled">
          <li>📞 <a href="tel:+212528998047" class="text-white">+212 528 998 047</a></li>
          <li>📱 <a href="https://wa.me/212661168289" class="text-white" target="_blank">+212 661 168 289 (WhatsApp)</a></li>
          <li>👨‍💼 Directeur : BENADI BAKRIM</li>
          <li>📧 <a href="mailto:benadi.bakrim@gmail.com" class="text-white">benadi.bakrim@gmail.com</a></li>
          <li>🏨 <a href="mailto:hotelelmarsalaplaya@gmail.com" class="text-white">hotelelmarsalaplaya@gmail.com</a></li>
        </ul>
      </div>

      <div class="col-md-6 mb-4">
        <h5 class="text-uppercase mb-3">Informations Générales</h5>
        <ul class="list-unstyled">
          <li>🛏 Nombre de chambres : 27</li>
          <li>🛌 Nombre de lits : 50</li>
          <li>📍
            <a href="https://www.google.com/maps?q=Hotel+El+Marsa+La+Playa,+Laayoune,+Morocco"
               class="text-white" target="_blank">
              Angle avenue Hassan II & avenue des FAR, El Marsa - Laâyoune Port (Voir sur Google Maps)
            </a>
          </li>
          <li>🏢 Délégation Régionale du Tourisme – Laâyoune, Maroc</li>
        </ul>
      </div>

    </div>

    <div class="text-center border-top pt-3">
      © 2025 HOTEL ELMARSA LA PLAYA. Tous droits réservés.
    </div>
  </div>
</footer>

<div class="modal fade" id="reservationModal" tabindex="-1" aria-labelledby="reservationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="reservationModalLabel">Formulaire de Réservation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <form id="reservationForm" method="POST" action="reservation.php">
          <div class="mb-3">
            <label for="nom" class="form-label">Nom complet</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
          </div>

          <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="tel" class="form-control" id="telephone" name="telephone" required pattern="[0-9+ ]{6,15}">
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Adresse Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>

          <div class="mb-3">
            <label for="date_debut" class="form-label">Date d'arrivée</label>
            <input type="date" class="form-control" id="date_debut" name="date_debut" required>
          </div>

          <div class="mb-3">
            <label for="date_fin" class="form-label">Date de départ</label>
            <input type="date" class="form-control" id="date_fin" name="date_fin" required>
          </div>
          
          <div class="mb-3">
            <label for="chambre_id" class="form-label">Choisir une chambre</label>
            <select class="form-select" id="chambre_id" name="chambre_id" required>
              <option value="1">Chambre double</option>
              <option value="2">Chambre grand lit + petit lit</option>
              <option value="3">Chambre single grand lit</option>
              <option value="4">Chambre triple grand Lit et Deux lit siparai</option>
              <option value="5">Chambre 1 lit</option>
            </select>
          </div>

          <input type="hidden" name="form_type" value="reservation">
          <button type="submit" class="btn btn-success w-100" id="sub">Envoyer la réservation</button>
        </form>
        <div id="message" class="mt-3"></div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="jees.js"></script>
</body>
</html>