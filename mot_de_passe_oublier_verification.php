<?php
session_start();

// Vérifie que l'utilisateur a bien demandé le code avant d'accéder à cette page
if(!isset($_SESSION['reset_code'])){
    header("Location: mot_de_passe_oublier.php");
    exit();
}

$message = "";

if(isset($_POST['verifier'])){
    $code = $_POST['code'];

    if($code == $_SESSION['reset_code']){
        header("Location: nouveau_mot_de_passe.php");
        exit();
    } else {
        $message = "Code incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Vérification du code</title>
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
    <h3 class="text-center text-success mb-3">🔐 Vérification du code</h3>

    <form method="POST">
 <div class="mb-3">
            <label class="form-label">Code reçu par email</label>
            <input type="text" name="code" class="form-control" placeholder="Entrer le code" required>
        </div>

        <button type="submit" name="verifier" class="btn btn-success w-100">
            Valider
        </button>


         <!-- Compte à rebours sous le bouton -->
        <div id="countdown">Code expire dans 04:30</div>

        <!-- Lien pour renvoyer le code -->
        <a href="#" id="renvoyer" class="renvoyer">🔄 Renvoyer le code</a>
    </form>

    <?php if($message): ?>
        <div class="alert alert-danger mt-3 text-center"><?php echo $message; ?></div>
    <?php endif; ?>
</div>

<script>
const codeExpire = <?php echo $code_expire; ?>;
let timeLeft = <?php echo max(0, $code_expire - (time() - $_SESSION['code_start_time'])); ?>;
const countdownElement = document.getElementById('countdown');
const renvoyerLink = document.getElementById('renvoyer');
const verifierButton = document.querySelector('form button[name="verifier"]');
let timer;

// Fonction pour mettre à jour le compte à rebours
function updateCountdown() {
    let minutes = Math.floor(timeLeft / 60);
    let seconds = timeLeft % 60;
    minutes = minutes < 10 ? '0'+minutes : minutes;
    seconds = seconds < 10 ? '0'+seconds : seconds;
    countdownElement.textContent = `Code expire dans ${minutes}:${seconds}`;

    if(timeLeft <= 0){
        clearInterval(timer);
        countdownElement.textContent = "Le code a expiré !";
        verifierButton.disabled = true;
        renvoyerLink.classList.add('active');
    }

    timeLeft--;
}

// Démarre le timer
function startTimer(){
    clearInterval(timer);
    updateCountdown(); // affichage immédiat
    timer = setInterval(updateCountdown, 1000);
}

// Action du lien “Renvoyer le code”
renvoyerLink.addEventListener('click', function(e){
    e.preventDefault();
    if(!renvoyerLink.classList.contains('active')) return;

    // Appel Ajax pour générer un nouveau code côté serveur
    fetch('?action=renvoyer')
        .then(response => response.json())
        .then(data => {
            if(data.status === 'ok'){
                alert(data.message);
                // Réinitialiser le timer
                timeLeft = codeExpire;
                verifierButton.disabled = false;
                renvoyerLink.classList.remove('active');
                startTimer();
            } else {
                alert('Erreur lors de la génération du code !');
            }
        })
        .catch(err => alert('Erreur AJAX : ' + err));
});

// Lancement initial du timer
startTimer();
</script>

</body>
</html>
    </form>

    <?php if($message): ?>
        <div class="alert alert-danger mt-3 text-center">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
```
