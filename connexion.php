<?php
$emailError = "";
$passwordError = "";

// Récupérer les erreurs envoyées
if (isset($_GET['error'])) {
    if ($_GET['error'] == "email") {
        $emailError = "Email incorrect ";
    }
    if ($_GET['error'] == "password") {
        $passwordError = "Mot de passe incorrect";
    }
    if ($_GET['error'] == "both") {
        $emailError = "Email incorrect";
        $passwordError = "Mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="connexion.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion</title>

<style>
/* Message erreur */
.error {
    color: red;
    font-size: 13px;
    margin-top: -10px;
    margin-bottom: 10px;
}
</style>

</head>

<body>

<div class="container">
    <h2>Connexion</h2>

    <form action="traitement_connexion.php" method="post">

        <label>Email</label>
        <input type="email" name="email" placeholder="Entrez votre email" required>
        <div class="error"><?php echo $emailError; ?></div>

        <label>Mot de passe</label>
        <input type="password" name="mdp" placeholder="Entrez votre mot de passe" required>
        <div class="error"><?php echo $passwordError; ?></div>

        <input type="submit" name="login" value="Se connecter">

    </form>

    <p class="link">Pas de compte ? <a href="inscription.php">S'inscrire</a></p>
</div>

</body>
</html>