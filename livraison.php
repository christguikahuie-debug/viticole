<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajout de livraison</title>
  <style>
    body {
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #f4f7fb, #e0f2fe);
  margin: 0;
  padding: 20px;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}

.container {
  width: 100%;
  max-width: 500px;
  background: white;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  animation: fadeIn 0.8s ease-in-out;
}

h2 {
  text-align: center;
  color: #2563eb;
  margin-bottom: 20px;
  font-size: 26px;
  font-weight: bold;
}

label {
  display: block;
  margin-top: 15px;
  font-weight: 600;
  color: #333;
}

input, select {
  width: 100%;
  padding: 12px 15px;
  margin-top: 8px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 15px;
  transition: all 0.3s ease;
}

input:focus, select:focus {
  border-color: #2563eb;
  box-shadow: 0 0 8px rgba(37,99,235,0.3);
  outline: none;
}

input[type="submit"] {
  margin-top: 25px;
  background: linear-gradient(45deg, #2563eb, #60a5fa);
  color: white;
  font-weight: bold;
  cursor: pointer;
  border: none;
  border-radius: 10px;
  padding: 14px;
  font-size: 16px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

input[type="submit"]:hover {
  background: linear-gradient(45deg, #1e40af, #3b82f6);
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(37,99,235,0.4);
}

/* Animation d’apparition */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
  </style>
</head>
<body>
  <div class="container">
    <h2>Ajout de livraison</h2>
    <form method="post" action="traitement_livraison.php">
      
      <label>Numéro de livraison</label>
      <input type="number" name="num_liv" required>
      
      <label>Date réelle de livraison</label>
      <input type="date" name="dat_reel_liv" required>
      
      <input type="submit" name="ok" value="Enregistrer">
    </form>
  </div>
</body>
</html>
