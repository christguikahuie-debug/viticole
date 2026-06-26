<?php
session_start();

if (isset($_POST['login'])) {

    if (!empty($_POST['email']) && !empty($_POST['mdp'])) {

        $email = htmlspecialchars($_POST['email']);
        $mdp = $_POST['mdp'];

        // Connexion à la base
        $base = mysqli_connect("localhost", "root", "", "bd_viticole");

        if (!$base) {
            die("Erreur de connexion : " . mysqli_connect_error());
        }

        // 🔎 Vérifier si l'email existe
        $stmt = mysqli_prepare($base, "SELECT * FROM utilisateur WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {

            // 🔐 Vérifier mot de passe
            if (password_verify($mdp, $user['mdp'])) {

                // ==========================
                // ✅ SESSION UTILISATEUR
                // ==========================
                $_SESSION['user'] = $email; // ou $user['id'] si tu as un id

                // Exemple ajouté proprement
                // (tu peux aussi stocker plus d'infos si besoin)
                $_SESSION['email'] = $email;

                header("Location: menu_test.php");
                exit();

            } else {
                // ❌ Mot de passe incorrect
                header("Location: connexion.php?error=password");
                exit();
            }

        } else {
            // ❌ Email incorrect
            header("Location: connexion.php?error=email");
            exit();
        }

    } else {
        // ❌ Champs vides
        header("Location: connexion.php?error=empty");
        exit();
    }
}
?>