<?php
session_start();
require_once "../config/db.php";


if(isset($_POST["connecter"])) {
    $login  = $_POST["username"]; 
    $passwd = $_POST["passwd"];
    
    $conn = openConnexion();
    
    $sql = "SELECT * FROM utilisateur WHERE (username=? OR email=?) LIMIT 1";
    $stm = $conn->prepare($sql);
    $stm->execute([$login, $login]);
    $user = $stm->fetch();

    if ($user && password_verify($passwd, $user["passwd"])) {
        $_SESSION["connecte"] = $user["username"];
        $_SESSION["role"]     = $user["role"]; 
        
        if($user["role"] == "admin"){
            header("Location: ../admin/tableau_d_bord.php");
        } else {
            header("Location: ../index.php");
        }
    } else {
        $error = "Nom d'utilisateur ou mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="login-box">
        <h2>Connexion</h2>
        <?php if(isset($error)){ ?>
            <div class="error"><?= $error ?></div>
        <?php } ?>
        <form action="" method="post">
            <div>
                <label>Nom d'utilisateur ou email</label>
                <input type="text" name="username" required>
            </div>
            <div>
                <label>Mot de passe</label>
                <input type="password" name="passwd" required>
            </div>
            <div>
                <button name="connecter">Se connecter</button>
            </div>
        </form>
    </div>
</body>
</html>
