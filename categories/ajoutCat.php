<?php
session_start();
require_once "../config/db.php";
$conn = openConnexion();

if(!isset($_SESSION["role"]) || $_SESSION["role"] != "admin"){
    echo "Accès refusé";
}

if(isset($_POST["ajouter"])) {
    $nom = $_POST["name"];
    $description = $_POST["description"];
    $sql = "INSERT INTO categorie(name,description) VALUES(?,?)";
    $stm = $conn->prepare($sql);
    $stm->execute([$nom,$description]);

    $succes= "Catégorie ajoutée avec succès";
    echo '<a href="listeCat.php" class="retour">Retour à la liste</a>';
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
    <div>
      <label>Nom de la catégorie</label>
      <input type="text" name="name" required>
    </div>
    <div>
      <label for="">description</label>
      <input type="text" name="description">
    </div>
    <button type="submit" name="ajouter">Ajouter</button>
</form>
</body>
</html>