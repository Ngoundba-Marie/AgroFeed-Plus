<?php
require_once "../config/connexion.php";
include '../include/navbar.php';

// ===================================
// ?? SUPPRESSION DÉFINITIVE (Hard Delete)
// ===================================
if (isset($_GET['action']) && $_GET['action'] == "delete") {
    $id_produit = intval($_GET["id_produit"]);

    try {
        // On supprime directement la ligne dans la table produit
        $stmt = $pdo->prepare("DELETE FROM produit WHERE id_produit = ?");
        $stmt->execute([$id_produit]);
        
        // Redirection avec un message de succès (optionnel)
        header("Location: liste_produit.php?msg=supprime");
        exit();
    } catch (PDOException $e) {
        // En cas d'erreur (ex: produit lié à une commande)
        echo "<script>alert('Impossible de supprimer : ce produit est lié à des commandes existantes.'); 
              window.location.href='liste_produit.php';</script>";
        exit();
    }
}

// ===================================
// ?? MISE À JOUR DU STOCK AUTOMATIQUE
// ===================================
if (isset($_GET['id_commande'])) {
    $id_commande = intval($_GET['id_commande']);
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
            $pdo->prepare("UPDATE commande SET stock_update = 1 WHERE id_commande=?")
                ->execute([$id_commande]);
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
        }
    }
}



// ?? CALCUL TOTAL (On garde statut = 0 ou on enlève la condition si tu n'utilises plus de soft delete)
$totalStock = $pdo->query("SELECT SUM(stock) FROM produit")->fetchColumn();
$totalRevenue = $pdo->query("SELECT SUM(prix_unitaire * stock) FROM produit")->fetchColumn();
?>

<div class="container col-10" style="margin-top:5%;">
   <a class="btn btn-success mb-3" href="ajout_produit.php">Ajouter produit</a>
   <div class="row text-success justify-content-center display-4" style="font-family: 'Roboto', sans-serif;">
      Liste des produits
   </div>
<div class="container my-5">
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover table-bordered align-middle mb-0">
            <thead class="table-dark text-center">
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
// On récupère TOUS les produits puisque ceux supprimés n'existent plus du tout en base
$r = "SELECT * FROM produit ORDER BY id_produit DESC";
$rs = $pdo->query($r);

if ($rs->rowCount() > 0) {
    $i = 1;
    while ($row = $rs->fetch()) {
        if ($row['stock'] <= 0) {
            $etat = "<span class='badge bg-danger'>Rupture</span>";
        } elseif ($row['stock'] <= 5) {
            $etat = "<span class='badge bg-warning text-dark'>Faible</span>";
        } else {
            $etat = "<span class='badge bg-success'>Disponible</span>";
        }

        echo '<tr>
            <td class="text-center">' . $i . '</td>
            <td>' . htmlspecialchars($row['nom_produit']) . '</td>
            <td>' . htmlspecialchars($row['type_produit']) . '</td>
            <td class="text-end">' . number_format($row['prix_unitaire'], 0, ',', ' ') . ' FCFA</td>
            <td class="text-center">' . $row['stock'] . '</td>
            <td class="text-center">' . $etat . '</td>
            <td class="text-center">
                <a href="ajout_produit.php?action=edit&id_produit=' . $row['id_produit'] . '" 
                   class="btn btn-primary btn-sm me-1"><i class="bi bi-pencil-fill"></i> Modifier</a>
                <a onclick="return confirm(\'ATTENTION : La suppression est définitive. Continuer ?\');" 
                   href="liste_produit.php?action=delete&id_produit=' . $row['id_produit'] . '" 
                   class="btn btn-danger btn-sm"><i class="bi bi-trash-fill"></i> Supprimer</a>
            </td>
        </tr>';
        $i++;
    }
} else {
    echo '<tr><td colspan="7" class="text-center text-warning fw-bold">Aucun produit trouvé</td></tr>';
}
?>
            </tbody>
        </table>
    </div>
</div>