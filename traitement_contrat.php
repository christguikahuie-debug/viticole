<?php

if(isset($_POST['ok']))
{
    if(
        !empty($_POST['id_con']) &&
        !empty($_POST['nom_con']) &&
        !empty($_POST['Qte_con']) &&
        !empty($_POST['montant_con']) &&
        !empty($_POST['echeance_con']) &&
        !empty($_POST['dat_con']) &&
        !empty($_POST['modalite_con'])
    )
    {
        $num = htmlspecialchars($_POST['id_con']);
        $nom = htmlspecialchars($_POST['nom_con']);
        $Qte = htmlspecialchars($_POST['Qte_con']);
        $montant = htmlspecialchars($_POST['montant_con']);
        $echeance = htmlspecialchars($_POST['echeance_con']);
        $dat = htmlspecialchars($_POST['dat_con']);
        $modalite = htmlspecialchars($_POST['modalite_con']);

        $base = mysqli_connect("localhost","root","","bd_viticole");

        if(!$base)
        {
            die("Erreur connexion : " . mysqli_connect_error());
        }

        $stmt = mysqli_prepare(
            $base,
            "INSERT INTO contrat(id_con, nom_con, Qte_con, montant_con, echeance_con, dat_con, modalite_con)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        if(!$stmt)
        {
            die("Erreur préparation : " . mysqli_error($base));
        }

        mysqli_stmt_bind_param(
            $stmt,
            "sssisss",
            $num,
            $nom,
            $Qte,
            $montant,
            $echeance,
            $dat,
            $modalite       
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