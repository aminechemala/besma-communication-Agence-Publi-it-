<?php
session_start();
include '../includes/admin_auth.php';
include '../includes/db.php';
include '../includes/security.php';

if (isset($_GET['id'])) {
    $message_id = sanitize_int_input($_GET['id']);

    // Marquer le message comme lu
    $stmt = $pdo->prepare("UPDATE messages SET lu = 1 WHERE id = ?");
    $stmt->execute([$message_id]);

    // Compter le nombre de messages restants non lus
    $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE lu = 0");
    $stmtCount->execute();
    $unread_count = $stmtCount->fetchColumn();

    echo json_encode(['success' => true, 'unread_count' => $unread_count]);
    exit;
}

echo json_encode(['success' => false]);