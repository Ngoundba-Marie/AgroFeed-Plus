
<?php
session_start();
require 'config/connexion.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$message = "";

if(isset($_POST['envoyer_code'])){
    $email = $_POST['email'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email=?");
    $stmt->execute([$email]);

    if($stmt->rowCount() > 0){

        $code = rand(100000, 999999);

        $_SESSION['reset_code'] = $code;
        $_SESSION['reset_email'] = $email;

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'marienoelngoundba@gmail.com';
            $mail->Password = 'cvptrjvfebiqgbxx';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('marienoelngoundba@gmail.com', 'AgroFeed Plus                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          ');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Code de reinitialisation';
            $mail->Body = "Votre code de verification est : <b>$code</b>";

            $mail->send();

            header("Location: mot_de_passe_oublier_verification.php");
            exit();

        } catch (Exception $e) {
            $message = "Erreur envoi mail";
        }

    } else {
        $message = "Email introuvable";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mot de passe oublié</title>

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
    <h3 class="text-center text-success mb-3">🔑 Mot de passe oublié</h3>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Adresse email</label>
            <input type="email" name="email" class="form-control" placeholder="Entrer votre email" required>
        </div>

        <button type="submit" name="envoyer_code" class="btn btn-success w-100">
            Envoyer le code
        </button>

    </form>

    <?php if($message): ?>
        <div class="alert alert-danger mt-3 text-center">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
`
