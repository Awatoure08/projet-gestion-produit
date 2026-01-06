<?php
session_start();
require_once "../config/db.php";
$conn = openConnexion();

// Vérifier que seul l'admin peut accéder
if(!isset($_SESSION["role"]) || $_SESSION["role"] != "admin"){
    echo "Accès refusé";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="../style.css">
</head>
    
</head>
<body>
    <h2>Tableau de bord Administrateur</h2>
    <h3>Bienvenue, <?= htmlspecialchars($_SESSION["connecte"]) ?> !</h3>
    <div class="menu">
        <a href="../produits/listeProd.php">Gérer les Produits</a>
        <a href="../categories/listeCat.php">Gérer les Catégories</a>
        <a href="../user/deconnexion.php">Déconnexion</a>
    </div>

    
    <?php
    // Compter les produits
    $nbProduits = $conn->query("SELECT COUNT(*) FROM produit")->fetchColumn();
    // Compter les catégories
    $nbCategories = $conn->query("SELECT COUNT(*) FROM categorie")->fetchColumn();
    // Compter les utilisateurs
    $nbUsers = $conn->query("SELECT COUNT(*) FROM utilisateur")->fetchColumn();
    ?>
    <ul>
        <li>Nombre de Produits : <?= $nbProduits ?></li>
        <li>Nombre de Catégories : <?= $nbCategories ?></li>
        <li>Nombre d'Utilisateurs : <?= $nbUsers ?></li>
    </ul>
</body>
</html>