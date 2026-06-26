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

// Vérifier si un identifiant est fourni
if (isset($_GET['id'])) {
    $id = $_GET['id']; // nom_cep est une chaîne (varchar)

    // Requête préparée pour éviter les injections SQL
    $stmt = $conn->prepare("DELETE FROM cepage WHERE nom_cep = ?");
    $stmt->bind_param("s", $id);

    if ($stmt->execute()) {
        // Redirection avec message de succès
        header("Location: liste_cepage.php?msg=success");
        exit();
    } else {
        // Redirection avec message d'erreur
        header("Location: liste_cepage.php?msg=error");
        exit();
    }

    $stmt->close();
} else {
    // Redirection si aucun identifiant n'est fourni
    header("Location: liste_cepage.php?msg=missing_id");
    exit();
}

$conn->close();
?>
