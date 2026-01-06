<?php /*
session_start();
require_once "../config/db.php";
$conn = openConnexion();
    $username = "Awa";
    $email    = "awa@gmail.com";
    $passwd = "passer123";
    $role     = "admin";

    // Hachage du mot de passe
    $passwdHash = password_hash($passwd, PASSWORD_DEFAULT);
    if($conn){
        $sql = "INSERT INTO utilisateur (username, email, passwd, role) VALUES (?, ?, ?, ?)";

        $stm = $conn->prepare($sql);
        $stm->execute([$username, $email, $passwdHash, $role]);

        echo "Administrateur créé avec succès";
       echo '<button><a href="connexion.php">Se connecter</a></button>';
    }else{
        echo "Erreur de connexion";
    }

?>
