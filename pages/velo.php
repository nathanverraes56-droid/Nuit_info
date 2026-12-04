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
  <title>Mission Vélo - <?= $isMartian ? 'Point de vue Martien' : 'Point de vue Terrien' ?></title>
  <style>
    *, *::before, *::after {
      box-sizing: border-box;
    }

    [hidden] {
      display: none !important;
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

    body.theme-mars {
      --bg-base: #1c0c0a;
      --bg-radial: rgba(244, 63, 94, 0.18);
      --bg-overlay: rgba(28, 12, 10, 0.74);
      --panel-bg: rgba(38, 16, 14, 0.88);
      --panel-border: rgba(251, 113, 133, 0.28);
      --accent: #fb7185;
      --accent-soft: rgba(251, 113, 133, 0.16);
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
      text-decoration: none;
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

    .top-icons .switch-btn.primary,
    .top-icons .auth-btn.primary {
      background: var(--accent);
      color: #091312;
      border-color: var(--accent);
    }

    .scene {
      flex: 1;
      width: 100%;
      max-width: 1080px;
      margin: 1rem auto 3rem;
      padding: 0 1.5rem;
      display: grid;
      grid-template-columns: 1.35fr 1fr;
      gap: 1.5rem;
      align-items: start;
    }

    @media (max-width: 860px) {
      .scene {
        grid-template-columns: 1fr;
      }
    }

    .panel {
      padding: 1.75rem;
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
      margin: 0 0 0.85rem;
      font-size: clamp(1.55rem, 3vw, 2.15rem);
      line-height: 1.2;
    }

    h2 {
      margin: 0 0 0.85rem;
      font-size: 1.2rem;
      color: var(--accent);
    }

    .panel p {
      margin: 0 0 0.95rem;
      color: rgba(255, 255, 255, 0.9);
    }

    blockquote {
      margin: 1.1rem 0 0;
      padding: 0.95rem 1.15rem;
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
      gap: 0.7rem;
    }

    .panel li {
      padding: 0.7rem 0.95rem;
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

    .stage-wrap {
      position: relative;
      max-width: 500px;
      margin: 1.1rem auto 0;
      border-radius: 14px;
      overflow: hidden;
      border: 1px solid var(--panel-border);
      background: rgba(0, 0, 0, 0.35);
    }

    .stage-wrap img {
      display: block;
      width: 100%;
      height: auto;
    }

    .hotspot {
      position: absolute;
      transform: translate(-50%, -50%);
      width: 34px;
      height: 34px;
      border-radius: 999px;
      border: 2px solid #ffffff;
      background: var(--accent);
      color: #091312;
      font-weight: 800;
      font-size: 0.85rem;
      cursor: pointer;
      display: grid;
      place-items: center;
      box-shadow: 0 0 0 6px var(--accent-soft), 0 6px 18px rgba(0, 0, 0, 0.45);
      transition: transform 0.18s ease, background 0.18s ease;
    }

    .hotspot:hover,
    .hotspot[aria-pressed="true"] {
      transform: translate(-50%, -50%) scale(1.14);
    }

    .hotspot-tabs {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
      margin-top: 0.85rem;
    }

    .hotspot-tab {
      padding: 0.45rem 0.85rem;
      border-radius: 999px;
      border: 1px solid var(--panel-border);
      background: rgba(255, 255, 255, 0.06);
      color: var(--text-main);
      font: inherit;
      font-size: 0.85rem;
      font-weight: 600;
      cursor: pointer;
    }

    .hotspot-tab[aria-selected="true"] {
      background: var(--accent);
      color: #091312;
      border-color: var(--accent);
    }

    .part-inspect {
      margin-top: 1.25rem;
      padding-top: 1.15rem;
      border-top: 1px solid var(--panel-border);
    }

    .part-inspect h3 {
      margin: 0 0 0.5rem;
      font-size: 1.05rem;
      color: var(--accent);
    }

    .part-inspect .part-quote {
      margin-top: 0.75rem;
      font-size: 0.95rem;
    }
  </style>
</head>
<body class="<?= $isMartian ? 'theme-mars' : 'theme-earth' ?>">
  <header class="topbar">
    <a class="brand" href="../index.php">Mission Vélo</a>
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
    <?php if ($isMartian): ?>
      <!-- =========================================================
           VUE 1 : POINT DE VUE MARTIEN
           ========================================================= -->
      <section class="panel mars-panel advance" id="veloMarsien1">
        <p class="eyebrow">Observation martienne</p>
        <h1>Un étrange engin à deux roues venu de la Terre.</h1>
        <p>
          Lorsque les Terriens ont déchargé cette structure métallique sur le sol rouge, nos ingénieurs ont d'abord cherché son réacteur à plasma.
          Contre toute attente, l'appareil ne possède ni propulseur, ni batterie, ni stabilisateur magnétique.
        </p>
        <p>
          Pourtant, dès qu'un humain pose ses pieds sur les leviers centraux, l'engin file à travers nos plaines avec un silence fascinant.
        </p>
        <blockquote>
          « Aucun carburant, aucune énergie orbitale… et pourtant, ils avancent à la seule force de leurs jambes. »
        </blockquote>

        <div class="stage-wrap">
          <img src="../src/images/velo_decat.jpg" alt="Analyse martienne du vélo terrestre">
          <button type="button" class="hotspot" style="top: 72%; left: 24%;" data-part="roues" aria-pressed="true" aria-label="Analyser les roues">1</button>
          <button type="button" class="hotspot" style="top: 34%; left: 66%;" data-part="guidon" aria-pressed="false" aria-label="Analyser le guidon">2</button>
          <button type="button" class="hotspot" style="top: 66%; left: 52%;" data-part="pedales" aria-pressed="false" aria-label="Analyser les pédales">3</button>
          <button type="button" class="hotspot" style="top: 48%; left: 45%;" data-part="cadre" aria-pressed="false" aria-label="Analyser le cadre">4</button>
        </div>

        <div class="hotspot-tabs" role="tablist" aria-label="Composants analysés">
          <button type="button" class="hotspot-tab" role="tab" data-part="roues" aria-selected="true">1. Anneaux</button>
          <button type="button" class="hotspot-tab" role="tab" data-part="guidon" aria-selected="false">2. Barre</button>
          <button type="button" class="hotspot-tab" role="tab" data-part="pedales" aria-selected="false">3. Leviers</button>
          <button type="button" class="hotspot-tab" role="tab" data-part="cadre" aria-selected="false">4. Châssis</button>
        </div>
      </section>

      <section class="panel features advance" id="veloMarsien2">
        <h2>Ce que nos capteurs révèlent</h2>
        <ul>
          <li>Propulsion 100 % biologique sans carburant</li>
          <li>Équilibre gyroscopique sur seulement deux appuis</li>
          <li>Mécanique ouverte réparable sans atelier orbital</li>
          <li>Premier objet d'échange culturel Terre–Mars</li>
        </ul>

        <div class="part-inspect" data-inspect-box="mars">
          <span class="eyebrow" id="partBadge">Analyse #1 — Contact au sol</span>
          <h3 id="partTitle">Les anneaux de roulement</h3>
          <p id="partDesc"></p>
          <blockquote class="part-quote" id="partQuote"></blockquote>
        </div>
      </section>

    <?php else: ?>
      <!-- =========================================================
           VUE 2 : POINT DE VUE TERRIEN (OU VISITEUR)
           ========================================================= -->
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

        <div class="stage-wrap">
          <img src="../src/images/velo_decat.jpg" alt="Vélo présenté dans le cadre de Mission Vélo">
          <button type="button" class="hotspot" style="top: 72%; left: 24%;" data-part="roues" aria-pressed="true" aria-label="Inspecter les roues">1</button>
          <button type="button" class="hotspot" style="top: 34%; left: 66%;" data-part="guidon" aria-pressed="false" aria-label="Inspecter le guidon">2</button>
          <button type="button" class="hotspot" style="top: 66%; left: 52%;" data-part="pedales" aria-pressed="false" aria-label="Inspecter les pédales">3</button>
          <button type="button" class="hotspot" style="top: 48%; left: 45%;" data-part="cadre" aria-pressed="false" aria-label="Inspecter le cadre">4</button>
        </div>

        <div class="hotspot-tabs" role="tablist" aria-label="Pièces du vélo">
          <button type="button" class="hotspot-tab" role="tab" data-part="roues" aria-selected="true">1. Roues</button>
          <button type="button" class="hotspot-tab" role="tab" data-part="guidon" aria-selected="false">2. Guidon</button>
          <button type="button" class="hotspot-tab" role="tab" data-part="pedales" aria-selected="false">3. Pédales</button>
          <button type="button" class="hotspot-tab" role="tab" data-part="cadre" aria-selected="false">4. Cadre</button>
        </div>
      </section>

      <section class="panel features advance" id="veloTerrien2">
        <h2>Pourquoi ce vélo ?</h2>
        <ul>
          <li>Transport individuel simple et fiable</li>
          <li>Énergie 100 % musculaire</li>
          <li>Entretien limité et mécanique accessible</li>
          <li>Symbole d'échange entre civilisations</li>
        </ul>

        <div class="part-inspect" data-inspect-box="earth">
          <span class="eyebrow" id="partBadge">Zone #1 — Appui au sol</span>
          <h3 id="partTitle">Les roues</h3>
          <p id="partDesc"></p>
          <blockquote class="part-quote" id="partQuote"></blockquote>
        </div>
      </section>
    <?php endif; ?>
  </main>

  <script>
  (function () {
    const IS_MARTIAN = <?= $isMartian ? 'true' : 'false' ?>;

    const EARTH_PARTS = {
      roues: {
        badge: 'Zone #1 — Appui au sol',
        title: 'Les roues',
        desc: 'Deux cercles pneumatiques légers qui réduisent le frottement et permettent de parcourir de longues distances sans carburant.',
        quote: '« Moins de traînée, plus d’élan : l’efficacité pure. »'
      },
      guidon: {
        badge: 'Zone #2 — Direction',
        title: 'Le guidon',
        desc: 'Un levier ergonomique placé à portée de mains pour orienter la roue avant avec précision et garder l’équilibre.',
        quote: '« Un geste du poignet suffit pour changer de cap. »'
      },
      pedales: {
        badge: 'Zone #3 — Propulsion',
        title: 'Les pédales',
        desc: 'Une transmission musculaire directe : chaque rotation transforme l’énergie des jambes en mouvement continu.',
        quote: '« Zéro émission, zéro batterie : le moteur est déjà à bord. »'
      },
      cadre: {
        badge: 'Zone #4 — Structure',
        title: 'Le cadre',
        desc: 'Une architecture triangulaire rigide et légère conçue pour résister aux chocs tout en restant simple à réparer.',
        quote: '« Robuste, sobre et réparable avec un minimum d’outils. »'
      }
    };

    const MARTIAN_PARTS = {
      roues: {
        badge: 'Analyse #1 — Contact au sol',
        title: 'Les anneaux de roulement',
        desc: 'Deux cercles souples remplis de gaz comprimé qui roulent sur la poussière d’oxyde de fer sans s’enfoncer.',
        quote: '« Une adhérence étonnante sur nos plaines rouges sans sustenteur. »'
      },
      guidon: {
        badge: 'Analyse #2 — Orientation',
        title: 'La barre de direction',
        desc: 'Une tige transversale que les humains saisissent pour incliner l’axe avant et défier les lois de l’équilibre.',
        quote: '« Leur système nerveux corrige l’inclinaison en temps réel. »'
      },
      pedales: {
        badge: 'Analyse #3 — Convertisseur cinétique',
        title: 'Les leviers rotatifs',
        desc: 'Deux appuis reliés par une chaîne crantée : leur propre énergie musculaire propulse directement la roue arrière.',
        quote: '« Une ingénierie primitive en apparence, mais d’un rendement redoutable. »'
      },
      cadre: {
        badge: 'Analyse #4 — Architecture',
        title: 'Le châssis triangulaire',
        desc: 'Un squelette métallique ultra-léger en double triangle, dépourvu de blindage mais capable de supporter un passager.',
        quote: '« La géométrie pure remplace ici nos alliages lourds. »'
      }
    };

    const PARTS = IS_MARTIAN ? MARTIAN_PARTS : EARTH_PARTS;
    let currentPart = 'roues';

    function renderPart() {
      const part = PARTS[currentPart] || PARTS.roues;
      document.getElementById('partBadge').textContent = part.badge;
      document.getElementById('partTitle').textContent = part.title;
      document.getElementById('partDesc').textContent = part.desc;
      document.getElementById('partQuote').textContent = part.quote;

      document.querySelectorAll('.hotspot').forEach((btn) => {
        btn.setAttribute('aria-pressed', String(btn.dataset.part === currentPart));
      });

      document.querySelectorAll('.hotspot-tab').forEach((tab) => {
        tab.setAttribute('aria-selected', String(tab.dataset.part === currentPart));
      });
    }

    document.querySelectorAll('[data-part]').forEach((el) => {
      el.addEventListener('click', () => {
        currentPart = el.dataset.part;
        renderPart();
      });
    });

    renderPart();
  })();
  </script>
</body>
</html>