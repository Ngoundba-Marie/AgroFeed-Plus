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

        $pdo->prepare("DELETE FROM ligne_commande WHERE id_commande = ?")
            ->execute([$id_commande]);

        $pdo->prepare("DELETE FROM commande WHERE id_commande = ?")
            ->execute([$id_commande]);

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

        $stmt = $pdo->prepare("
            SELECT lc.id_produit, lc.quantite_produit, p.stock
            FROM ligne_commande lc
            LEFT JOIN produit p ON lc.id_produit = p.id_produit
            WHERE lc.id_commande = ?
        ");
        $stmt->execute([$id_commande]);
        $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$produits) {
            throw new Exception("Commande vide !");
        }

        foreach ($produits as $p) {
            if (($p['stock'] ?? 0) < $p['quantite_produit']) {
                throw new Exception("Stock insuffisant pour un produit !");
            }
        }

        $update = $pdo->prepare("
            UPDATE produit 
            SET stock = stock - ? 
            WHERE id_produit = ?
        ");

        foreach ($produits as $p) {
            $update->execute([$p['quantite_produit'], $p['id_produit']]);
        }

        $pdo->prepare("
            UPDATE commande 
            SET etat_paiement = 'payé' 
            WHERE id_commande = ?
        ")->execute([$id_commande]);

        $pdo->commit();

        header("Location: liste_commande.php?success=paye");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<div class='alert alert-danger'>❌ " . $e->getMessage() . "</div>";
    }
}
?>

<div class="container col-11" style="margin-top:5%;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-success fw-bold">Historique des Commandes</h3>
        <a class="btn btn-success" href="ajouter_commande.php">
            <i class="bi bi-plus-circle"></i> Ajouter une commande
        </a>
    </div>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle border">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>WhatsApp</th>
                    <th>Détails Produits</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            // MODIFICATION ICI : On fait la jointure sur 'utilisateur' pour avoir le nom
            $stmt = $pdo->query("
                SELECT 
                    co.id_commande,
                    co.date_commande,
                    co.etat_paiement,
                    co.numero_whatsapp,
                    u.nom AS nom_client, 

                    GROUP_CONCAT(COALESCE(p.nom_produit,'Produit supprimé') SEPARATOR '<br>') AS produits,
                    GROUP_CONCAT(lc.quantite_produit SEPARATOR '<br>') AS quantites,
                    GROUP_CONCAT(lc.prix_unitaire SEPARATOR '<br>') AS prix_unitaires,

                    SUM(lc.prix_total) AS total_commande

                FROM commande co
                LEFT JOIN utilisateur u ON co.id_client = u.id_utilisateur
                LEFT JOIN ligne_commande lc ON co.id_commande = lc.id_commande
                LEFT JOIN produit p ON lc.id_produit = p.id_produit

                GROUP BY co.id_commande
                ORDER BY co.id_commande DESC
            ");

            $i = 1;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $wa_number = preg_replace('/[^0-9]/','',$row['numero_whatsapp']);
                
                echo '<tr>
                    <td><strong>'.$i.'</strong></td>
                    <td>'.date('d/m/Y H:i', strtotime($row['date_commande'])).'</td>
                    <td><span class="fw-bold text-uppercase">'.htmlspecialchars($row['nom_client'] ?? 'Inconnu').'</span></td>
                    <td>';

                if (!empty($row['numero_whatsapp'])) {
                    echo '<a target="_blank" href="https://wa.me/'.$wa_number.'" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-whatsapp"></i> '.$row['numero_whatsapp'].'
                          </a>';
                } else {
                    echo '<span class="text-muted small italic">Aucun</span>';
                }

                echo '</td>
                    <td>
                        <div class="small">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td>'.str_replace("<br>", "</td></tr><tr><td>", $row['produits']).'</td>
                                    <td class="text-end fw-bold">x '.str_replace("<br>", "</td></tr><tr><td class='text-end fw-bold'>x ", $row['quantites']).'</td>
                                </tr>
                            </table>
                        </div>
                    </td>
                    <td class="fw-bold text-primary">'.number_format($row['total_commande'] ?? 0,0,","," ").' <small>FCFA</small></td>
                    <td>'.(
                        ($row['etat_paiement'] ?? '') === 'payé'
                        ? '<span class="badge bg-success">Payé</span>'
                        : '<span class="badge bg-warning text-dark">En attente</span>'
                    ).'</td>
                    <td>
                        <div class="btn-group">
                            <a href="ajouter_commande.php?action=edit&id_commande='.$row['id_commande'].'" class="btn btn-sm btn-outline-secondary" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="liste_commande.php?action=delete&id_commande='.$row['id_commande'].'" class="btn btn-sm btn-outline-danger" onclick="return confirm(\'Supprimer définitivement cette commande ?\')" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </a>';

                if (($row['etat_paiement'] ?? '') !== 'payé') {
                    echo '<a href="liste_commande.php?action=payer&id_commande='.$row['id_commande'].'" class="btn btn-sm btn-primary" onclick="return confirm(\'Confirmer le paiement et déduire du stock ?\')">
                            Payer
                          </a>';
                }

                echo '</div>
                    </td>
                </tr>';
                $i++;
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>