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
    <title>Liste des cuves</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
        }
        .search-box {
            text-align: center;
            padding: 15px;
            background: #f5f5f5;
        }
        .search-box input[type="text"] {
            padding: 8px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .hero-image {
            width: 100%;
            height: 200px;
            display: block;
        }
        header {
            display: flex;
            justify-content: flex-start;
            padding: 10px 20px;
            background: #f5f5f5;
        }
        header a {
            background: #4CAF50;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
        header a:hover {
            background: #45a049;
        }
        h2 {
            text-align: center;
            margin-top: 20px;
        }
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
        @media (max-width: 600px) {
            .search-box input[type="text"] {
                width: 90%;
            }
            table {
                width: 95%;
            }
        }
    </style>
</head>
<body>
    <!-- Champ de recherche -->
    <div class="search-box">
        <input type="text" id="search" placeholder="Rechercher une cuve...">
    </div>

    <!-- Image responsive -->
    <img src="Transformez Votre Espace avec cette Affiche Poster….jpg" alt="Illustration vignoble" class="hero-image">

    <!-- Bouton ajouter -->
    <header>
        <a href="cuve.php">➕ Ajouter une cuve</a>
    </header>

    <h2>Liste des cuves</h2>

    <!-- Zone où les résultats seront injectés -->
    <div id="resultats"></div>

    <script>
        // Fonction AJAX
        document.getElementById("search").addEventListener("keyup", function() {
            let motcle = this.value;

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "recherche_cuve.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            xhr.onload = function() {
                if (this.status == 200) {
                    document.getElementById("resultats").innerHTML = this.responseText;
                }
            };

            xhr.send("search=" + motcle);
        });

        // Charger toutes les cuves au départ
        window.onload = function() {
            document.getElementById("search").dispatchEvent(new Event("keyup"));
        };
    </script>
</body>
</html>
