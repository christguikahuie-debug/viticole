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

// Vérifier si un cépage est passé en paramètre
if (!isset($_GET['nom'])) {
    die("Aucun cépage spécifié");
}

$nom = $conn->real_escape_string($_GET['nom']);
$sql = "SELECT * FROM cepage WHERE nom_cep='$nom'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture Cépage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 60%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background: #4facfe;
            color: white;
            width: 30%;
        }
        .btn-print {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background: #00c6ff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-print:hover {
            background: #4facfe;
        }
    </style>
</head>
<body>

<h2>Facture Cépage</h2>

<?php
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Prix renseigné dans le formulaire
    $prix_formulaire = (float)$row['prix_cep'];

    // Prix additionnel en fonction de la couleur
    $prix_couleur = 0;
    switch(strtolower($row['couleur_cep'])) {
        case "blanc": $prix_couleur = 2000; break;
        case "rouge": $prix_couleur = 3000; break;
        case "vert":  $prix_couleur = 4000; break;
        default: $prix_couleur = 1000; // prix par défaut
    }

    // Prix global = prix du formulaire + prix couleur
    $prix_global = $prix_formulaire + $prix_couleur;

    // Calcul TVA et TTC
    $tva = 0.18; // 18%
    $prix_ht = $prix_global;
    $montant_tva = $prix_ht * $tva;
    $prix_ttc = $prix_ht + $montant_tva;

    echo "<table>
            <tr><th>Nom</th><td>".$row['nom_cep']."</td></tr>
            <tr><th>Teneur en sucre</th><td>".$row['teneur_cep']."</td></tr>
            <tr><th>Région</th><td>".$row['region_cep']."</td></tr>
            <tr><th>Couleur</th><td>".$row['couleur_cep']."</td></tr>
            <tr><th>Prix saisi (formulaire)</th><td>".number_format($prix_formulaire,0,","," ")." FCFA</td></tr>
            <tr><th>Prix additionnel (couleur)</th><td>".number_format($prix_couleur,0,","," ")." FCFA</td></tr>
            <tr><th>Prix global</th><td>".number_format($prix_global,0,","," ")." FCFA</td></tr>
            <tr><th>Prix HT</th><td>".number_format($prix_ht,0,","," ")." FCFA</td></tr>
            <tr><th>TVA (18%)</th><td>".number_format($montant_tva,0,","," ")." FCFA</td></tr>
            <tr><th>Prix TTC</th><td>".number_format($prix_ttc,0,","," ")." FCFA</td></tr>
          </table>";
} else {
    echo "<p style='text-align:center;color:red;'>Cépage introuvable.</p>";
}
$conn->close();
?>

<button class="btn-print" onclick="window.print()">Imprimer</button>

</body>
</html>
