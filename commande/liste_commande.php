<?php
require_once "../config/connexion.php";
include '../include/navbar.php';

// ===============================
// 🔹 SUPPRESSION COMMANDE
// ===============================
if (isset($_GET['action'], $_GET['id_commande']) && $_GET['action'] === 'delete') {
    $id_commande = intval($_GET['id_commande']);

    try {
        $pdo->beginTransaction();

        $stmt1 = $pdo->prepare("DELETE FROM ligne_commande WHERE id_commande = ?");
        $stmt1->execute([$id_commande]);

        $stmt2 = $pdo->prepare("DELETE FROM commande WHERE id_commande = ?");
        $stmt2->execute([$id_commande]);

        $pdo->commit();

        header("Location: liste_commande.php?success=1");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<div class='alert alert-danger'>Erreur : ".$e->getMessage()."</div>";
    }
}

// ===============================
// 🔹 PAIEMENT + DÉSTOCKAGE
// ===============================
if (isset($_GET['action'], $_GET['id_commande']) && $_GET['action'] === 'payer') {
    $id_commande = intval($_GET['id_commande']);

    try {
        $pdo->beginTransaction();

        // 🔹 récupérer produits de la commande
        $stmt = $pdo->prepare("
            SELECT lc.id_produit, lc.quantite_produit, p.stock
            FROM ligne_commande lc
            JOIN produit p ON lc.id_produit = p.id_produit
            WHERE lc.id_commande = ?
        ");
        $stmt->execute([$id_commande]);
        $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$produits) {
            throw new Exception("Commande vide !");
        }

        // 🔹 vérifier le stock
        foreach ($produits as $p) {
            if ($p['stock'] < $p['quantite_produit']) {
                throw new Exception("Stock insuffisant pour le produit ID " . $p['id_produit']);
            }
        }

        // 🔹 déstockage
        $update = $pdo->prepare("
            UPDATE produit 
            SET stock = stock - ? 
            WHERE id_produit = ?
        ");

        foreach ($produits as $p) {
            $update->execute([$p['quantite_produit'], $p['id_produit']]);
        }

        // 🔹 mise à jour paiement
        $stmt = $pdo->prepare("
            UPDATE commande 
            SET etat_paiement = 'payé' 
            WHERE id_commande = ?
        ");
        $stmt->execute([$id_commande]);

        $pdo->commit();

        header("Location: liste_commande.php?success=paye");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<div class='alert alert-danger'>❌ " . $e->getMessage() . "</div>";
    }
}
?>

<div class="container col-10" style="margin-top:5%;">
    <a class="btn btn-success mb-3" href="ajouter_commande.php">Ajouter commande</a>

    <h3 class="text-center text-success">Liste des commandes</h3>

    <table class="table table-bordered mt-4">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Client</th>
                <th>Produits</th>
                <th>Quantités</th>
                <th>Prix unitaire</th>
                <th>Total</th>
                <th>Paiement</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $stmt = $pdo->query("
            SELECT 
                co.id_commande, 
                co.date_commande, 
                co.etat_paiement, 
                c.nom_client,

                GROUP_CONCAT(p.nom_produit SEPARATOR '<br>') AS produits,
                GROUP_CONCAT(lc.quantite_produit SEPARATOR '<br>') AS quantites,
                GROUP_CONCAT(FORMAT(lc.prix_unitaire,0,'de_DE') SEPARATOR '<br>') AS prix_unitaires,

                SUM(lc.prix_total) AS total_commande

            FROM commande co
            JOIN client c ON co.id_client = c.id_client
            JOIN ligne_commande lc ON co.id_commande = lc.id_commande
            JOIN produit p ON lc.id_produit = p.id_produit

            GROUP BY co.id_commande
            ORDER BY co.id_commande DESC
        ");

        if ($stmt->rowCount() > 0) {
            $i = 1;

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

                echo '<tr>
                    <td>'.$i.'</td>
                    <td>'.$row['date_commande'].'</td>
                    <td>'.$row['nom_client'].'</td>

                    <td><ul><li>'.str_replace("<br>", "</li><li>", $row['produits']).'</li></ul></td>

                    <td><ul><li>'.str_replace("<br>", "</li><li>", $row['quantites']).'</li></ul></td>

                    <td><ul><li>'.str_replace("<br>", "</li><li>", $row['prix_unitaires']).' FCFA</li></ul></td>

                    <td>'.number_format($row['total_commande'], 0, ',', ' ').' FCFA</td>
                    <td>'.(
                        $row['etat_paiement'] === 'payé'
                        ? '<span class="badge bg-success">Payé</span>'
                        : '<span class="badge bg-warning">Non payé</span>'
                    ).'</td>

                    <td>
                        <a href="ajouter_commande.php?action=edit&id_commande='.$row['id_commande'].'" class="btn btn-success btn-sm">Modifier</a>

                        <a href="liste_commande.php?action=delete&id_commande='.$row['id_commande'].'" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm(\'Supprimer cette commande ?\')">
                           Supprimer
                        </a>';

                if ($row['etat_paiement'] !== 'payé') {
                    echo ' 
                        <a href="liste_commande.php?action=payer&id_commande='.$row['id_commande'].'" 
                           class="btn btn-primary btn-sm"
                           onclick="return confirm(\'Confirmer le paiement ?\')">
                           Payer
                        </a>';
                }

                echo '</td></tr>';

                $i++;
            }

        } else {
            echo '<tr><td colspan="9" class="text-center">Aucune commande</td></tr>';
        }
        ?>
        </tbody>
    </table>
</div>