<?php
session_start();
include '../includes/admin_auth.php';
include '../includes/db.php';
include '../includes/security.php';

if (isset($_GET['id'])) {
    $id = sanitize_int_input($_GET['id']);
    
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $success = $stmt->execute([$id]);

    // Si la requête vient du script AJAX du tableau de bord
    if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
        header('Content-Type: application/json');
        if ($success) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
        exit;
    }
}

// Redirection classique de secours si accès direct
header('Location: dashboard.php');
exit;