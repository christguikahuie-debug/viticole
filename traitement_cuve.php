<?php
if (isset($_POST['ok'])) {
    if (
        !empty($_POST['lett_cuv']) &&
        !empty($_POST['cap_cuv']) &&
        !empty($_POST['nom_cep'])
    ) {
        $lett_cuv = htmlspecialchars($_POST['lett_cuv']);
        $cap_cuv = htmlspecialchars($_POST['cap_cuv']);
        $nom_cep = htmlspecialchars($_POST['nom_cep']);

        $base = mysqli_connect("localhost", "root", "", "bd_viticole");

        if (!$base) {
            die("Erreur connexion : " . mysqli_connect_error());
        }

        $stmt = mysqli_prepare(
            $base,
            "INSERT INTO cuve (lett_cuv, cap_cuv, nom_cep)
             VALUES (?, ?, ?)"
        );

        if (!$stmt) {
            die("Erreur préparation : " . mysqli_error($base));
        }

        mysqli_stmt_bind_param(
            $stmt,
            "sss", // 3 chaînes
            $lett_cuv,
            $cap_cuv,
            $nom_cep
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: succes_cepage.html");
            exit();
        } else {
            die("Erreur insertion : " . mysqli_stmt_error($stmt));
        }
    } else {
        header("Location: vide_cepage.html");
        exit();
    }
}
?>
