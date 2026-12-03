<?php
session_start();
include '../includes/db.php';
include '../includes/security.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_text_input($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_user'] = $admin['username'];
        header('Location: dashboard.php');
        exit;
    }

    $error = "Identifiants incorrects.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <!-- 1. Ajout de la balise viewport cruciale pour le mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | Besma Communication</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<!-- 2. Remplacement de height par min-height et ajout d'un padding pour éviter que le formulaire colle aux bords -->
<body style="display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 1rem; box-sizing: border-box;">
    <!-- 3. Adaptation du padding interne pour les petits écrans -->
    <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; box-sizing: border-box;">
        <h2 style="color: #6B2D26; margin-bottom: 1.5rem; text-align: center;">Connexion Admin</h2>
        <?php if ($error): ?><div style="background:#f8d7da; color:#721c24; padding:10px; margin-bottom:1rem; border-radius:4px;"><?php echo $error; ?></div><?php endif; ?>
        <form method="POST">
            <div style="margin-bottom: 1rem;">
                <label>Nom d'utilisateur</label>
                <input type="text" name="username" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ddd; border-radius:4px; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label>Mot de passe</label>
                <input type="password" name="password" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ddd; border-radius:4px; box-sizing: border-box;">
            </div>
            <button type="submit" class="btn" style="width:100%; padding: 10px; box-sizing: border-box;">Se connecter</button>
        </form>
    </div>
</body>
</html>