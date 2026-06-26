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
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des livraisons</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }
        th { background: #eee; }
        a { margin: 0 5px; text-decoration: none; color: blue; }
        .search-box { text-align: center; margin: 20px; }
        input[type="text"] { padding: 5px; width: 250px; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Liste des livraisons</h2>

    <!-- Champ de recherche -->
    <div class="search-box">
        <input type="text" id="search" placeholder="Rechercher une livraison...">
    </div>

    <!-- Zone où les résultats seront injectés -->
    <div id="resultats"></div>

    <script>
        // Fonction AJAX
        document.getElementById("search").addEventListener("keyup", function() {
            let motcle = this.value;

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "recherche_livraison.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            xhr.onload = function() {
                if (this.status == 200) {
                    document.getElementById("resultats").innerHTML = this.responseText;
                }
            };

            xhr.send("search=" + motcle);
        });

        // Charger toutes les livraisons au départ
        window.onload = function() {
            document.getElementById("search").dispatchEvent(new Event("keyup"));
        };
    </script>
</body>
</html>
