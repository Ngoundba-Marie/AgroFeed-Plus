<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Footer Moderne</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome pour les icônes sociales -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    footer {
      background-color: #3a3aa7ff;
      color: #fff;
      padding: 60px 0 20px 0;
      font-family: 'Segoe UI', sans-serif;
    }
    footer a {
      text-decoration: none;
      color: #ffc107;
      transition: 0.3s;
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
      font-size: 0.9rem;
      line-height: 1.5;
    }
    footer .footer-logo {
      width: 60px;
      height: auto;
      margin-right: 10px;
    }
    footer ul.social li {
      display: inline-block;
      margin-right: 15px;
    }
    footer ul.social li a {
      font-size: 1.25rem;
    }
    @media (max-width: 767px) {
      footer .text-md-start { text-align: center !important; }
      footer ul.social { justify-content: center; padding-left: 0; }
      footer ul.social li { margin: 0 10px; }
    }
  </style>
</head>
<body>

<!-- Footer -->
<footer>
  <div class="container">
    <div class="row">

      <!-- Logo & Description -->
      <div class="col-md-4 mb-4 text-md-start text-center">
        <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-3">
          <img src="images/file_000000000e287243aa57f163046b1f0d.png" alt="AgroFeed Plus Logo" class="footer-logo">
          <span class="h5 mb-0">AgroFeed Plus</span>
        </div>
        <p>
          Votre fournisseur d’aliments pour animaux avec conseils personnalisés et livraison rapide.
        </p>
      </div>

      <!-- Navigation -->
      <div class="col-md-4 mb-4 text-md-start text-center">
        <h5>Navigation</h5>
        <ul class="list-unstyled">
          <li><a href="accueil.php">Accueil</a></li>
          <li><a href="#products">Nos produits</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="contact.php">Contact</a></li>
          <li><a href="a_propos.php">À propos</a></li>
          <li><a href="aide.php">Aide</a></li>
          <li><a href="formulaire.php" class="btn btn-warning btn-sm mt-2">Se connecter</a></li>
        </ul>
      </div>

      <!-- Réseaux sociaux -->
      <div class="col-md-4 mb-4 text-md-start text-center">
        <h5>Suivez-nous</h5>
        <ul class="list-unstyled d-flex social mt-2 justify-content-md-start justify-content-center">
          <li><a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
          <li><a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i></a></li>
          <li><a href="https://wa.me/237689453491" target="_blank"><i class="fab fa-whatsapp"></i></a></li>
        </ul>
        <p class="mt-3 small">&copy; 2026 AgroFeed Plus. Tous droits réservés.</p>
      </div>

    </div>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>