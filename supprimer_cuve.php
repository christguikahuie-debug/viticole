<?php
// Connexion à la base
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "bd_viticole";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id']; // lett_cuv est une chaîne (varchar), pas un entier

    // Requête préparée pour éviter les injections SQL
    $stmt = $conn->prepare("DELETE FROM cuve WHERE lett_cuv = ?");
    $stmt->bind_param("s", $id);

    if ($stmt->execute()) {
        // Redirection avec message de succès
        header("Location: liste_cuve.php?msg=success");
        exit();
    } else {
        // Redirection avec message d'erreur
        header("Location: liste_cuve.php?msg=error");
        exit();
    }

    $stmt->close();
} else {
    // Redirection si aucun identifiant n'est fourni
    header("Location: liste_cuve.php?msg=missing_id");
    exit();
}

$conn->close();
?>
