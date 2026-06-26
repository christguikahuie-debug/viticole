<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="contrats.css">

  <title>Gestion vignier</title>
</head>

<body>

<div class="container">
    <nav class="menu">
    
    <ul>
          <li><a href="menus.php">Acceuil</a></li>
         <li><a href="cepages.php">Cépages</a></li>
        <li><a href="cuve.php">Cuve</a></li>
        <li><a href="negociant.php">Négociant</a></li>
    </ul>
</nav>

    <h2>formulaire de contrat</h2>

    <form method="post" action="traitement_contrat.php">
        <label>identifiant</label>
        <input type="text" name="id_con" placeholder="numero" maxlength="50" required>
        <label>nom</label>
        <input type="text" name="nom_con" maxlength="50" required>

        <label>Quantite</label>
        <input type="text" name="Qte_con" placeholder="100kg" maxlength="50" required>
        <label>montant</label>
        <input type="number" name="montant_con" placeholder="0.00" step="0.01" required>

        <label>echeance</label>
        <input type="date" name="echeance_con" maxlength="50" required>
        <label>date du contrat</label>
        <input type="date" name="dat_con" maxlength="50" required>

        <label>modalite de paiement</label>
        <input type="text" name="modalite_con" maxlength="100" required>


        <input type="submit" name="ok" value="envoyer">

    </form>

</div>

</body>
</html>