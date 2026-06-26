<?php
if (isset($_POST['ok'])) {
    $num_liv = intval($_POST['num_liv']);
    $dat_reel_liv = $_POST['dat_reel_liv'];
   

    $conn = new mysqli("localhost", "root", "", "bd_viticole");
    if ($conn->connect_error) {
        die("Erreur connexion DB : " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO livraison (num_liv, dat_reel_liv) VALUES (?, ?)");
    $stmt->bind_param("iss", $num_liv, $dat_reel_liv);

    if ($stmt->execute()) {
        echo "Livraison enregistrée avec succès.";
    } else {
        echo "Erreur : " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
