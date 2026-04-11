<?php
require_once "../config/connexion.php";

if(isset($_POST['id_client'])) {
    $id_client = intval($_POST['id_client']);
    
    // On récupère les produits liés à ce client (si ta table produit a une colonne id_client)
    // Sinon, on récupère tous les produits disponibles si la relation est différente
    $stmt = $pdo->prepare("SELECT id_produit, nom_produit, prix_unitaire FROM produit WHERE stock > 0");
    $stmt->execute();
    
    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // On renvoie les données au format JSON pour le JavaScript
    echo json_encode($produits);
}
?>