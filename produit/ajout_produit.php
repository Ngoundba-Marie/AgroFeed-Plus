<?php
require_once "../config/connexion.php";
include '../include/navbar.php';

// Initialisation
$id_produit = $nom_produit = $type_produit = $prix_unitaire = $stock = $prix_total = $image_actuelle = '';
$action = 'add';

// Mode édition : Récupération des données existantes
if (isset($_GET['action']) && $_GET['action'] == "edit" && isset($_GET['id_produit'])) {
    $id_produit = intval($_GET['id_produit']);
    $stmt = $pdo->prepare("SELECT * FROM produit WHERE id_produit = ?");
    $stmt->execute([$id_produit]);
    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $nom_produit   = $row['nom_produit'];
        $type_produit  = $row['type_produit'];
        $prix_unitaire = $row['prix_unitaire'];
        $stock         = $row['stock'];
        $image_actuelle = $row['image']; // On stocke l'ancienne image
        $prix_total    = $prix_unitaire * $stock;
        $action        = "update";
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_produit   = trim($_POST['nom_produit']);
    $type_produit  = trim($_POST['type_produit']);
    $prix_unitaire = floatval($_POST['prix_unitaire']);
    $stock         = intval($_POST['stock']);
    $id_produit    = $_POST['id_produit'] ?? null;
    $action        = $_POST['action'];
    $prix_total    = $prix_unitaire * $stock;

    // --- GESTION DE L'IMAGE ---
    $nom_image = $image_actuelle; // Par défaut, on garde l'ancienne
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $dossier_destination = "../uploads/"; // Assurez-vous que ce dossier existe
        if (!is_dir($dossier_destination)) mkdir($dossier_destination, 0777, true);

        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $nom_image = time() . '_' . uniqid() . '.' . $extension; // Nom unique
        move_uploaded_file($_FILES['image']['tmp_name'], $dossier_destination . $nom_image);
    }

    if ($action == "update" && $id_produit) {
        $sql = "UPDATE produit SET nom_produit=?, type_produit=?, prix_unitaire=?, stock=?, prix_total=?, image=? WHERE id_produit=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom_produit, $type_produit, $prix_unitaire, $stock, $prix_total, $nom_image, $id_produit]);
    } else {
        $sql = "INSERT INTO produit (nom_produit, type_produit, prix_unitaire, stock, prix_total, image, statut) VALUES (?, ?, ?, ?, ?, ?, 0)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom_produit, $type_produit, $prix_unitaire, $stock, $prix_total, $nom_image]);
    }
    
    header("Location: liste_produit.php");
    exit();
}
?>

<div class="container mt-4">
    <form method="POST" enctype="multipart/form-data" class="card shadow-sm p-4 border-success">
        <h2 class="text-center text-success mb-4"><?= ($action == "update") ? "Modifier" : "Enregistrer" ?> un produit</h2>

        <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label class="form-label">Nom du produit</label>
                <input type="text" name="nom_produit" class="form-control" required value="<?= $nom_produit; ?>">
            </div>

            <div class="col-md-6 form-group mb-3">
                <label class="form-label">Type du produit</label>
                <input type="text" name="type_produit" class="form-control" required value="<?= $type_produit; ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 form-group mb-3">
                <label class="form-label">Prix unitaire (FCFA)</label>
                <input type="number" step="0.01" name="prix_unitaire" id="prix_unitaire" class="form-control" required value="<?= $prix_unitaire; ?>">
            </div>

            <div class="col-md-4 form-group mb-3">
                <label class="form-label">Quantité en Stock</label>
                <input type="number" name="stock" id="stock" class="form-control" required value="<?= $stock; ?>">
            </div>

            <div class="col-md-4 form-group mb-3">
                <label class="form-label">Valeur totale</label>
                <input type="number" id="prix_total" class="form-control bg-light" readonly value="<?= $prix_total; ?>">
            </div>
        </div>

        <div class="form-group mb-4">
            <label class="form-label">Image du produit</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <?php if ($image_actuelle): ?>
                <div class="mt-2">
                    <small>Image actuelle :</small><br>
                    <img src="../uploads/<?= $image_actuelle ?>" width="80" class="img-thumbnail">
                </div>
            <?php endif; ?>
        </div>

        <input type="hidden" name="id_produit" value="<?= $id_produit; ?>">
        <input type="hidden" name="action" value="<?= $action; ?>">

        <div class="d-grid gap-2">
            <button type="submit" class="btn <?= ($action == "update") ? "btn-primary" : "btn-success" ?> btn-lg">
                <?= ($action == "update") ? "Mettre à jour" : "Ajouter le produit" ?>
            </button>
            <a href="liste_produit.php" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>

<script>
// Calcul automatique en temps réel
const inputPrix = document.getElementById('prix_unitaire');
const inputStock = document.getElementById('stock');
const inputTotal = document.getElementById('prix_total');

function calculer() {
    const total = (parseFloat(inputPrix.value) || 0) * (parseInt(inputStock.value) || 0);
    inputTotal.value = total.toFixed(2);
}

inputPrix.addEventListener('input', calculer);
inputStock.addEventListener('input', calculer);
</script>