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
    $id = $_GET['id']; // id_con est une chaîne (varchar)

    // Si le formulaire est soumis
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_con = $_POST['id_con']; // clé primaire, readonly
        $nom_con = $_POST['nom_con'];
        $Qte_con = $_POST['Qte_con'];
        $echeance_con = $_POST['echeance_con'];
        $dat_con = $_POST['dat_con'];

        // Requête préparée pour mise à jour
        $stmt = $conn->prepare("UPDATE contrat SET nom_con = ?, Qte_con = ?, echeance_con = ?, dat_con = ? WHERE id_con = ?");
        $stmt->bind_param("sssss", $nom_con, $Qte_con, $echeance_con, $dat_con, $id_con);

        if ($stmt->execute()) {
            header("Location: liste_contrat.php?msg=updated");
            exit();
        } else {
            echo "Erreur lors de la mise à jour : " . $stmt->error;
        }

        $stmt->close();
    } else {
        // Récupérer les données existantes
        $stmt = $conn->prepare("SELECT id_con, nom_con, Qte_con, echeance_con, dat_con FROM contrat WHERE id_con = ?");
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
                <title>Modifier contrat</title>
            </head>
            <body>
                <h2>Modifier le contrat</h2>
                <form method="post">
                    <label>ID Contrat :</label>
                    <input type="text" name="id_con" value="<?php echo htmlspecialchars($row['id_con']); ?>" readonly><br>

                    <label>Nom Contrat :</label>
                    <input type="text" name="nom_con" value="<?php echo htmlspecialchars($row['nom_con']); ?>"><br>

                    <label>Quantité :</label>
                    <input type="text" name="Qte_con" value="<?php echo htmlspecialchars($row['Qte_con']); ?>"><br>

                    <label>Échéance :</label>
                    <input type="date" name="echeance_con" value="<?php echo htmlspecialchars($row['echeance_con']); ?>"><br>

                    <label>Date Contrat :</label>
                    <input type="date" name="dat_con" value="<?php echo htmlspecialchars($row['dat_con']); ?>"><br>

                    <button type="submit">Modifier</button>
                </form>
            </body>
            </html>
            <?php
        } else {
            echo "Contrat introuvable.";
        }

        $stmt->close();
    }
} else {
    echo "Identifiant manquant.";
}

$conn->close();
?>
