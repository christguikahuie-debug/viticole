<?php
session_start();
$base = mysqli_connect("localhost", "root", "", "bd_viticole");
if(!$base){
    die("Erreur connexion : " . mysqli_connect_error());
}

if(isset($_SESSION['email'])){
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $num = htmlspecialchars($_POST['num']);
    $sexe = htmlspecialchars($_POST['sexe']);
    $email = htmlspecialchars($_POST['email']);
    $mdp = !empty($_POST['mdp']) ? password_hash($_POST['mdp'], PASSWORD_DEFAULT) : null;

    // Gestion de la photo
    $photoPath = null;
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
        $uploadDir = "uploads/";
        if(!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $photoPath = $uploadDir . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath);
    }

    if($mdp && $photoPath){
        $stmt = mysqli_prepare($base, "UPDATE utilisateur SET nom=?, prenom=?, num=?, sexe=?, email=?, mdp=?, photo=? WHERE email=?");
        mysqli_stmt_bind_param($stmt, "ssssssss", $nom, $prenom, $num, $sexe, $email, $mdp, $photoPath, $_SESSION['email']);
    } elseif($mdp){
        $stmt = mysqli_prepare($base, "UPDATE utilisateur SET nom=?, prenom=?, num=?, sexe=?, email=?, mdp=? WHERE email=?");
        mysqli_stmt_bind_param($stmt, "sssssss", $nom, $prenom, $num, $sexe, $email, $mdp, $_SESSION['email']);
    } elseif($photoPath){
        $stmt = mysqli_prepare($base, "UPDATE utilisateur SET nom=?, prenom=?, num=?, sexe=?, email=?, photo=? WHERE email=?");
        mysqli_stmt_bind_param($stmt, "sssssss", $nom, $prenom, $num, $sexe, $email, $photoPath, $_SESSION['email']);
    } else {
        $stmt = mysqli_prepare($base, "UPDATE utilisateur SET nom=?, prenom=?, num=?, sexe=?, email=? WHERE email=?");
        mysqli_stmt_bind_param($stmt, "ssssss", $nom, $prenom, $num, $sexe, $email, $_SESSION['email']);
    }

    if(mysqli_stmt_execute($stmt)){
        $_SESSION['email'] = $email; // mise à jour session
        header("Location: profile.php");
        exit();
    } else {
        die("Erreur mise à jour : " . mysqli_stmt_error($stmt));
    }
}
?>
