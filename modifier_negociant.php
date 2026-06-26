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
    $id = $_GET['id']; // id_neg est un entier

    // Si le formulaire est soumis
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_neg = $_POST['id_neg'];
        $nom_neg = $_POST['nom_neg'];
        $prenom_neg = $_POST['prenom_neg'];
        $tel_neg = $_POST['tel_neg'];

        // Requête préparée pour mise à jour
        $stmt = $conn->prepare("UPDATE negociant SET nom_neg = ?, prenom_neg = ?, tel_neg = ? WHERE id_neg = ?");
        $stmt->bind_param("sssi", $nom_neg, $prenom_neg, $tel_neg, $id_neg);

        if ($stmt->execute()) {
            header("Location: liste_negociant.php?msg=updated");
            exit();
        } else {
            echo "Erreur lors de la mise à jour : " . $stmt->error;
        }

        $stmt->close();
    } else {
        // Récupérer les données existantes
        $stmt = $conn->prepare("SELECT id_neg, nom_neg, prenom_neg, tel_neg FROM negociant WHERE id_neg = ?");
        $stmt->bind_param("i", $id);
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
                    <label>ID Négociant :</label>
                    <input type="text" name="id_neg" value="<?php echo htmlspecialchars($row['id_neg']); ?>" readonly><br>

                    <label>Nom :</label>
                    <input type="text" name="nom_neg" value="<?php echo htmlspecialchars($row['nom_neg']); ?>"><br>

                    <label>Prénom :</label>
                    <input type="text" name="prenom_neg" value="<?php echo htmlspecialchars($row['prenom_neg']); ?>"><br>

                    <label>Téléphone :</label>
                    <input type="text" name="tel_neg" value="<?php echo htmlspecialchars($row['tel_neg']); ?>"><br>

                    <button type="submit">Modifier</button>
                </form>
            </body>
            </html>
            <?php
        } else {
            echo "Négociant introuvable.";
        }

        $stmt->close();
    }
} else {
    echo "Identifiant manquant.";
}

$conn->close();
?>
