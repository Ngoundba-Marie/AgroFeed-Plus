<?php
// Connexion base de données
require_once __DIR__ . '/config/connexion.php';

$message = "";

if (isset($_POST['inscrire'])) {

    // Sécurisation des données
    $nom = htmlspecialchars(trim($_POST['nom']));
    $email = htmlspecialchars(trim($_POST['email']));
    $mot_passe = !empty($_POST['mot_passe']) ? $_POST['mot_passe'] : "123456"; // mot de passe par défaut

    // Hasher le mot de passe pour plus de sécurité
    $mot_passe_hash = password_hash($mot_passe, PASSWORD_DEFAULT);

    // Vérifier si email existe déjà
    $check = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $message = "❌ Email déjà utilisé";
    } else {
        // Insertion du mot de passe hashé
        $sql = $pdo->prepare("INSERT INTO utilisateur (nom, email, mot_passe) VALUES (?, ?, ?)");
        $sql->execute([$nom, $email, $mot_passe_hash]);

        $message = "✅ Inscription réussie. Mot de passe : <strong>$mot_passe</strong>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription</title>
  <link href="bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
  <script>
    // Fonction pour afficher/cacher le mot de passe
    function togglePassword() {
        const passField = document.getElementById('mot_passe');
        const passToggle = document.getElementById('togglePass');
        if (passField.type === "password") {
            passField.type = "text";
            passToggle.textContent = "Cacher";
        } else {
            passField.type = "password";
            passToggle.textContent = "Voir";
        }
    }
  </script>
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">PROVENDERIE STORE</a>
    <button class="btn btn-outline-light ms-auto" onclick="window.location.href='accueil.php'">Accueil</button>
  </div>
</nav>

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow p-4" style="width: 400px;">

    <h3 class="text-center mb-4">Inscription</h3>

    <!-- Message -->
    <?php if ($message != "") { ?>
      <div class="alert alert-info text-center">
        <?php echo $message; ?>
      </div>
    <?php } ?>

    <!-- Formulaire -->
    <form method="POST">
      <input type="text" name="nom" class="form-control mb-3" placeholder="Nom" required>
      <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

      <div class="input-group mb-3">
        <input type="password" id="mot_passe" name="mot_passe" class="form-control" placeholder="Mot de passe (par défaut: 123456)">
        <button type="button" class="btn btn-outline-secondary" id="togglePass" onclick="togglePassword()">Voir</button>
      </div>

      <button type="submit" name="inscrire" class="btn btn-primary w-100">
        S'inscrire
      </button>
    </form>
  </div>
</div>

</body>
</html>