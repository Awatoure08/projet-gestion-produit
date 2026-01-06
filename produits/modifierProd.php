<?php
session_start();
require_once "../config/db.php";
$conn = openConnexion();

// Vérifier que seul l'admin peut modifier
if(!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin"){
    echo "Accès refusé";
}


// Récupérer les catégories
$categories = $conn->query("SELECT id, name FROM categorie")->fetchAll();

// Récupérer produit par id depuis URL
$id = $_GET["id"];
$prod = null;
if($id){
    $sql = "SELECT * FROM produit WHERE id=?";
    $stm = $conn->prepare($sql);
    $stm->execute([$id]);
    $prod = $stm->fetch();
}

// Mise à jour
if(isset($_POST["modifier"])) {
    $id   = $_POST["id"];
    $nom  = $_POST["name"];
    $desc = $_POST["description"];
    $prix = $_POST["prix"];
    $qte  = $_POST["quantite"];
    $cat  = $_POST["categorie_id"];

    $sql = "UPDATE produit SET name=?, description=?, prix=?, quantite=?, categorie_id=? WHERE id=?";
    $stm = $conn->prepare($sql);
    $stm->execute([$nom, $desc, $prix, $qte, $cat, $id]);

    $succes= "Produit modifié avec succès";
    echo '<a href="listeProd.php" class="retour">Retour à la liste</a>';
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
    <form method="post">
  <input type="hidden" name="id" value="<?= $prod["id"] ?? "" ?>">
  <div>
    <label>Nom</label>
    <input type="text" name="name" value="<?= htmlspecialchars($prod["name"] ?? "") ?>" required>
  </div>
  <div>
    <label>Description</label>
    <input type="text" name="description" value="<?= htmlspecialchars($prod["description"] ?? "") ?>">
  </div>
  <div>
    <label>Prix</label>
    <input type="number" name="prix" value="<?= $prod["prix"] ?? "" ?>" required>
  </div>
  <div>
    <label>Quantité</label>
    <input type="number" name="quantite" value="<?= $prod["quantite"] ?? "" ?>" required>
  </div>
  <div>
    <label>Catégorie</label>
    <select name="categorie_id">
        <?php foreach($categories as $cat){ ?>
        <option value="<?= $cat["id"] ?>" 
            <?= ($prod && $prod["categorie_id"] == $cat["id"]) ? "selected" : "" ?>>
            <?= htmlspecialchars($cat["name"]) ?>
        </option>
        <?php } ?>
    </select>
  </div>
  <div>
    <button type="submit" name="modifier">Modifier</button>
  </div>
</form>
</body>
</html>