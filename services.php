<?php include 'includes/header.php'; ?>

<style>
.services-header {
    text-align: center;
    padding: 4rem 2rem 2rem;
    position: relative;
}
.services-header h2 {
    color: #6B2D26;
    font-size: 2.5rem;
    position: relative;
    display: inline-block;
}
/* Petit détail visuel animé pour attirer le regard */
.services-header h2::after {
    content: '';
    position: absolute;
    width: 50px;
    height: 3px;
    background-color: #D4AF37;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 2px;
}
.services-header p {
    color: #555;
    font-size: 1.1rem;
    margin-top: 1.5rem;
}
.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    padding: 3rem 10%;
}
.service-box {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
    transition: all 0.35s ease;
    border-top: 5px solid #6B2D26;
    display: flex;
    flex-direction: column;
    position: relative;
}
.service-box:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(107, 45, 38, 0.12);
}

/* Conteneur d'image/icône visuelle attrayante avec effet de zoom au survol */
.service-img-container {
    width: 100%;
    height: 180px;
    overflow: hidden;
    position: relative;
    background-color: #F8F5F0;
}
.service-img-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.service-box:hover .service-img-container img {
    transform: scale(1.08);
}

/* Badge flottant sur l'image pour attirer l'œil */
.service-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(107, 45, 38, 0.85);
    color: #fff;
    padding: 5px 12px;
    font-size: 0.75rem;
    font-weight: bold;
    border-radius: 20px;
    backdrop-filter: blur(4px);
}

.service-content {
    padding: 2rem;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.service-content h3 {
    color: #6B2D26;
    margin-bottom: 1rem;
    font-size: 1.4rem;
    display: flex;
    align-items: center;
    gap: 10px;
}
.service-content p {
    color: #555;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

/* Bouton discret "En savoir plus" qui bouge subtilement au survol de la carte */
.service-link {
    color: #6B2D26;
    text-decoration: none;
    font-weight: bold;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: gap 0.2s;
}
.service-box:hover .service-link {
    gap: 10px;
    color: #4A1E1A;
}

/* Section Appel à l'action (CTA) en bas de page */
.services-cta {
    background: linear-gradient(rgba(74, 30, 26, 0.92), rgba(74, 30, 26, 0.92)), url('../assets/img/hero-bg.jpg') center/cover;
    color: white;
    text-align: center;
    padding: 5rem 2rem;
    margin-top: 3rem;
}
.services-cta h3 {
    font-size: 2rem;
    margin-bottom: 1rem;
    color: #F5EBE0;
}
.services-cta p {
    font-size: 1.1rem;
    max-width: 600px;
    margin: 0 auto 2rem auto;
    color: #e0d6cd;
}
.services-cta .btn {
    transition: transform 0.2s, background-color 0.2s;
    display: inline-block;
}
.services-cta .btn:hover {
    transform: scale(1.05);
    background-color: #f3c653 !important;
}
</style>

<div class="services-header">
    <h2>Nos Domaines d'Expertise</h2>
    <p>Des solutions créatives et techniques pour propulser votre entreprise.</p>
</div>

<div class="services-grid">
    <!-- Carte 1 -->
    <div class="service-box">
        <div class="service-img-container">
            <span class="service-badge">Impression</span>
            <!-- Remplacez src par l'image de votre choix dans assets/img/ -->
            <img src="uploads/img/impression.png" alt="Impression Tous Supports">
        </div>
        <div class="service-content">
            <div>
                <h3>🖨️ Impression Tous Supports</h3>
                <p>Panneaux publicitaires, banderoles, roll-ups, flyers, dépliants, cartes de visite de luxe et objets publicitaires personnalisés.</p>
            </div>
            <a href="contact.php" class="service-link">Demander un devis &rarr;</a>
        </div>
    </div>

    <!-- Carte 2 -->
    <div class="service-box">
        <div class="service-img-container">
            <span class="service-badge">Visibilité</span>
            <img src="uploads/img/signaletique.png" alt="Signalétique & Enseignes">
        </div>
        <div class="service-content">
            <div>
                <h3>💡 Signalétique & Enseignes</h3>
                <p>Fabrication et pose d'enseignes lumineuses, marquage de véhicules (flotte auto), habillage de vitrines et signalétique intérieure.</p>
            </div>
            <a href="contact.php" class="service-link">Découvrir les options &rarr;</a>
        </div>
    </div>

    <!-- Carte 3 -->
    <div class="service-box">
        <div class="service-img-container">
            <span class="service-badge">Créativité</span>
            <img src="uploads/img/graphisme.jpg" alt="Conception Graphique">
        </div>
        <div class="service-content">
            <div>
                <h3>🎨 Conception Graphique</h3>
                <p>Création d'identités visuelles percutantes, refonte de logos, designs de packaging et supports visuels pour réseaux sociaux.</p>
            </div>
            <a href="contact.php" class="service-link">Lancer un projet &rarr;</a>
        </div>
    </div>
</div>

<!-- Bloc CTA rajouté pour convertir les visiteurs -->
<section class="services-cta">
    <h3>Besoin d'un support sur-mesure pour votre marque ?</h3>
    <p>Discutons de vos besoins en publicité et impression dès aujourd'hui pour obtenir un devis personnalisé.</p>
    <a href="contact.php" class="btn" style="background-color: #D4AF37; color: #2C2C2C; padding: 12px 25px; border-radius: 6px; font-weight: bold; text-decoration: none;">Contactez notre équipe</a>
</section>

<?php include 'includes/footer.php'; ?>