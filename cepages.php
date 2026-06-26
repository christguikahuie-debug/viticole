<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="cepage.css">

  <title>Gestion vignier</title>
</head>

<body>

<div class="container">
    <nav class="menu">
    
    <ul>
        <li><a href="menus.php">Acceuil</a></li>
        <li><a href="contrat.php">Contrat</a></li>
        <li><a href="cuve.php">Cuve</a></li>
        <li><a href="negociant.php">Négociant</a></li>

    </ul>
</nav>

    <h2>Cepage</h2>

    <form method="post" action="traitement_cepage.php">

        <label>nom</label>
        <input type="text" name="nom" maxlength="50" required>

        <label>teneur en sucre</label>
        <input type="text" name="teneur" maxlength="50" required>

        <div class="form-group">
            <label>Region</label>
            <select name="region" required>
                <option value="">Choisir</option>
                <option value="yamoussoukro">Yamoussoukro</option>
                <option value="abidjan">Abidjan</option>
                 <option value="san-pedro">San-Pedro</option>
                <option value="guemon">Guemon</option>
                 <option value="montagnes">Montagnes</option>
                <option value="lôdjiboua">Lôdjiboua</option>
            </select>
        </div>

       <div class="form-group">
            <label>couleur</label>
            <select name="couleur" required>
                <option value="">Choisir</option>
                <option value="blanc">blanc</option>
                <option value="rouge">rouge</option>
            </select>
        </div>
        <label>prix</label>
        <input type="text" name="prix_cep" maxlength="50" required>



        <input type="submit" name="ok" value="envoyer">

    </form>

</div>

</body>
</html>