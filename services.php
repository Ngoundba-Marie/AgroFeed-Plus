<?php
session_start();
$connected = isset($_SESSION['user_id']); // utilisateur connecté

include "./include/navbar_global.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Provenderie Store - Nos Services</title>
<link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body { 
        padding-top: 80px; /* espace pour navbar fixe */
        background-color: #f5fdf7;
        font-family: Arial, sans-serif;
    }
    /* Centrer les éléments de la navbar */
.navbar-nav {
  margin: 0 auto;      /* Centre horizontalement la liste */
  display: flex;
  flex-wrap: wrap;
  justify-content: center;  /* Centrer les liens */
  align-items: center;
}
.nav-item {
  margin: 0 10px; /* Espace entre les liens */
}
.navbar {
    backdrop-filter: blur(12px);
    background-color: rgba(25,135,84,0.95) !important;
}
.navbar-brand { font-weight: 700; font-size: 1.5rem; }

    .section-title {
        margin-bottom: 40px;
        text-align: center;
        color: #198754;
    }

    .service-card {
        position: relative;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: transform 0.3s;
    }

    .service-card:hover {
        transform: translateY(-5px);
    }

    .service-card img {
        height: 200px;
        width: 100%;
        object-fit: cover;
    }

    .service-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(25, 135, 84, 0.85);
        color: #fff;
        opacity: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 20px;
        text-align: center;
        transition: opacity 0.3s;
    }

    .service-card:hover .service-overlay {
        opacity: 1;
    }

    .service-overlay i {
        font-size: 30px;
        margin-bottom: 15px;
    }

    .service-card h5 {
        margin-top: 10px;
        color: #198754;
    }

    .service-card p {
        font-size: 0.95rem;
    }
/* Icônes flottantes des réseaux sociaux */
.social-floating {
    position: fixed;
    bottom: 20px;
    right: 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    z-index: 1000;
}

.social-floating a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 50px;
    height: 50px;
    background-color: #228719ff; /* couleur verte PROVENDERIE */
    color: #fff;
    border-radius: 50%;
    text-decoration: none;
    transition: all 0.3s;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.social-floating a:hover {
    transform: translateY(-5px);
    background-color: #14532d; /* version plus foncée au hover */
}

</style>
</head>
<body>
    <!-- Icônes flottantes des réseaux sociaux -->
<div class="social-floating">
    <a href="https://www.facebook.com" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
    <a href="https://www.instagram.com" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
    <a href="https://wa.me/237689453491" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
</div>

<!-- Section Services -->
<section class="container mt-5">
    <h2 class="section-title">Nos Services</h2>
    <div class="row g-4">

        <!-- Service 1: Livraison rapide -->
        <div class="col-md-4">
            <div class="card service-card">
                <img src="images/360_F_96013450_tcwgYqc8qWS6UexSTkYRgu7h4pEp700q.jpg" alt="Livraison rapide">
                <div class="service-overlay">
                    <i class="fas fa-truck"></i>
                    <p>Livraison express directement à votre ferme dans les délais les plus courts.</p>
                    <a href="contact.php" class="btn btn-light btn-sm mt-2">Contactez-nous</a>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Livraison rapide</h5>
                    <p class="card-text">Nous livrons vos commandes rapidement et en toute sécurité.</p>
                </div>
            </div>
        </div>

        <!-- Service 2: Conseils personnalisés -->
        <div class="col-md-4">
            <div class="card service-card">
                <img src="images/1000_F_43039091_2BKp7egbUaHzC4dUvtz3uMsJ86DZjU8b.jpg" alt="Conseils personnalisés">
                <div class="service-overlay">
                    <i class="fas fa-lightbulb"></i>
                    <p>Nos experts vous accompagnent pour choisir la meilleure alimentation pour vos animaux.</p>
                    <a href="contact.php" class="btn btn-light btn-sm mt-2">Contactez-nous</a>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Conseils personnalisés</h5>
                    <p class="card-text">Obtenez un accompagnement sur mesure pour vos besoins en alimentation animale.</p>
                </div>
            </div>
        </div>

        <!-- Service 3: Support client -->
        <div class="col-md-4">
            <div class="card service-card">
                <img src="images/images (1).jpeg" alt="Support client">
                <div class="service-overlay">
                    <i class="fas fa-headset"></i>
                    <p>Assistance disponible pour répondre à toutes vos questions et résoudre vos problèmes rapidement.</p>
                    <a href="contact.php" class="btn btn-light btn-sm mt-2">Contactez-nous</a>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Support client</h5>
                    <p class="card-text">Une équipe disponible pour vous aider à tout moment.</p>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- FOOTER -->
<?php
 include "./include/footer.php";
?>
<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>