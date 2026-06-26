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
    $id = $_GET['id']; // lett_cuv est une chaîne

    // Si le formulaire est soumis
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $lett_cuv = $_POST['lett_cuv'];
        $cap_cuv = $_POST['cap_cuv'];
        $id_neg = $_POST['id_neg'];
        $nom_cep = $_POST['nom_cep'];

        // Requête préparée pour mise à jour
        $stmt = $conn->prepare("UPDATE cuve SET cap_cuv = ?, id_neg = ?, nom_cep = ? WHERE lett_cuv = ?");
        $stmt->bind_param("siss", $cap_cuv, $id_neg, $nom_cep, $lett_cuv);

        if ($stmt->execute()) {
            header("Location: liste_cuve.php?msg=updated");
            exit();
        } else {
            echo "Erreur lors de la mise à jour : " . $stmt->error;
        }

        $stmt->close();
    } else {
        // Récupérer les données existantes
        $stmt = $conn->prepare("SELECT lett_cuv, cap_cuv, id_neg, nom_cep FROM cuve WHERE lett_cuv = ?");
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

                <title>Modifier négociant</title>
            </head>
            <body>
                <h2>Modifier le négociant</h2>
            <form method="post">
                <label>Lettre Cuve :</label>
                <input type="text" name="lett_cuv" value="<?php echo htmlspecialchars($row['lett_cuv']); ?>" readonly><br>

                <label>Capacité :</label>
                <input type="text" name="cap_cuv" value="<?php echo htmlspecialchars($row['cap_cuv']); ?>"><br>

                <label>ID Négociant :</label>
                <input type="text" name="id_neg" value="<?php echo htmlspecialchars($row['id_neg']); ?>"><br>

                <label>Nom Cépage :</label>
                <input type="text" name="nom_cep" value="<?php echo htmlspecialchars($row['nom_cep']); ?>"><br>

                <button type="submit">Modifier</button>
            </form>
            </body>
            </html>
            <?php
        } else {
            echo "Cuve introuvable.";
        }

        $stmt->close();
    }
} else {
    echo "Identifiant manquant.";
}

$conn->close();
?>
