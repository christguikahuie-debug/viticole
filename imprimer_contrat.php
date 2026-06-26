<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "bd_viticole";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    die("Aucun contrat spécifié");
}

$id = $conn->real_escape_string($_GET['id']);
$sql = "SELECT * FROM contrat WHERE id_con='$id'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu Contrat</title>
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
            width: 70%; 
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
            background: #2563eb; 
            color: white; 
            width: 30%; 
        }
        .btn-print { 
            display: block; 
            margin: 20px auto; 
            padding: 10px 20px; 
            background: #10b981; 
            color: white; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-weight: bold; 
        }
        .btn-print:hover { 
            background: #059669; 
        }
        .articles {
            width: 70%;
            margin: 30px auto;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        .articles h3 {
            margin-bottom: 10px;
            color: #2563eb;
        }
        .articles ul {
            margin-left: 20px;
        }
    </style>
</head>
<body>

<h2>Reçu de Contrat</h2>

<?php
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    echo "<table>
            <tr><th>Identifiant</th><td>".$row['id_con']."</td></tr>
            <tr><th>Nom</th><td>".$row['nom_con']."</td></tr>
            <tr><th>Quantité</th><td>".$row['Qte_con']."</td></tr>
            <tr><th>Montant</th><td>".number_format($row['montant_con'],0,","," ")." FCFA</td></tr>
            <tr><th>Échéance</th><td>".$row['echeance_con']."</td></tr>
            <tr><th>Date</th><td>".$row['dat_con']."</td></tr>
            <tr><th>Modalité de paiement</th><td>".$row['modalite_con']."</td></tr>
          </table>";

    // Articles relatifs au contrat
    echo "<div class='articles'>
            <h3>Articles du contrat</h3>
            <ul>
                <li>Article 1 : Le fournisseur s’engage à livrer la quantité convenue dans les délais fixés.</li>
                <li>Article 2 : Le paiement sera effectué selon la modalité indiquée ci-dessus.</li>
                <li>Article 3 : En cas de retard de livraison, une pénalité de 5% sera appliquée.</li>
                <li>Article 4 : Le présent contrat est valable jusqu’à l’échéance mentionnée.</li>
            </ul>
          </div>";
} else {
    echo "<p style='text-align:center;color:red;'>Contrat introuvable.</p>";
}
$conn->close();
?>

<button class="btn-print" onclick="window.print()">Imprimer</button>

</body>
</html>
