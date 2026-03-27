<?php
session_start();

if(!isset($_SESSION['reset_email'])){
    header("Location: mot_de_passe_oublier.php");
    exit();
}

require 'config/connexion.php';

$message = "";

if(isset($_POST['changer'])){
    $mot_passe = password_hash($_POST['mot_passe'], PASSWORD_DEFAULT);
    $email = $_SESSION['reset_email'];

    $stmt = $pdo->prepare("UPDATE utilisateur SET mot_passe=? WHERE email=?");
    $stmt->execute([$mot_passe, $email]);

    session_destroy();

    // Redirection vers la page de connexion après succès
    header("Location: formulaire.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Nouveau mot de passe</title>
<link href="bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(to right, #28a745, #155724);
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}
.card{
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}
</style>
</head>

<body>

<div class="card p-4" style="width: 400px;">
    <h3 class="text-center mb-3 text-success">🔐 Nouveau mot de passe</h3>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Nouveau mot de passe</label>
            <input type="password" name="mot_passe" class="form-control" placeholder="Entrer votre nouveau mot de passe" required>
        </div>

        <button type="submit" name="changer" class="btn btn-success w-100">
            Changer le mot de passe
        </button>

    </form>

    <?php if($message): ?>
        <div class="alert alert-success mt-3 text-center">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>