<?php
session_start();
require_once "../config/db.php";
$conn = openConnexion();

$sql = "SELECT p.*, c.name AS categorie 
        FROM produit p 
        LEFT JOIN categorie c ON p.categorie_id = c.id";
$stm = $conn->prepare($sql);
$stm->execute();
$produits = $stm->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php if(isset($_SESSION["role"]) && $_SESSION["role"] == "admin"){ ?>
      <a href="../admin/tableau_d_bord" class="retour">Retour à l accueil</a>
    <?php }else{ ?>
      <a href="../index.php" class="retour">Retour à l accueil</a>
    <?php } ?>
    <h3>Liste des produits</h3>
    <table border="1">
      <tr>
        <th>ID</th><th>Nom</th><th>Description</th><th>Prix</th><th>Quantité</th><th>Catégorie</th>
        <?php if(isset($_SESSION["role"]) && $_SESSION["role"] == "admin"){ ?>
          <th>Actions</th>
        <?php } ?>
      </tr>
      <?php foreach($produits as $prod){ ?>
        <tr>
          <td><?= $prod["id"] ?></td>
          <td><?= htmlspecialchars($prod["name"]) ?></td>
          <td><?= htmlspecialchars($prod["description"]) ?></td>
          <td><?= $prod["prix"] ?></td>
          <td><?= $prod["quantite"] ?></td>
          <td><?= htmlspecialchars($prod["categorie"]) ?></td>
          <?php if(isset($_SESSION["role"]) && $_SESSION["role"] == "admin"){ ?>
            <td>
              <a href="modifierProd.php?id=<?= $prod["id"] ?>">Modifier</a> 
              <a href="supprimeProd.php?id=<?= $prod["id"] ?>">Supprimer</a>
            </td>
          <?php } ?>
        </tr>
      <?php } ?>
    </table> <br>
    <?php if(isset($_SESSION["role"]) && $_SESSION["role"] == "admin"){ ?>
      <button><a href="ajoutProd.php" class="ajout">Ajouter un produit</a></button>
    <?php } ?>
    </body>
    </html>