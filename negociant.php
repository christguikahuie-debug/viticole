<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="negociants.css">

  <title>gestion vignier</title>
</head>

<body>
    <div class="container">

    <nav class="menu">
    
    <ul>

          <li><a href="menus.php">Acceuil</a></li>
           <li><a href="contrat.php">Contrat</a></li>
         <li><a href="cepages.php">Cépages</a></li>
         <li><a href="cuve.php">Cuve</a></li>
    </ul>
</nav>


    <h2>ajout de negociants</h2>

    <form method="post" action="traitement_negociant.php">

        <label>identifiant du negociateur</label>
        <input type="number" name="id_neg" maxlength="50" required>

        <label>nom</label>
        <input type="text" name="nom_neg" maxlength="50" required>

        <label>prenom</label>
        <input type="text" name="prenom_neg" maxlength="50" required>

        <label>telephone</label>
        <input type="text" name="tel_neg" maxlength="50" required>

        <input type="submit" name="ok" value="envoyer">

    </form>

</div>

</body>
</html>