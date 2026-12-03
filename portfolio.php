<?php 
include 'includes/db.php';
include 'includes/header.php'; 

// Récupérer les projets
$stmt = $pdo->query("SELECT * FROM portfolio ORDER BY id DESC");
$projets = $stmt->fetchAll();
?>

<style>
.portfolio-header {
    text-align: center;
    padding: 4rem 2rem 2rem;
}
.portfolio-header h2 {
    color: #6B2D26;
    font-size: 2.5rem;
}
.portfolio-header p {
    color: #555;
    font-size: 1.1rem;
}
.portfolio-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
    padding: 3rem 10%;
}
.portfolio-item {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.portfolio-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
.portfolio-img-container {
    overflow: hidden; /* Nécessaire pour l'effet de zoom de l'image */
    height: 220px;
    background-color: #ddd;
}
.portfolio-img {
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    transition: transform 0.5s ease;
}
.portfolio-item:hover .portfolio-img {
    transform: scale(1.08); /* Effet de zoom élégant au survol */
}
.portfolio-info {
    padding: 1.5rem;
}
.portfolio-info span {
    font-size: 0.75rem;
    color: #D4AF37;
    text-transform: uppercase;
    font-weight: bold;
    letter-spacing: 1px;
}
.portfolio-info h3 {
    color: #6B2D26;
    margin: 0.4rem 0 0.8rem 0;
    font-size: 1.3rem;
}
.portfolio-info p {
    color: #666;
    font-size: 0.95rem;
    line-height: 1.5;
}
</style>

<div class="portfolio-header">
    <h2>Nos Réalisations</h2>
    <p>Découvrez un aperçu de nos projets de publicité et d'impression réussis.</p>
</div>

<div class="portfolio-grid">
    <?php if (count($projets) > 0): ?>
        <?php foreach ($projets as $projet): ?>
            <div class="portfolio-item">
                <div class="portfolio-img-container">
                    <div class="portfolio-img" style="background-image: url('uploads/<?php echo htmlspecialchars($projet['image']); ?>');"></div>
                </div>
                <div class="portfolio-info">
                    <span><?php echo htmlspecialchars($projet['categorie']); ?></span>
                    <h3><?php echo htmlspecialchars($projet['titre']); ?></h3>
                    <p><?php echo nl2br(htmlspecialchars($projet['description'])); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align:center; grid-column: 1/-1; color: #666; padding: 3rem;">Aucun projet pour le moment. Connectez-vous à l'espace admin pour en ajouter.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>