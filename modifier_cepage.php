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

    // Si le formulaire est soumis
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom_cep = $_POST['nom_cep']; // clé primaire, readonly
        $teneur_cep = $_POST['teneur_cep'];
        $region_cep = $_POST['region_cep'];
        $couleur_cep = $_POST['couleur_cep'];

        // Requête préparée pour mise à jour
        $stmt = $conn->prepare("UPDATE cepage SET teneur_cep = ?, region_cep = ?, couleur_cep = ? WHERE nom_cep = ?");
        $stmt->bind_param("ssss", $teneur_cep, $region_cep, $couleur_cep, $nom_cep);

        if ($stmt->execute()) {
            header("Location: liste_cepage.php?msg=updated");
            exit();
        } else {
            echo "Erreur lors de la mise à jour : " . $stmt->error;
        }

        $stmt->close();
    } else {
        // Récupérer les données existantes
        $stmt = $conn->prepare("SELECT nom_cep, teneur_cep, region_cep, couleur_cep FROM cepage WHERE nom_cep = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            ?>
            <!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <link rel="stylesheet" href="modifier.css">
                <title>Modifier cépage</title>
            </head>
            <body>
                <h2>Modifier le cépage</h2>
                <form method="post">
                    <label>Nom Cépage :</label>
                    <input type="text" name="nom_cep" value="<?php echo htmlspecialchars($row['nom_cep']); ?>" readonly><br>

                    <label>Teneur :</label>
                    <input type="text" name="teneur_cep" value="<?php echo htmlspecialchars($row['teneur_cep']); ?>"><br>

                    <label>Région :</label>
                    <input type="text" name="region_cep" value="<?php echo htmlspecialchars($row['region_cep']); ?>"><br>

                    <label>Couleur :</label>
                    <input type="text" name="couleur_cep" value="<?php echo htmlspecialchars($row['couleur_cep']); ?>"><br>

                    <button type="submit">Modifier</button>
                </form>
            </body>
            </html>
            <?php
        } else {
            echo "Cépage introuvable.";
        }

        $stmt->close();
    }
} else {
    echo "Identifiant manquant.";
}

$conn->close();
?>