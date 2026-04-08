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
<title>AgroFeed Plus - À propos</title>
<link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* ===== BODY ===== */
body {
    background-color: #f0fdf4;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #212529;
    padding-top: 80px; /* pour navbar fixe */
    line-height: 1.7;
}

/* ===== NAVBAR ===== */
.navbar-nav {
    margin: 0 auto;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
}
.nav-item { margin: 0 10px; }
.nav-link { font-weight: 500; transition: 0.3s; }
.nav-link:hover { color: #ffc107; }
.navbar-brand { font-weight: 700; font-size: 1.6rem; }
.navbar {
    backdrop-filter: blur(12px);
    background-color: rgba(25,135,84,0.95) !important;
}
.navbar-brand { font-weight: 700; font-size: 1.5rem; }

/* ===== HEADER ===== */
h2 { color: #198754; font-weight: 700; }
h5 { font-weight: 600; margin-top: 15px; }

/* ===== ABOUT SECTION ===== */
.about-section {
    background-color: #fff;
    padding: 50px 35px;
    border-radius: 20px;
    box-shadow: 0 12px 28px rgba(0,0,0,0.08);
    margin-bottom: 60px;
}
.about-section p {
    font-size: 1.15rem;
    text-align: justify;
    margin-bottom: 1.3rem;
}

/* ===== VALUE CARDS ===== */
.value-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    padding: 30px;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}
.value-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 30px rgba(0,0,0,0.12);
}
.value-card i {
    font-size: 40px;
    color: #198754;
    margin-bottom: 15px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .about-section { padding: 30px 20px; }
    .value-card { padding: 20px; }
}
</style>
</head>
<body>

<!-- NAVBAR -->

<!-- ABOUT SECTION -->
<div class="container about-section">
    <h2 class="text-center mb-5">À propos de agrofeedplus</h2>
    <p>
        Chez <strong>agrofeedplus</strong>, nous nous engageons à fournir des solutions nutritionnelles complètes pour vos animaux. 
        Notre assortiment comprend des aliments de qualité pour poules, lapins, bovins, porcs et canards, garantissant santé et croissance optimale.
    </p>
    <p>
        Notre vision est de devenir le partenaire incontournable des éleveurs et producteurs locaux, en offrant non seulement des produits mais aussi un accompagnement personnalisé pour améliorer le bien-être animal et la productivité.
    </p>
    <p>
        Nous croyons fermement que des animaux bien nourris créent des communautés prospères. Nos produits sont soigneusement sélectionnés pour allier qualité, sécurité et accessibilité, tout en respectant l'environnement.
    </p>
</div>

<!-- VALUE CARDS -->
<div class="container mb-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="value-card">
                <i class="fas fa-shipping-fast"></i>
                <h5>Livraison rapide</h5>
                <p>Des produits livrés directement à votre ferme, à temps et en parfait état.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="value-card">
                <i class="fas fa-user-check"></i>
                <h5>Conseils experts</h5>
                <p>Notre équipe de spécialistes vous accompagne pour choisir la meilleure alimentation adaptée à vos animaux.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="value-card">
                <i class="fas fa-headset"></i>
                <h5>Support client</h5>
                <p>Nous restons disponibles pour répondre à toutes vos questions et garantir votre satisfaction.</p>
            </div>
        </div>
    </div>
</div>


<!-- Footer -->
<footer>
<?php
 include "./include/footer.php";
?>


<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>