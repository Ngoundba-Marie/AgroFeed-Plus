<?php
session_start();
$connected = isset($_SESSION['user_id']); 
require_once "./config/connexion.php";

include "./include/navbar_global.php";

// Récupération des produits actifs
$stmt = $pdo->query("SELECT * FROM produit WHERE stock > 0 ORDER BY nom_produit ASC");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provenderie Store - Boutique</title>
    
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root { --primary-color: #198754; --accent-color: #ffc107; }
        body { font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f8f9fa; padding-top: 90px; }
        .navbar { backdrop-filter: blur(10px); background-color: rgba(25, 135, 84, 0.9) !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .product-card { border: none; border-radius: 20px; transition: all 0.3s ease; background: #fff; position: relative; }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .img-wrapper { position: relative; height: 220px; border-radius: 20px 20px 0 0; overflow: hidden; background: #f0f0f0; }
        .card-img-top { height: 100%; width: 100%; object-fit: cover; transition: transform 0.6s ease; }
        .badge-stock { position: absolute; top: 15px; left: 15px; border-radius: 30px; padding: 5px 12px; font-weight: 600; font-size: 0.75rem; z-index: 2; }
        .price-tag { color: var(--primary-color); font-size: 1.4rem; font-weight: 800; }
        #mini-cart { position: sticky; top: 110px; z-index: 1000; }
        .cart-container { border-radius: 20px; border: none; overflow: hidden; }
        .cart-header { background: var(--primary-color); color: white; border: none; padding: 1.2rem; }
        .quantity-input { border-radius: 10px 0 0 10px; border: 1px solid #ddd; text-align: center; font-weight: bold; }
        .commander-btn { border-radius: 0 10px 10px 0; font-weight: 600; }
        .empty-cart-msg { padding: 40px 20px; text-align: center; color: #adb5bd; }
        @media (max-width: 991px) { #mini-cart { position: relative; top: 0; margin-bottom: 30px; } }
    </style>
</head>
<body>

<main class="container">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold m-0"><i class="bi bi-shop text-success"></i> Nos Produits</h2>
                <span class="text-muted"><?= count($produits) ?> articles disponibles</span>
            </div>

            <div class="row g-4">
                <?php foreach($produits as $p): ?>
                    <div class="col-md-6">
                        <div class="card product-card shadow-sm h-100">
                            <div class="img-wrapper">
                                <?php $img = (!empty($p['image'])) ? "uploads/".$p['image'] : "images/default.jpg"; ?>
                                <img src="<?= $img ?>" class="card-img-top" alt="<?= htmlspecialchars($p['nom_produit']) ?>">
                                <?php if($p['stock'] <= 5): ?>
                                    <span class="badge bg-danger badge-stock animate__animated animate__pulse animate__infinite">🔥 Stock Limité</span>
                                <?php else: ?>
                                    <span class="badge bg-success badge-stock">En Stock</span>
                                <?php endif; ?>
                            </div>

                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($p['nom_produit']) ?></h5>
                                <p class="small text-muted mb-3"><?= htmlspecialchars($p['type_produit'] ?? 'Provende') ?></p>
                                <div class="d-flex justify-content-between align-items-baseline mb-4">
                                    <span class="price-tag"><?= number_format($p['prix_unitaire'], 0, ',', ' ') ?> <small>FCFA</small></span>
                                    <span class="text-muted small">Dispo: <b><?= $p['stock'] ?></b></span>
                                </div>
                                <div class="row g-0">
                                    <div class="col-4">
                                        <input type="number" class="form-control h-100 quantity-input" min="1" max="<?= $p['stock'] ?>" value="1">
                                    </div>
                                    <div class="col-8">
                                        <button class="btn btn-success w-100 h-100 commander-btn"
                                            data-id="<?= $p['id_produit'] ?>"
                                            data-nom="<?= htmlspecialchars($p['nom_produit']) ?>"
                                            data-prix="<?= $p['prix_unitaire'] ?>"
                                            data-stock="<?= $p['stock'] ?>">
                                            <i class="bi bi-cart-plus"></i> Ajouter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div id="mini-cart">
                <div class="card cart-container shadow-lg">
                    <div class="cart-header d-flex justify-content-between align-items-center">
                        <h5 class="m-0 fw-bold"><i class="bi bi-bag-check"></i> Mon Panier</h5>
                        <span class="badge bg-warning text-dark rounded-pill" id="cart-count">0</span>
                    </div>
                    <ul class="list-group list-group-flush" id="cart-items"></ul>
                    <div id="empty-msg" class="empty-cart-msg">
                        <i class="bi bi-cart-x fs-1 d-block mb-2"></i> Votre panier est vide
                    </div>
                    <div class="card-footer bg-white p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fw-bold">TOTAL</span>
                            <span class="fs-4 fw-bolder text-success"><span id="cart-total">0</span> <small>FCFA</small></span>
                        </div>
                        <button class="btn btn-primary btn-lg w-100 rounded-pill shadow" id="checkoutBtn" disabled>
                            Confirmer la commande <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="phoneModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Finaliser la commande</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <i class="bi bi-whatsapp text-success display-4 mb-3"></i>
                <p class="text-muted">Laissez votre numéro WhatsApp. Nous vous contacterons pour la livraison et le paiement.</p>
                <div class="input-group mb-3 mt-4">
                    <span class="input-group-text bg-light border-0" style="border-radius: 15px 0 0 15px;"><i class="bi bi-telephone"></i></span>
                    <input type="text" id="whatsapp_number" class="form-control form-control-lg bg-light border-0" placeholder="Votre numéro" style="border-radius: 0 15px 15px 0;">
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-success btn-lg w-100 rounded-pill shadow-sm" id="finalConfirmBtn">Envoyer la commande</button>
            </div>
        </div>
    </div>
</div>

<?php include "./include/footer.php"; ?>

<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>

<script>
let cart = [];
const cartItemsContainer = document.getElementById('cart-items');
const cartCount = document.getElementById('cart-count');
const cartTotal = document.getElementById('cart-total');
const checkoutBtn = document.getElementById('checkoutBtn');
const emptyMsg = document.getElementById('empty-msg');
const phoneModal = new bootstrap.Modal(document.getElementById('phoneModal'));

function updateCartDisplay() {
    cartItemsContainer.innerHTML = '';
    let total = 0, count = 0;

    if (cart.length === 0) {
        emptyMsg.style.display = 'block';
        checkoutBtn.disabled = true;
    } else {
        emptyMsg.style.display = 'none';
        checkoutBtn.disabled = false;
        cart.forEach((item, index) => {
            total += item.prix * item.quantite;
            count += item.quantite;
            const li = document.createElement('li');
            li.className = 'list-group-item p-3 border-bottom animate__animated animate__fadeInRight';
            li.innerHTML = `
                <div class="d-flex justify-content-between align-items-start">
                    <div class="me-auto">
                        <h6 class="fw-bold mb-0">${item.nom}</h6>
                        <small class="text-muted">${item.quantite} x ${item.prix.toLocaleString()} FCFA</small>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-dark small">${(item.prix * item.quantite).toLocaleString()}</div>
                        <button class="btn btn-sm p-0 text-danger" onclick="removeFromCart(${index})"><i class="bi bi-trash-fill"></i></button>
                    </div>
                </div>`;
            cartItemsContainer.appendChild(li);
        });
    }
    cartCount.innerText = count;
    cartTotal.innerText = total.toLocaleString();
}

document.querySelectorAll('.commander-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id'), nom = this.getAttribute('data-nom'),
              prix = parseFloat(this.getAttribute('data-prix')), stockMax = parseInt(this.getAttribute('data-stock'));
        const quantityInput = this.closest('.card-body').querySelector('.quantity-input');
        const quantite = parseInt(quantityInput.value);

        if (quantite > stockMax || quantite <= 0) { alert("Stock insuffisant !"); return; }
        const existingItem = cart.find(item => item.id === id);
        if (existingItem) {
            if (existingItem.quantite + quantite <= stockMax) existingItem.quantite += quantite;
            else { alert("Stock maximum atteint."); return; }
        } else cart.push({ id, nom, prix, quantite });

        this.innerHTML = '<i class="bi bi-check-lg"></i> Ajouté';
        this.classList.replace('btn-success', 'btn-dark');
        setTimeout(() => {
            this.innerHTML = '<i class="bi bi-cart-plus"></i> Ajouter';
            this.classList.replace('btn-dark', 'btn-success');
        }, 800);
        updateCartDisplay();
    });
});

function removeFromCart(index) { cart.splice(index, 1); updateCartDisplay(); }

// OUVERTURE DU MODAL AU CLIC SUR CONFIRMER
checkoutBtn.addEventListener('click', () => phoneModal.show());

// ENVOI FINAL VERS PHP
document.getElementById('finalConfirmBtn').addEventListener('click', function() {
    const phone = document.getElementById('whatsapp_number').value;
    if (phone.trim().length < 8) { alert("Entrez un numéro valide."); return; }

    const formData = new FormData();
    formData.append('panier', JSON.stringify(cart));
    formData.append('numero_whatsapp', phone);

    fetch('enregistrer_commande.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert("Merci ! Votre commande est enregistrée et en attente de validation.");
            cart = [];
            updateCartDisplay();
            phoneModal.hide();
        } else { alert("Erreur: " + data.message); }
    });
});
</script>
</body>
</html>