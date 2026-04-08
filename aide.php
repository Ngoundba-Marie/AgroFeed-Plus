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
<title>AgroFeed Plus - Aide</title>
<link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* ===== BODY ===== */
body {
    background-color: #f0fdf4;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding-top: 80px; /* navbar fixe */
    color: #212529;
    line-height: 1.7;
}

/* ===== NAVBAR ===== */
.navbar-nav {
    margin: 0 auto;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
}
.nav-item { margin: 0 10px; }
.nav-link { font-weight: 500; transition: 0.3s; }
.nav-link:hover { color: #ffc107; }
.navbar-brand { font-weight: 700; font-size: 1.6rem; }
.navbar {
    backdrop-filter: blur(12px);
    background-color: rgba(25,135,84,0.95) !important;
}
.navbar-brand { font-weight: 700; font-size: 1.5rem; }

/* ===== HEADINGS ===== */
h2 { color: #198754; font-weight: 700; margin-bottom: 40px; }

/* ===== FAQ SECTION ===== */
.faq-section {
    margin: 40px auto;
    max-width: 900px;
}
.accordion-button {
    background-color: #d1f5e3;
    color: #198754;
    font-weight: 500;
}
.accordion-button:not(.collapsed) {
    background-color: #198754;
    color: white;
}
.accordion-item {
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 15px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.05);
}

/* ===== CONTACT CARD ===== */
.contact-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    margin-top: 40px;
    transition: transform 0.3s, box-shadow 0.3s;
}
.contact-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 30px rgba(0,0,0,0.12);
}
.contact-card h4 { color: #198754; margin-bottom: 20px; }
.contact-card i { color: #198754; margin-right: 10px; }

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .faq-section { padding: 0 15px; }
    .contact-card { padding: 25px; }
}
/* Icônes flottantes des réseaux sociaux */
.social-floating {
    position: fixed;
    bottom: 20px;
    right: 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    z-index: 1000;
}

.social-floating a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 50px;
    height: 50px;
    background-color: #228719ff; /* couleur verte PROVENDERIE */
    color: #fff;
    border-radius: 50%;
    text-decoration: none;
    transition: all 0.3s;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.social-floating a:hover {
    transform: translateY(-5px);
    background-color: #14532d; /* version plus foncée au hover */
}
</style>
</head>
<body>
        <!-- Icônes flottantes des réseaux sociaux -->
<div class="social-floating">
    <a href="https://www.facebook.com" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
    <a href="https://www.instagram.com" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
    <a href="https://wa.me/237689453491" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
</div>



<!-- SECTION FAQ -->
<div class="container faq-section">
    <h2 class="text-center">Faire aux questions (FAQ)</h2>
    <p class="text-center mb-4">Trouvez rapidement les réponses à vos questions ou contactez-nous pour un support personnalisé.</p>

    <div class="accordion" id="faqAccordion">

        <div class="accordion-item">
            <h2 class="accordion-header" id="faq1">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                    Comment passer une commande sur AgroFeed Plus ?
                </button>
            </h2>
            <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Pour passer une commande, allez dans la section "Nos produits", choisissez vos articles, ajoutez-les au panier et suivez les instructions pour finaliser votre achat. Vous recevrez un email de confirmation et un suivi de livraison.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="faq2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                    Quels modes de paiement sont acceptés ?
                </button>
            </h2>
            <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Nous acceptons le paiement à la livraison en espèces, ainsi que les paiements sécurisés par Mobile Money et cartes bancaires via notre plateforme.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="faq3">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                    Quels sont les délais de livraison ?
                </button>
            </h2>
            <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Les délais varient selon la localisation, généralement entre 24 et 72 heures pour les zones principales. Un suivi de livraison est envoyé par SMS ou email.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="faq4">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                    Puis-je obtenir des conseils nutritionnels pour mes animaux ?
                </button>
            </h2>
            <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Oui ! Nos experts sont disponibles pour vous guider dans le choix des aliments adaptés à vos animaux. Contactez-nous via la page "Contact" ou WhatsApp.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="faq5">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5">
                    Puis-je modifier ou annuler ma commande ?
                </button>
            </h2>
            <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Les modifications ou annulations sont possibles dans l’heure suivant la validation de la commande. Contactez notre service client immédiatement pour assistance.
                </div>
            </div>
        </div>

    </div>

    <!-- CONTACT RAPIDE -->
    <div class="contact-card">
        <h4>Besoin d'aide supplémentaire ?</h4>
        <p>Notre équipe est prête à vous assister rapidement :</p>
        <p><i class="fas fa-phone"></i> Téléphone : +237 689 453 491</p>
        <p><i class="fas fa-envelope"></i> Email : <a href="mailto:provenderieStore@gmail.com">agrofeedplus@gmail.com</a></p>
        <p><i class="fab fa-whatsapp"></i> WhatsApp : <a href="https://wa.me/237689453491" target="_blank">Envoyez un message</a></p>
    </div>
</div>

<!-- FOOTER -->
<?php
 include "./include/footer.php";
?>


<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>