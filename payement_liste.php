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

// Récupérer l'historique des paiements
$sql = "SELECT nom_client, telephone, statut FROM paiements ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg,#0ea5e9,#2563eb);
            color: white;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: rgba(0,0,0,0.6);
            padding: 40px;
            border-radius: 15px;
            width: 400px;
            text-align: center;
            margin-top: 30px;
        }
        h2 {
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
        }
        .payment-options {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 15px;
            margin: 20px 0;
        }
        .option {
            text-align: center;
        }
        .option img {
            max-width: 70px;
            height: auto;
            border-radius: 50%;
            border: 3px solid white;
            padding: 5px;
            background: white;
            object-fit: contain;
            display: block;
            margin: 0 auto 8px auto;
        }
        .option input[type="radio"] {
            margin-top: 5px;
        }
        button {
            padding: 12px 25px;
            background: #facc15;
            border: none;
            border-radius: 30px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
        }
        button:hover {
            background: #2563eb;
            color: white;
        }
        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            background: rgba(255,255,255,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            color: white;
        }
        th {
            background: rgba(0,0,0,0.5);
        }
        .status-finalise {
            color: #4CAF50;
            font-weight: bold;
        }
        .status-en-cours {
            color: #facc15;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Choisissez votre mode de paiement</h2>
        <form method="post" action="traitement_API_wave.php">
            
            <!-- Champ numéro de téléphone -->
            <div class="form-group">
                <input type="text" name="telephone" placeholder="Numéro de téléphone" required>
            </div>

            <!-- Champ montant -->
            <div class="form-group">
                <input type="number" name="montant" placeholder="Montant en XOF" required>
            </div>

            <!-- Options de paiement -->
            <div class="payment-options">
                <label class="option">
                    <img src="The color.jpg" alt="Orange Money">
                    <input type="radio" name="mode" value="orange" required> Orange
                </label>
                <label class="option">
                    <img src="1144758799026080346.jpg" alt="Wave">
                    <input type="radio" name="mode" value="wave" required> Wave
                </label>
                <label class="option">
                    <img src="1088041591202900235.jpg" alt="MTN Money">
                    <input type="radio" name="mode" value="mtn" required> MTN
                </label>
            </div>

            <!-- Bouton payer -->
            <button type="submit">Payer</button>
        </form>
    </div>

    <!-- Historique des paiements -->
    <h2 style="text-align:center;">Historique des paiements</h2>
    <table>
        <tr>
            <th>Nom</th>
            <th>Téléphone</th>
            <th>Statut</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$row['nom_client']."</td>";
                echo "<td>".$row['telephone']."</td>";
                if ($row['statut'] == "finalise") {
                    echo "<td class='status-finalise'>Paiement finalisé</td>";
                } else {
                    echo "<td class='status-en-cours'>Paiement en cours de traitement</td>";
                }
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3'>Aucun paiement enregistré</td></tr>";
        }
        ?>
    </table>
</body>
</html>
