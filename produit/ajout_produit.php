<?php
require_once "../config/connexion.php";
include '../include/navbar.php';

// Initialisation
$id_produit = '';
$nom_produit = '';
$type_produit = '';
$prix_unitaire = '';
$stock = '';
$prix_total = '';
$action = 'add';

// Mode édition
if (isset($_GET['action']) && $_GET['action'] == "edit" && isset($_GET['id_produit'])) {
    $id_produit = intval($_GET['id_produit']);
    $stmt = $pdo->prepare("SELECT * FROM produit WHERE id_produit=?");
    $stmt->execute([$id_produit]);
    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $nom_produit   = $row['nom_produit'];
        $type_produit  = $row['type_produit'];
        $prix_unitaire = $row['prix_unitaire'];
        $stock         = $row['stock'];
        $prix_total    = $prix_unitaire * $stock;
        $action        = "update";
    }
}

// Traitement du formulaire
if (isset($_POST['submit']) || isset($_POST['modifier'])) {
    $nom_produit   = trim($_POST['nom_produit']);
    $type_produit  = trim($_POST['type_produit']);
    $prix_unitaire = floatval($_POST['prix_unitaire']);
    $stock         = intval($_POST['stock']);
    $id_produit    = $_POST['id_produit'] ?? null;
    $action        = $_POST['action'];

    $prix_total = $prix_unitaire * $stock;

    if ($action == "update" && $id_produit) {
        $stmt = $pdo->prepare("UPDATE produit SET nom_produit=?, type_produit=?, prix_unitaire=?, stock=?, prix_total=? WHERE id_produit=?");
        $stmt->execute([$nom_produit, $type_produit, $prix_unitaire, $stock, $prix_total, $id_produit]);
        header("Location: liste_produit.php");
        exit();
    } else {
        $stmt = $pdo->prepare("INSERT INTO produit (nom_produit, type_produit, prix_unitaire, stock, prix_total, statut) VALUES (?, ?, ?, ?, ?, 0)");
        $stmt->execute([$nom_produit, $type_produit, $prix_unitaire, $stock, $prix_total]);
        header("Location: liste_produit.php");
        exit();
    }
}
?>

<!-- ================= FORMULAIRE ================= -->
<form method="POST" class="card p-4 text-success" style="margin: 0 8%; margin-top: 2%;">
    <div class="row justify-content-center display-4">Enregistrer un produit</div>

    <div class="form-group mb-3">
        <label>Nom du produit :</label>
        <input type="text" name="nom_produit" class="form-control" required value="<?= $nom_produit; ?>">
    </div>

    <div class="form-group mb-3">
        <label>Type du produit :</label>
        <input type="text" name="type_produit" class="form-control" required value="<?= $type_produit; ?>">
    </div>

    <div class="form-group mb-3">
        <label>Prix unitaire :</label>
        <input type="number" name="prix_unitaire" class="form-control" required value="<?= $prix_unitaire; ?>">
    </div>

    <div class="form-group mb-3">
        <label>Stock :</label>
        <input type="number" name="stock" class="form-control" required value="<?= $stock; ?>">
    </div>

    <div class="form-group mb-3">
        <label>Prix total :</label>
        <input type="number" name="prix_total" class="form-control" readonly value="<?= $prix_total; ?>">
    </div>

    <input type="hidden" name="id_produit" value="<?= $id_produit; ?>">
    <input type="hidden" name="action" value="<?= $action; ?>">

    <?php if ($action == "update") { ?>
        <button type="submit" name="modifier" class="btn btn-primary">Modifier</button>
    <?php } else { ?>
        <button type="submit" name="submit" class="btn btn-success">Ajouter</button>
    <?php } ?>
</form>

<script>
function calculerPrixTotal() {
    let prix = parseFloat(document.querySelector('input[name="prix_unitaire"]').value) || 0;
    let stock = parseInt(document.querySelector('input[name="stock"]').value) || 0;
    document.querySelector('input[name="prix_total"]').value = prix * stock;
}

document.querySelector('input[name="prix_unitaire"]').addEventListener('input', calculerPrixTotal);
document.querySelector('input[name="stock"]').addEventListener('input', calculerPrixTotal);
</script>