<?php
declare(strict_types=1);

$pageTitle = 'Mentions légales - Mission Vélo';
$lastUpdate = '[Date de mise à jour, ex. : 04/12/2026]';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <style>
    *, *::before, *::after {
      box-sizing: border-box;
    }

    :root {
      --bg-base: #0b1917;
      --bg-radial: rgba(45, 212, 191, 0.16);
      --bg-overlay: rgba(11, 25, 23, 0.72);
      --panel-bg: rgba(15, 33, 30, 0.88);
      --panel-border: rgba(94, 234, 212, 0.25);
      --accent: #2dd4bf;
      --accent-soft: rgba(45, 212, 191, 0.16);
      --text-main: #f0fdfa;
      --text-muted: #99f6e4;
    }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
      background-color: var(--bg-base);
      background-image:
        radial-gradient(circle at 15% 20%, var(--bg-radial), transparent 45%),
        radial-gradient(circle at 85% 80%, var(--bg-radial), transparent 50%),
        linear-gradient(var(--bg-overlay), var(--bg-overlay));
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
      text-decoration: none;
    }

    .top-icons {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      flex-wrap: wrap;
    }

    .top-icons .switch-btn {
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

    .top-icons .switch-btn:hover {
      background: var(--accent-soft);
      border-color: var(--accent);
    }

    .legal-wrap {
      flex: 1;
      width: 100%;
      max-width: 920px;
      margin: 1rem auto 3rem;
      padding: 0 1.5rem;
    }

    .panel {
      padding: 2rem;
      border-radius: 18px;
      background: var(--panel-bg);
      border: 1px solid var(--panel-border);
      backdrop-filter: blur(10px);
      box-shadow: 0 18px 44px rgba(0, 0, 0, 0.42);
    }

    .eyebrow {
      display: inline-block;
      margin: 0 0 0.65rem;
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
      margin: 0 0 0.5rem;
      font-size: clamp(1.6rem, 3vw, 2.2rem);
      line-height: 1.2;
    }

    .meta {
      margin: 0 0 1.75rem;
      font-size: 0.9rem;
      color: var(--text-muted);
    }

    h2 {
      margin: 1.75rem 0 0.65rem;
      font-size: 1.2rem;
      color: var(--accent);
    }

    p {
      margin: 0 0 0.9rem;
      color: rgba(255, 255, 255, 0.9);
    }

    ul {
      margin: 0 0 1rem;
      padding-left: 1.25rem;
      color: rgba(255, 255, 255, 0.9);
    }

    li {
      margin-bottom: 0.4rem;
    }

    a {
      color: var(--accent);
    }
  </style>
</head>
<body>
  <header class="topbar">
    <a class="brand" href="../index.html">Mission Vélo</a>
    <nav class="top-icons" aria-label="Navigation">
      <a class="switch-btn" href="velo.php">← Retour à Mission Vélo</a>
      <a class="switch-btn" href="../index.html">Accueil</a>
    </nav>
  </header>

  <main class="legal-wrap">
    <article class="panel">
      <p class="eyebrow">Informations réglementaires</p>
      <h1>Mentions légales</h1>
      <p class="meta">Dernière mise à jour : <?= htmlspecialchars($lastUpdate, ENT_QUOTES, 'UTF-8') ?></p>

      <h2>1. Éditeur du site</h2>
      <p>
        Le site est édité par :
      </p>
      <ul>
        <li><strong>Nom ou raison sociale :</strong> Les défaillants</li>
        <li><strong>Statut :</strong> Nuit de l'info</li>
        <li><strong>Adresse :</strong> [Adresse postale complète]</li>
        <li><strong>Courriel de contact :</strong> nathan.verraes@etu.univ-littoral.fr</li>
      </ul>

      <h2>2. Hébergement</h2>
      <p>
        Le site est hébergé par :
      </p>
      <ul>
        <li><strong>Hébergeur :</strong> Jrcandev</li>
        <li><strong>Adresse :</strong> IUT de Calais</li>
        <li><strong>Téléphone / Site :</strong> jrcan.dev</li>
      </ul>

      <h2>3. Propriété intellectuelle</h2>
      <p>
        L'ensemble des contenus présents sur ce site (textes, charte graphique, éléments d'interface, scripts et visuels) est protégé par le droit de la propriété intellectuelle, sauf mention contraire ou visuels tiers soumis à leurs licences respectives.
      </p>
      <p>
        Toute reproduction, représentation, adaptation ou diffusion, totale ou partielle, sans autorisation écrite préalable est interdite hors des exceptions prévues par la loi.
      </p>

      <h2>4. Données personnelles et comptes utilisateurs (RGPD)</h2>
      <p>
        Les informations recueillies lors de la création d'un compte ou de l'utilisation des fonctionnalités du site sont traitées afin de gérer l'accès aux services et l'attribution des rôles utilisateur.
      </p>
      <p>
        Conformément au Règlement général sur la protection des données (RGPD) et à la loi Informatique et Libertés, vous disposez d'un droit d'accès, de rectification, d'effacement et d'opposition sur vos données. Pour exercer ces droits, contactez : <a href="mailto:[adresse@exemple.fr]">[adresse@exemple.fr]</a>.
      </p>

      <h2>5. Stockage local et cookies</h2>
      <p>
        Le site peut utiliser des cookies strictement nécessaires à son fonctionnement ainsi que le stockage local du navigateur (<code>localStorage</code>) pour mémoriser certaines préférences d'affichage ou informations de session.
      </p>

      <h2>6. Limitation de responsabilité</h2>
      <p>
        L'éditeur s'efforce de fournir des informations exactes et à jour, mais ne saurait garantir l'absence d'erreurs ou d'interruptions temporaires de service. L'utilisation des fonctionnalités du site relève de la responsabilité de l'utilisateur.
      </p>
    </article>
  </main>

  <script src="../src/js/script.js"></script>
</body>
</html>