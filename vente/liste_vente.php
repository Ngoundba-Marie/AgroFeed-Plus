<?php
require_once "../config/connexion.php";
include '../include/navbar.php';
?>

<div class="container my-4">
    <h2 class="text-success mb-4">ventes</h2>

<?php
// 🔹 Récupérer toutes les commandes payées avec leurs produits
$stmt = $pdo->query("
    SELECT co.id_commande, co.date_commande, c.nom_client, c.adresse_client,
           p.nom_produit, p.type_produit, lc.quantite_produit, lc.prix_unitaire, lc.prix_total
    FROM commande co
    JOIN client c ON co.id_client = c.id_client
    JOIN ligne_commande lc ON co.id_commande = lc.id_commande
    JOIN produit p ON lc.id_produit = p.id_produit
    WHERE co.etat_paiement = 'payé'
    ORDER BY co.id_commande, p.nom_produit
");

// Organiser les produits par commande
$commandes = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $id = $row['id_commande'];
    if (!isset($commandes[$id])) {
        $commandes[$id] = [
            'date_commande' => $row['date_commande'],
            'nom_client' => $row['nom_client'],
            'adresse_client' => $row['adresse_client'],
            'produits' => []
        ];
    }
    $commandes[$id]['produits'][] = [
        'nom_produit' => $row['nom_produit'],
        'type_produit' => $row['type_produit'],
        'quantite' => $row['quantite_produit'],
        'prix_unitaire' => $row['prix_unitaire'],
        'total' => $row['prix_total']
    ];
}

// Affichage des factures
if (!empty($commandes)) {
    foreach ($commandes as $id_commande => $commande) {
        $divId = 'facture_'.$id_commande;
        $total_commande = array_sum(array_column($commande['produits'], 'total'));
?>
<div class="card mb-3 p-3" id="<?= $divId ?>" style="border:1px solid #ccc; font-size:14px;">
    
    <!-- Header avec infos gauche, logo centre, infos droite -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- Infos Provenderie gauche -->
        <div>
            <strong>AgroFeed Plus</strong><br>
            123 Terminus, Bafoussam<br>
            Tél: +237 689 453 491
        </div>

      
        <!-- Infos facture droite -->
        <div class="text-right">
            <strong>Facture #: <?= $id_commande ?></strong><br>
            Date: <?= $commande['date_commande'] ?><br>
            Échéance: <?= date('Y-m-d', strtotime($commande['date_commande'].' +14 days')) ?>
        </div>
    </div>

    <!-- Informations client -->
    <div class="mb-2">
        <strong>Client :</strong> <?= $commande['nom_client'] ?> - <?= $commande['adresse_client'] ?? '' ?>
    </div>

    <!-- Tableau des produits -->
    <table class="table table-sm table-bordered mb-2">
        <thead class="thead-light">
            <tr>
                <th>Produit</th>
                <th>Type</th>
                <th>Quantité</th>
                <th>Prix Unitaire</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($commande['produits'] as $produit): ?>
            <tr>
                <td><?= $produit['nom_produit'] ?></td>
                <td><?= $produit['type_produit'] ?></td>
                <td style="text-align:center;"><?= $produit['quantite'] ?></td>
                <td style="text-align:right;"><?= number_format($produit['prix_unitaire'], 0, ',', ' ') ?> FCFA</td>
                <td style="text-align:right;"><?= number_format($produit['total'], 0, ',', ' ') ?> FCFA</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" style="text-align:right;">Net à payer :</th>
                <th style="text-align:right;"><?= number_format($total_commande, 0, ',', ' ') ?> FCFA</th>
            </tr>
        </tfoot>
    </table>

    <div class="text-right">
        <button class="btn btn-sm btn-primary" onclick="imprimerFacture('<?= $divId ?>')">🖨 Imprimer cette facture</button>
    </div>
</div>
<?php
    }
} else {
    echo '<div class="alert alert-warning">Aucune commande payée pour générer une facture</div>';
}
?>

</div>

<script>
function imprimerFacture(divId) {
    // Cloner le div pour retirer le bouton
    const originalDiv = document.getElementById(divId);
    const cloneDiv = originalDiv.cloneNode(true);

    // Supprimer le bouton dans le clone
    const btn = cloneDiv.querySelector('button');
    if (btn) btn.remove();

    const contenu = cloneDiv.innerHTML;

    const fenetre = window.open('', '', 'height=900,width=900');
    fenetre.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Facture</title>
            <meta charset="utf-8">
            <style>
                @page { margin: 10mm; }
                body { margin: 0; font-family: Arial, sans-serif; font-size: 12px; }
                .card { border: 1px solid #ccc; padding: 12px; }
                .d-flex { display: flex; justify-content: space-between; align-items: center; }
                .text-right { text-align: right; }
                .text-center { text-align: center; }
                .mb-2 { margin-bottom: 10px; }
                .mb-3 { margin-bottom: 15px; }
                table { width: 100%; border-collapse: collapse; table-layout: fixed; }
                th, td { border: 1px solid #000; padding: 6px; vertical-align: top; }
                th { background: #f2f2f2; }
                tr, td, th { page-break-inside: avoid; }
            </style>
        </head>
        <body>
            ${contenu}
        </body>
        </html>
    `);
    fenetre.document.close();
    fenetre.focus();
    fenetre.print();
}
</script>