<?php
require_once "../config/connexion.php";
include '../include/navbar.php';

// ===============================
// 🔹 SUPPRESSION (soft delete)
// ===============================
if (isset($_GET['action']) && $_GET['action'] == "delete") {
    $id_produit = intval($_GET["id_produit"]);

    $stmt = $pdo->prepare("UPDATE produit SET statut = 1 WHERE id_produit = ?");
    $stmt->execute([$id_produit]);

    header("Location: liste_produit.php");
    exit();
}

// ===============================
// 🔹 MISE À JOUR DU STOCK AUTOMATIQUE
// ===============================
if (isset($_GET['id_commande'])) {

    $id_commande = intval($_GET['id_commande']);

    // 🔥 Vérifier si déjà traité
    $check = $pdo->prepare("SELECT stock_update FROM commande WHERE id_commande=?");
    $check->execute([$id_commande]);
    $already = $check->fetchColumn();

    if (!$already) {

        $stmt = $pdo->prepare("SELECT id_produit, quantite_produit FROM ligne_commande WHERE id_commande = ?");
        $stmt->execute([$id_commande]);
        $produits = $stmt->fetchAll();

        $pdo->beginTransaction();
        try {

            foreach ($produits as $p) {
                $pdo->prepare("UPDATE produit SET stock = stock - ? WHERE id_produit=?")
                    ->execute([$p['quantite_produit'], $p['id_produit']]);
            }

            // 🔥 Marquer comme traité
            $pdo->prepare("UPDATE commande SET stock_update = 1 WHERE id_commande=?")
                ->execute([$id_commande]);

            $pdo->commit();

        } catch (Exception $e) {
            $pdo->rollBack();
        }
    }
}
?>

<div class="container col-10" style="margin-top:5%;">
    <a class="btn btn-success mb-3" href="ajout_produit.php">Ajouter produit</a>

    <div class="row text-success justify-content-center display-5">
        Liste des produits
    </div>

    <table class="table table-striped mt-4">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Type</th>
                <th>Prix unitaire</th>
                <th>Stock</th>
                <th>État</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
<?php
$r = "SELECT * FROM produit WHERE statut = 0";
$rs = $pdo->query($r);

if ($rs->rowCount() > 0) {
    $i = 1;

    while ($row = $rs->fetch()) {

        if ($row['stock'] <= 0) {
            $etat = "<span class='badge bg-danger'>Rupture</span>";
        } elseif ($row['stock'] <= 5) {
            $etat = "<span class='badge bg-warning'>Faible</span>";
        } else {
            $etat = "<span class='badge bg-success'>Disponible</span>";
        }

        echo '<tr>
            <td>' . $i . '</td>
            <td>' . htmlspecialchars($row['nom_produit']) . '</td>
            <td>' . htmlspecialchars($row['type_produit']) . '</td>
            <td>' . number_format($row['prix_unitaire'], 0, ',', ' ') . ' FCFA</td>
            <td>' . $row['stock'] . '</td>
            <td>' . $etat . '</td>
            <td>
                <a href="ajout_produit.php?action=edit&id_produit=' . $row['id_produit'] . '" 
                   class="btn btn-success btn-sm">Modifier</a>

                <a onclick="return confirm(\'Supprimer ce produit ?\');" 
                   href="liste_produit.php?action=delete&id_produit=' . $row['id_produit'] . '" 
                   class="btn btn-danger btn-sm">Supprimer</a>
            </td>
        </tr>';

        $i++;
    }

} else {
    echo '<tr><td colspan="7" class="text-center">Aucun produit trouvé</td></tr>';
}
?>
        </tbody>
    </table>
</div>