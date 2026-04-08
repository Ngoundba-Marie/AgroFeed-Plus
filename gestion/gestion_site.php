<?php
session_start();
require_once "../config/connexion.php";  
include '../include/navbar.php';          

$erreur = null;

// Vérification rôle admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    $erreur = "⛔ Accès refusé ! Connectez-vous en tant qu'administrateur.";
}

// ===============================
// ✅ VALIDER COMMANDE TEMPORAIRE
// ===============================
if(isset($_GET['valider']) && !$erreur){
    $id = intval($_GET['valider']);

    // Récupérer la commande temporaire
    $stmt = $pdo->prepare("SELECT * FROM commande_temp WHERE id=?");
    $stmt->execute([$id]);
    $cmd = $stmt->fetch(PDO::FETCH_ASSOC);

    if($cmd){
        $panier = json_decode($cmd['panier'], true);
        if(!is_array($panier)) $panier = [];

        // Calcul du total
        $total = 0;
        foreach($panier as $item){
            $total += $item['prix'] * $item['quantite'];
        }

        // INSERTION DANS LA TABLE commande
        foreach($panier as $item){
            $stmt_insert = $pdo->prepare("
                INSERT INTO commande 
                (date_commande, id_client, id_produit, quantite_produit, prix_unitaire, prix_total, etat_paiement, numero_whatsapp, statut, source)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt_insert->execute([
                date('Y-m-d H:i:s'),
                $cmd['id_utilisateur'], // correspond au client
                $item['id_produit'],
                $item['quantite'],
                $item['prix'],
                $item['prix'] * $item['quantite'],
                'non payé',
                $cmd['numero_whatsapp'] ?? null,
                'validée',
                'site'
            ]);
        }

        // SUPPRESSION DE LA COMMANDE TEMPORAIRE
        $pdo->prepare("DELETE FROM commande_temp WHERE id=?")->execute([$id]);

        header("Location: gestion_site.php?success=1");
        exit();
    }
}

// ===============================
// ❌ REFUSER COMMANDE TEMPORAIRE
// ===============================
if(isset($_GET['refuser']) && !$erreur){
    $id = intval($_GET['refuser']);
    $pdo->prepare("DELETE FROM commande_temp WHERE id=?")->execute([$id]);
    header("Location: gestion_site.php?delete=1");
    exit();
}

// ===============================
// 🔹 RECUP COMMANDES TEMPORAIRES
// ===============================
$commandes = [];
if(!$erreur){
    $stmt = $pdo->query("
        SELECT ct.*, u.nom AS nom_client
        FROM commande_temp ct
        LEFT JOIN utilisateur u ON ct.id_utilisateur = u.id_utilisateur
        ORDER BY ct.id DESC
    ");
    $commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Commandes</title>
    <link href="bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body { background: #f4f6f9; font-family: 'Segoe UI'; }
    .card { border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
    .badge-whatsapp { background: #25D366; color: white; }
    .table td { vertical-align: middle; }
    </style>
</head>
<body>

<div class="container mt-5 pt-5">
    <div class="card p-4">
        <h3 class="text-center text-success mb-4">📦 Commandes en attente</h3>

        <?php if($erreur): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($erreur) ?></div>
        <?php else: ?>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success text-center">✅ Commande validée</div>
        <?php endif; ?>

        <?php if(isset($_GET['delete'])): ?>
            <div class="alert alert-danger text-center">❌ Commande refusée</div>
        <?php endif; ?>

        <?php if(empty($commandes)): ?>
            <div class="alert alert-info text-center">Aucune commande en attente.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>Client</th>
                            <th>WhatsApp</th>
                            <th>Produits</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php foreach($commandes as $cmd):
                        $panier = json_decode($cmd['panier'], true);
                        if(!is_array($panier)) $panier = [];
                        $total = 0;
                    ?>

                    <tr>
                        <td><strong><?= htmlspecialchars($cmd['nom_client'] ?? 'Client inconnu') ?></strong></td>

                        <td>
                            <?php if(!empty($cmd['numero_whatsapp'])): ?>
                                <a target="_blank"
                                   href="https://wa.me/<?= preg_replace('/[^0-9]/','',$cmd['numero_whatsapp']) ?>?text=Bonjour%20<?= urlencode($cmd['nom_client'] ?? 'Client') ?>,%20votre%20commande%20est%20en%20cours."
                                   class="badge badge-whatsapp p-2 text-decoration-none">
                                   📱 <?= htmlspecialchars($cmd['numero_whatsapp']) ?>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Non fourni</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php foreach($panier as $p):
                                $total += $p['prix'] * $p['quantite'];
                            ?>
                            <div class="border rounded p-2 mb-2 bg-light">
                                <strong><?= htmlspecialchars($p['nom']) ?></strong><br>
                                <small>
                                    Qté: <?= $p['quantite'] ?> |
                                    Prix: <?= number_format($p['prix'],0,","," ") ?> FCFA
                                </small>
                            </div>
                            <?php endforeach; ?>
                        </td>

                        <td><strong><?= number_format($total,0,","," ") ?> FCFA</strong></td>

                        <td class="text-center">
                            <a href="gestion_site.php?valider=<?= $cmd['id'] ?>" class="btn btn-success btn-sm mb-1">✅</a>
                            <a href="gestion_site.php?refuser=<?= $cmd['id'] ?>" class="btn btn-danger btn-sm mb-1">❌</a>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <?php endif; ?>
    </div>
</div>

<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>