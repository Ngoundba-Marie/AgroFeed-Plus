<?php
require_once "../config/connexion.php";
include '../include/navbar.php';

if (isset($_GET['action']) && $_GET['action'] == "delete") {
   $id_client = $_GET["id_client"];

   $stmt = $pdo->prepare("UPDATE client SET statut = 1 WHERE id_client = ?");
   $stmt->execute([$id_client]);

   header("Location: liste_client.php");
   exit();
}
?>


<!--Boutton permettant d'aller vers la page d'ajout d'une client-->
<div class="container col-10" style="margin-top:5%;">
   <a class="btn btn-success mb-3" href="ajout_client.php">Ajouter client</a>
   <div class="row text-success justify-content-center display-4" style="font-family: 'Roboto', sans-serif;">
      Liste des clients
   </div>
   <table class="table table-striped" style="margin-top: 2%;">
      <thead class="thead-dark">
         <tr>
            <th>#</th>
            <th>Nom du client</th>
            <th>Adresse Client</th>
            <th>Email</th>
            <th>Téléphone Client </th>
            <th>Actions</th>
         </tr>
      </thead>
      <tbody>
         <?php
         $r = "SELECT * FROM client where statut = '0'";
         $rs = $pdo->query($r);

         if ($rs->rowCount() > 0) {
            $i = 1;
            while ($row = $rs->fetch()) {
               echo '<tr>
                  <td>' . $i . '</td>
                  <td>' . $row['nom_client'] . '</td>
                   <td>' . $row['adresse_client'] . '</td>
                  <td><a class="text-decoration-none" href="mailto:' . $row['email'] . '">' . $row['email'] . '</a></td>
                  <td>' . $row['numero_telephone'] . '</td>
                  <td>
                     <a href="ajout_client.php?action=edit&id_client=' . $row['id_client'] . '" class="btn btn-success btn-xs">Modifier</span></a>
                     <a onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer ce client ?\');" href="liste_client.php?action=delete&id_client=' . $row['id_client'] . '" class="btn btn-danger btn-xs">supprimer</a> </td>
                  </td>
                  </tr>';

               $i++;
            }
         } else {
            echo '<tr><td colspan="8" class="text-center">Aucun résultat trouvé.</td></tr>';
         }
         ?>

      </tbody>
   </table>
</div>


<!-- 
Ah, tu veux faire un **Select2 dynamique** où tu choisis un client et tu récupères ses produits associés dans une autre table, en utilisant l’`id_client`. Parfait, je vais te montrer comment faire étape par étape. 👇

---

## 1️⃣ Structure des tables (exemple)

```sql
-- Table client
id_client | nom_client | adresse_client | numero_telephone

-- Table produit
id_produit | id_client | nom_produit | prix
```

Ici `produit.id_client` est la **clé étrangère** vers `client.id_client`.

---

## 2️⃣ Le HTML avec Select2

```html
<select id="client" class="form-control">
   <option value="">Sélectionnez un client</option>
   <?php
   // $stmt = $pdo->query("SELECT id_client, nom_client FROM client WHERE statut = 0");
   // while ($row = $stmt->fetch()) {
   //    echo '<option value="'.$row['id_client'].'">'.$row['nom_client'].'</option>';
   // }
   ?>
</select>

<select id="produit" class="form-control">
    <option value="">Sélectionnez un produit</option>
</select>
```

> `#client` = dropdown du client
> `#produit` = dropdown qui se remplira dynamiquement selon le client

---

## 3️⃣ Initialiser Select2

```html
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('#client').select2();
    $('#produit').select2();
});
</script>
```

---

## 4️⃣ Remplir le dropdown produit dynamiquement

On utilise **AJAX** :

```javascript
<script>
$('#client').on('change', function() {
    var client_id = $(this).val();
    
    if(client_id != '') {
        $.ajax({
            url: 'get_produits.php',
            type: 'POST',
            data: {id_client: client_id},
            dataType: 'json',
            success: function(data) {
                $('#produit').empty();
                $('#produit').append('<option value="">Sélectionnez un produit</option>');
                $.each(data, function(key, value){
                    $('#produit').append('<option value="'+value.id_produit+'">'+value.nom_produit+'</option>');
                });
                $('#produit').trigger('change'); // refresh Select2
            }
        });
    } else {
        $('#produit').empty();
        $('#produit').append('<option value="">Sélectionnez un produit</option>');
    }
});
</script>
```

---

## 5️⃣ Créer `get_produits.php`

```php
<?php
// require_once "../config/connexion.php";

// if(isset($_POST['id_client'])) {
//     $id_client = $_POST['id_client'];
    
//     $stmt = $pdo->prepare("SELECT id_produit, nom_produit FROM produit WHERE id_client = ? AND statut = 0");
//     $stmt->execute([$id_client]);
    
//     $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
//     echo json_encode($produits);
// }
?>
```

---

## ✅ Résultat

1. L’utilisateur choisit un client.
2. Le dropdown des produits se met à jour automatiquement avec les produits de ce client.
3. Tout fonctionne avec **Select2** et AJAX sans recharger la page.

---

Si tu veux, je peux te fournir **une version complète avec formulaire d’ajout client + produit avec Select2 prêt à copier-coller**, prête pour ton projet.

Veux‑tu que je fasse ça ? -->
