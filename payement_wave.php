<?php
// Configuration Wave
$apiKey = "TA_CLE_API"; // fournie par Wave
$apiUrl = "https://api.wave.com/payment"; // endpoint fictif, à adapter selon la doc officielle

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $montant = intval($_POST["montant"]);
    $telephone = $_POST["telephone"];

    // Préparer les données
    $data = [
        "amount" => $montant,
        "currency" => "XOF",
        "phone" => $telephone
    ];

    // Envoyer la requête vers Wave
    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $apiKey",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);

    // Vérifier le statut
    if (isset($result["status"]) && $result["status"] == "success") {
        echo "<p style='color:green;font-weight:bold;'>✅ Paiement validé avec succès !</p>";
    } else {
        echo "<p style='color:red;font-weight:bold;'>❌ Échec du paiement. Veuillez réessayer.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement Wave</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg,#0ea5e9,#2563eb);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .form-container {
            background: rgba(0,0,0,0.6);
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            text-align: center;
        }
        input {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
        }
        button {
            padding: 12px 25px;
            background: #facc15;
            border: none;
            border-radius: 30px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #2563eb;
            color: white;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Paiement avec Wave</h2>
        <form method="post" action="">
            <input type="text" name="telephone" placeholder="Numéro Wave (ex: 0700000000)" required><br>
            <input type="number" name="montant" placeholder="Montant en XOF" required><br>
            <button type="submit">Payer</button>
        </form>
    </div>
</body>
</html>
