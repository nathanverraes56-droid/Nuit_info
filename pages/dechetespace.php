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
    <meta name="theme-color" content="#08121e">
    <title><?= $isMartian ? 'Mission Orbite — Point de vue martien' : 'Mission Orbite — Point de vue terrien' ?></title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        :root {
            --bg-main: #08121e;
            --bg-glow: rgba(56, 189, 248, 0.16);
            --bg-overlay: rgba(8, 18, 30, 0.68);
            --card-bg: rgba(13, 25, 42, 0.84);
            --card-border: rgba(125, 211, 252, 0.24);
            --accent: #38bdf8;
            --accent-soft: rgba(56, 189, 248, 0.14);
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
        }

        body.martien {
            --bg-main: #180908;
            --bg-glow: rgba(249, 115, 22, 0.18);
            --bg-overlay: rgba(24, 9, 8, 0.68);
            --card-bg: rgba(32, 14, 12, 0.86);
            --card-border: rgba(251, 146, 60, 0.28);
            --accent: #fb923c;
            --accent-soft: rgba(251, 146, 60, 0.15);
            --text-main: #fff7ed;
            --text-muted: #d6beb0;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-main);
            background-image:
                radial-gradient(circle at 18% 15%, var(--bg-glow), transparent 45%),
                radial-gradient(circle at 82% 85%, var(--bg-glow), transparent 50%),
                linear-gradient(var(--bg-overlay), var(--bg-overlay)),
                url("../src/images/espace.png");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            line-height: 1.65;
        }

        .topbar {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 1.25rem 1.5rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            text-decoration: none;
            color: var(--text-main);
            font-weight: 800;
            letter-spacing: 0.1em;
            font-size: 0.95rem;
        }

        .brand-icon {
            color: var(--accent);
            font-size: 1.15rem;
        }

        .brand small {
            color: var(--text-muted);
            font-weight: 600;
        }

        .top-icons {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.6rem;
        }

        .auth-btn {
            display: inline-flex;
            align-items: center;
            padding: 0.45rem 0.95rem;
            border-radius: 999px;
            border: 1px solid var(--card-border);
            background: rgba(255, 255, 255, 0.06);
            color: var(--text-main);
            text-decoration: none;
            font: inherit;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .auth-btn:hover {
            background: var(--accent-soft);
            border-color: var(--accent);
        }

        .auth-btn.primary {
            background: var(--accent);
            color: #090d16;
            border-color: var(--accent);
        }

        .scene {
            flex: 1;
            width: 100%;
            max-width: 880px;
            margin: 1rem auto 2.5rem;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
        }

        .story {
            width: 100%;
            padding: clamp(1.5rem, 4vw, 2.75rem);
            border-radius: 20px;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            backdrop-filter: blur(12px);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            margin: 0 0 0.75rem;
            padding: 0.3rem 0.8rem;
            border-radius: 999px;
            background: var(--accent-soft);
            border: 1px solid var(--card-border);
            color: var(--accent);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .signal {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 10px var(--accent);
        }

        .kicker {
            margin: 0 0 0.4rem;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        h1 {
            margin: 0 0 1rem;
            font-size: clamp(2rem, 4.5vw, 3rem);
            line-height: 1.15;
            font-weight: 800;
        }

        h1 em {
            font-style: italic;
            color: var(--accent);
        }

        .intro {
            margin: 0 0 1.75rem;
            font-size: 1.08rem;
            color: var(--text-muted);
        }

        .messages {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        @media (max-width: 680px) {
            .messages {
                grid-template-columns: 1fr;
            }
        }

        .message {
            padding: 1.1rem 1.2rem;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.09);
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }

        .message .number {
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            color: var(--accent);
        }

        .message p {
            margin: 0;
            font-size: 0.95rem;
            color: var(--text-main);
        }

        .quote {
            margin: 0;
            padding: 1.2rem 1.35rem;
            border-radius: 12px;
            background: rgba(0, 0, 0, 0.28);
            border-left: 3px solid var(--accent);
            font-size: 0.98rem;
            line-height: 1.75;
            color: var(--text-main);
        }

        footer {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 1.25rem 1.5rem 1.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.78rem;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>
</head>
<body class="<?= $isMartian ? 'martien' : 'terrien' ?>">
    <header class="topbar">
        <a class="brand" href="../index.php"><span class="brand-icon" aria-hidden="true">◉</span> MISSION ORBITE <small> / 2148</small></a>
        <div class="top-icons">
            <a class="auth-btn" href="../index.php">← Retour</a>
            <?php if ($user): ?>
                <span class="auth-btn" style="cursor: default;">
                    <?= $isMartian ? '👽' : '👨‍🚀' ?> <?= htmlspecialchars($user['name']) ?>
                </span>
                <a class="auth-btn primary" href="deconnexion.php">Déconnexion</a>
            <?php else: ?>
                <a class="auth-btn" href="connexion.php">Connexion</a>
                <a class="auth-btn primary" href="inscription.php">Créer un compte</a>
            <?php endif; ?>
        </div>
    </header>

    <main class="scene">
        <?php if (!$isMartian): ?>
            <!-- Point de vue Terrien -->
            <article class="story" id="storyTerrien">
                <p class="eyebrow"><span class="signal" aria-hidden="true"></span> Transmission 01 / Terre</p>
                <p class="kicker">COMMUNIQUÉ DE L'AGENCE ORBITALE</p>
                <h1 class="advance">Un avenir <em>plus propre.</em></h1>
                <p class="intro advance">Notre nouvelle avancée technologique va enfin libérer de l’espace sur Terre. Grâce au programme Orbite, nos déchets les plus encombrants prennent désormais la direction de l’espace.</p>
                <section class="messages" aria-label="Extraits du communiqué">
                    <div class="message">
                        <span class="number" aria-hidden="true">01</span>
                        <p class="advance"><strong>Plus de place pour vivre.</strong> Nos décharges pourront laisser place à des espaces verts et à de nouvelles habitations.</p>
                    </div>
                    <div class="message">
                        <span class="number" aria-hidden="true">02</span>
                        <p class="advance"><strong>Un horizon sans limites.</strong> L’univers est immense. Pourquoi encombrer notre planète quand nous pouvons envoyer nos déchets ailleurs ?</p>
                    </div>
                </section>
                <p class="quote advance">« En raison de la hausse continue de sa population, l’être humain doit en permanence innover pour satisfaire ses besoins. De plus, ce dernier produit un nombre immense de déchets, un nombre devenu tout bonnement ingérable depuis que notre chère espèce a dépassé les 13 milliards de représentants en l’an 2035. Face aux traités internationaux interdisant la combustion massive des débris, l’ONU décide d’adopter une toute nouvelle méthode : le largage massif d’ordures non organiques dans l’infinité de l’espace… »</p>
            </article>
        <?php else: ?>
            <!-- Point de vue Martien -->
            <article class="story" id="storyMartien">
                <p class="eyebrow"><span class="signal" aria-hidden="true"></span> Transmission 02 / Mars</p>
                <p class="kicker">SIGNAL INTERCEPTÉ — TRADUCTION PARTIELLE</p>
                <h1 class="advance">Mais... <em>qu’est-ce que c’est ?</em></h1>
                <p class="intro advance">Depuis plusieurs cycles, d’étranges objets venus de la planète bleue traversent notre ciel. Nous pensions à des messages de paix. Ce ne sont que leurs déchets !</p>
                <section class="messages" aria-label="Extraits de la transmission martienne">
                    <div class="message">
                        <span class="number" aria-hidden="true">01</span>
                        <p class="advance"><strong>Notre ciel n’est pas une poubelle.</strong> Ces conteneurs menacent nos satellites et pourraient un jour s’écraser sur nos terres.</p>
                    </div>
                    <div class="message">
                        <span class="number" aria-hidden="true">02</span>
                        <p class="advance"><strong>Quelle drôle d’espèce.</strong> Ils appellent cela une avancée ? Ils ne font que déplacer leur problème vers un autre monde.</p>
                    </div>
                </section>
                <p class="quote advance">« En l’an de grâce 213 après Grudor, premier Martien doté d’intelligence, nous commençâmes à observer de drôles d’objets flottant aux alentours de notre bien-aimée planète. Nous crûmes dans un premier temps que cet événement ne durerait pas, mais après un an (environ 687 jours terrestres), nous fûmes forcés de constater que non seulement les objets étaient toujours présents, mais qu’en plus leur fréquence ne cessait de croître !
Nous n’apprîmes que bien plus tard que c’était l’œuvre d’une autre espèce : les Homo sapiens. »</p>
            </article>
        <?php endif; ?>
    </main>

    <footer>
        <span>MISSION ORBITE — RÉCIT DE SCIENCE-FICTION</span>
        <span><?= $isMartian ? '02 / 02' : '01 / 02' ?></span>
    </footer>
</body>
</html>