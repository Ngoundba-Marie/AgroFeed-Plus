<?php
session_start();
$connected = isset($_SESSION['user_id']); // utilisateur connecté
require_once "./config/connexion.php";

// Inclure la navbar du début
include "./include/navbar_global.php";

// Récupération des produits en stock depuis la base
$stmt = $pdo->query("SELECT * FROM produit WHERE stock > 0 ORDER BY nom_produit ASC");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Provenderie Store - Nos Produits</title>
<link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
<style>
/* ===== Body & Global ===== */
body { font-family: 'Segoe UI', sans-serif; background-color: #f3f7fb; color: #343a40; padding-top: 100px; line-height: 1.6; }
.navbar-nav { margin: 0 auto; display: flex; flex-wrap: wrap; justify-content: center; align-items: center; }
.nav-item { margin: 0 10px; }
.navbar { backdrop-filter: blur(12px); background-color: rgba(25,135,84,0.95) !important; }
.navbar-brand { font-weight: 700; font-size: 1.5rem; }
/* Cards Produits */
.card { border-radius: 15px; transition: transform 0.3s, box-shadow 0.3s; background-color: #fff; cursor: pointer; }
.card:hover { transform: translateY(-8px); box-shadow: 0 15px 25px rgba(0,0,0,0.15); }
.card-img-top { height: 220px; object-fit: cover; border-top-left-radius: 15px; border-top-right-radius: 15px; transition: transform 0.3s; }
.card-img-top:hover { transform: scale(1.05); }
.card-title { font-weight: 700; font-size: 1.2rem; }
.btn-outline-primary, .btn-success { border-radius: 12px; font-weight: 600; transition: all 0.3s; }
.btn-outline-primary:hover { background-color: #28a745; color: #fff; border-color: #28a745; }
.btn-success:hover { transform: scale(1.05); }
.product-info { font-size: 0.875rem; color: #495057; }
/* Mini Panier */
#mini-cart { position: fixed; top: 120px; right: 20px; width: 300px; z-index: 1050; font-size: 0.9rem; }
#mini-cart .card { max-height: 500px; overflow-y: auto; border-radius: 15px; box-shadow: 0 8px 18px rgba(0,0,0,0.2); }
#mini-cart .card-header { background-color: #28a745; font-weight: 700; border-top-left-radius: 15px; border-top-right-radius: 15px; }
#mini-cart .card-footer { border-top: 1px solid #ddd; }
/* Footer */
footer { background-color: #212529; color: #fff; padding-top: 50px; padding-bottom: 20px; }
footer a { text-decoration: none; color: #ffc107; }
footer a:hover { text-decoration: underline; color: #fd7e14; }
footer h5 { font-weight: 700; margin-bottom: 20px; }
footer p { font-size: 0.875rem; }
/* Modales */
.modal-content { border-radius: 15px; }
.modal-header { background-color: #17a2b8; color: #fff; border-bottom: none; }
.modal-body form input { border-radius: 10px; padding: 10px; }
/* Responsive */
@media(max-width:768px){ #mini-cart { position: static; width: 100%; margin-bottom: 20px; } .card-img-top { height: 180px; } }
</style>
</head>
<body>

<?php
// Tableau associant chaque produit à son image
$images = [

    1 => "images/produit1.jpg",
    2 => "images/produit2.jpg",
    3 => "images/produit3.jpg",
    4 => "images/produit4.jpg",
    5 => "images/produit5.jpg",
    6 => "images/produit6.jpg",
    7 => "images/produit7.jpg",
    8 => "images/produit8.jpg",
    9 => "images/produit9.jpg",
    10 => "images/produit10.jpg",
    11 => "images/produit11.jpg",
    12 => "images/produit12.jpg",
    13 => "images/produit13.jpg",
    14 => "images/produit14.jpg",
    15 => "images/produit15.jpg",
    16 => "images/produit16.jpg",
    17 => "images/produit17.jpg",
    18 => "images/produit18.jpg",
    19 => "images/produit19.jpg",




];
?>

<!-- Section Produits -->
<section class="container mt-5">
  <h2 class="text-center mb-5 fw-bold">Nos Produits</h2>
  <div class="row g-4">

    <?php foreach($produits as $p): ?>
      <div class="col-md-4">
        <div class="card shadow">
          <img src="<?= $images[$p['id_produit']] ?? '/images/default.jpg' ?>" class="card-img-top" alt="<?= htmlspecialchars($p['nom_produit']) ?>">

          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($p['nom_produit']) ?></h5>
            <button class="btn btn-outline-primary w-100 mb-2" data-bs-toggle="collapse" data-bs-target="#details<?= $p['id_produit'] ?>">Voir détails</button>
            <div class="collapse" id="details<?= $p['id_produit'] ?>">
              <p class="card-text"><?= htmlspecialchars($p['description'] ?? '') ?></p>
              <p class="product-info"><strong>Prix :</strong> <?= number_format($p['prix_unitaire'], 0, ",", " ") ?> FCFA / sac</p>
              <p class="product-info"><strong>Stock disponible :</strong> <?= intval($p['stock']) ?> sacs</p>
              <form class="add-to-cart">
                <input type="hidden" name="id_produit" value="<?= $p['id_produit'] ?>">
                <input type="hidden" name="prix" value="<?= $p['prix_unitaire'] ?>">
                <input type="number" name="quantite" class="form-control mb-2" value="1" min="1" max="<?= intval($p['stock']) ?>" required>
                <button class="btn btn-success w-100">Ajouter au panier</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

  </div>
</section>

  </div>
</section>

<!-- Mini Panier -->
<div id="mini-cart">
  <div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
      Panier <span class="badge bg-warning text-dark" id="cart-count">0</span>
    </div>
    <ul class="list-group list-group-flush" id="cart-items"></ul>
    <div class="card-footer d-flex flex-column gap-2">
      <div>Total : <span id="cart-total">0</span> FCFA</div>
      <button class="btn btn-primary w-100" id="checkoutBtn">Passer à la commande</button>
    </div>
  </div>
</div>

<!-- Modals -->
<div class="modal fade" id="clientModal" tabindex="-1" aria-labelledby="clientModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="clientModalLabel">Enregistrement Client</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <form id="clientForm">
          <input type="text" class="form-control mb-2" placeholder="Nom complet" name="nom" required>
          <input type="email" class="form-control mb-2" placeholder="Email" name="email">
          <input type="tel" class="form-control mb-2" placeholder="Téléphone" name="tel" required>
          <button type="submit" class="btn btn-success w-100">Valider</button>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="whatsappModal" tabindex="-1" aria-labelledby="whatsappModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="whatsappModalLabel">Votre numéro WhatsApp</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <form id="whatsappForm">
          <input type="tel" name="numero_whatsapp" class="form-control mb-2" placeholder="+237 6XXXXXXX" required>
          <button type="submit" class="btn btn-success w-100">Valider</button>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="infoModalLabel">Information</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <p>Vos données seront utilisées pour traiter votre commande.</p>
        <button class="btn btn-primary w-100" id="confirmInfoBtn">Confirmer</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="confirmationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:15px; border:none;">
      <div class="modal-body text-center">
        <h5 class="mb-3">✅ Votre commande a été enregistrée !</h5>
        <p>Nous vous contacterons bientôt pour les détails de livraison.</p>
        <button class="btn btn-success mt-3" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<?php
 include "./include/footer.php";
?>

<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
<script>
const isConnected = <?= isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
const clientId = <?= $_SESSION['user_id'] ?? 'null' ?>;

const cart = [];
const cartCount = document.getElementById('cart-count');
const cartItems = document.getElementById('cart-items');
const cartTotal = document.getElementById('cart-total');
const clientModal = new bootstrap.Modal(document.getElementById('clientModal'));
const infoModal = new bootstrap.Modal(document.getElementById('infoModal'));
const whatsappModal = new bootstrap.Modal(document.getElementById('whatsappModal'));
const confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));

// Restaurer le stock d'un produit
function restoreStock(item){
  const card = document.querySelector(`.card [name=id_produit][value="${item.id_produit}"]`).closest('.card');
  const stockElem = card.querySelector('.product-info');
  stockElem.dataset.stock = item.stockInitial;
  stockElem.textContent = `Stock disponible : ${item.stockInitial} sacs`;
}

// Mettre à jour le mini-panier
function updateCart() {
  cartItems.innerHTML = '';
  let total = 0;

  cart.forEach((item, index) => {
    total += item.prix * item.quantite;
    cartItems.innerHTML += `
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <span>${item.nom} x ${item.quantite}</span>
        <div>
          <span>${item.prix * item.quantite} FCFA</span>
          <button class="btn btn-sm btn-danger ms-2 remove-item" data-index="${index}">X</button>
        </div>
      </li>
    `;
  });

  cartCount.innerText = cart.length;
  cartTotal.innerText = total;

  // Supprimer un item
  document.querySelectorAll('.remove-item').forEach(btn => {
    btn.addEventListener('click', e => {
      const index = parseInt(e.target.getAttribute('data-index'));
      if(!isNaN(index)){
        restoreStock(cart[index]);
        cart.splice(index, 1);
        updateCart();
      }
    });
  });
}

// Ajouter au panier
document.querySelectorAll('.add-to-cart').forEach(form => {
  form.addEventListener('submit', e => {
    e.preventDefault();
    const card = form.closest('.card');
    const stockElem = card.querySelector('.product-info');
    let stock = parseInt(stockElem.dataset.stock);
    const quantite = parseInt(form.querySelector('[name=quantite]').value);

    if(quantite > stock){
      alert('Quantité supérieure au stock disponible !');
      return;
    }

    stockElem.dataset.stock = stock - quantite;
    stockElem.textContent = `Stock disponible : ${stock - quantite} sacs`;

    const produit = {
      id_produit: form.querySelector('[name=id_produit]').value, // ✅ clé corrigée
      nom: card.querySelector('.card-title').innerText,
      prix: parseInt(form.querySelector('[name=prix]').value),
      quantite: quantite,
      stockInitial: stock
    };
    cart.push(produit);
    updateCart();
  });
});

// Annuler le panier
function annulerCommande(){
  cart.forEach(item => restoreStock(item));
  cart.length = 0;
  updateCart();
}

// Checkout
document.getElementById('checkoutBtn').addEventListener('click', () => {
  if(cart.length === 0){ 
    alert('Votre panier est vide!'); 
    return; 
  }
  whatsappModal.show();
});

// Formulaire WhatsApp
document.getElementById('whatsappForm').addEventListener('submit', e => {
  e.preventDefault();
  const numeroWhatsApp = e.target.numero_whatsapp.value.trim();
  if(!numeroWhatsApp){ 
    alert('Veuillez entrer un numéro valide !'); 
    return; 
  }
  whatsappModal.hide();

  const submitCommande = () => {
    fetch("./traitement_commande_temp.php", {
      method: "POST",
      headers: {"Content-Type":"application/json"},
      body: JSON.stringify({ 
        id_client: clientId, 
        panier: cart, 
        numero_whatsapp: numeroWhatsApp
      })
    })
    .then(res => res.json())
    .then(result => {
      if(result.status === "success"){
        cart.length = 0;
        updateCart();
        confirmationModal.show();
      } else {
        alert("Erreur : " + result.message);
        annulerCommande();
      }
    })
    .catch(() => {
      alert("Erreur serveur !");
      annulerCommande();
    });
  };

  if(isConnected){
    infoModal.show();
    document.getElementById('confirmInfoBtn').addEventListener('click', () => {
      infoModal.hide();
      submitCommande();
    }, { once:true });
  } else {
    clientModal.show();
    document.getElementById('clientForm').addEventListener('submit', e => {
      e.preventDefault();
      clientModal.hide();
      submitCommande();
    }, { once:true });
  }
});
</script>