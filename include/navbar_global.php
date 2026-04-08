<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <title>Document</title>
</head>
<body>
    
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
      <img src="images/file_000000000e287243aa57f163046b1f0d.png" alt="Logo Provenderie" style="height: 50px; width:auto;">
      AgroFeed Plus
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item me-2"><a class="nav-link active" href="accueil.php">Accueil</a></li>
        <li class="nav-item me-2"><a class="nav-link" href="A_propos.php">A propos</a></li>
        <li class="nav-item me-2"><a class="nav-link" href="services.php">Services</a></li>
        <li class="nav-item me-2"><a class="nav-link" href="produit.php">Produits</a></li>
        <li claa="nav-item me-2"><a class="nav-link" href="contact.php">Contact</a></li>
        <li claa="nav-item me-2"><a class="nav-link" href="aide.php">Aide</a></li>
        <?php $connected = $connected ?? false; ?>
        <li class="nav-item me-2">
        <?php if ($connected): ?>
        <span class="text-white me-3">🟢Vous êtes connecté</span>
        <a href="deconnexion.php" class="btn btn-danger">Déconnexion</a>
        <?php else: ?>
        <a href="formulaire.php" class="btn btn-outline-light me-2">Se connecter</a>
        <a href="inscription.php" class="btn btn-light">S'inscrire</a>
    <?php endif; ?>
</li>
      </ul>
    </div>
  </div>
</nav>
    
</body>
</html>