<?php
include 'includes/db.php';
include 'includes/security.php';
$success = '';
$error = '';
$nom = $email = $telephone = $message = '';

if (isset($_GET['success']) && $_GET['success'] == 1) {
    $success = "Votre message a été envoyé avec succès ! Nous vous recontacterons rapidement.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = sanitize_text_input($_POST['nom'] ?? '');
    $email = sanitize_email_input($_POST['email'] ?? '');
    $telephone = sanitize_text_input($_POST['telephone'] ?? '');
    $message = sanitize_text_input($_POST['message'] ?? '');

    if ($nom !== '' && $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $message !== '') {
        $stmt = $pdo->prepare("INSERT INTO messages (nom, email, telephone, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$nom, $email, $telephone, $message])) {
            header('Location: contact.php?success=1');
            exit;
        }
        $error = "Une erreur est survenue, veuillez réessayer.";
    } else {
        $error = "Veuillez remplir tous les champs obligatoires avec un email valide.";
    }
}
include 'includes/header.php';
?>

<style>
.contact-container {
    max-width: 600px;
    margin: 4rem auto;
    background: white;
    padding: 3rem;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}
.contact-container h2 {
    color: #6B2D26;
    margin-bottom: 1.5rem;
    text-align: center;
}
.form-group {
    margin-bottom: 1.5rem;
}
.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #444;
}
.form-group input, .form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
    outline: none;
    transition: border-color 0.3s;
}
.form-group input:focus, .form-group textarea:focus {
    border-color: #6B2D26;
}
.form-group textarea {
    height: 150px;
}
.alert-success {
    background: #d4edda;
    color: #155724;
    padding: 12px;
    border-radius: 4px;
    margin-bottom: 1.5rem;
    text-align: center;
    font-weight: 500;
}
.alert-error {
    background: #f8d7da;
    color: #721c24;
    padding: 12px;
    border-radius: 4px;
    margin-bottom: 1.5rem;
    text-align: center;
    font-weight: 500;
}
</style>

<div class="contact-container">
    <h2>Contactez Besma Communication</h2>
    
    <?php if ($success): ?><div class="alert-success"><?php echo $success; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert-error"><?php echo $error; ?></div><?php endif; ?>

    <form action="contact.php" method="POST">
        <div class="form-group">
            <label>Nom complet *</label>
            <input type="text" name="nom" value="<?php echo htmlspecialchars($nom); ?>" required>
        </div>
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
        </div>
        <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="telephone" value="<?php echo htmlspecialchars($telephone); ?>">
        </div>
        <div class="form-group">
            <label>Votre message *</label>
            <textarea name="message" required><?php echo htmlspecialchars($message); ?></textarea>
        </div>
        <button type="submit" class="btn" style="width: 100%; background-color: #6B2D26; color: white; padding: 12px; border: none; border-radius: 4px; font-size: 1rem; cursor: pointer; font-weight: bold;">Envoyer le message</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>