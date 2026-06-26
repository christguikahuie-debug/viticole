<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $telephone = $_POST['telephone'];
    $montant = $_POST['montant'];

    // Vérifier le mode sélectionné (Wave uniquement ici)
    $mode = "";
    if (isset($_POST['wave'])) {
        $mode = "wave";
    } else {
        die("Mode de paiement non supporté pour cet exemple.");
    }

    // =========================
    // CONFIGURATION WAVE API
    // =========================
    $api_key = "VOTRE_API_KEY";
    $api_url = "https://api.wave.com/v1/checkout/sessions";

    // =========================
    // DONNÉES DU PAIEMENT
    // =========================
    $data = [
        "amount" => intval($montant),
        "currency" => "XOF",
        "client_reference" => uniqid("pay_"),
        "success_url" => "http://localhost/success.php",
        "error_url" => "http://localhost/error.php",
        "customer_phone" => $telephone
    ];

    // =========================
    // CURL REQUEST
    // =========================
    $ch = curl_init($api_url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $api_key",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);

    curl_close($ch);

    // =========================
    // TRAITEMENT RÉPONSE
    // =========================
    if ($err) {
        die("Erreur CURL : " . $err);
    }

    $result = json_decode($response, true);

    if ($http_code == 200 || $http_code == 201) {

        // URL de paiement Wave
        if (isset($result["wave_launch_url"])) {
            header("Location: " . $result["wave_launch_url"]);
            exit();
        } else {
            echo "Réponse reçue mais URL manquante.";
        }

    } else {
        echo "Erreur paiement Wave : <br>";
        echo $response;
    }
}
?>