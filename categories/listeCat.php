<?php
session_start();
require_once "../config/db.php";
$conn = openConnexion();

$sql = "SELECT * FROM categorie";
$stm = $conn->prepare($sql);
$stm->execute();
$categories = $stm->fetchAll();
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
    <?php }else{
      '<a href="../index.php" class="retour">Retour à l accueil</a>';
    } ?>
    <h3>Liste des catégories</h3>
<table border="1">
  <tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Description</th>
    <?php if(isset($_SESSION["role"]) && $_SESSION["role"] == "admin"){ ?>
      <th>Actions</th>
    <?php } ?>
  </tr>
  <?php foreach($categories as $cat){ ?>
    <tr>
      <td><?= $cat["id"] ?></td>
      <td><?= htmlspecialchars($cat["name"]) ?></td>
      <td><?= htmlspecialchars($cat["description"]) ?></td>
      <?php if(isset($_SESSION["role"]) && $_SESSION["role"] == "admin"){ ?>
        <td>
          <a href="modifierCat.php?id=<?= $cat["id"] ?>">Modifier</a>
          <a href="supprimeCat.php?id=<?= $cat["id"] ?>">Supprimer</a>
        </td>
      <?php } ?>
    </tr>
  <?php } ?>
</table> <br>
<?php if(isset($_SESSION["role"]) && $_SESSION["role"] == "admin"){ ?>
  <button><a href="ajoutCat.php" class="ajout">Ajouter une catégorie</a></button>
<?php } ?>
</body>
</html>