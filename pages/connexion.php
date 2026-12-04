<?php
session_start();
require_once __DIR__ . '/../src/php/db.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, name, email, password_hash, gender FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'gender' => $user['gender'],
        ];
        header('Location: ../index.php');
        exit;
    } else {
        $erreur = 'Adresse e-mail ou mot de passe incorrect.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mission Orbite — Connexion</title>
    <link rel="stylesheet" href="../src/css/style.css">
</head>
<body class="terrien">
    <header class="topbar">
        <a class="brand" href="../index.php"><span class="brand-icon">◉</span> MISSION ORBITE <small>/ CONNEXION</small></a>
        <div class="top-icons">
            <a class="auth-btn" href="../index.php">← Retour</a>
            <a class="auth-btn primary" href="inscription.php">Créer un compte</a>
        </div>
    </header>

    <main class="scene">
        <section class="auth-card">
            <h1>Bon <em>retour.</em></h1>
            <form class="auth-form" method="POST" action="">
                <label>Adresse e-mail
                    <input type="email" name="email" placeholder="vous@exemple.fr" required>
                </label>
                <label>Mot de passe
                    <input type="password" name="password" placeholder="Votre mot de passe" required>
                </label>
                <button class="auth-submit" type="submit">Se connecter</button>
                <?php if ($erreur): ?>
                    <p class="auth-message" style="color: #fb7185;"><?= htmlspecialchars($erreur) ?></p>
                <?php endif; ?>
            </form>
        </section>
    </main>
</body>
</html>