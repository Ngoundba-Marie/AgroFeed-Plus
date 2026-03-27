<?php
// Connexion à la base de données
$host = "localhost";
$dbname = "ma_base";
$user = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Vérifier si une action est définie
if (isset($_GET['action']) && isset($_GET['id'])) {

    $action = $_GET['action'];
    $id = intval($_GET['id']);

    // 🔴 SUPPRIMER
    if ($action == "supprimer") {

        $sql = "DELETE FROM utilisateurs WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        echo "Utilisateur supprimé !";
        // Redirection (optionnel)
        header("Location: index.php");
        exit();
    }

    // 🟢 AFFICHER FORMULAIRE MODIFICATION
    if ($action == "modifier") {

        $sql = "SELECT * FROM utilisateurs WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $user = $stmt->fetch();

        if (!$user) {
            echo "Utilisateur introuvable";
            exit();
        }
        ?>

        <h2>Modifier utilisateur</h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $user['id'] ?>">
            
            Nom : <input type="text" name="nom" value="<?= $user['nom'] ?>"><br><br>
            
            <button type="submit" name="update">Mettre à jour</button>
        </form>

        <?php
    }
}

// 🔵 TRAITEMENT DU FORMULAIRE DE MODIFICATION
if (isset($_POST['update'])) {

    $id = intval($_POST['id']);
    $nom = $_POST['nom'];

    $sql = "UPDATE utilisateurs SET nom = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $id]);

    echo "Utilisateur modifié !";
    header("Location: index.php");
    exit();
}
?>