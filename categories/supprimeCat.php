<?php
session_start();
require_once "../config/db.php";
$conn = openConnexion();

if(!isset($_SESSION["role"]) || $_SESSION["role"] != "admin"){
    echo "Accès refusé";
}

$id = $_GET["id"];

if($id){
    if(isset($_POST["confirmer"])) {
        // Vérifier si des produits sont associés à cette catégorie
        $verif = $conn->prepare("SELECT COUNT(*) FROM produit WHERE categorie_id=?");
        $verif->execute([$id]);
        $nbProduits = $verif->fetchColumn();
        if($nbProduits>0){
            echo "Impossible de supprimer : cette catégorie contient encore $nbProduits produits";
            echo '<a href="listeCat.php" class="retour">Retour à la liste</a>';
        } else {
            // Suppression autorisée
            $sql = "DELETE FROM categorie WHERE id=?";
            $stm = $conn->prepare($sql);
            $stm->execute([$id]);

            echo '<p class="succes">Catégorie supprimée avec succès</p>';
            echo '<a href="listeCat.php" class="retour">Retour à la liste</a>';
        }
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
    
    <h3>Supprimer une catégorie</h3>
    <form method="post">
        <p>Voulez-vous vraiment supprimer cette catégorie (ID = <?= htmlspecialchars($id) ?>) ?</p>
        <button type="submit" name="confirmer">Oui, supprimer</button>
        <a href="listeCat.php" class="annuler">Annuler</a>
    </form>
</body>
</html>