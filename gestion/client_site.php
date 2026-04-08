<?php
// client_site.php
require_once "../config/connexion.php";
include __DIR__ . '/../include/navbar.php';

// Récupérer tous les clients enregistrés depuis le site
$stmt = $pdo->query("
    SELECT id_client, nom_client, email, numero_telephone, date_inscription
    FROM client
    ORDER BY date_inscription DESC
");

$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des Clients - Provenderie Store</title>
<link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
<style>
body { font-family: 'Segoe UI', sans-serif; padding: 20px; background-color: #f8f9fa; }
table { background-color: #fff; }
th, td { vertical-align: middle !important; }
h2 { margin-bottom: 20px; }
</style>
</head>
<body>

<div class="container">
    <h2 class="text-center">Liste des Clients</h2>

    <?php if(empty($clients)): ?>
        <div class="alert alert-info">Aucun client enregistré pour le moment.</div>
    <?php else: ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Date d'inscription</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($clients as $client): ?>
                <tr>
                    <td><?= $client['id_client'] ?></td>
                    <td><?= htmlspecialchars($client['nom_client']) ?></td>
                    <td><?= htmlspecialchars($client['email']) ?></td>
                    <td><?= htmlspecialchars($client['numero_telephone']) ?></td>
                    <td><?= date("d/m/Y H:i", strtotime($client['date_inscription'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>