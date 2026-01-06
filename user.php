<?php
session_start();
require_once "../config/db.php";

    if(isset($_POST["inscrir"])) {
    $username=$_POST["username"];
    $email=$_POST["email"];
    $passwd=$_POST["passwd"];
    $conn = openConnexion();

    // Hachage du mot de passe
    $hash = password_hash($passwd, PASSWORD_DEFAULT);
    if($conn){
        $sql = "INSERT INTO utilisateur(username,email,passwd) VALUES(?,?,?)";
        $stm = $conn->prepare($sql);
        $stm ->execute([$username,$email,$hash]);
        echo "Utilisateur créer avec succes";
       echo '<button><a href="connexion.php">Se connexion</a></button>';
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
    <title>Document</title>
</head>
<body>
    <form action="inscription.php" method="post">
        <div>
            <label for="">Nom d'utilisateur</label>
            <input type="text" name="username" required>
        </div>
        <div>
            <label for="">Email</label>
            <input type="email" name="email" required>
        </div>
        <div>
            <label for="">Mots de pass</label>
            <input type="password" name="passwd" required>
        </div>
        <div>
            <button name="inscrir">S'inscrir</button>
        </div>
    </form>
</body>
</html>