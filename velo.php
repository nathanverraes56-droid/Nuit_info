<?php
session_start();
$user = $_SESSION['user'] ?? null;
$isMartian = ($user && ($user['gender'] ?? '') === 'marsien');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $isMartian ? 'Mission Vélo - Point de vue Martien' : 'Mission Vélo - Point de vue Terrien' ?></title>
  <style>
    *, *::before, *::after {
      box-sizing: border-box;
    }

    :root {
      --bg-base: #0b1917;
      --bg-radial: rgba(45, 212, 191, 0.16);
      --bg-overlay: rgba(11, 25, 23, 0.68);
      --panel-bg: rgba(15, 33, 30, 0.85);
      --panel-border: rgba(94, 234, 212, 0.25);
      --accent: #2dd4bf;
      --accent-soft: rgba(45, 212, 191, 0.14);
      --text-main: #f0fdfa;
      --text-muted: #99f6e4;
    }

    body.theme-mars {
      --bg-base: #1c0c0a;
      --bg-radial: rgba(244, 63, 94, 0.18);
      --bg-overlay: rgba(28, 12, 10, 0.68);
      --panel-bg: rgba(38, 16, 14, 0.86);
      --panel-border: rgba(251, 113, 133, 0.28);
      --accent: #fb7185;
      --accent-soft: rgba(251, 113, 133, 0.15);
      --text-main: #fff1f2;
      --text-muted: #fecdd3;
    }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
      background-color: var(--bg-base);
      background-image:
        radial-gradient(circle at 15% 20%, var(--bg-radial), transparent 45%),
        radial-gradient(circle at 85% 80%, var(--bg-radial), transparent 50%),
        linear-gradient(var(--bg-overlay), var(--bg-overlay)),
        url("../src/images/velo.png");
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      background-repeat: no-repeat;
      color: var(--text-main);
      line-height: 1.65;
      display: flex;
      flex-direction: column;
    }

    .topbar {
      width: 100%;
      max-width: 1080px;
      margin: 0 auto;
      padding: 1.25rem 1.5rem;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
    }

    .brand {
      font-size: 1.15rem;
      font-weight: 800;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: var(--accent);
    }

    .top-icons {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      flex-wrap: wrap;
    }

    .top-icons .switch-btn,
    .top-icons .auth-btn {
      padding: 0.45rem 0.95rem;
      border-radius: 999px;
      border: 1px solid var(--panel-border);
      background: rgba(255, 255, 255, 0.08);
      color: var(--text-main);
      font: inherit;
      font-size: 0.86rem;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: background 0.2s ease, border-color 0.2s ease;
    }

    .top-icons .switch-btn:hover,
    .top-icons .auth-btn:hover {
      background: var(--accent-soft);
      border-color: var(--accent);
    }

    .top-icons .auth-btn.primary,
    .top-icons .switch-btn.primary {
      background: var(--accent);
      color: #0b1215;
      border-color: var(--accent);
    }

    .scene {
      flex: 1;
      width: 100%;
      max-width: 1040px;
      margin: 1.5rem auto 3rem;
      padding: 0 1.5rem;
      display: grid;
      grid-template-columns: 1.4fr 1fr;
      gap: 1.5rem;
      align-items: start;
    }

    @media (max-width: 820px) {
      .scene {
        grid-template-columns: 1fr;
      }
    }

    .panel {
      padding: 1.85rem;
      border-radius: 18px;
      background: var(--panel-bg);
      border: 1px solid var(--panel-border);
      backdrop-filter: blur(10px);
      box-shadow: 0 18px 44px rgba(0, 0, 0, 0.42);
    }

    .eyebrow {
      display: inline-block;
      margin: 0 0 0.75rem;
      padding: 0.3rem 0.75rem;
      border-radius: 999px;
      background: var(--accent-soft);
      color: var(--accent);
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    h1 {
      margin: 0 0 1rem;
      font-size: clamp(1.7rem, 3.5vw, 2.35rem);
      line-height: 1.2;
    }

    h2 {
      margin: 0 0 1rem;
      font-size: 1.25rem;
      color: var(--accent);
    }

    .panel p {
      margin: 0 0 1rem;
      color: rgba(255, 255, 255, 0.88);
    }

    blockquote {
      margin: 1.25rem 0 0;
      padding: 1rem 1.2rem;
      border-radius: 10px;
      background: rgba(0, 0, 0, 0.25);
      border-left: 3px solid var(--accent);
      font-style: italic;
      color: var(--text-muted);
    }

    .panel ul {
      margin: 0;
      padding: 0;
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }

    .panel li {
      padding: 0.75rem 0.95rem;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.08);
      font-weight: 500;
    }

    .panel li::before {
      content: "✦ ";
      color: var(--accent);
      font-weight: 700;
    }
  </style>
</head>
<body class="<?= $isMartian ? 'theme-mars' : 'theme-earth' ?>">
  <header class="topbar">
    <a class="brand" href="../index.php" style="text-decoration: none;">Mission Vélo</a>
    <nav class="top-icons" aria-label="Navigation">
      <a class="switch-btn" href="../index.php">← Retour</a>
      <?php if ($user): ?>
        <span class="switch-btn" style="cursor: default;">
          <?= $isMartian ? '👽' : '👨‍🚀' ?> <?= htmlspecialchars($user['name']) ?>
        </span>
        <a class="switch-btn primary" href="deconnexion.php">Déconnexion</a>
      <?php else: ?>
        <a class="switch-btn" href="connexion.php">Connexion</a>
        <a class="switch-btn primary" href="inscription.php">Créer un compte</a>
      <?php endif; ?>
    </nav>
  </header>

  <main class="scene">
    <?php if (!$isMartian): ?>
      <!-- Point de vue Terrien -->
      <section class="panel earth-panel advance" id="veloTerrien1">
        <p class="eyebrow">Innovation terrestre</p>
        <h1>Le premier vélo présenté à Mars.</h1>
        <p>
          Après avoir conquis les routes de la Terre, nous apportons maintenant notre mobilité douce jusqu'aux plaines martiennes.
          Léger, robuste et sans émission, ce vélo incarne une nouvelle manière de se déplacer, même au bout du système solaire.
        </p>
        <p>
          Pour nous, c'est une avancée symbolique : moins de carburant, plus d'autonomie, et une démonstration élégante du savoir-faire humain.
        </p>
        <blockquote>
          « Une invention simple, durable et universelle. Même Mars mérite son premier coup de pédale. »
        </blockquote>
      </section>

      <section class="panel features advance" id="veloTerrien2">
        <h2>Pourquoi ce vélo ?</h2>
        <ul>
          <li>Transport individuel simple et fiable</li>
          <li>Énergie 100 % musculaire</li>
          <li>Entretien limité et mécanique accessible</li>
          <li>Symbole d'échange entre civilisations</li>
        </ul>
      </section>
    <?php else: ?>
      <!-- Point de vue Martien -->
      <section class="panel martian-panel advance" id="veloMartien1">
        <p class="eyebrow">Observation martienne</p>
        <h1>Mais... ils veulent vraiment rouler là-dessus ?</h1>
        <p>
          Les humains ont atterri dans notre désert rouge pour nous présenter une étrange machine à deux roues.
          Ils semblent très fiers. Ils la montrent comme si elle allait changer notre monde.
        </p>
        <p>
          Nous hésitons entre l'admiration, la curiosité... et une grande confusion cosmique.
          Faut-il s'asseoir dessus ? La pousser ? La vénérer ?
        </p>
        <blockquote>
          « Ils traversent l'espace pendant des mois... pour nous offrir un objet qui avance avec leurs jambes. Fascinant. »
        </blockquote>
      </section>

      <section class="panel reactions advance" id="veloMartien2">
        <h2>Hypothèses martiennes</h2>
        <ul>
          <li>Outil rituel terrien de prestige</li>
          <li>Créature métallique apprivoisée</li>
          <li>Machine d'entraînement pour astronautes</li>
          <li>Dispositif mystérieux mais plutôt stylé</li>
        </ul>
      </section>
    <?php endif; ?>
  </main>
</body>
</html>