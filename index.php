<?php
require_once "config/db.php";
session_start();

$conn = openConnexion();
// Récupérer tous les produits avec leur catégorie
$sql = "SELECT p.*, c.name AS categorie 
        FROM produit p 
        LEFT JOIN categorie c ON p.categorie_id = c.id";
$stm = $conn->prepare($sql);
$stm->execute();
$produits = $stm->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h3>Catalogue Produits</h3>
        <div class="container">
            <?php if(!isset($_SESSION["connecte"])){ ?>
                <button><a href="user/connexion.php">Connexion</a></button>
                <button><a href="user/inscription.php">Inscription</a></button>
            <?php }else{ ?>
                <p>Bienvenue <?= htmlspecialchars($_SESSION["connecte"]) ?> !</p>
                <button><a href="produits/listeProd.php">Liste des produits</a></button>
                <button><a href="user/deconnexion.php">Déconnexion</a></button>
            <?php } ?>
        </div>
    </div>
    <hr>
    <?php foreach($produits as $prod){ ?>
    <div class="cat">
        <h4><?= htmlspecialchars($prod["name"]) ?></h4>
        <p><?= htmlspecialchars($prod["description"]) ?></p>
        <p>Prix: <?= $prod["prix"] ?> FCFA</p>
        <p>Quantité: <?= $prod["quantite"] ?></p>
        <p>Catégorie: <?= htmlspecialchars($prod["categorie"]) ?></p>
    </div>
    <?php } ?>
</body>
</html>