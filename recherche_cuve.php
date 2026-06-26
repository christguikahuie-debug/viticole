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

$sql = "SELECT * FROM cuve 
        WHERE lett_cuv LIKE '%$search%'
           OR cap_cuv LIKE '%$search%'";

$result = $conn->query($sql);

echo "<table>
        <tr>
            <th>lettre</th>
            <th>capacite</th>
            <th>Suppr/Modif</th>
        </tr>";

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["lett_cuv"]."</td>
                <td>".$row["cap_cuv"]."</td>
                <td>
                    <a href='supprimer_cuve.php?id=".$row["lett_cuv"]."'>Supprimer</a>
                    <a href='modifier_cuve.php?id=".$row["lett_cuv"]."'>Modifier</a>
                </td>
              </tr>";
    }
    echo "<tr><td colspan='3'>Total : ".$result->num_rows."</td></tr>";
} else {
    echo "<tr><td colspan='3'>Aucun cuve trouvé</td></tr>";
}

echo "</table>";

$conn->close();
?>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats de recherche</title>
    <style>
        /* =========================
           STYLE GLOBAL
        ========================= */
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f4f7fb, #e0f2fe);
            color: #333;
            margin: 0;
            padding: 20px;
        }

        /* =========================
           TABLEAU
        ========================= */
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

        /* =========================
           LIGNES INTERACTIVES
        ========================= */
        tr:hover td {
            background: #f0f9ff;
            transition: 0.3s;
        }

        /* =========================
           LIENS ACTIONS
        ========================= */
        a {
            text-decoration: none;
            font-weight: bold;
            padding: 6px 12px;
            border-radius: 6px;
            transition: 0.3s;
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

        /* =========================
           ANIMATIONS
        ========================= */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
</body>
</html>
