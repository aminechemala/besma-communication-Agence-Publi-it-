<?php 
include 'includes/db.php';
include 'includes/header.php'; 

// Récupérer les derniers projets (les 6 derniers pour le slider)
$stmt = $pdo->query("SELECT * FROM portfolio ORDER BY id DESC LIMIT 6");
$derniers_projets = $stmt->fetchAll();
?>

<style>
/* Style de l'intro animée avec effet de sable coloré */
#welcome-intro {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #4A1E1A;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    overflow: hidden;
    transition: visibility 1.2s ease;
}

/* Particules de sable colorées */
.sand-particle {
    position: absolute;
    width: 6px;
    height: 6px;
    background-color: var(--particle-color);
    border-radius: 50%;
    opacity: 0.8;
    animation: blowAway 1.5s cubic-bezier(0.25, 1, 0.5, 1) forwards;
    animation-delay: 1.2s;
}

@keyframes blowAway {
    0% {
        transform: translate(0, 0) scale(1);
        opacity: 1;
    }
    100% {
        transform: translate(var(--rand-x), var(--rand-y)) scale(0.2);
        opacity: 0;
    }
}

.intro-content {
    text-align: center;
    color: white;
    z-index: 10;
    animation: fadeInText 1s ease-in-out;
}
.intro-content h1 {
    font-size: 3rem;
    color: #F5EBE0;
    margin-bottom: 0.5rem;
    letter-spacing: 1px;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}
.intro-content p {
    font-size: 1.2rem;
    color: #D4AF37;
    text-transform: uppercase;
    letter-spacing: 2px;
}

@keyframes fadeInText {
    0% { opacity: 0; transform: scale(0.9); }
    100% { opacity: 1; transform: scale(1); }
}

/* --- SECTION HERO --- */
.hero {
    background: linear-gradient(rgba(74, 30, 26, 0.85), rgba(74, 30, 26, 0.85)), url('assets/img/hero-bg.jpg') center/cover;
    color: white;
    text-align: center;
    padding: 8rem 2rem;
}

/* Animation déclenchée uniquement si l'intro a eu lieu */
.hero.hero-animated {
    opacity: 0;
    transform: scale(0.95) translateY(40px);
    animation: heroEntrance 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes heroEntrance {
    0% {
        opacity: 0;
        transform: scale(0.95) translateY(40px);
    }
    100% {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.hero h2 {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: #F5EBE0;
}
.hero p {
    font-size: 1.2rem;
    max-width: 700px;
    margin: 0 auto 2rem auto;
    color: #e0d6cd;
}

.features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    padding: 5rem 10%;
    text-align: center;
    background-color: #fff;
}
.feature-card {
    background: #F8F5F0;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.03);
    border-top: 4px solid #6B2D26;
    display: flex;
    flex-direction: column;
    text-align: left;
    transition: transform 0.3s ease;
}
.feature-card:hover {
    transform: translateY(-5px);
}
.feature-img-box {
    width: 100%;
    height: 180px;
    overflow: hidden;
    background-color: #eee;
}
.feature-img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.feature-card:hover .feature-img-box img {
    transform: scale(1.08);
}
.feature-content {
    padding: 2rem;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.feature-card h3 {
    margin-bottom: 0.8rem;
    color: #6B2D26;
    font-size: 1.3rem;
}
.feature-content p {
    color: #555;
    font-size: 0.95rem;
    line-height: 1.5;
    margin: 0;
}

/* Section Slider des Réalisations */
.home-portfolio {
    padding: 5rem 5%;
    text-align: center;
    background-color: #F8F5F0;
}
.home-portfolio h2 {
    color: #6B2D26;
    font-size: 2.2rem;
    margin-bottom: 3rem;
}

.slider-container {
    position: relative;
    max-width: 1200px;
    margin: 0 auto 3rem auto;
    display: flex;
    align-items: center;
}

.slider-track-wrapper {
    overflow-x: auto;
    width: 100%;
    padding: 15px 5px;
    scroll-behavior: smooth;
    scrollbar-width: none;
}
.slider-track-wrapper::-webkit-scrollbar {
    display: none;
}

.slider-track {
    display: flex;
    gap: 25px;
}

.portfolio-card {
    min-width: 350px;
    flex: 0 0 350px;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    text-align: left;
}

.portfolio-card-img {
    height: 220px;
    background-size: cover;
    background-position: center;
    background-color: #ddd;
}

.portfolio-card-info {
    padding: 1.5rem;
}

.portfolio-card-info span {
    font-size: 0.75rem;
    color: #D4AF37;
    text-transform: uppercase;
    font-weight: bold;
    letter-spacing: 1px;
}

.portfolio-card-info h3 {
    color: #6B2D26;
    font-size: 1.2rem;
    margin: 0.4rem 0;
}

/* Boutons de navigation du Slider */
.slider-btn {
    background-color: #6B2D26;
    color: white;
    border: none;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    position: absolute;
    z-index: 10;
    transition: background 0.3s, transform 0.2s;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

.slider-btn:hover {
    background-color: #4A1E1A;
    transform: scale(1.1);
}

.prev-btn {
    left: -20px;
}

.next-btn {
    right: -20px;
}

@media (max-width: 768px) {
    .portfolio-card {
        min-width: 280px;
        flex: 0 0 280px;
    }
    .prev-btn { left: -5px; }
    .next-btn { right: -5px; }
}
</style>

<!-- Introduction Animée (Sable coloré) -->
<div id="welcome-intro">
    <div class="intro-content">
        <h1>Besma Communication</h1>
        <p>Bienvenue dans notre univers</p>
    </div>
</div>

<!-- Section Hero -->
<section class="hero" id="heroSection">
    <h2>Donnez vie à votre image de marque</h2>
    <p>Agence de publicité et d'impression experte. Nous concevons vos campagnes percutantes et vos supports de communication sur-mesure.</p>
    <a href="contact.php" class="btn">Parlons de votre projet</a>
</section>

<!-- Section Services -->
<section class="features">
    <div class="feature-card">
        <div class="feature-img-box">
            <img src="uploads/img/graphisme.jpg" alt="Design & Identité Visuelle">
        </div>
        <div class="feature-content">
            <h3>Publicité & Stratégie</h3>
            <p>Élaboration de stratégies de communication globales, campagnes publicitaires et visibilité multi-canaux.</p>
        </div>
    </div>

    <div class="feature-card">
        <div class="feature-img-box">
            <img src="uploads/img/impression.png" alt="Impression Numérique & Offset">
        </div>
        <div class="feature-content">
            <h3>Impression Numérique & Offset</h3>
            <p>Supports de communication haut de gamme : cartes de visite, flyers, grands formats, enseignes et signalétique.</p>
        </div>
    </div>

    <div class="feature-card">
        <div class="feature-img-box">
            <img src="uploads/img/signaletique.png" alt="Signalétique & Publicité">
        </div>
        <div class="feature-content">
            <h3>Design & Identité Visuelle</h3>
            <p>Création de logos uniques, chartes graphiques professionnelles et supports digitaux impactants.</p>
        </div>
    </div>
</section>

<!-- Section Réalisations -->
<section class="home-portfolio">
    <h2>Nos Dernières Réalisations</h2>
    
    <?php if (count($derniers_projets) > 0): ?>
        <div class="slider-container" id="sliderContainer">
            <button class="slider-btn prev-btn" id="prevSlide">&#10094;</button>
            
            <div class="slider-track-wrapper" id="sliderWrapper">
                <div class="slider-track" id="sliderTrack">
                    <?php foreach ($derniers_projets as $projet): ?>
                        <div class="portfolio-card">
                            <div class="portfolio-card-img" style="background-image: url('uploads/<?php echo htmlspecialchars($projet['image']); ?>');"></div>
                            <div class="portfolio-card-info">
                                <span><?php echo htmlspecialchars($projet['categorie']); ?></span>
                                <h3><?php echo htmlspecialchars($projet['titre']); ?></h3>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <button class="slider-btn next-btn" id="nextSlide">&#10095;</button>
        </div>

        <a href="portfolio.php" class="btn" style="background-color: #4A1E1A;">Voir toutes nos réalisations</a>
    <?php else: ?>
        <p style="color: #666;">Aucun projet publié pour le moment. Rendez-vous dans l'espace admin pour en ajouter.</p>
    <?php endif; ?>
</section>

<script>
window.addEventListener('DOMContentLoaded', () => {
    const intro = document.getElementById('welcome-intro');
    const hero = document.getElementById('heroSection');

    // Vérifier si l'animation a déjà été jouée durant cette session de navigation
    if (sessionStorage.getItem('introPlayed')) {
        // Si oui, on supprime l'intro instantanément et on affiche le hero normalement
        if (intro) intro.style.display = 'none';
    } else {
        // Sinon, c'est la toute première visite de la session, on lance l'animation
        sessionStorage.setItem('introPlayed', 'true');

        window.addEventListener('load', () => {
            const colors = ['#D4AF37', '#E74C3C', '#3498DB', '#2ECC71', '#9B59B6', '#E67E22', '#1ABC9C', '#F1C40F'];
            const particleCount = 600;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('sand-particle');
                
                const randomColor = colors[Math.floor(Math.random() * colors.length)];
                particle.style.setProperty('--particle-color', randomColor);

                const posX = Math.random() * window.innerWidth;
                const posY = Math.random() * window.innerHeight;
                particle.style.left = `${posX}px`;
                particle.style.top = `${posY}px`;

                const randX = (Math.random() - 0.5) * 800;
                const randY = -Math.random() * 600 - 200;
                particle.style.setProperty('--rand-x', `${randX}px`);
                particle.style.setProperty('--rand-y', `${randY}px`);

                intro.appendChild(particle);
            }

            // Disparition de l'intro et activation de l'animation du Hero
            setTimeout(() => {
                if (intro) intro.style.visibility = 'hidden';
                if (hero) hero.classList.add('hero-animated');
            }, 2500);
        });
    }
});

// Script du Slider
document.addEventListener("DOMContentLoaded", () => {
    const wrapper = document.getElementById('sliderWrapper');
    const prevBtn = document.getElementById('prevSlide');
    const nextBtn = document.getElementById('nextSlide');
    const sliderContainer = document.getElementById('sliderContainer');

    if (wrapper && prevBtn && nextBtn) {
        const getScrollAmount = () => {
            const card = wrapper.querySelector('.portfolio-card');
            return card ? card.offsetWidth + 25 : 375;
        };

        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (wrapper.scrollLeft + wrapper.clientWidth >= wrapper.scrollWidth - 10) {
                wrapper.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                wrapper.scrollBy({ left: getScrollAmount(), behavior: 'smooth' });
            }
        });

        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (wrapper.scrollLeft <= 10) {
                wrapper.scrollTo({ left: wrapper.scrollWidth, behavior: 'smooth' });
            } else {
                wrapper.scrollBy({ left: -getScrollAmount(), behavior: 'smooth' });
            }
        });

        let autoSlide = setInterval(() => {
            if (wrapper.scrollLeft + wrapper.clientWidth >= wrapper.scrollWidth - 10) {
                wrapper.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                wrapper.scrollBy({ left: getScrollAmount(), behavior: 'smooth' });
            }
        }, 3000);

        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', () => clearInterval(autoSlide));
            sliderContainer.addEventListener('mouseleave', () => {
                autoSlide = setInterval(() => {
                    if (wrapper.scrollLeft + wrapper.clientWidth >= wrapper.scrollWidth - 10) {
                        wrapper.scrollTo({ left: 0, behavior: 'smooth' });
                    } else {
                        wrapper.scrollBy({ left: getScrollAmount(), behavior: 'smooth' });
                    }
                }, 3000);
            });
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>