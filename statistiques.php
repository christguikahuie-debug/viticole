<?php

$conn = mysqli_connect("localhost","root","","bd_viticole");

function compter($conn,$table)
{
    $req = mysqli_query($conn,"SELECT COUNT(*) AS total FROM $table");
    $res = mysqli_fetch_assoc($req);
    return $res['total'];
}

$negociants = compter($conn,"negociant");
$cuves = compter($conn,"cuve");
$livraisons = compter($conn,"livraison");
$cepages = compter($conn,"cepage");
$contrats = compter($conn,"contrat");

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Statistiques</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f4f4f4;
    margin:0;
    padding:20px;
}

h1{
    text-align:center;
}

.container{
    width:90%;
    margin:auto;
}

.graphique{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-bottom:30px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

</style>

</head>
<body>

<h1>Statistiques de la Coopérative Viticole</h1>

<div class="container">

    <div class="graphique">
        <canvas id="barChart"></canvas>
    </div>

    <div class="graphique">
        <canvas id="pieChart"></canvas>
    </div>

</div>

<script>

const labels = [
    "Négociants",
    "Cuves",
    "Livraisons",
    "Cépages",
    "Contrats"
];

const donnees = [
    <?php echo $negociants; ?>,
    <?php echo $cuves; ?>,
    <?php echo $livraisons; ?>,
    <?php echo $cepages; ?>,
    <?php echo $contrats; ?>
];

// Graphique en barres
new Chart(document.getElementById("barChart"),{
    type:'bar',
    data:{
        labels:labels,
        datasets:[{
            label:'Nombre d\'enregistrements',
            data:donnees,
            backgroundColor:[
                '#3498db',
                '#2ecc71',
                '#f39c12',
                '#e74c3c',
                '#9b59b6'
            ]
        }]
    },
    options:{
        responsive:true
    }
});

// Graphique circulaire
new Chart(document.getElementById("pieChart"),{
    type:'pie',
    data:{
        labels:labels,
        datasets:[{
            data:donnees,
            backgroundColor:[
                '#3498db',
                '#2ecc71',
                '#f39c12',
                '#e74c3c',
                '#9b59b6'
            ]
        }]
    },
    options:{
        responsive:true
    }
});

</script>

</body>
</html>