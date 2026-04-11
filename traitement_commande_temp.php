<?php
session_start();
require_once "./config/connexion.php";

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'], $_SESSION['nom'])) {
    echo json_encode(["status"=>"error", "message"=>"Utilisateur non connecté !"]);
    exit;
}

$id_client = intval($_SESSION['user_id']);
$nom_client = $_SESSION['nom'];

$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, true);

if(!$data || !isset($data['panier'], $data['numero_whatsapp'])) {
    echo json_encode(["status"=>"error", "message"=>"Données invalides !"]);
    exit;
}

$panier = $data['panier'];
$numero_whatsapp = preg_replace('/[^0-9]/', '', $data['numero_whatsapp']); // nettoyage important

if(empty($panier)){
    echo json_encode(["status"=>"error", "message"=>"Le panier est vide !"]);
    exit;
}

try {
    $panier_json = json_encode($panier, JSON_UNESCAPED_UNICODE);

    $stmt = $pdo->prepare("
        INSERT INTO commande_temp 
        (id_client, nom_client, panier, numero_whatsapp, date_commande)
        VALUES (?, ?, ?, ?, NOW())
    ");

    $stmt->execute([
        $id_client,
        $nom_client,
        $panier_json,
        $numero_whatsapp
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Commande enregistrée avec succès !"
    ]);

} catch(PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Erreur serveur : " . $e->getMessage()
    ]);
}