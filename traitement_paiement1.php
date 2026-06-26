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
