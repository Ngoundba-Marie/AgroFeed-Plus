<?php
require_once __DIR__ . '/config/connexion.php';
session_start();

$message = "";

// Si formulaire soumis
if (isset($_POST['connexion'])) {

    $email = trim($_POST['email'] ?? '');
    $mot_passe = $_POST['mot_passe'] ?? '';

    if (!empty($email) && !empty($mot_passe)) {

        // Récupérer l'utilisateur
        $sql = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
        $sql->execute([$email]);
        $user = $sql->fetch(PDO::FETCH_ASSOC);

        if ($user) {

            // Vérifier le mot de passe
            if (password_verify($mot_passe, $user['mot_passe'])) {

                // ✅ STOCKAGE SESSION COMPLET
                $_SESSION['user_id'] = $user['id_utilisateur'];
                $_SESSION['nom'] = $user['nom'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['just_connected'] = true;

                // REDIRECTION SELON RÔLE
                if ($user['role'] === 'admin') {
                    header("Location: accueil.php");
                    exit();
                } else {
                    header("Location: accueil.php");
                    exit();
                }

            } else {
                $message = "❌ Mot de passe incorrect";
            }

        } else {
            $message = "❌ Email introuvable";
        }

    } else {
        $message = "❌ Veuillez remplir tous les champs";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion - Provenderie Store</title>
  <link href="bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, rgba(40,167,69,0.1), rgba(25,135,84,0.1)), 
                    url('images/pngtree-animal-feed-maize-grit-bag-image_16342303.jpg') no-repeat center center fixed;
        background-size: cover;
        color: #111;
    }

    .navbar {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 999;
        backdrop-filter: blur(8px);
        background-color: rgba(40,167,69,0.9);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .navbar .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
    }
    .navbar .btn { transition: transform 0.2s ease; }
    .navbar .btn:hover { transform: scale(1.05); }

    .login-container {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding-top: 60px;
        padding-bottom: 60px;
    }
    .login-card {
        background: rgba(255,255,255,0.95);
        border-radius: 20px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        padding: 40px;
        width: 380px;
        animation: fadeInUp 0.8s ease-in-out;
    }
    .login-card img {
        display: block;
        margin: 0 auto 20px;
        width: 250px;
        height: 150px;
        object-fit: contain;
    }

    .login-card h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #198754;
        font-weight: 700;
    }

    .form-control { border-radius: 12px; padding: 10px; }
    .btn-success {
        border-radius: 12px;
        font-weight: 600;
        transition: transform 0.2s ease;
    }
    .btn-success:hover { transform: scale(1.05); }

    .alert { border-radius: 12px; font-size: 0.9rem; }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    footer {
        text-align: center;
        padding: 20px 0;
        color: white;
        background: linear-gradient(to right, #155724, #28a745);
        font-size: 0.95rem;
        margin-top: 30px;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">PROVENDERIE STORE</a>
    <button class="btn btn-outline-light ms-auto" onclick="window.location.href='accueil.php'">Accueil</button>
  </div>
</nav>

<!-- LOGIN FORM -->
<div class="login-container">
  <div class="login-card">
    <img src="images/8cabdeb4-36bc-4e18-a1aa-64eb96bfdfc3.png" alt="Logo Provenderie">
    <h2>Connexion</h2>

    <?php if ($message !== "") : ?>
      <div class="alert alert-danger text-center"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Mot de passe</label>
        <input type="password" name="mot_passe" class="form-control" required>
      </div>

      <div class="d-grid mb-2">
        <button type="submit" name="connexion" class="btn btn-success">Se connecter</button>
      </div>

      <div class="text-center">
        <a href="mot_de_passe_oublier.php" class="text-success text-decoration-none">Mot de passe oublié ?</a><br>
        <span class="mt-2">Vous n'avez pas de compte ? <a href="inscription.php" class="text-success text-decoration-none">S'inscrire</a></span>
      </div>
    </form>
  </div>
</div>

<!-- FOOTER -->
<footer>
  &copy; <?= date('Y') ?> Provenderie Store. Tous droits réservés.
</footer>

</body>
</html>