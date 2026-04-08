<?php
session_start();
$connected = isset($_SESSION['user_id']);
$just_connected = isset($_SESSION['just_connected']);


include "./include/navbar_global.php";
?>


<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AgroFeed Plus</title>
<link href="bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<style>
/* ===== Global ===== */
body {
    font-family: 'Montserrat', sans-serif;
    background-color: #f6f9f7;
    color: #222;
    padding-top: 90px; /* navbar */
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
a { text-decoration: none; }
h2.section-title { color: #198754; }

/* ===== Navbar ===== */
.navbar {
    backdrop-filter: blur(12px);
    background-color: rgba(25,135,84,0.95) !important;
}
.navbar-brand { font-weight: 700; font-size: 1.5rem; }

/* ===== Hero ===== */
.hero {
    padding: 120px 20px;
    background: linear-gradient(135deg, #28a745, #198754);
    color: #fff;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.hero h1 {
    font-weight: 700;
    font-size: 3.5rem;
    margin-bottom: 20px;
}
.hero p { font-size: 1.25rem; margin-bottom: 35px; line-height: 1.6; }
.hero a.btn { font-size: 1.2rem; padding: 14px 30px; font-weight: 600; }

/* ===== Carousel ===== */
.carousel-inner img {
    border-radius: 20px;
    max-height: 450px;
    object-fit: cover;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}
.carousel-control-prev-icon,
.carousel-control-next-icon {
    background-color: rgba(0,0,0,0.5);
    border-radius: 50%;
}

/* ===== About / Sections ===== */
.section-title {
    font-weight: 700;
    margin: 60px 0 40px;
    text-align: center;
}
.card {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.35s ease;
}
.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.25);
}
.card img { height: 220px; object-fit: cover; }
.about-img {
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    transition: transform 0.3s ease;
}
.about-img:hover { transform: scale(1.05); }

/* ===== Partners ===== */
.partners {
    background: #e9f5ee;
    padding: 50px 0;
}
.partner-logos {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 60px;
    overflow: hidden;
    animation: scrollPartners 30s linear infinite;
}
.partner-logos img {
    height: 60px;
    filter: grayscale(40%);
    transition: all 0.3s ease;
}
.partner-logos img:hover { filter: grayscale(0); transform: scale(1.15); }
@keyframes scrollPartners {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

/* ===== Footer ===== */
footer {
  background-color: #0d140eff;
  color: #fff;
  padding-top: 50px;
  padding-bottom: 20px;
}
footer a {
  text-decoration: none;
  color: #ffc107;
}
footer a:hover {
  text-decoration: underline;
  color: #fd7e14;
}
footer h5 {
  font-weight: 700;
  margin-bottom: 20px;
}
footer p {
  font-size: 0.875rem;
}
/* Footer logo */
footer .footer-logo {
    width: 60px;       /* Taille plus raisonnable */
    height: auto;      /* Garde les proportions */
    margin-right: 10px;
}


/* ===== Floating Buttons ===== */
.float-btn {
    position: fixed;
    bottom: 20px;
    z-index: 1000;
    transition: all 0.3s ease;
}
.float-btn:hover { transform: scale(1.1); }
.whatsapp-float { right: 20px; }
.facebook-float { right: 100px; }
.instagram-float { right: 180px; }

/* ===== Responsive ===== */
@media (max-width: 992px) {
    .hero h1 { font-size: 2.5rem; }
    .hero p { font-size: 1rem; }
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

<!-- Hero -->
<section class="hero">
  <div class="container">
    <h1>Bienvenue chez AgroFeed Plus</h1>
    <p>Votre boutique de confiance pour des produits animaux de qualité. Nourrissez vos animaux avec le meilleur, pour leur santé et bien-être.</p>
    <a href="#products" class="btn btn-light text-success">Voir nos produits</a>
  </div>
</section>

<!-- Carousel -->
<div id="carouselExampleIndicators" class="carousel slide container mt-5" data-bs-ride="carousel">
  <div class="carousel-inner rounded shadow">
    <div class="carousel-item active">
      <img src="images/Feed_20in_20feeder.webp" class="d-block w-100" alt="Feed">
    </div>
    <div class="carousel-item">
      <img src="2.jpg" class="d-block w-100" alt="Animal Products">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- About -->
<section class="container mt-5">
  <div class="row align-items-center mb-5">
    <div class="col-lg-6">
      <h2 class="section-title">Pourquoi nous choisir ?</h2>
      <p>Nous offrons une gamme complète d’aliments pour animaux : poules, lapins, vaches, porcs et plus. Nos produits sont sélectionnés avec soin pour garantir qualité, sécurité et nutrition optimale. Nos partenaires, tels que BELGOCAM, assurent un approvisionnement fiable et de qualité.</p>
    </div>
    <div class="col-lg-6">
      <img src="2.jpg" class="img-fluid about-img" alt="Pourquoi choisir">
    </div>
  </div>

  <div class="row align-items-center mb-5 flex-lg-row-reverse">
    <div class="col-lg-6">
      <h2 class="section-title">Notre engagement qualité</h2>
      <p>Tous nos produits sont testés pour garantir sécurité et performance nutritionnelle. Nous fournissons des aliments adaptés à chaque type d’animal pour une croissance saine et durable. Nos clients bénéficient ainsi d’un service fiable et d’une expertise reconnue dans le domaine.</p>
    </div>
    <div class="col-lg-6">
      <img src="images/produit19.jpg" class="img-fluid about-img" alt="Qualité">
    </div>
  </div>
</section>

<!-- Products -->
<section id="products" class="container mt-5">
  <h2 class="section-title">Nos Produits</h2>
  <div class="row g-4 mt-3">
    <div class="col-md-4">
      <div class="card shadow">
        <img src="images/produit19.jpg" class="card-img-top" alt="Poules">
        <div class="card-body">
          <h5>Aliment poules</h5>
          <p>Pour poules pondeuses et poulets de chair, nutritif et équilibré.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow">
        <img src="images/produit16.jpg" class="card-img-top" alt="Lapins">
        <div class="card-body">
          <h5>Aliment lapins</h5>
          <p>Nutrition complète pour vos lapins pour une croissance optimale.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow">
        <img src="images/446743.jpg" class="card-img-top" alt="Bovins">
        <div class="card-body">
          <h5>Aliment bovins</h5>
          <p>Pour vaches et veaux, garantissant santé et productivité maximale.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Partners -->
<section class="partners mt-5">
  <h2 class="section-title">Nos Partenaires</h2>
  <div class="partner-logos">
    <img src="images/" alt="MTN">
    <img src="images/orange cameroun.png" alt="Orange">
    <img src="images/DCCPng.png" alt="Devcode">
    <img src="images/belgocam.jpg" alt="Belgocam">
    <img src="images/LOGO_ISAMET_originale.png" alt="Isamet">
    <!-- Repeat logos -->
    <img src="images/Sans titre.png" alt="MTN">
    <img src="images/orange cameroun.png" alt="Orange">
    <img src="images/DCCPng.png" alt="Devcode">
    <img src="images/belgocam.jpg" alt="Belgocam">
    <img src="images/LOGO_ISAMET_originale.png" alt="Isamet">
  </div>
</section>


<?php
 include "./include/footer.php";
?>


<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
<?php if ($just_connected): ?>
<!-- Modal -->
<div class="modal fade" id="welcomeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Bienvenue !</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        Heureux de vous revoir ! 😊
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
<script>
  var welcomeModal = new bootstrap.Modal(document.getElementById('welcomeModal'));
  welcomeModal.show();
</script>

<?php
// On supprime le flag pour ne plus afficher le modal à la prochaine visite
unset($_SESSION['just_connected']);
?>
<?php endif; ?>
</html>