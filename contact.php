<?php
session_start();
$connected = isset($_SESSION['user_id']); // utilisateur connecté

include "./include/navbar_global.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact</title>

<link href="bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

/* ===== DESIGN GENERAL ===== */
body {
    background: #f5f7fa;
    font-family: Arial, sans-serif;
}

/* ===== CARTE FORMULAIRE ===== */
.section-box {
    background: #fff;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.section-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 18px 28px rgba(0,0,0,0.12);
}

/* ===== CARTE INFOS ===== */
.info-card {
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 20px;
    background: #f8f9fa;
    text-decoration: none;
    color: #212529;
    display: block;
    transition: 0.3s;
}

.info-card:hover {
    transform: translateX(8px);
    background: #d1e7dd;
}

/* ===== INPUT ===== */
input, textarea {
    border-radius: 12px;
    padding: 12px;
    border: 1px solid #ced4da;
    transition: 0.3s;
}

input:focus, textarea:focus {
    border-color: #28a745;
    box-shadow: 0 0 5px rgba(40,167,69,0.3);
}

/* ===== BOUTON ===== */
.btn-send {
    background: #25D366;
    color: white;
    border: none;
    padding: 12px;
    border-radius: 12px;
    font-weight: bold;
    width: 100%;
    transition: 0.3s;
}

.btn-send:hover {
    background: #1ebe5d;
    transform: scale(1.03);
}

/* ===== RESEAUX FLOTTANTS ===== */
.floating-social {
    position: fixed;
    right: 20px;
    bottom: 20px;
    display: flex;
    flex-direction: column;
    gap: 15px;
    z-index: 999;
}

.floating-social a {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    transition: 0.3s;
}

.whatsapp { background: #25D366; }
.facebook { background: #1877F2; }
.instagram { background: #E4405F; }

.floating-social a:hover {
    transform: scale(1.1);
}

/* ===== MAP ===== */
iframe {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

</style>
</head>

<body>

<div class="container mt-5 pt-5">
    <div class="row g-4">

        <!-- FORMULAIRE -->
        <div class="col-md-7">
            <div class="section-box">
                <h4 class="text-center mb-4">Laissez-nous un message</h4>

                <form onsubmit="envoyerWhatsapp(event)">
                    <input type="text" id="nom" class="form-control mb-3" placeholder="Nom" required>
                    <input type="email" id="email" class="form-control mb-3" placeholder="Email" required>
                    <input type="text" id="telephone" class="form-control mb-3" placeholder="Téléphone" required>
                    <textarea id="message" class="form-control mb-3" rows="5" placeholder="Message" required></textarea>

                    <button class="btn-send">Envoyer via WhatsApp</button>
                </form>

                <!-- CARTE AVEC POINT ROUGE -->
                <h5 class="mt-4 text-center">Notre localisation</h5>

                <div class="mt-3">
                    <iframe 
                        src="https://www.google.com/maps?q=5.4773,10.4176&hl=fr&z=17&output=embed"
                        width="100%" 
                        height="250" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>

                <!-- BOUTON ITINERAIRE -->
                <div class="text-center mt-3">
                    <a href="https://www.google.com/maps?q=5.4773,10.4176" target="_blank" class="btn btn-success">
                        📍 Voir l’itinéraire
                    </a>
                </div>

            </div>
        </div>

        <!-- COORDONNEES -->
        <div class="col-md-5">
            <div class="section-box">
                <h5 class="text-success mb-3">Nos coordonnées</h5>

                <a href="#" class="info-card">
                    📍 Adresse : Bafoussam, Cameroun derrière les Brasseries
                </a>

                <a href="mailto:agrofeedplus@gmail.com" class="info-card">
                    📧 Email : agrofeedplus@gmail.com
                </a>

                <a href="tel:+237693443135" class="info-card">
                    📞 Téléphone : +237 693443135 / 683921658
                </a>

                <div class="info-card">
                    🕒 Horaires :
                    <br>Lundi - Vendredi : 8h00 - 18h00
                    <br>Samedi : 08h00 - 14h00
                    <br>Dimanche : Fermé
                </div>

                <!-- Réseaux -->
                <div class="text-center mt-3">
                    <a href="https://facebook.com" target="_blank" class="me-3 text-primary fs-4">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="https://instagram.com" target="_blank" class="me-3 text-danger fs-4">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://wa.me/237693443135" target="_blank" class="text-success fs-4">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- BOUTONS FLOTTANTS -->
<div class="floating-social">
    <a href="https://wa.me/237693443135" target="_blank" class="whatsapp">
        <i class="fab fa-whatsapp"></i>
    </a>
    <a href="https://facebook.com" target="_blank" class="facebook">
        <i class="fab fa-facebook-f"></i>
    </a>
    <a href="https://instagram.com" target="_blank" class="instagram">
        <i class="fab fa-instagram"></i>
    </a>
</div>

<!-- SCRIPT WHATSAPP -->
<script>
function envoyerWhatsapp(e) {
    e.preventDefault();

    let nom = document.getElementById("nom").value;
    let email = document.getElementById("email").value;
    let tel = document.getElementById("telephone").value;
    let msg = document.getElementById("message").value;

    let texte = `Nom: ${nom}%0AEmail: ${email}%0ATéléphone: ${tel}%0AMessage: ${msg}`;

    window.open(`https://wa.me/237693443135?text=${texte}`, "_blank");
}
</script>

<?php
 include "./include/footer.php";
?>

<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>