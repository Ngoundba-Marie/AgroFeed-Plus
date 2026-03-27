<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Provenderie Store</title>
<link rel="icon" href="images/8cabdeb4-36bc-4e18-a1aa-64eb96bfdfc3.png" type="image/x-icon">
<link href="bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background: linear-gradient(rgba(255, 255, 255, 0.21), rgba(255,255,255,0.7)),
                url('images/1302e4dc-38b6-4be7-8559-ca020a2a13ba.png') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Arial', sans-serif;
    margin: 0;
    color: #111;
  }

  /* Navbar */
  .navbar-brand img { height: 50px; width: auto; margin-right: 10px; }
  .btn-warning, .btn-primary { font-weight: 500; transition: transform 0.2s; }
  .btn-warning:hover, .btn-primary:hover { transform: scale(1.05); }

  /* Hero */
  .hero { padding: 80px 0; text-align: center; }
  .hero h1 { font-weight: 700; font-size: 2.5rem; }
  .hero p { font-size: 1.25rem; margin-top: 20px; }
  .hero .btn-hero { margin-top: 20px; }

  /* Carousel */
  .carousel-inner img { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); }

  /* Section title */
  .section-title { margin: 40px 0 20px; font-weight: 600; text-align: center; }

  /* Product cards */
  .card { border-radius: 15px; transition: transform 0.3s, box-shadow 0.3s; }
  .card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.3); }
  .card img { border-radius: 15px; height: 200px; object-fit: cover; }

  /* About section */
  .about-img { border-radius: 15px; box-shadow: 0 6px 20px rgba(0,0,0,0.2); }

  /* Footer */
  footer { padding: 20px 0; background: linear-gradient(to right, #155724, #28a745); color: white; text-align: center; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
      <img src="images/file_000000000e287243aa57f163046b1f0d.png" alt="Logo Provenderie">
      AgroFeed Plus
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item me-2"><a class="nav-link active" href="#">Accueil</a></li>
        <li class="nav-item me-2"><a href="formulaire.php" class="btn btn-warning">Se connecter</a></li>
        <li class="nav-item me-2"><a href="inscription.php" class="btn btn-warning">S`inscrire</a></li>
      
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <h1>Bienvenue sur AgroFeed Plus </h1>
    <p class="lead mt-3">Votre boutique proche de vous pour les meilleurs produits pour animaux</p>
    <a href="#products" class="btn btn-success btn-hero">Voir nos produits</a>
  </div>
</section>

<!-- Carousel -->
<div id="carouselExampleIndicators" class="carousel slide container mt-5" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
  </div>
  <div class="carousel-inner rounded shadow">
    <div class="carousel-item active">
      <img src="images/Feed_20in_20feeder.webp" class="d-block w-100" alt="Aliments pour poules">
    </div>
    <div class="carousel-item">
      <img src="2.jpg" class="d-block w-100" alt="Produits pour animaux">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- About Section -->
<section class="container mt-5">
  <div class="row align-items-center">
    <div class="col-lg-6">
      <h2 class="section-title">Pourquoi nous choisir ?</h2>
      <p>
        Nous proposons les meilleurs aliments pour toutes sortes d'animaux : lapins, poules, vaches, porcs...
        Tous nos produits sont issus de la société BELGOCAM pour garantir santé et qualité.
        Offrez à vos animaux une croissance saine et durable ! 🐔🐮🐇🦃
      </p>
    </div>
    <div class="col-lg-6">
      <img src="2.jpg" class="img-fluid about-img" alt="Nos produits">
    </div>
  </div>
</section>

<!-- Products Section -->
<section id="products" class="container mt-5">
  <h2 class="section-title">Nos Produits</h2>
  <div class="row g-4 mt-3">
    <div class="col-md-4">
      <div class="card product-card shadow">
        <img src="images/chicken-feed.webp" class="card-img-top" alt="Produit 1">
        <div class="card-body"> 
          <h5 class="card-title">Aliment poules</h5>
          <p class="card-text">Pour poules pondeuses et poulets de chair, nutritif et équilibré.</p>
        </div>
      </div>
    </div>
    <div class="col-md- 4">
      <div class="card product-card shadow">
        <img src="images/0503350_image_001_0b0997c48dfc1ca457f40aa.webp" class="card-img-top" alt="Produit 2">
        <div class="card-body">
          <h5 class="card-title">Aliment lapins</h5>
          <p class="card-text">Nutrition complète pour vos lapins pour une croissance optimale.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card product-card shadow">
        <img src="images/446743.jpg" class="card-img-top" alt="Produit 3">
        <div class="card-body">
          <h5 class="card-title">Aliment bovins</h5>
          <p class="card-text">Pour vaches et veaux, garantissant santé et productivité maximale.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card product-card shadow">
        <img src="images/675f466e-97f5-4ece-9b5d-0b3320ce27ef.png" class="card-img-top" alt="Produit 4">
        <div class="card-body">
          <h5 class="card-title">Aliment porc</h5>
          <p class="card-text">Pour porcs et porceaux, garantissant santé, croissance et productivité maximale.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card product-card shadow">
        <img src="images/images.jpg" class="card-img-top" alt="Produit 5">
        <div class="card-body">
          <h5 class="card-title">Aliment pour chat</h5>
          <p class="card-text">Pour chats et félins domestiques, favorisant une croissance saine et rapide.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  &copy; 2026 Provenderie Store | Tous droits réservés
</footer>

<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>