<?php
session_start();
include '../includes/admin_auth.php';
include '../includes/db.php';
include '../includes/security.php';
$error = '';

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$id = sanitize_int_input($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM portfolio WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$projet = $stmt->fetch();

if (!$projet) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = sanitize_text_input($_POST['titre'] ?? '');
    $categorie = sanitize_text_input($_POST['categorie'] ?? '');
    $description = sanitize_text_input($_POST['description'] ?? '');
    $imageName = $projet['image'];

    if ($titre !== '' && $categorie !== '' && $description !== '') {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($ext, $allowed, true)) {
                $imageName = uniqid() . '.' . $ext;
                $uploadDir = '../uploads/';

                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)) {
                    if (!empty($projet['image']) && file_exists('../uploads/' . $projet['image'])) {
                        unlink('../uploads/' . $projet['image']);
                    }
                } else {
                    $error = "Erreur lors du téléchargement de l'image.";
                }
            } else {
                $error = "Le type d'image n'est pas autorisé.";
            }
        }

        if ($error === '') {
            $update = $pdo->prepare("UPDATE portfolio SET titre = ?, categorie = ?, description = ?, image = ? WHERE id = ?");
            $update->execute([$titre, $categorie, $description, $imageName, $id]);
            header('Location: dashboard.php?tab=portfolio');
            exit;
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le projet | Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #F8F5F0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .form-card {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border-top: 5px solid #6B2D26;
        }
        .form-card h2 {
            color: #6B2D26;
            margin-top: 0;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        .form-group {
            margin-bottom: 1.25rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #4A1E1A;
            font-size: 0.95rem;
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s;
            background: #fff;
        }
        .form-control:focus {
            border-color: #6B2D26;
        }
        textarea.form-control {
            height: 130px;
            resize: vertical;
        }
        .current-img-preview {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #F8F5F0;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 10px;
        }
        .current-img-preview img {
            width: 70px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
        }
        .btn-update {
            background-color: #6B2D26;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-update:hover {
            background-color: #4A1E1A;
        }
        .back-link {
            display: block;
            margin-top: 1.5rem;
            text-align: center;
            color: #6B2D26;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }

        /* Adaptation mobile poussée */
        @media screen and (max-width: 480px) {
            body {
                padding: 10px;
            }
            .form-card {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="form-card">
        <h2>Modifier le projet</h2>
        <form method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>Titre</label>
                <input type="text" name="titre" class="form-control" value="<?php echo htmlspecialchars($projet['titre']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Catégorie</label>
                <input type="text" name="categorie" class="form-control" value="<?php echo htmlspecialchars($projet['categorie']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Image actuelle</label>
                <div class="current-img-preview">
                    <img src="../uploads/<?php echo htmlspecialchars($projet['image']); ?>" alt="Aperçu">
                    <span style="font-size: 0.85rem; color: #666;">Image active sur le site</span>
                </div>
                <label style="margin-top: 10px;">Changer d'image (optionnel)</label>
                <input type="file" name="image" accept="image/*" class="form-control" style="padding: 8px;">
            </div>
            
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" required><?php echo htmlspecialchars($projet['description']); ?></textarea>
            </div>
            
            <button type="submit" class="btn-update">Mettre à jour</button>
        </form>
        
        <a href="dashboard.php" class="back-link">← Retour au tableau de bord</a>
    </div>
</body>
</html>