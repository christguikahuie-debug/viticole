<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "bd_viticole";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

$search = "";
if (isset($_POST['search'])) {
    $search = $conn->real_escape_string($_POST['search']);
}

$sql = "SELECT * FROM cepage 
        WHERE nom_cep LIKE '%$search%'
           OR teneur_cep LIKE '%$search%'
           OR region_cep LIKE '%$search%'
           OR couleur_cep LIKE '%$search%'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats de recherche</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f4f7fb, #e0f2fe);
            color: #333;
            margin: 0;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 30px auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            animation: fadeIn 0.8s ease-in-out;
        }
        th, td {
            padding: 14px 18px;
            text-align: center;
        }
        th {
            background: linear-gradient(90deg, #2563eb, #3b82f6);
            color: white;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        td {
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }
        tr:hover td {
            background: #f0f9ff;
            transition: 0.3s;
        }
        a {
            text-decoration: none;
            font-weight: bold;
            padding: 6px 12px;
            border-radius: 6px;
            transition: 0.3s;
            margin: 0 3px;
            display: inline-block;
        }
        a[href*="supprimer"] {
            background: #ef4444;
            color: white;
        }
        a[href*="supprimer"]:hover {
            background: #dc2626;
            box-shadow: 0 4px 10px rgba(239,68,68,0.4);
        }
        a[href*="modifier"] {
            background: #3b82f6;
            color: white;
        }
        a[href*="modifier"]:hover {
            background: #2563eb;
            box-shadow: 0 4px 10px rgba(37,99,235,0.4);
        }
        a[href*="imprimer"] {
            background: #10b981;
            color: white;
        }
        a[href*="imprimer"]:hover {
            background: #059669;
            box-shadow: 0 4px 10px rgba(16,185,129,0.4);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<?php
echo "<table>
        <tr>
            <th>Nom</th>
            <th>Teneur</th>
            <th>Région</th>
            <th>Couleur</th>
            <th>Actions</th>
        </tr>";

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["nom_cep"]."</td>
                <td>".$row["teneur_cep"]."</td>
                <td>".$row["region_cep"]."</td>
                <td>".$row["couleur_cep"]."</td>
                <td>
                    <a href='supprimer_cepage.php?nom=".$row["nom_cep"]."'>Supprimer</a>
                    <a href='modifier_cepage.php?nom=".$row["nom_cep"]."'>Modifier</a>
                    <a href='imprimer_cepage.php?nom=".$row["nom_cep"]."' target='_blank'>Imprimer</a>
                </td>
              </tr>";
    }
    echo "<tr><td colspan='5'>Total : ".$result->num_rows."</td></tr>";
} else {
    echo "<tr><td colspan='5'>Aucun cépage trouvé</td></tr>";
}

echo "</table>";

$conn->close();
?>

</body>
</html>
