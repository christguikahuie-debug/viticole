<?php
session_start();

// Connexion à la base
$base = mysqli_connect("localhost", "root", "", "bd_viticole");
if(!$base){
    die("Erreur connexion : " . mysqli_connect_error());
}

// Vérification de la session
if(!isset($_SESSION['email'])){
    header("Location: connexion.php");
    exit();
}

$email = $_SESSION['email'];

// Récupération des infos utilisateur (photo incluse)
$stmt = mysqli_prepare($base, "SELECT photo FROM utilisateur WHERE email=?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Coopérative Viticole</title>

    <link rel="stylesheet" href="style.css">

    <!-- Icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="toggle-btn" onclick="toggleMenu()">
    <i class="fas fa-bars"></i>
</div>

<nav class="sidebar" id="sidebar">

    <div class="logo">
        <h2>VitiCoop</h2>
    </div>

    <div class="profile">
        <a href="profile.php" class="profile-link">
            <?php if(!empty($user['photo'])): ?>
                <img src="<?php echo htmlspecialchars($user['photo']); ?>" alt="Photo de profil" class="profile-img">
            <?php else: ?>
                <i class="fas fa-user-circle"></i>
            <?php endif; ?>
            <span>Mon Profil</span>
        </a>
    </div>

    <ul class="menu">
        <li class="active"><a href="#"><i class="fas fa-home"></i> Menu</a></li>
        <li><a href="tableau_de_bord.php"><i class="fas fa-chart-bar"></i> Tableau de bord</a></li>
        <li><a href="tableau_cuve.php"><i class="fas fa-wine-bottle"></i> Cuve</a></li>
        <li><a href="tableau_contrat.php"><i class="fas fa-file-signature"></i> Contrat</a></li>
        <li><a href="tableau_negociant.php"><i class="fas fa-handshake"></i> Négociant</a></li>
        <li><a href="tableau_cepage.php"><i class="fas fa-wine-glass"></i> Cépage</a></li>
        <li><a href="livraison.php"><i class="fas fa-truck"></i> Livraison</a></li>
        <li><a href="payement_liste.php"><i class="fas fa-money-bill"></i> Paiement</a></li>
        <li><a href="statistiques.php"><i class="fas fa-chart-line"></i> Statistiques</a></li>
        <li><a href="A_propose.php"><i class="fas fa-circle-info"></i> À propos</a></li>
        <li><a href="deconnexion.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
    </ul>

</nav>

<div class="content">

    <div class="topbar">
        <h1>Bienvenue à la coopérative viticole </h1>
        <button onclick="toggleDarkMode()"><i class="fas fa-moon"></i></button>
    </div>

    <!-- HERO -->
    <div class="hero">

        <div class="slide active">
            <img src="Degustare in vie.jpg" alt="Vignes au lever du soleil">
            <div class="hero-content">
                <h2>NOTRE VIGNOBLE</h2>
                <p>Une coopérative moderne pour gérer vignes, caves et récoltes</p>
                <button class="btn">Découvrir</button>
            </div>
        </div>

        <div class="slide">
            <img src="Naviguer dans le monde du cabernet sauvignon peut….jpg" alt="Chai moderne">
            <div class="hero-content">
                <h2>GESTION DES CAVES</h2>
                <p>Suivez la vinification et le stockage</p>
                <button class="btn">Voir plus</button>
            </div>
        </div>

        <div class="slide">
            <img src="A perfect ecommerce marketplace is like a bustling… (2).jpg" alt="Bouteilles de vin">
            <div class="hero-content">
                <h2>PRODUCTION & DISTRIBUTION</h2>
                <p>De la vigne à la bouteille</p>
                <button class="btn">Commencer</button>
            </div>
        </div>

        <button class="prev">&#10094;</button>
        <button class="next">&#10095;</button>
    </div>

    <!-- STATISTIQUES -->
    <div class="cards">
        <div class="card"><i class="fas fa-seedling"></i><h3>250 ha</h3><p>Vignes</p></div>
        <div class="card"><i class="fas fa-wine-bottle"></i><h3>120k</h3><p>Bouteilles / an</p></div>
        <div class="card"><i class="fas fa-users"></i><h3>80</h3><p>Coopérateurs</p></div>
        <div class="card"><i class="fas fa-truck"></i><h3>15</h3><p>Points de distribution</p></div>
    </div>

    <!-- SECTION VIGNES -->
    <section class="section">
        <img src="ake Geneva - Switzerland (bygrahamvphoto) IFTTT….jpg" alt="Vignes en Côte d'Ivoire">
        <div>
            <h2>Gestion des vignes</h2>
            <p>Suivez les parcelles, les cépages et les récoltes.</p>
        </div>
    </section>

    <!-- SECTION CAVES -->
    <section class="section reverse">
        <img src="télécharger.jpg" alt="Chai moderne">
        <div>
            <h2>Organisation des caves</h2>
            <p>Contrôlez la vinification et le stockage.</p>
        </div>
    </section>

    <!-- SECTION PRODUCTION -->
    <section class="section">
        <img src="📦 Types of Inventory Management Every Business….jpg" alt="Bouteilles de vin">
        <div>
            <h2>Production et distribution</h2>
            <p>De la récolte à la commercialisation.</p>
        </div>
    </section>

    <!-- ACTIVITES RECENTES -->
    <div class="activities">
        <h2>Activités récentes</h2>
        <ul>
            <li>✔ Nouvelle parcelle ajoutée</li>
            <li>✔ Récolte enregistrée</li>
            <li>✔ Vinification en cours</li>
            <li>✔ Livraison effectuée</li>
        </ul>
    </div>

</div>

<script>
function toggleMenu() {
    document.getElementById("sidebar").classList.toggle("active");
}

function toggleDarkMode() {
    document.body.classList.toggle("dark");
}

const slides = document.querySelectorAll(".slide");
const nextBtn = document.querySelector(".next");
const prevBtn = document.querySelector(".prev");
let current = 0;

function showSlide(index) {
    slides.forEach(slide => slide.classList.remove("active"));
    slides[index].classList.add("active");
}

// Affiche la première slide au démarrage
showSlide(current);

nextBtn.addEventListener("click", () => {
    current = (current + 1) % slides.length;
    showSlide(current);
});

prevBtn.addEventListener("click", () => {
    current = (current - 1 + slides.length) % slides.length;
    showSlide(current);
});

setInterval(() => {
    current = (current + 1) % slides.length;
    showSlide(current);
}, 5000);
</script>

<footer class="footers">
  <p>© 2026 Coopérative Viticole Moderne</p>
</footer>

</body>
</html>
