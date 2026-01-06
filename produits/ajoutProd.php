<?php
require_once "../config/db.php";
$conn = openConnexion();

// Récupérer les catégories pour le menu déroulant
$categories = $conn->query("SELECT id, name FROM categorie")->fetchAll();

if(isset($_POST["ajouter"])) {
    $nom = $_POST["name"];
    $desc = $_POST["description"];
    $prix = $_POST["prix"];
    $qte  = $_POST["quantite"];
    $cat  = $_POST["categorie_id"];

    $sql = "INSERT INTO produit (name, description, prix, quantite, categorie_id) VALUES(?,?,?,?,?)";
    $stm = $conn->prepare($sql);
    $stm->execute([$nom, $desc, $prix, $qte, $cat]);
    $succes= "Produit ajouté avec succès";
    echo '<a href="../admin/tableau_d_bord.php" class="retour">Retour à l accueil</a>';
}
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
  <?php if(isset($succes)){ ?>
            <div class="succes"><?= $succes ?></div>
        <?php } ?>
    <form action="ajoutProd.php" method="post">
  <div>
    <label>Nom</label>
    <input type="text" name="name" required>
  </div>
 <div>
     <label>Description</label>
    <input type="text" name="description">
 </div>
  <div>
    <label>Prix</label>
    <input type="number" name="prix" required>
  </div>
 <div>
     <label>Quantité</label>
    <input type="number" name="quantite" required>
 </div>
  <div>
    <label>Catégorie</label>
    <select name="categorie_id">
        <?php foreach($categories as $cat){ ?>
        <option value="<?= $cat["id"] ?>"><?= htmlspecialchars($cat["name"]) ?></option>
        <?php }?>
    </select>
  </div>
  <div>
    <button type="submit" name="ajouter">Ajouter</button>
  </div>
</form>
</body>
</html>