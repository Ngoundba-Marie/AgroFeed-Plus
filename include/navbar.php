<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROVENDERIE</title>
    <link rel="stylesheet" href="../bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="icon" href="images/8cabdeb4-36bc-4e18-a1aa-64eb96bfdfc3.png" type="image/x-icon">
    <style>
        .navbar-nav { align-items: center; }
        /* Réduit l'espace par défaut des liens pour mieux contrôler avec les marges */
        .nav-item .nav-link { padding-left: 0.3rem !important; padding-right: 0.3rem !important; }
        
        /* Style pour agrandir tous les boutons de la navbar */
        .navbar .btn {
            font-weight: 600; /* Texte un peu plus gras */
            padding: 0.5rem 1rem; /* Plus d'espace interne pour grossir le bouton */
            border-radius: 8px; /* Bords légèrement arrondis pour le design */
        }
    </style>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container">
    
    <a class="navbar-brand fw-bold me-4" href="#">AgroFeed Plus</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="../client/liste_client.php">
            <button class="btn btn-light">client</button>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../produit/liste_produit.php">
            <button class="btn btn-light">produit</button>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../commande/liste_commande.php">
            <button class="btn btn-light">Commande</button>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../vente/liste_vente.php">
            <button class="btn btn-light">vente</button>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../gestion/gestion_site.php">
            <button class="btn btn-primary">gestion du site</button>
          </a>
        </li>

        <li class="nav-item ms-4">
          <a class="nav-link" href="../accueil.php">
            <button class="btn btn-warning fw-bold text-dark">
              <i class="bi bi-shop"></i> Aller vers site
            </button>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="../deconnexion.php">
            <button class="btn btn-outline-light">Deconnexion</button>
          </a>
        </li>
      </ul>
    </div>

  </div>
</nav>

<script src="../bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>