<?php

require_once "../config/connexion.php";
include '../include/navbar.php';

// declaration des variables
$id_client        = '';
$nom_client       = '';
$adresse_client   = '';
$numero_telephone = '';
$email            = '';
$action           = '';

function clientExists($pdo, $nom_client, $adresse_client, $numero_telephone,$email) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM client WHERE nom_client = ? AND adresse_client = ? AND numero_telephone = ? AND email= ?");
    $stmt->execute([$nom_client, $adresse_client, $numero_telephone,$email]);
    return $stmt->fetchColumn() > 0; // Returns true if user exists
}

// fonction ajouter et modifier
if (isset($_POST['submit']) || isset($_POST['modifier'])) {

    $nom_client        = $_POST['nom_client'];
    $adresse_client    = $_POST['adresse_client'];
    $numero_telephone  = $_POST['numero_telephone'];
    $email             = $_POST['email'];
    $id_client         = $_POST['id_client'];


    if ($_POST['action'] == "update") {

        $stmt = $pdo->prepare("UPDATE client 
            SET nom_client=?, adresse_client=?, numero_telephone=?, email=?
            WHERE id_client=?");

        $res = $stmt->execute([
            $nom_client,
            $adresse_client,
            $numero_telephone,
            $email,  
            $id_client
        ]);

        if ($res) {
            header("Location: liste_client.php");
            exit();
        } else {
            echo "Erreur modification";
        }

    } else {

        if (clientExists($pdo, $nom_client, $adresse_client, $numero_telephone,$email)) {
            echo "Le client existe déjà.";
        } else {

            $stmt = $pdo->prepare("INSERT INTO client(nom_client, adresse_client, numero_telephone,email) VALUES (?, ?, ?,?)");

            $res = $stmt->execute([
                $nom_client,
                $adresse_client,
                $numero_telephone,
                $email
            ]);

            if ($res) {
                header("Location: liste_client.php");
                exit();
            } else {
                print_r($stmt->errorInfo());
            }
        }
    }
}

$action = 'add';
if (isset($_GET['action']) && $_GET['action'] == "edit") {

    $id_client = $_GET["id_client"];

    $stmt = $pdo->prepare("SELECT * FROM client WHERE id_client=?");
    $stmt->execute([$id_client]);

    if ($stmt->rowCount()) {
        $row = $stmt->fetch();

        $nom_client       = $row["nom_client"];
        $adresse_client   = $row["adresse_client"];
        $numero_telephone = $row["numero_telephone"];
        $id_client        = $row["id_client"];
        $email            = $row["email"];

        $action = "update";
    }
}
?>


<form action="" method="POST" class="card p-4 text-success" style="margin: 0 8%; margin-top: 2%;">
    <div class="row text-success justify-content-center display-4" style="font-family: 'Roboto', sans-serif;">
        Enregistrer un client
    </div>

    <div class="form-group mb-3">
        <label for="nom_client" class="form-label">Nom du client :</label>
        <input type="text" required class="form-control" id="nom_client" name="nom_client" placeholder="Entrez le nom du client" value="<?php echo $nom_client; ?>">
    </div>

    <div class="form-group mb-3">
        <label for="adresse_client" class="form-label">Address Client :</label>
        <input type="text" required  class="form-control" id="adresse_client" name="adresse_client" placeholder="Entrez L'address du client" value="<?php echo $adresse_client; ?>">
    </div>
    
    <div class="form-group mb-3">
        <label for="email" class="form-label">email :</label>
        <input type="email" required  class="form-control" id="" name="email" placeholder="Entrez L'email du client" value="<?php echo $email; ?>">
    </div>

    <div class="form-group mb-3">
        <label for="numero_telephone" class="form-label">Telephone Client :</label>
        <input type="text" required  class="form-control" id="numero_telephone" name="numero_telephone"placeholder="Entrez le numero de telephone du client" value="<?php echo $numero_telephone; ?>">
    </div>

    <input type="hidden" name="id_client" value="<?php echo $id_client; ?>">
    <input type="hidden" name="action" value="<?php echo $action; ?>">

    <?php if ($action == "update") { ?>
        <button type="submit" name="modifier" class="btn btn-primary">Modifier</button>
    <?php } elseif ($action == "add") { ?>
        <button type="submit" name="submit" class="btn btn-success">Ajouter</button>
    <?php } ?>
</form>