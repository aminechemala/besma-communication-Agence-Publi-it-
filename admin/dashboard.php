<?php
session_start();
include '../includes/admin_auth.php';
include '../includes/db.php';
include '../includes/security.php';

// Traitement de la mise à jour du footer si le formulaire est soumis
if (isset($_POST['update_footer'])) {
    $adresse = $_POST['adresse'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    $facebook = $_POST['facebook'];
    $instagram = $_POST['instagram'];
    $tiktok = $_POST['tiktok'];

    $updates = [
        'adresse' => $adresse,
        'telephone' => $telephone,
        'email' => $email,
        'facebook' => $facebook,
        'instagram' => $instagram,
        'tiktok' => $tiktok
    ];

    foreach ($updates as $key => $val) {
        $stmt = $pdo->prepare("UPDATE settings SET meta_value = ? WHERE meta_key = ?");
        $stmt->execute([$val, $key]);
    }
    
    $success_footer = "Coordonnées du footer mises à jour avec succès !";
}

// Récupération des paramètres actuels du footer
$settings_stmt = $pdo->prepare("SELECT meta_key, meta_value FROM settings");
$settings_stmt->execute();
$settings_raw = $settings_stmt->fetchAll();
$settings = [];
foreach ($settings_raw as $s) {
    $settings[$s['meta_key']] = $s['meta_value'];
}

// Si la requête AJAX demande les messages en JSON pour le temps réel
if (isset($_GET['ajax_messages']) && $_GET['ajax_messages'] == '1') {
    $messages_stmt = $pdo->prepare("SELECT * FROM messages ORDER BY id DESC");
    $messages_stmt->execute();
    $messages = $messages_stmt->fetchAll();
    
    // Calcul du nombre de messages non lus pour le badge
    $stmt_unread = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE lu = 0");
    $stmt_unread->execute();
    $unread_count = $stmt_unread->fetchColumn();

    $count = count($messages);
    $latest_id = $count > 0 ? $messages[0]['id'] : 0;
    
    ob_start();
    if ($count > 0) {
        foreach ($messages as $m) {
            $nom = addslashes(htmlspecialchars($m['nom']));
            $email = addslashes(htmlspecialchars($m['email']));
            $telephone = addslashes(htmlspecialchars($m['telephone']));
            $date_envoi = addslashes(htmlspecialchars($m['date_envoi']));
            $message_complet = addslashes(htmlspecialchars($m['message']));
            
            $is_read = isset($m['lu']) && $m['lu'] == 1;
            // Le bouton reste cliquable même en gris (pas de pointer-events: none)
            $btn_bg = $is_read ? 'background-color: #ccc; color: #666;' : 'background-color: #6B2D26; color: white;';
            
            echo '<tr id="message-row-' . $m['id'] . '" class="message-row-item" style="border-bottom: 1px solid #eee;">';
            echo '<td style="padding: 12px; font-weight: bold;" data-label="Nom">' . htmlspecialchars($m['nom']) . '</td>';
            echo '<td style="padding: 12px;" data-label="Contact">' . htmlspecialchars($m['email']) . '<br><small>' . htmlspecialchars($m['telephone']) . '</small></td>';
            echo '<td style="padding: 12px; font-size: 0.85rem; color: #666;" data-label="Date">' . $m['date_envoi'] . '</td>';
            echo '<td style="padding: 12px; text-align: center;" data-label="Détails">';
            echo '<button class="btn-details" style="' . $btn_bg . '" onclick="openModal(' . $m['id'] . ', \'' . $nom . '\', \'' . $email . '\', \'' . $telephone . '\', \'' . $date_envoi . '\', `' . $message_complet . '`, this)">Voir carte</button>';
            echo '</td>';
            echo '<td style="padding: 12px; text-align: right;" data-label="Action">';
            echo '<a href="#" onclick="deleteRecord(\'message\', ' . $m['id'] . ', event)" style="color: #d9534f; text-decoration: none;">Supprimer</a>';
            echo '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="5" style="padding: 20px; text-align: center; color: #777;">Aucun message reçu pour le moment.</td></tr>';
    }
    $html = ob_get_clean();

    header('Content-Type: application/json');
    echo json_encode(['count' => $unread_count, 'total_messages' => $count, 'latest_id' => $latest_id, 'html' => $html]);
    exit;
}

// Récupération initiale des données
$messages_stmt = $pdo->prepare("SELECT * FROM messages ORDER BY id DESC");
$messages_stmt->execute();
$messages = $messages_stmt->fetchAll();

$projets_stmt = $pdo->prepare("SELECT * FROM portfolio ORDER BY id DESC");
$projets_stmt->execute();
$projets = $projets_stmt->fetchAll();
$initial_latest_id = count($messages) > 0 ? $messages[0]['id'] : 0;

// Nombre de messages non lus pour l'affichage initial du badge
$stmt_initial_unread = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE lu = 0");
$stmt_initial_unread->execute();
$total_unread_messages = $stmt_initial_unread->fetchColumn();

$total_messages = count($messages);
$total_projets = count($projets);
$chiffre_affaires = "0,00 DA";
$solde_caisse = "0,00 DA";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord | Besma Communication</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background-color: #F8F5F0; }
        .search-bar { width: 100%; max-width: 350px; padding: 10px 15px; margin-bottom: 1.5rem; border: 1px solid #ddd; border-radius: 6px; font-size: 0.95rem; outline: none; transition: border-color 0.2s; background: white; }
        .search-bar:focus { border-color: #6B2D26; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 2.5rem; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 4px solid #6B2D26; display: flex; flex-direction: column; justify-content: space-between; }
        .stat-card.alt { border-left-color: #4A1E1A; }
        .stat-card h4 { margin: 0 0 10px 0; font-size: 0.9rem; color: #666; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-card .stat-value { font-size: 1.6rem; font-weight: bold; color: #4A1E1A; margin: 0; }
        #notification-banner { background-color: #fff; border-left: 4px solid #6B2D26; padding: 12px 20px; margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; border-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); justify-content: center; align-items: center; z-index: 2000; }
        .modal-card { background: white; padding: 2.5rem; border-radius: 8px; width: 90%; max-width: 500px; box-shadow: 0 5px 20px rgba(0,0,0,0.2); position: relative; animation: fadeIn 0.3s ease-in-out; }
        .modal-card h3 { color: #6B2D26; margin-bottom: 1.5rem; border-bottom: 2px solid #F8F5F0; padding-bottom: 0.5rem; }
        .modal-info { margin-bottom: 1rem; font-size: 1rem; }
        .modal-info strong { color: #4A1E1A; display: inline-block; width: 110px; }
        .modal-message-box { background: #F8F5F0; padding: 1rem; border-radius: 6px; margin-top: 1rem; max-height: 200px; overflow-y: auto; white-space: pre-wrap; color: #333; }
        .close-modal { position: absolute; top: 15px; right: 20px; font-size: 1.5rem; cursor: pointer; color: #888; border: none; background: none; }
        .close-modal:hover { color: #6B2D26; }
        .btn-details { padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; display: inline-block; transition: background 0.2s; border: none; cursor: pointer; }
        .btn-details:hover { opacity: 0.9; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .menu-toggle-btn { display: none; background: #6B2D26; color: white; border: none; padding: 8px 12px; border-radius: 4px; font-size: 1.1rem; cursor: pointer; }
        .sidebar-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999; }
        
        /* Style pour le badge numérique de notification */
        .badge-count {
            background-color: #d9534f;
            color: white;
            border-radius: 50px;
            padding: 2px 8px;
            font-size: 0.75rem;
            font-weight: bold;
            margin-left: auto;
        }

        @media screen and (max-width: 768px) {
            aside { left: -260px !important; transition: left 0.3s ease-in-out; }
            aside.mobile-open { left: 0 !important; }
            main { margin-left: 0 !important; }
            .menu-toggle-btn { display: inline-block; }
            header { padding: 1rem !important; gap: 15px; }
            .stats-grid { grid-template-columns: 1fr !important; }
            table, thead, tbody, th, td, tr { display: block; }
            table { box-shadow: none !important; background: transparent !important; }
            thead tr { display: none; }
            tr { background: white; margin-bottom: 15px; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border: 1px solid #eee; }
            td { padding: 8px 0 !important; text-align: right !important; position: relative; border-bottom: 1px solid #f2f2f2; display: flex; justify-content: space-between; align-items: center; }
            td:last-child { border-bottom: none; }
            td::before { content: attr(data-label); font-weight: bold; color: #4A1E1A; text-align: left; }
        }
    </style>
</head>
<body>

    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleMobileMenu()"></div>

    <div style="display: flex; min-height: 100vh;">
        
        <!-- SIDEBAR -->
        <aside id="sidebarNav" style="width: 260px; background-color: #4A1E1A; color: white; display: flex; flex-direction: column; position: fixed; top: 0; bottom: 0; left: 0; z-index: 1000; box-shadow: 2px 0 10px rgba(0,0,0,0.1);">
            <div style="padding: 2rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2 style="font-size: 1.2rem; color: #fff; margin: 0 0 5px 0;">Besma Admin</h2>
                    <span style="font-size: 0.8rem; color: #d4bcba;">Panneau de gestion</span>
                </div>
                <button onclick="toggleMobileMenu()" style="background:none; border:none; color:white; font-size:1.5rem; cursor:pointer; display:none;" class="close-sidebar-btn">&times;</button>
            </div>
            
            <ul style="list-style: none; padding: 1.5rem 0; margin: 0; flex: 1;">
                <li style="margin-bottom: 5px;">
                    <a href="#" onclick="switchTab('dashboard', event)" style="display: flex; align-items: center; padding: 12px 1.5rem; color: #fff; text-decoration: none;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='transparent'">
                        📊 Tableau de Bord
                    </a>
                </li>
                <li style="margin-bottom: 5px;">
                    <a href="#" onclick="switchTab('portfolio', event)" style="display: flex; align-items: center; padding: 12px 1.5rem; color: #fff; text-decoration: none;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='transparent'">
                        📁 Gestion Portfolio
                    </a>
                </li>
                <li style="margin-bottom: 5px;">
                    <a href="#" onclick="switchTab('messages', event)" style="display: flex; align-items: center; padding: 12px 1.5rem; color: #fff; text-decoration: none;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='transparent'">
                        <span>💬 Messages Reçus</span>
                        <span id="sidebarMessageBadge" class="badge-count" style="<?php echo ($total_unread_messages > 0) ? '' : 'display: none;'; ?>"><?php echo $total_unread_messages; ?></span>
                    </a>
                </li>
                <li style="margin-bottom: 5px;">
                    <a href="#" onclick="switchTab('footer', event)" style="display: flex; align-items: center; padding: 12px 1.5rem; color: #fff; text-decoration: none;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='transparent'">
                        📍 Gestion des Coordonnées
                    </a>
                </li>
                
                <li style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem;">
                    <a href="../index.php" target="_blank" style="display: flex; align-items: center; padding: 10px 1.5rem; color: #d4bcba; text-decoration: none; font-size: 0.9rem;">
                        🌐 Voir le site
                    </a>
                </li>
                <li>
                    <a href="logout.php" style="display: flex; align-items: center; padding: 10px 1.5rem; color: #ffcccc; text-decoration: none; font-size: 0.9rem;">
                        🚪 Déconnexion
                    </a>
                </li>
            </ul>
        </aside>

        <!-- CONTENU PRINCIPAL -->
        <main style="margin-left: 260px; flex: 1; display: flex; flex-direction: column; min-height: 100vh;">
            
            <header style="background: white; padding: 1rem 2.5rem; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <button class="menu-toggle-btn" onclick="toggleMobileMenu()">☰</button>
                    <h1 id="pageTitle" style="font-size: 1.2rem; color: #6B2D26; margin: 0;">Tableau de Bord Général</h1>
                </div>
                <div style="font-size: 0.9rem; color: #555;">Connecté en tant qu'<strong>Administrateur</strong></div>
            </header>

            <div style="padding: 2.5rem; flex: 1;">
                
                <div id="notification-banner" style="display: none;">
                    <span>🔔 Restez alerté en temps réel : activez les notifications pour savoir immédiatement lorsqu'un client vous écrit.</span>
                    <button onclick="requestNotificationPermission()" class="btn" style="background-color: #6B2D26; padding: 8px 15px; font-size: 0.9rem; cursor:pointer; color:white; border:none; border-radius:4px;">Activer les notifications</button>
                </div>

                <!-- ONGLET 1 : TABLEAU DE BORD -->
                <div id="tab-dashboard" style="display: block;">
                    <h2 style="margin-bottom: 1rem; color: #4A1E1A; font-size: 1.3rem;">📊 Aperçu de l'Agence</h2>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <h4>💬 Messages Reçus</h4>
                            <p class="stat-value"><?php echo $total_messages; ?></p>
                        </div>
                        <div class="stat-card alt">
                            <h4>📁 Produits / Projets</h4>
                            <p class="stat-value"><?php echo $total_projets; ?></p>
                        </div>
                        <div class="stat-card">
                            <h4>💰 Chiffre d'Affaires</h4>
                            <p class="stat-value"><?php echo $chiffre_affaires; ?></p>
                        </div>
                        <div class="stat-card alt">
                            <h4>💵 État de la Caisse</h4>
                            <p class="stat-value"><?php echo $solde_caisse; ?></p>
                        </div>
                    </div>
                </div>

                <!-- ONGLET 2 : GESTION PORTFOLIO -->
                <div id="tab-portfolio" style="display: none;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 15px;">
                        <h2>Gestion du Portfolio</h2>
                        <a href="add_project.php" class="btn">+ Ajouter un projet</a>
                    </div>
                    
                    <input type="text" id="searchProject" class="search-bar" placeholder="🔍 Rechercher un projet (titre, catégorie)..." onkeyup="filterTable('searchProject', 'projectTable')">

                    <div>
                        <table id="projectTable" style="width:100%; background:white; border-collapse: collapse; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 3rem; border-radius: 6px; overflow:hidden;">
                            <thead>
                                <tr style="background: #6B2D26; color: white; text-align: left;">
                                    <th style="padding: 12px;">Image</th>
                                    <th style="padding: 12px;">Titre</th>
                                    <th style="padding: 12px;">Catégorie</th>
                                    <th style="padding: 12px; text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($projets) > 0): ?>
                                    <?php foreach ($projets as $p): ?>
                                    <tr id="project-row-<?php echo $p['id']; ?>" style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 12px;" data-label="Image">
                                            <?php if(!empty($p['image'])): ?>
                                                <img src="../uploads/<?php echo htmlspecialchars($p['image']); ?>" alt="" style="width: 50px; height: 40px; object-fit: cover; border-radius: 4px;">
                                            <?php else: ?>
                                                <span>Aucune</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="padding: 12px; font-weight: bold;" data-label="Titre"><?php echo htmlspecialchars($p['titre']); ?></td>
                                        <td style="padding: 12px;" data-label="Catégorie"><?php echo htmlspecialchars($p['categorie']); ?></td>
                                        <td style="padding: 12px; text-align: right;" data-label="Actions">
                                            <a href="edit_project.php?id=<?php echo $p['id']; ?>" style="color: #0275d8; text-decoration: none; margin-right: 15px;">Modifier</a>
                                            <a href="#" onclick="deleteRecord('project', <?php echo $p['id']; ?>, event)" style="color: #d9534f; text-decoration: none;">Supprimer</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" style="padding: 20px; text-align: center; color: #777;">Aucun projet pour le moment.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ONGLET 3 : MESSAGES REÇUS -->
                <div id="tab-messages" style="display: none;">
                    <h2 style="margin-bottom: 1rem;">Messages reçus des clients</h2>
                    
                    <input type="text" id="searchMessage" class="search-bar" placeholder="🔍 Rechercher un client (nom, email, téléphone)..." onkeyup="filterTable('searchMessage', 'messageTable')">

                    <div>
                        <table id="messageTable" style="width:100%; background:white; border-collapse: collapse; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-radius: 6px; overflow:hidden;">
                            <thead>
                                <tr style="background: #4A1E1A; color: white; text-align: left;">
                                    <th style="padding: 12px;">Nom</th>
                                    <th style="padding: 12px;">Email / Tél</th>
                                    <th style="padding: 12px;">Date</th>
                                    <th style="padding: 12px; text-align: center;">Détails (Carte)</th>
                                    <th style="padding: 12px; text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="messagesTableBody">
                                <?php if (count($messages) > 0): ?>
                                    <?php foreach ($messages as $m): ?>
                                    <?php 
                                        $is_read = isset($m['lu']) && $m['lu'] == 1;
                                        $btn_bg = $is_read ? 'background-color: #ccc; color: #666;' : 'background-color: #6B2D26; color: white;';
                                    ?>
                                    <tr id="message-row-<?php echo $m['id']; ?>" class="message-row-item" style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 12px; font-weight: bold;" data-label="Nom"><?php echo htmlspecialchars($m['nom']); ?></td>
                                        <td style="padding: 12px;" data-label="Contact"><?php echo htmlspecialchars($m['email']); ?><br><small><?php echo htmlspecialchars($m['telephone']); ?></small></td>
                                        <td style="padding: 12px; font-size: 0.85rem; color: #666;" data-label="Date"><?php echo $m['date_envoi']; ?></td>
                                        <td style="padding: 12px; text-align: center;" data-label="Détails">
                                            <button class="btn-details" style="<?php echo $btn_bg; ?>" onclick="openModal(<?php echo $m['id']; ?>, '<?php echo addslashes(htmlspecialchars($m['nom'])); ?>', '<?php echo addslashes(htmlspecialchars($m['email'])); ?>', '<?php echo addslashes(htmlspecialchars($m['telephone'])); ?>', '<?php echo addslashes(htmlspecialchars($m['date_envoi'])); ?>', `<?php echo addslashes(htmlspecialchars($m['message'])); ?>`, this)">Voir carte</button>
                                        </td>
                                        <td style="padding: 12px; text-align: right;" data-label="Action">
                                            <a href="#" onclick="deleteRecord('message', <?php echo $m['id']; ?>, event)" style="color: #d9534f; text-decoration: none;">Supprimer</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" style="padding: 20px; text-align: center; color: #777;">Aucun message reçu pour le moment.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ONGLET 4 : GESTION FOOTER -->
                <div id="tab-footer" style="display: none;">
                    <h2 style="margin-bottom: 1rem; color: #4A1E1A;">📍 Gestion des Coordonnées du Footer</h2>
                    
                    <?php if (isset($success_footer)): ?>
                        <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 1.5rem; border: 1px solid #c3e6cb;">
                            <?php echo $success_footer; ?>
                        </div>
                    <?php endif; ?>

                    <form action="dashboard.php?tab=footer" method="POST" style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); max-width: 800px;">
                        
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #4A1E1A;">Adresse de l'agence :</label>
                            <input type="text" name="adresse" value="<?php echo htmlspecialchars($settings['adresse'] ?? ''); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;" required>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #4A1E1A;">Numéro de Téléphone :</label>
                            <input type="text" name="telephone" value="<?php echo htmlspecialchars($settings['telephone'] ?? ''); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;" required>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #4A1E1A;">Adresse Email :</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($settings['email'] ?? ''); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;" required>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #4A1E1A;">Lien Facebook :</label>
                            <input type="url" name="facebook" value="<?php echo htmlspecialchars($settings['facebook'] ?? ''); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #4A1E1A;">Lien Instagram :</label>
                            <input type="url" name="instagram" value="<?php echo htmlspecialchars($settings['instagram'] ?? ''); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #4A1E1A;">Lien TikTok :</label>
                            <input type="url" name="tiktok" value="<?php echo htmlspecialchars($settings['tiktok'] ?? ''); ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                        </div>

                        <button type="submit" name="update_footer" class="btn" style="background-color: #6B2D26; color: white; padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 1rem;">Enregistrer les modifications</button>
                    </form>
                </div>

            </div>
        </main>
    </div>

    <!-- Fenêtre Modale -->
    <div class="modal-overlay" id="clientModal">
        <div class="modal-card">
            <button class="close-modal" onclick="closeModal()">&times;</button>
            <h3>Fiche Client</h3>
            <div class="modal-info"><strong>Nom :</strong> <span id="modalNom"></span></div>
            <div class="modal-info"><strong>Email :</strong> <a id="modalEmailLink" href=""><span id="modalEmail"></span></a></div>
            <div class="modal-info"><strong>Téléphone :</strong> <a id="modalTelLink" href=""><span id="modalTel"></span></a></div>
            <div class="modal-info"><strong>Date :</strong> <span id="modalDate"></span></div>
            <div style="margin-top: 1rem; font-weight: bold; color: #4A1E1A;">Message complet :</div>
            <div class="modal-message-box" id="modalMessage"></div>
        </div>
    </div>

    <script>
    let lastLatestId = <?php echo $initial_latest_id; ?>;
    let audioCtx = null;

    function toggleMobileMenu() {
        const sidebar = document.getElementById('sidebarNav');
        const overlay = document.getElementById('sidebarOverlay');
        const closeBtn = document.querySelector('.close-sidebar-btn');
        
        sidebar.classList.toggle('mobile-open');
        
        if (sidebar.classList.contains('mobile-open')) {
            overlay.style.display = 'block';
            closeBtn.style.display = 'block';
        } else {
            overlay.style.display = 'none';
            closeBtn.style.display = 'none';
        }
    }

    function switchTab(tabName, event) {
        if (event) event.preventDefault();
        const tabDashboard = document.getElementById('tab-dashboard');
        const tabPortfolio = document.getElementById('tab-portfolio');
        const tabMessages = document.getElementById('tab-messages');
        const tabFooter = document.getElementById('tab-footer');
        const pageTitle = document.getElementById('pageTitle');

        if (tabDashboard) tabDashboard.style.display = 'none';
        if (tabPortfolio) tabPortfolio.style.display = 'none';
        if (tabMessages) tabMessages.style.display = 'none';
        if (tabFooter) tabFooter.style.display = 'none';

        if (tabName === 'dashboard') {
            tabDashboard.style.display = 'block';
            pageTitle.innerText = "Tableau de Bord Général";
        } else if (tabName === 'portfolio') {
            tabPortfolio.style.display = 'block';
            pageTitle.innerText = "Gestion du Portfolio";
        } else if (tabName === 'messages') {
            tabMessages.style.display = 'block';
            pageTitle.innerText = "Gestion des Messages Reçus";
        } else if (tabName === 'footer') {
            tabFooter.style.display = 'block';
            pageTitle.innerText = "Gestion des Coordonnées du Footer";
        }

        const sidebarNav = document.getElementById('sidebarNav');
        if (window.innerWidth <= 768 && sidebarNav && sidebarNav.classList.contains('mobile-open')) {
            toggleMobileMenu();
        }
    }

    document.addEventListener('click', () => {
        if (!audioCtx) {
            audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        }
        if (audioCtx.state === 'suspended') {
            audioCtx.resume();
        }
    }, { once: true });

    document.addEventListener("DOMContentLoaded", () => {
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab');
        if (activeTab) {
            switchTab(activeTab, null);
        }

        if (!("Notification" in window)) {
            console.log("Ce navigateur ne supporte pas les notifications.");
        } else if (Notification.permission === "default") {
            document.getElementById('notification-banner').style.display = 'flex';
        }
    });

    function requestNotificationPermission() {
        Notification.requestPermission().then(permission => {
            if (permission === "granted") {
                document.getElementById('notification-banner').style.display = 'none';
                new Notification("Besma Communication", { body: "Notifications activées avec succès !" });
            }
        });
    }

    function deleteRecord(type, id, event) {
        event.preventDefault();
        
        const confirmMsg = type === 'message' ? "Supprimer ce message ?" : "Êtes-vous sûr de vouloir supprimer ce projet ?";
        if (!confirm(confirmMsg)) return;

        const url = type === 'message' ? `delete_message.php?id=${id}&ajax=1` : `delete_project.php?id=${id}&ajax=1`;

        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const rowId = type === 'message' ? `message-row-${id}` : `project-row-${id}`;
                    const row = document.getElementById(rowId);
                    if (row) row.remove();
                } else {
                    alert("Erreur lors de la suppression.");
                }
            })
            .catch(error => {
                console.error('Erreur :', error);
                alert("Une erreur est survenue.");
            });
    }

    function playAlertSound() {
        try {
            if (!audioCtx) {
                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            }
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }

            const now = audioCtx.currentTime;

            const osc1 = audioCtx.createOscillator();
            const gain1 = audioCtx.createGain();
            osc1.type = 'sine';
            osc1.frequency.setValueAtTime(587.33, now);
            gain1.gain.setValueAtTime(0.6, now);
            gain1.gain.exponentialRampToValueAtTime(0.01, now + 0.15);
            osc1.connect(gain1);
            gain1.connect(audioCtx.destination);
            osc1.start(now);
            osc1.stop(now + 0.15);

            const osc2 = audioCtx.createOscillator();
            const gain2 = audioCtx.createGain();
            osc2.type = 'sine';
            osc2.frequency.setValueAtTime(880, now + 0.18);
            gain2.gain.setValueAtTime(0.7, now + 0.18);
            gain2.gain.exponentialRampToValueAtTime(0.01, now + 0.4);
            osc2.connect(gain2);
            gain2.connect(audioCtx.destination);
            osc2.start(now + 0.18);
            osc2.stop(now + 0.4);

        } catch (e) {
            console.log("Erreur audio : ", e);
        }
    }

    setInterval(() => {
        fetch('dashboard.php?ajax_messages=1')
            .then(response => response.json())
            .then(data => {
                if (data.latest_id > lastLatestId) {
                    lastLatestId = data.latest_id;
                    playAlertSound();
                    document.title = "🔔 NOUVEAU MESSAGE ! - Besma Admin";

                    if (Notification.permission === "granted") {
                        new Notification("Besma Communication", {
                            body: "Un client vient de vous envoyer un message !",
                            icon: "../assets/img/logo.png"
                        });
                    }
                }

                // Mise à jour du tableau des messages
                document.getElementById('messagesTableBody').innerHTML = data.html;

                // Mise à jour dynamique du badge de notification dans la sidebar (basé sur les non lus)
                const badge = document.getElementById('sidebarMessageBadge');
                if (data.count > 0) {
                    badge.innerText = data.count;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            })
            .catch(error => console.error('Erreur :', error));
    }, 2000);

    window.addEventListener('focus', () => {
        document.title = "Tableau de Bord | Besma Communication";
    });

    function filterTable(inputId, tableId) {
        const input = document.getElementById(inputId);
        const filter = input.value.toLowerCase();
        const table = document.getElementById(tableId);
        const trs = table.getElementsByTagName('tr');

        for (let i = 1; i < trs.length; i++) {
            let tr = trs[i];
            let text = tr.textContent || tr.innerText;
            if (text.toLowerCase().indexOf(filter) > -1) {
                tr.style.display = "";
            } else {
                tr.style.display = "none";
            }
        }
    }

    function openModal(id, nom, email, telephone, date, message, btnElement) {
        document.getElementById('modalNom').innerText = nom;
        document.getElementById('modalEmail').innerText = email;
        document.getElementById('modalEmailLink').href = 'mailto:' + email;
        
        const telElem = document.getElementById('modalTel');
        const telLink = document.getElementById('modalTelLink');
        if (telephone && telephone.trim() !== '') {
            telElem.innerText = telephone;
            telLink.href = 'tel:' + telephone;
            telLink.style.display = 'inline';
        } else {
            telElem.innerText = 'Non renseigné';
            telLink.href = '#';
        }

        document.getElementById('modalDate').innerText = date;
        document.getElementById('modalMessage').innerText = message;
        document.getElementById('clientModal').style.display = 'flex';

        // Griser immédiatement le bouton sur l'interface tout en restant cliquable
        if (btnElement) {
            btnElement.style.backgroundColor = '#ccc';
            btnElement.style.color = '#666';
        }

        // Envoyer la requête au serveur pour marquer le message comme lu et décrémenter le badge
        fetch(`mark_message_read.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const badge = document.getElementById('sidebarMessageBadge');
                    if (data.unread_count > 0) {
                        badge.innerText = data.unread_count;
                        badge.style.display = 'inline-block';
                    } else {
                        badge.style.display = 'none';
                    }
                }
            })
            .catch(error => console.error('Erreur :', error));
    }

    function closeModal() {
        document.getElementById('clientModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('clientModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    }
    </script>
</body>
</html>