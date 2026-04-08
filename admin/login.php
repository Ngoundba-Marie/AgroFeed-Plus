<?php
session_start();
require_once __DIR__ . '/../config/connexion.php';

$message = "";

// 🔐 Redirection si admin déjà connecté
if (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin') {
   header("Location: ../gestion/gestion_site.php");
    exit();
}

// 🔄 Traitement formulaire
if (isset($_POST['connexion'])) {

    $email = trim($_POST['email'] ?? '');
    $mot_passe = $_POST['mot_passe'] ?? '';

    if ($email && $mot_passe) {

        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $user['role'] === 'admin') {

            if (password_verify($mot_passe, $user['mot_passe'])) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id_utilisateur'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

              header("Location: ../gestion/gestion_site.php");
                exit();

            } else {
                $message = "❌ Mot de passe incorrect";
            }

        } else {
            $message = "❌ Accès refusé : admin uniquement";
        }

    } else {
        $message = "❌ Tous les champs sont obligatoires";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion Admin - Provenderie</title>

<!-- ✅ Bootstrap LOCAL -->
<link href="../bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #d4edda, #f8f9fa);
}

/* NAVBAR */
.navbar {
    background-color: #198754;
    padding: 10px 0;
}
.navbar-brand {
    font-weight: bold;
    font-size: 1.4rem;
}

/* LOGIN */
.login-container {
    min-height: calc(100vh - 70px);
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-card {
    background: #fff;
    border-radius: 20px;
    padding: 40px;
    width: 100%;
    max-width: 400px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    animation: fadeIn 0.6s ease;
}

.login-card img {
    width: 90px;
    display: block;
    margin: 0 auto 15px;
}

.login-card h2 {
    text-align: center;
    color: #198754;
    margin-bottom: 25px;
}

.form-control {
    border-radius: 12px;
}
.form-control:focus {
    border-color: #198754;
    box-shadow: 0 0 8px rgba(25,135,84,0.4);
}

.btn-success {
    border-radius: 12px;
    font-weight: 600;
}

.alert {
    border-radius: 12px;
}

/* ANIMATION */
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
</style>
</head>

<body>

<!-- ✅ NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">

    <a class="navbar-brand" href="#">🌿 PROVENDERIE</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navAdmin">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navAdmin">
      <div class="ms-auto">
        <a href="../accueil.php" class="btn btn-outline-light">Accueil</a>
      </div>
    </div>

  </div>
</nav>

<!-- LOGIN -->
<div class="login-container">
  <div class="login-card">

    <!-- LOGO -->
    <img src="../images/8cabdeb4-36bc-4e18-a1aa-64eb96bfdfc3.png" alt="Logo">

    <h2>🔐 Connexion Admin</h2>

    <!-- MESSAGE -->
    <?php if ($message): ?>
      <div class="alert alert-danger text-center">
        <?= htmlspecialchars($message) ?>
      </div>
    <?php endif; ?>

    <!-- FORM -->
    <form method="POST">

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="admin@provenderie.com" required autofocus>
      </div>

      <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <input type="password" name="mot_passe" class="form-control" placeholder="********" required>
      </div>

      <div class="d-grid mt-3">
        <button type="submit" name="connexion" class="btn btn-success">
            🚀 Se connecter
        </button>
      </div>

    </form>

  </div>
</div>

<!-- ✅ JS Bootstrap LOCAL -->
<script src="../bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>