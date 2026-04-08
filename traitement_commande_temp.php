<?php
session_start();
require_once "./config/connexion.php";

// Réponse par défaut
header('Content-Type: application/json');
$response = ["status" => "error", "message" => "Données non reçues !"];

// Vérifier que le client est connecté
if(!isset($_SESSION['user_id'])){
    echo json_encode(["status"=>"error","message"=>"Veuillez vous connecter !"]);
    exit;
}

$id_utilisateur = intval($_SESSION['user_id']);

// Récupérer le nom du client depuis la table utilisateur
$stmt = $pdo->prepare("SELECT nom FROM utilisateur WHERE id_utilisateur = ?");
$stmt->execute([$id_utilisateur]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$client){
    echo json_encode(["status"=>"error","message"=>"Utilisateur introuvable !"]);
    exit;
}

$nom_utilisateur = $client['nom'];

// Lire les données JSON envoyées depuis le front
$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, true);

if(!$data || !isset($data['panier'], $data['numero_whatsapp'])){
    echo json_encode(["status"=>"error","message"=>"Données manquantes !"]);
    exit;
}

$panier = $data['panier'];
$numero_whatsapp = htmlspecialchars($data['numero_whatsapp']);

// Vérifier que le panier n'est pas vide
if(empty($panier)){
    echo json_encode(["status"=>"error","message"=>"Le panier est vide !"]);
    exit;
}

try {
    // Préparer le panier pour stockage
    $panier_json = json_encode($panier, JSON_UNESCAPED_UNICODE);

    // Insérer la commande dans commande_temp
    $stmt = $pdo->prepare("
        INSERT INTO commande_temp (id_utilisateur, panier, numero_whatsapp, date_commande)
        VALUES (:id_utilisateur, :panier, :numero_whatsapp, NOW())
    ");
    $stmt->execute([
        ':id_utilisateur' => $id_utilisateur,
        ':panier' => $panier_json,
        ':numero_whatsapp' => $numero_whatsapp
    ]);

    // Réponse finale
    echo json_encode([
        "status" => "success",
        "message" => "Commande enregistrée avec succès !",
        "nom" => $nom_utilisateur,
        "panier" => $panier,
        "numero_whatsapp" => $numero_whatsapp
    ]);

} catch(PDOException $e){
    echo json_encode([
        "status"=>"error",
        "message"=>"Erreur serveur : ".$e->getMessage()
    ]);
}