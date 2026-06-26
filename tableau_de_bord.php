<?php
// Connexion à la base
$host = "localhost";
$user = "root"; // à adapter
$pass = "";     // à adapter
$dbname = "bd_viticole";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Compter les enregistrements dans chaque table
function compter($conn, $table) {
    $sql = "SELECT COUNT(*) as total FROM $table";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'];
}

$total_negociants = compter($conn, "negociant");
$total_cuves      = compter($conn, "cuve");
$total_livraisons = compter($conn, "livraison");
$total_cepages    = compter($conn, "cepage");
$total_contrats   = compter($conn, "contrat");

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord viticole</title>
    <style>
        /* =========================
           GLOBAL
        ========================== */
        body {
            font-family: 'Segoe UI', sans-serif;
            background: url('images/vignoble.jpg') no-repeat center center fixed; /* ton image */
            background-size: cover;
            color: white;
            margin: 0;
            padding: 40px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: fadeIn 1s ease-in-out;
        }

        /* =========================
           DASHBOARD
        ========================== */
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
            gap: 30px;
            width: 90%;
            max-width: 1200px;
        }

        /* =========================
           CARDS
        ========================== */
        .card {
            background: rgba(0,0,0,0.6); /* semi-transparent pour lisibilité */
            padding: 40px 25px;
            text-align: center;
            border-radius: 20px;
            backdrop-filter: blur(5px);
            transition: transform 0.4s, box-shadow 0.4s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .card h2 {
            font-size: 48px;
            margin-bottom: 10px;
            font-weight: bold;
            color: #facc15; /* jaune doré pour contraste */
        }

        .card p {
            font-size: 20px;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        .card a {
            display: inline-block;
            padding: 12px 25px;
            background: #facc15;
            color: #111;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .card a:hover {
            background: #2563eb;
            color: white;
            box-shadow: 0 8px 20px rgba(37,99,235,0.5);
        }

        .card:hover {
            transform: translateY(-12px) scale(1.03);
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
        }

        /* =========================
           ANIMATIONS
        ========================== */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* =========================
           RESPONSIVE
        ========================== */
        @media(max-width:600px){
            .card h2 { font-size: 36px; }
            .card p { font-size: 16px; }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <div class="card">
            <h2><?php echo $total_negociants; ?></h2>
            <p>Négociants</p>
            <a href="liste_negociant.php">Voir la liste</a>
        </div>
        <div class="card">
            <h2><?php echo $total_cuves; ?></h2>
            <p>Cuves</p>
            <a href="liste_cuve.php">Voir la liste</a>
        </div>
        <div class="card">
            <h2><?php echo $total_livraisons; ?></h2>
            <p>Livraisons</p>
            <a href="liste_livraison.php">Voir la liste</a>
        </div>
        <div class="card">
            <h2><?php echo $total_cepages; ?></h2>
            <p>Cépages</p>
            <a href="liste_cepage.php">Voir la liste</a>
        </div>
        <div class="card">
            <h2><?php echo $total_contrats; ?></h2>
            <p>Contrats</p>
            <a href="liste_contrat.php">Voir la liste</a>
        </div>
    </div>
</body>
</html>
