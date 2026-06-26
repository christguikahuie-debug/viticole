<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="cuvess.css">
  <title>Gestion Vignier</title>
</head>
<body>
  <div class="container">
    <nav class="menu">
      <ul>
        <li><a href="menus.php">Accueil</a></li>
        <li><a href="contrat.php">Contrat</a></li>
        <li><a href="cepages.php">Cépages</a></li>
        <li><a href="negociant.php">Négociant</a></li>
      </ul>
    </nav>

    <h2>Cuves</h2>

    <form method="post" action="traitement_cuve.php">
        <label>Lettre du cuve :</label>
        <input type="text" name="lett_cuv" maxlength="2" required>

        <label>Capacité :</label>
        <input type="text" name="cap_cuv" maxlength="15" required>

        <label>Nom Cépage :</label>
        <input type="text" name="nom_cep" maxlength="100" required>

        <input type="submit" name="ok" value="Envoyer">
    </form>
  </div>
</body>
</html>
