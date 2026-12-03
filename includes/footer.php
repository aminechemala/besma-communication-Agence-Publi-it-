<?php
if (!isset($pdo)) {
    include_once __DIR__ . '/db.php';
}

include_once __DIR__ . '/security.php';

$footer_set = [];
if (isset($pdo)) {
    $settings_stmt = $pdo->prepare("SELECT meta_key, meta_value FROM settings");
    $settings_stmt->execute();
    $settings_query = $settings_stmt->fetchAll();
    foreach ($settings_query as $s) {
        $footer_set[$s['meta_key']] = $s['meta_value'];
    }
}
?>
<style>
/* Styles pour le Footer de Besma Communication */
.site-footer {
    background-color: var(--primary-dark);
    color: var(--white);
    padding: 4rem 5% 2rem;
    margin-top: 4rem;
}
.footer-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 40px;
    max-width: 1200px;
    margin: 0 auto 3rem auto;
}
.footer-col h3 {
    color: var(--accent-color);
    font-size: 1.3rem;
    margin-bottom: 1.2rem;
    letter-spacing: 0.5px;
}
.footer-col p, .footer-col a {
    color: #d0c4bc;
    font-size: 0.95rem;
    line-height: 1.6;
    text-decoration: none;
    display: block;
    margin-bottom: 0.6rem;
    transition: color 0.3s;
}
.footer-col a:hover {
    color: var(--accent-color);
}
.footer-contact-info p {
    margin-bottom: 0.8rem;
    color: #d0c4bc;
}
.footer-socials {
    display: flex;
    gap: 12px;
    margin-top: 1.2rem;
}
.footer-socials a {
    background-color: var(--primary-color);
    color: var(--white);
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s, transform 0.3s;
    margin-bottom: 0;
}
.footer-socials a:hover {
    background-color: var(--accent-color);
    color: var(--primary-dark);
    transform: translateY(-4px);
}
.footer-socials svg {
    width: 20px;
    height: 20px;
    fill: currentColor;
}
.footer-bottom {
    text-align: center;
    padding-top: 2rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    color: #a89a92;
    font-size: 0.9rem;
}
</style>

<footer class="site-footer">
    <div class="footer-content">
        <!-- Colonne 1 : À propos -->
        <div class="footer-col">
            <h3>Besma Communication</h3>
            <p>Agence de publicité et d'impression haut de gamme. Nous donnons vie à votre image de marque à travers des solutions créatives et sur-mesure.</p>
        </div>

        <!-- Colonne 2 : Coordonnées -->
        <div class="footer-col">
            <h3>Coordonnées</h3>
            <div class="footer-contact-info">
                <p>📍 <strong>Adresse :</strong> <?php echo htmlspecialchars(isset($footer_set['adresse']) ?$footer_set['adresse'] : ''); ?></p>
                <p>📞 <strong>Téléphone :</strong> <a href="tel:<?php echo htmlspecialchars(isset($footer_set['telephone']) ?$footer_set['telephone'] : ''); ?>"><?php echo htmlspecialchars(isset($footer_set['telephone']) ?$footer_set['telephone'] : ''); ?></a></p>
                <p>✉️ <strong>Email :</strong> <a href="mailto:<?php echo htmlspecialchars(isset($footer_set['email']) ?$footer_set['email'] : ''); ?>"><?php echo htmlspecialchars(isset($footer_set['email']) ?$footer_set['email'] : ''); ?></a></p>
            </div>
        </div>

        <!-- Colonne 3 : Réseaux Sociaux -->
        <div class="footer-col">
            <h3>Suivez-nous</h3>
            <p>Rejoignez notre communauté et découvrez nos dernières réalisations :</p>
            <div class="footer-socials">
                <?php if(!empty($footer_set['facebook'])): ?>
                    <a href="<?php echo htmlspecialchars($footer_set['facebook']); ?>" target="_blank" title="Facebook">
                        <svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                <?php endif; ?>
                <?php if(!empty($footer_set['instagram'])): ?>
                    <a href="<?php echo htmlspecialchars($footer_set['instagram']); ?>" target="_blank" title="Instagram">
                        <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                <?php endif; ?>
                <?php if(!empty($footer_set['tiktok'])): ?>
                    <a href="<?php echo htmlspecialchars($footer_set['tiktok']); ?>" target="_blank" title="TikTok">
                        <svg viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 Besma Communication. Tous droits réservés. Publicité & Impression haut de gamme.</p>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>