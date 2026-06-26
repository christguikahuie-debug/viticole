<?php

if(isset($_POST['ok']))
{
    if(
        !empty($_POST['id_neg']) &&
        !empty($_POST['nom_neg']) &&
        !empty($_POST['prenom_neg']) &&
        !empty($_POST['tel_neg'])
    )
    {
        $id_neg = $_POST['id_neg'];
        $nom_neg = trim($_POST['nom_neg']);
        $prenom_neg = trim($_POST['prenom_neg']);
        $tel_neg = trim($_POST['tel_neg']);

        $base = mysqli_connect("localhost", "root", "", "bd_viticole");

        if(!$base)
        {
            die("Erreur de connexion : " . mysqli_connect_error());
        }

        $stmt = mysqli_prepare(
            $base,
            "INSERT INTO negociant(id_neg, nom_neg, prenom_neg, tel_neg)
             VALUES (?, ?, ?, ?)"
        );

        if(!$stmt)
        {
            die("Erreur préparation : " . mysqli_error($base));
        }

        mysqli_stmt_bind_param(
            $stmt,
            "isss",
            $id_neg,
            $nom_neg,
            $prenom_neg,
            $tel_neg
        );

        if(mysqli_stmt_execute($stmt))
        {
            header("Location: succes_cepage.html");
            exit();
        }
        else
        {
            die("Erreur insertion : " . mysqli_stmt_error($stmt));
        }
    }
    else
    {
        header("Location: vide_cepage.html");
        exit();
    }
}

?>