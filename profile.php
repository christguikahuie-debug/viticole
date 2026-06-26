<?php
session_start();
$base = mysqli_connect("localhost", "root", "", "bd_viticole");
if(!$base){
    die("Erreur connexion : " . mysqli_connect_error());
}

if(!isset($_SESSION['email'])){
    header("Location: connexion.php");
    exit();
}

$email = $_SESSION['email'];

// Récupération des infos utilisateur
$stmt = mysqli_prepare($base, "SELECT nom, prenom, num, sexe, email, photo FROM utilisateur WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if(!$user){
    die("Utilisateur introuvable.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body>

<div class="content">
    <h1>Mon Profil</h1>

    <!-- Affichage de la photo actuelle -->
    <div class="avatar">
        <?php if(!empty($user['photo'])): ?>
            <img src="<?php echo htmlspecialchars($user['photo']); ?>" alt="Photo de profil">
        <?php else: ?>
            <i class="fas fa-user-circle"></i>
        <?php endif; ?>
    </div>

    <form method="post" action="update_profile.php" enctype="multipart/form-data">
        <label>Nom :</label>
        <input type="text" name="nom" value="<?php echo htmlspecialchars($user['nom']); ?>" required>

        <label>Prénom :</label>
        <input type="text" name="prenom" value="<?php echo htmlspecialchars($user['prenom']); ?>" required>

        <label>Numéro :</label>
        <input type="text" name="num" value="<?php echo htmlspecialchars($user['num']); ?>" required>

        <label>Sexe :</label>
        <input type="text" name="sexe" value="<?php echo htmlspecialchars($user['sexe']); ?>" required>

        <label>Email :</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

        <label>Mot de passe :</label>
        <input type="password" name="mdp" placeholder="Nouveau mot de passe">

        <label>Photo de profil :</label>
        <input type="file" name="photo" accept="image/*">

        <button type="submit">Mettre à jour</button>
    </form>
</div>

</body>
</html>
