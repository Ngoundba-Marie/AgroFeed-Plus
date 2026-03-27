<?php
require_once "../config/connexion.php";
include '../include/navbar.php';

// ===============================
// 🔹 INITIALISATION
// ===============================!~
$id_commande   = '';
$date_commande = date('Y-m-d');
$client_nom    = '';
$etat_paiement = 'non payée';
$action        = '';
$produits      = [];

// ===============================
// 🔹 TRAITEMENT FORMULAIRE
// ===============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_commande   = $_POST['id_commande'] ?? '';
    $client_nom    = $_POST['client_nom'] ?? '';
    $action        = $_POST['action'] ?? '';
    $date_commande = !empty($_POST['date_commande']) ? $_POST['date_commande'] : date('Y-m-d');

    // 🔹 Récupérer l'ID réel du client
    $stmt = $pdo->prepare("SELECT id_client FROM client WHERE nom_client=?");
    $stmt->execute([$client_nom]);
    $id_client_real = $stmt->fetchColumn();

    if(!$id_client_real){
        echo "<div class='alert alert-danger'>Client introuvable !</div>";
        exit;
    }

    $produits_post      = $_POST['id_produit'] ?? [];
    $quantites_post     = $_POST['quantite'] ?? [];
    $prix_unitaires_post= $_POST['prix_unitaire'] ?? [];

    if($action==='update' && !empty($id_commande)){

        // 🔹 Remettre le stock des anciennes lignes
        $stmt_old = $pdo->prepare("SELECT id_produit, quantite_produit FROM ligne_commande WHERE id_commande=?");
        $stmt_old->execute([$id_commande]);
        foreach($stmt_old as $old){
            $pdo->prepare("UPDATE produit SET stock = stock + ? WHERE id_produit=?")
                ->execute([$old['quantite_produit'], $old['id_produit']]);
        }

        // 🔹 Mettre à jour la commande principale
        $stmt = $pdo->prepare("UPDATE commande SET date_commande=?, id_client=?, etat_paiement=? WHERE id_commande=?");
        $stmt->execute([$date_commande, $id_client_real, $etat_paiement, $id_commande]);

        // 🔹 Supprimer les anciennes lignes
        $stmt = $pdo->prepare("DELETE FROM ligne_commande WHERE id_commande=?");
        $stmt->execute([$id_commande]);

    } else {

        // 🔹 Nouvelle commande
        $stmt = $pdo->prepare("INSERT INTO commande(date_commande, id_client, etat_paiement) VALUES (?, ?, ?)");
        $stmt->execute([$date_commande, $id_client_real, $etat_paiement]);
        $id_commande = $pdo->lastInsertId();
    }

    // 🔹 Ajouter les lignes de commande et débiter le stock automatiquement
    $stmt = $pdo->prepare("INSERT INTO ligne_commande(id_commande, id_produit, quantite_produit, prix_unitaire, prix_total) VALUES (?, ?, ?, ?, ?)");
    foreach($produits_post as $index => $prod_id){
        $qte   = (int)($quantites_post[$index] ?? 0);
        $prix  = (float)($prix_unitaires_post[$index] ?? 0);
        $total = $qte * $prix;

        if($prod_id && $qte>0){
            // 1️⃣ Ajouter ligne commande
            $stmt->execute([$id_commande, $prod_id, $qte, $prix, $total]);

            // 2️⃣ Débiter le stock immédiatement
            $pdo->prepare("UPDATE produit SET stock = stock - ? WHERE id_produit=? AND stock >= ?")
                ->execute([$qte, $prod_id, $qte]);
        }
    }

    header("Location: liste_commande.php");
    exit();
}

// ===============================
// 🔹 MODE MODIFICATION
// ===============================
if(isset($_GET['action']) && $_GET['action']==='edit' && !empty($_GET['id_commande'])){
    $id_commande = $_GET['id_commande'];
    $stmt = $pdo->prepare("SELECT * FROM commande WHERE id_commande=?");
    $stmt->execute([$id_commande]);
    if($row = $stmt->fetch()){
        $date_commande = $row['date_commande'];
        $id_client_real = $row['id_client'];
        $etat_paiement = $row['etat_paiement'];
        $action = "update";

        // Nom du client
        $stmt2 = $pdo->prepare("SELECT nom_client FROM client WHERE id_client=?");
        $stmt2->execute([$id_client_real]);
        $client_nom = $stmt2->fetchColumn();

        // Produits existants
        $stmt2 = $pdo->prepare("SELECT * FROM ligne_commande WHERE id_commande=?");
        $stmt2->execute([$id_commande]);
        $produits = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    }
}

// ===============================
// 🔹 CLIENTS ET PRODUITS
// ===============================
$clients = $pdo->query("SELECT id_client, nom_client FROM client WHERE statut=0")->fetchAll(PDO::FETCH_ASSOC);
$produits_list = $pdo->query("SELECT id_produit, nom_produit, prix_unitaire FROM produit WHERE statut=0")->fetchAll(PDO::FETCH_ASSOC);

// Tableau JS prix unitaires
$produits_js = [];
foreach($produits_list as $p){
    $produits_js[$p['id_produit']] = $p['prix_unitaire'];
}
?>

<!-- =============================== -->
<!-- 🔹 FORMULAIRE COMMANDE -->
<!-- =============================== -->
<form action="" method="POST" class="card p-4 text-success" style="margin:0 8%; margin-top:2%;">
    <div class="row text-success justify-content-center display-4">
        <?= ($action=="update")?"Modifier une commande":"Ajouter une commande" ?>
    </div>

    <!-- Client -->
    <div class="form-group mb-3">
        <label>Nom du client :</label>
        <input type="text" name="client_nom" id="client-search" class="form-control" value="<?= htmlspecialchars($client_nom) ?>" placeholder="Tapez le nom du client" autocomplete="off" required>
        <div id="client-list" class="list-group"></div>
    </div>

    <!-- Produits -->
    <div id="produits-container">
        <?php
        if(!empty($produits)){
            foreach($produits as $prod){ ?>
                <div class="row mb-2 produit-row">
                    <div class="col">
                        <select name="id_produit[]" class="form-control produit-select" required>
                            <option value="">Sélectionnez un produit</option>
                            <?php foreach($produits_list as $p){
                                $selected = ($p['id_produit']==$prod['id_produit'])?'selected':'';
                                echo '<option value="'.$p['id_produit'].'" '.$selected.'>'.$p['nom_produit'].'</option>';
                            } ?>
                        </select>
                    </div>
                    <div class="col"><input type="number" name="quantite[]" class="form-control quantite" value="<?= $prod['quantite_produit'] ?>" min="1" required></div>
                    <div class="col"><input type="number" name="prix_unitaire[]" class="form-control prix_unitaire" value="<?= $prod['prix_unitaire'] ?>" readonly></div>
                    <div class="col"><input type="number" class="form-control prix_total" value="<?= $prod['prix_total'] ?>" readonly></div>
                    <div class="col"><button type="button" class="btn btn-danger remove-produit">Supprimer</button></div>
                </div>
            <?php }
        }else{ ?>
            <div class="row mb-2 produit-row">
                <div class="col">
                    <select name="id_produit[]" class="form-control produit-select" required>
                        <option value="">Sélectionnez un produit</option>
                        <?php foreach($produits_list as $p){
                            echo '<option value="'.$p['id_produit'].'">'.$p['nom_produit'].'</option>';
                        } ?>
                    </select>
                </div>
                <div class="col"><input type="number" name="quantite[]" class="form-control quantite" value="1" min="1" required></div>
                <div class="col"><input type="number" name="prix_unitaire[]" class="form-control prix_unitaire" value="0" readonly></div>
                <div class="col"><input type="number" class="form-control prix_total" value="0" readonly></div>
                <div class="col"><button type="button" class="btn btn-danger remove-produit">Supprimer</button></div>
            </div>
        <?php } ?>
    </div>

    <button type="button" class="btn btn-info mb-3" id="add-produit">Ajouter un produit</button>

    <!-- Total global -->
    <div class="form-group mb-3">
        <label>Total de la commande :</label>
        <input type="number" id="total-commande" class="form-control" value="0" readonly>
    </div>

    <div class="form-group mb-3">
        <label>Date de la commande :</label>
        <input type="date" name="date_commande" class="form-control" value="<?= $date_commande ?>" required>
    </div>

    <div class="form-group mb-3">
        <label>État de paiement :</label>
        <input type="text" name="etat_paiement" class="form-control" value="<?= $etat_paiement ?>" readonly>
    </div>

    <input type="hidden" name="id_commande" value="<?= $id_commande ?>">
    <input type="hidden" name="action" value="<?= $action ?>">

    <button type="submit" class="btn btn-success"><?= ($action=="update")?"Modifier":"Ajouter" ?></button>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
const clients = <?= json_encode($clients) ?>;
const produitsPrix = <?= json_encode($produits_js) ?>;

$(document).ready(function(){
    // Recherche client
    $('#client-search').on('input',function(){
        const query = $(this).val().toLowerCase();
        const list = $('#client-list');
        list.empty();
        if(query.length>0){
            clients.forEach(c=>{
                if(c.nom_client.toLowerCase().includes(query)){
                    list.append('<a href="#" class="list-group-item list-group-item-action client-item">'+c.nom_client+'</a>');
                }
            });
        }
    });

    $(document).on('click','.client-item',function(e){
        e.preventDefault();
        $('#client-search').val($(this).text());
        $('#client-list').empty();
    });

    // Produit change → prix unitaire auto
    $(document).on('change','.produit-select',function(){
        const row = $(this).closest('.produit-row');
        const prod_id = $(this).val();
        row.find('.prix_unitaire').val(produitsPrix[prod_id]||0);
        calculerPrixTotal(row);
    });

    // Quantité change → prix total
    $(document).on('input','.quantite',function(){
        calculerPrixTotal($(this).closest('.produit-row'));
    });

    function calculerPrixTotal(row){
        const prix = parseFloat(row.find('.prix_unitaire').val())||0;
        const qte = parseInt(row.find('.quantite').val())||0;
        const total = prix*qte;
        row.find('.prix_total').val(total);
        calculerTotalCommande();
    }

    function calculerTotalCommande(){
        let totalCommande = 0;
        $('.prix_total').each(function(){
            totalCommande += parseFloat($(this).val()) || 0;
        });
        $('#total-commande').val(totalCommande);
    }

    // Ajouter ligne produit
    $('#add-produit').click(function(){
        let newRow = $('.produit-row:first').clone();
        newRow.find('select').val('');
        newRow.find('.quantite').val(1);
        newRow.find('.prix_unitaire').val(0);
        newRow.find('.prix_total').val(0);
        $('#produits-container').append(newRow);
        calculerTotalCommande();
    });

    // Supprimer ligne produit
    $(document).on('click','.remove-produit',function(){
        if($('.produit-row').length > 1) $(this).closest('.produit-row').remove();
        calculerTotalCommande();
    });

    // Calcul initial au chargement (pour édition)
    $('.produit-row').each(function(){ calculerPrixTotal($(this)); });
});
</script>