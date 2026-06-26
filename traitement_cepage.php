<?php
if (isset($_POST['ok'])) {

    if (
        !empty($_POST['nom']) &&
        !empty($_POST['teneur']) &&
        !empty($_POST['region']) &&
        !empty($_POST['couleur'])&&
        !empty($_POST['prix_cep'])
    ) {

        $nom = htmlspecialchars($_POST['nom']);
        $teneur = htmlspecialchars($_POST['teneur']);
        $region = htmlspecialchars($_POST['region']);
        $couleur = htmlspecialchars($_POST['couleur']);
        $prix = htmlspecialchars($_POST['prix_cep']);

        $base = mysqli_connect("localhost", "root", "", "bd_viticole");

        if (!$base) {
            die("Erreur connexion DB");
        }

        $stmt = mysqli_prepare(
            $base,
            "INSERT INTO cepage (nom_cep, teneur_cep, region_cep, couleur_cep, prix_cep)
             VALUES (?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "sssss", $nom, $teneur, $region, $couleur, $prix);

        if (mysqli_stmt_execute($stmt)) {
           // Après l'insertion réussie
            header("Location: imprimer_cepage.php?nom_cep=".$_POST['nom']);
              exit();

        } else {
            header("Location: erreur_cepage.html");
            exit();
        }

    } else {
        header("Location: vide_cepage.html");
        exit();
    }
}
?>