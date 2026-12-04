<?php
session_start();
require_once __DIR__ . '/../src/php/db.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $gender = $_POST['gender'] ?? 'homme';

    if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $erreur = 'Veuillez remplir correctement tous les champs (mot de passe : 8 caractères min.).';
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);

        if ($check->fetch()) {
            $erreur = 'Un compte existe déjà avec cette adresse e-mail.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, gender) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, $hash, $gender]);

            $_SESSION['user'] = [
                'id' => $pdo->lastInsertId(),
                'name' => $name,
                'email' => $email,
                'gender' => $gender,
            ];

            header('Location: ../index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mission Orbite — Créer un compte</title>
    <link rel="stylesheet" href="../src/css/style.css">
</head>
<body class="terrien">
    <header class="topbar">
        <a class="brand" href="../index.php"><span class="brand-icon">◉</span> MISSION ORBITE <small>/ INSCRIPTION</small></a>
        <div class="top-icons">
            <a class="auth-btn" href="../index.php">← Retour</a>
            <a class="auth-btn" href="connexion.php">Connexion</a>
        </div>
    </header>

    <main class="scene">
        <section class="auth-card">
            <h1>Créer un <em>compte.</em></h1>
            <form class="auth-form" method="POST" action="">
                <label>Nom
                    <input type="text" name="name" placeholder="Votre nom" required minlength="2">
                </label>
                <label>Adresse e-mail
                    <input type="email" name="email" placeholder="vous@exemple.fr" required>
                </label>
                <label>Mot de passe
                    <input type="password" name="password" placeholder="8 caractères minimum" required minlength="8">
                </label>
                <label>Genre
                    <select name="gender" required>
                        <option value="" selected disabled>Choisissez une option</option>
                        <option value="homme">Homme</option>
                        <option value="marsien">Marsien</option>
                    </select>
                </label>
                <button class="auth-submit" type="submit">Créer mon compte</button>
                <?php if ($erreur): ?>
                    <p class="auth-message" style="color: #fb7185;"><?= htmlspecialchars($erreur) ?></p>
                <?php endif; ?>
            </form>
        </section>
    </main>
</body>
</html>