<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Besma Communication | Publicité & Impression</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo-container">
            <div>
                <h1>BESMA-COM</h1>
                <span>Communication • Publicité & Impression</span>
            </div>
        </div>

        <!-- Bouton Menu Hamburger (3 lignes) pour mobile -->
        <div class="menu-toggle" id="mobile-menu">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <nav>
            <ul class="nav-list">
                <li><a href="index.php">Accueil</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="portfolio.php">Réalisations</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="admin/index.php" style="color: var(--accent-color);">Espace Admin</a></li>
            </ul>
        </nav>
    </header>

    <script>
    // Script pour activer/désactiver le menu mobile au clic sur les 3 lignes
    const mobileMenu = document.getElementById('mobile-menu');
    const nav = document.querySelector('header nav');

    if (mobileMenu && nav) {
        mobileMenu.addEventListener('click', () => {
            nav.classList.toggle('active');
            mobileMenu.classList.toggle('is-active');
        });
    }
    </script>