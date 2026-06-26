<?php
if (isset($_POST['ok'])) {

    if (
        !empty($_POST['nom']) &&
        !empty($_POST['prenom']) &&
        !empty($_POST['num']) &&
        !empty($_POST['sexe'])&&
        !empty($_POST['email']) &&
        !empty($_POST['mdp'])
    ) {

        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $num = htmlspecialchars($_POST['num']);
        $sexe = htmlspecialchars($_POST['sexe']);
        $email = htmlspecialchars($_POST['email']);
        $mdpuser =password_hash($_POST['mdp'], PASSWORD_DEFAULT);


        $base = mysqli_connect("localhost", "root", "", "bd_viticole");

        if (!$base) {
            die("Erreur connexion DB");
        }

        $stmt = mysqli_prepare($base,
            "INSERT INTO utilisateur (nom, prenom, num, sexe, email, mdp)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "ssssss", $nom, $prenom, $num, $sexe, $email, $mdpuser);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: succes_inscription.php");
            exit();
        } else {
            header("Location: erreur_client.html");
              exit();
        }

    } else {
        header("Location: inscription.php?error=vide");
        exit();
    }
}
?>