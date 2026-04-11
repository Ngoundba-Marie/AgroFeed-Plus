<?php
session_start();
require_once "./config/connexion.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $panier = $_POST['panier'] ?? '[]';
    $phone = htmlspecialchars($_POST['numero_whatsapp']);
    $user_id = $_SESSION['user_id'] ?? null;

    if (empty($phone) || $panier === '[]') {
        echo json_encode(['success' => false, 'message' => 'Panier vide ou numéro absent']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO commande_temp (id_client, panier, numero_whatsapp) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $panier, $phone]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}