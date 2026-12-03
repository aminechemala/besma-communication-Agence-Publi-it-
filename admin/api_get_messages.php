<?php
session_start();
include '../includes/admin_auth.php';
include '../includes/db.php';
include '../includes/security.php';

$messages_stmt = $pdo->prepare("SELECT * FROM messages ORDER BY id DESC");
$messages_stmt->execute();
$messages = $messages_stmt->fetchAll();

if (count($messages) > 0) {
    foreach ($messages as $m) {
        $nom = addslashes(htmlspecialchars($m['nom']));
        $email = addslashes(htmlspecialchars($m['email']));
        $telephone = addslashes(htmlspecialchars($m['telephone']));
        $date_envoi = addslashes(htmlspecialchars($m['date_envoi']));
        $message_complet = addslashes(htmlspecialchars($m['message']));
        
        echo '<tr style="border-bottom: 1px solid #eee;">';
        echo '<td style="padding: 12px; font-weight: bold;">' . htmlspecialchars($m['nom']) . '</td>';
        echo '<td style="padding: 12px;">' . htmlspecialchars($m['email']) . '<br><small>' . htmlspecialchars($m['telephone']) . '</small></td>';
        echo '<td style="padding: 12px; font-size: 0.85rem; color: #666;">' . $m['date_envoi'] . '</td>';
        echo '<td style="padding: 12px; text-align: center;">';
        echo '<button class="btn-details" onclick="openModal(\'' . $nom . '\', \'' . $email . '\', \'' . $telephone . '\', \'' . $date_envoi . '\', `' . $message_complet . '`)">Voir carte</button>';
        echo '</td>';
        echo '<td style="padding: 12px; text-align: right;">';
        echo '<a href="delete_message.php?id=' . $m['id'] . '" style="color: #d9534f; text-decoration: none;" onclick="return confirm(\'Supprimer ce message ?\')">Supprimer</a>';
        echo '</td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="5" style="padding: 20px; text-align: center; color: #777;">Aucun message reçu pour le moment.</td></tr>';
}
?>