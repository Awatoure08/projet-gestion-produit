<?php
session_start();
require_once "../config/db.php";
$conn = openConnexion();

// Vérifier que seul l'admin peut supprimer
if(!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin"){
    echo "Accès refusé";
}

// Récupérer l'ID du produit depuis l'URL
$id = $_GET["id"];

if($id){
    // Confirmation avant suppression
    if(isset($_POST["confirmer"])) {
        $sql = "DELETE FROM produit WHERE id=?";
        $stm = $conn->prepare($sql);
        $stm->execute([$id]);

        echo '<p class="succes">Produit supprimée avec succès</p>';
        echo '<a href="listeProd.php" class="retour">Retour à la liste</a>';
    }
} else {
    echo "ID manquant";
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
    <h3>Supprimer un produit</h3>
    <p>Voulez-vous vraiment supprimer ce produit ?</p>
    <form method="post">
        <button type="submit" name="confirmer">Oui, supprimer</button>
        <a href="listeProd.php" class="annuler">Annuler</a>
    </form>
</body>
</html>