<?php
session_start();
require_once "../config/db.php";
$conn = openConnexion();

if(!isset($_SESSION["role"]) || $_SESSION["role"] != "admin"){
    echo "Accès refusé";
}

$id = $_GET["id"];
$cat = null;
if($id){
    $sql = "SELECT * FROM categorie WHERE id=?";
    $stm = $conn->prepare($sql);
    $stm->execute([$id]);
    $cat = $stm->fetch();
}

if(isset($_POST["modifier"])) {
    $id  = $_POST["id"];
    $nom = $_POST["name"];
    $sql = "UPDATE categorie SET name=? WHERE id=?";
    $stm = $conn->prepare($sql);
    $stm->execute([$nom, $id]);

    $succes= "Catégorie modifiée avec succès";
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
        <input type="hidden" name="id" value="<?= $cat["id"] ?>">
        <label>Nom de la catégorie</label>
        <input type="text" name="name" value="<?= htmlspecialchars($cat["name"]) ?>" required>
        <button type="submit" name="modifier">Modifier</button>
    </form>
</body>
</html>