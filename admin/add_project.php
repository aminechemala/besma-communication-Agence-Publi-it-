<?php
session_start();
include '../includes/admin_auth.php';
include '../includes/db.php';
include '../includes/security.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = sanitize_text_input($_POST['titre'] ?? '');
    $categorie = sanitize_text_input($_POST['categorie'] ?? '');
    $description = sanitize_text_input($_POST['description'] ?? '');

    if ($titre !== '' && $categorie !== '' && $description !== '') {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($ext, $allowed, true)) {
                $filename = uniqid() . '.' . $ext;
                $uploadDir = '../uploads/';
                if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }

                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                    $stmt = $pdo->prepare("INSERT INTO portfolio (titre, categorie, description, image) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$titre, $categorie, $description, $filename]);
                    header('Location: dashboard.php');
                    exit;
                }
                $error = "Erreur lors du téléchargement de l'image.";
            } else {
                $error = "Le type d'image n'est pas autorisé.";
            }
        } else {
            $error = "Veuillez sélectionner une image.";
        }
    } else {
        $error = "Veuillez remplir tous les champs obligatoires.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un projet | Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="padding: 4rem 10%;">
    <div style="background: white; padding: 3rem; border-radius: 8px; max-width: 600px; margin: 0 auto; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        <h2 style="color: #6B2D26; margin-bottom: 1.5rem;">Ajouter un projet au portfolio</h2>
        <?php if ($error): ?><div style="background:#f8d7da; color:#721c24; padding:10px; margin-bottom:1rem;"><?php echo $error; ?></div><?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div style="margin-bottom: 1rem;"><label>Titre</label><input type="text" name="titre" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"></div>
            <div style="margin-bottom: 1rem;"><label>Catégorie (ex: Impression, Publicité, Signalétique)</label><input type="text" name="categorie" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"></div>
            <div style="margin-bottom: 1rem;"><label>Image du projet</label><input type="file" name="image" accept="image/*" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"></div>
            <div style="margin-bottom: 1.5rem;"><label>Description</label><textarea name="description" required style="width:100%; padding:10px; height:120px; border:1px solid #ddd; border-radius:4px;"></textarea></div>
            <button type="submit" class="btn" style="width:100%;">Enregistrer</button>
        </form>
        <p style="margin-top: 1rem; text-align: center;"><a href="dashboard.php" style="color: #6B2D26; text-decoration: none;">← Retour au tableau de bord</a></p>
    </div>
</body>
</html>