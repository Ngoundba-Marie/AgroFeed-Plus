<?php
session_start();
require_once "../config/connexion.php";
include '../include/navbar.php';

$erreur = null;

// =======================
// RÉCUPÉRATION DES LISTES
// =======================
$liste_produits = $pdo->query("SELECT * FROM produit ORDER BY id_produit DESC")->fetchAll(PDO::FETCH_ASSOC);
$liste_clients = $pdo->query("SELECT * FROM client ORDER BY nom_client ASC")->fetchAll(PDO::FETCH_ASSOC);

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    $erreur = "⛔ Accès refusé !";
}

// =======================
// VALIDER COMMANDE
// =======================
if(isset($_GET['valider']) && !$erreur){
    $id = intval($_GET['valider']);
    $stmt = $pdo->prepare("SELECT * FROM commande_temp WHERE id=?");
    $stmt->execute([$id]);
    $cmd = $stmt->fetch(PDO::FETCH_ASSOC);

    if($cmd){
        $panier = json_decode($cmd['panier'], true);
        if(!is_array($panier)) $panier = [];
        try {
            $pdo->beginTransaction();
            $stmt_cmd = $pdo->prepare("INSERT INTO commande (id_client, date_commande, etat_paiement, numero_whatsapp, statut) VALUES (?, ?, ?, ?, ?)");
            $stmt_cmd->execute([$cmd['id_client'], date('Y-m-d H:i:s'), 'non payé', $cmd['numero_whatsapp'] ?? '', 'validée']);
            $id_commande = $pdo->lastInsertId();
            $stmt_line = $pdo->prepare("INSERT INTO ligne_commande (id_commande, id_produit, quantite_produit, prix_unitaire, prix_total) VALUES (?, ?, ?, ?, ?)");
            foreach($panier as $item){
                $idProduit = $item['id'] ?? $item['id_produit'] ?? null;
                $quantite  = $item['quantite'] ?? 0;
                $prix      = $item['prix'] ?? 0;
                if($idProduit && $quantite > 0){
                    $stmt_line->execute([$id_commande, $idProduit, $quantite, $prix, $prix * $quantite]);
                }
            }
            $pdo->prepare("DELETE FROM commande_temp WHERE id=?")->execute([$id]);
            $pdo->commit();
            header("Location: gestion_site.php?success=1");
            exit();
        } catch(Exception $e){
            $pdo->rollBack();
            die("Erreur : " . $e->getMessage());
        }
    }
}

// =======================
// REFUSER COMMANDE
// =======================
if(isset($_GET['refuser']) && !$erreur){
    $id = intval($_GET['refuser']);
    $pdo->prepare("DELETE FROM commande_temp WHERE id=?")->execute([$id]);
    header("Location: gestion_site.php?delete=1");
    exit();
}

// =======================
// DATA COMMANDES TEMP
// =======================
$commandes_temp = $pdo->query("
    SELECT ct.*, u.nom AS nom_client
    FROM commande_temp ct
    LEFT JOIN utilisateur u ON ct.id_client = u.id_utilisateur
    ORDER BY ct.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

// =======================
// DASHBOARD STATS
// =======================
$nb_attente = $pdo->query("SELECT COUNT(*) FROM commande_temp")->fetchColumn();
$total_commandes = $pdo->query("SELECT COALESCE(SUM(prix_total),0) FROM ligne_commande")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Provenderie</title>
    <link href="../bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding-top: 90px; }
        .nav-pills .nav-link.active { background-color: #128C7E; box-shadow: 0 4px 10px rgba(18,140,126,0.3); }
        .nav-link { color: #555; font-weight: 600; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
        .table img { width: 40px; height: 40px; object-fit: cover; border-radius: 5px; }
        .stat-icon { font-size: 2rem; opacity: 0.3; position: absolute; right: 15px; bottom: 10px; }
    </style>
</head>
<body>

<div class="container-fluid px-4">
    <?php if($erreur): ?>
        <div class="alert alert-danger shadow"><?= $erreur ?></div>
    <?php else: ?>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card p-3 text-white bg-success position-relative">
                <h6 class="text-uppercase small fw-bold">Total Ventes</h6>
                <h3 class="fw-bold mb-0"><?= number_format($total_commandes,0,","," ") ?> <small style="font-size: 0.6em;">FCFA</small></h3>
                <i class="bi bi-currency-exchange stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-white bg-warning position-relative">
                <h6 class="text-uppercase small fw-bold">Commande en Attente</h6>
                <h3 class="fw-bold mb-0"><?= $nb_attente ?></h3>
                <i class="bi bi-clock-history stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-white bg-primary position-relative">
                <h6 class="text-uppercase small fw-bold">Produits</h6>
                <h3 class="fw-bold mb-0"><?= count($liste_produits) ?></h3>
                <i class="bi bi-box-seam stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-white bg-info position-relative">
                <h6 class="text-uppercase small fw-bold">Clients</h6>
                <h3 class="fw-bold mb-0"><?= count($liste_clients) ?></h3>
                <i class="bi bi-people stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-5">
        <div class="card-header bg-white">
            <ul class="nav nav-pills card-header-pills" id="adminTab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-commandes">
                        <i class="bi bi-cart-check"></i> Commandes
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-produits">
                        <i class="bi bi-egg"></i> Produits
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-clients">
                        <i class="bi bi-person-lines-fill"></i> Clients
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body tab-content">
            <div class="tab-pane fade show active" id="tab-commandes">
                <h5 class="mb-4">📦 Commandes à valider</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Client</th>
                                <th>Panier</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($commandes_temp as $cmd): 
                                $panier = json_decode($cmd['panier'], true);
                                $total_cmd = 0;
                            ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($cmd['nom_client'] ?? 'Inconnu') ?></strong><br>
                                    <small class="text-success"><i class="bi bi-whatsapp"></i> <?= $cmd['numero_whatsapp'] ?></small>
                                </td>
                                <td>
                                    <?php foreach($panier as $p): $total_cmd += ($p['prix'] * $p['quantite']); ?>
                                        <span class="badge bg-light text-dark border"><?= $p['nom'] ?> x<?= $p['quantite'] ?></span>
                                    <?php endforeach; ?>
                                </td>
                                <td class="fw-bold text-primary"><?= number_format($total_cmd,0,","," ") ?> FCFA</td>
                                <td>
                                    <a href="?valider=<?= $cmd['id'] ?>" class="btn btn-success btn-sm rounded-pill px-3">Valider</a>
                                    <a href="?refuser=<?= $cmd['id'] ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Annuler ?')">Refuser</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="tab-produits">
                <div class="row">
                    <div class="col-md-4 border-end">
                        <h6 class="fw-bold mb-3">Ajouter Produit</h6>
                        <form action="traitement_produit.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="add">
                            <input type="text" name="nom_produit" class="form-control form-control-sm mb-2" placeholder="Nom" required>
                            <input type="number" name="prix_unitaire" class="form-control form-control-sm mb-2" placeholder="Prix" required>
                            <input type="number" name="stock" class="form-control form-control-sm mb-2" placeholder="Stock" required>
                            <input type="file" name="image" class="form-control form-control-sm mb-3">
                            <button type="submit" class="btn btn-primary btn-sm w-100">Enregistrer</button>
                        </form>
                    </div>
                    <div class="col-md-8">
                        <table class="table table-sm align-middle">
                            <thead><tr><th>Image</th><th>Nom</th><th>Prix</th><th>Stock</th><th>Action</th></tr></thead>
                            <tbody>
                                <?php foreach($liste_produits as $prod): ?>
                                <tr>
                                    <td><img src="../uploads/<?= $prod['image'] ?: 'default.jpg' ?>"></td>
                                    <td><?= htmlspecialchars($prod['nom_produit']) ?></td>
                                    <td><?= number_format($prod['prix_unitaire'],0) ?></td>
                                    <td><span class="badge <?= $prod['stock'] < 10 ? 'bg-danger' : 'bg-success' ?>"><?= $prod['stock'] ?></span></td>
                                    <td>
                                        <a href="../produit/liste_produit.php?action=edit&id_produit=<?= $prod['id_produit'] ?>" class="text-primary me-2"><i class="bi bi-pencil"></i></a>
                                        <a href="../produit/liste_produit.php?id=<?= $prod['id_produit'] ?>" class="text-danger" onclick="return confirm('Supprimer ?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="tab-clients">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-light">
                            <tr><th>Nom</th><th>Téléphone</th><th>Adresse</th><th>Email</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($liste_clients as $cl): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($cl['nom_client']) ?></strong></td>
                                <td><?= $cl['numero_telephone'] ?></td>
                                <td><?= htmlspecialchars($cl['adresse_client']) ?></td>
                                <td><?= htmlspecialchars($cl['email']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="../bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>