<?php
session_start();
require_once "../config/db.php";

    if(isset($_POST["inscrir"])) {
    $username=$_POST["username"];
    $email=$_POST["email"];
    $passwd=$_POST["passwd"];
    $conn = openConnexion();

    // Hachage du mot de passe
    $passwdHash = password_hash($passwd, PASSWORD_DEFAULT);
    if($conn){
        $sql = "INSERT INTO utilisateur(username,email,passwd) VALUES(?,?,?)";
        $stm = $conn->prepare($sql);
        $stm ->execute([$username,$email,$passwdHash]);
        $succes= "Utilisateur créer avec succes";
    }else{
        echo "Erreur de connexion";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="login-box">
        <h2>Inscription</h2>
        <?php if(isset($succes)){ ?>
            <div class="succes"><?= $succes ?></div>
            <button><a href="connexion.php">Se connecter</a></button>
        <?php } ?>
        <form action="" method="post">
            <div>
                <label>Nom d'utilisateur</label>
                <input type="text" name="username" required>
            </div>
            <div>
                <label>Email</label>
                <input type="text" name="email" required>
            </div>
            <div>
                <label>Mot de passe</label>
                <input type="password" name="passwd" required>
            </div>
            <div>
                <button name="inscrir">S'inscrire</button>
            </div>
        </form>
    </div>
</body>
</html>