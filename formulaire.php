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

                // ✅ STOCKAGE SESSION
                $_SESSION['user_id'] = $user['id_utilisateur'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role'] = $user['role']; // 🔥 IMPORTANT

                // REDIRECTION SELON RÔLE
                if ($user['role'] === 'admin') {
                    // Admin → d'abord formulaire.php pour vérification ou login si besoin
                    header("Location: https://provenderie/gestion/gestion_site.php");
                    exit();
                } else {
                    // Client connecté → flag pour le modal
                    $_SESSION['just_connected'] = true;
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
  <title>Connexion</title>
  <link href="bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">AgroFeed Plus</a>
    <button class="btn btn-outline-light ms-auto" onclick="window.location.href='accueil.php'">Accueil</button>
  </div>
</nav>

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 shadow" style="width: 400px;">
    
    <h2 class="text-center mb-4">Connexion</h2>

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

      <div class="d-grid">
        <button type="submit" name="connexion" class="btn btn-success">Connexion</button>
      </div>

      <div class="text-center mt-3">
        <a href="mot_de_passe_oublier.php" class="btn btn-link text-success text-decoration-none">Mot de passe oublié ?</a>
      </div>
    </form>

  </div>
</div>

</body>
</html>