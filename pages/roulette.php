<?php
session_start();
require_once __DIR__ . '/../src/php/db.php';

// Sauvegarde automatique du solde en base MariaDB (appelé en AJAX par le jeu)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    if (!isset($_SESSION['user']['id'])) {
        echo json_encode(['ok' => false, 'error' => 'Non connecté']);
        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true);
    if (isset($data['balance']) && is_numeric($data['balance'])) {
        $newBalance = max(0, (int)$data['balance']);
        $stmt = $pdo->prepare('UPDATE users SET balance = ? WHERE id = ?');
        $stmt->execute([$newBalance, $_SESSION['user']['id']]);
        $_SESSION['user']['balance'] = $newBalance;
        echo json_encode(['ok' => true, 'balance' => $newBalance]);
        exit;
    }

    echo json_encode(['ok' => false]);
    exit;
}

// Synchronisation du solde réel depuis MariaDB au chargement de la page
$user = $_SESSION['user'] ?? null;
if ($user && isset($user['id'])) {
    $stmt = $pdo->prepare('SELECT id, name, email, gender, balance FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$user['id']]);
    $dbUser = $stmt->fetch();
    if ($dbUser) {
        $dbUser['balance'] = (int)$dbUser['balance'];
        $_SESSION['user'] = $dbUser;
        $user = $dbUser;
    }
}

$isMartian = ($user && ($user['gender'] ?? '') === 'marsien');
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Le Casino — Table de Roulette</title>
<link rel="stylesheet" href="../src/css/style.css">
<style>
  body.roulette-page .page-content {
    max-width: 980px;
    width: 100%;
    box-sizing: border-box;
  }

  .roulette-wrapper {
    margin-top: 0.5rem;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
  }

  .roulette-hud {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.9rem 1.1rem;
    border-radius: 12px;
    background: rgba(8, 22, 16, 0.85);
    border: 1px solid rgba(227, 193, 123, 0.35);
  }

  .hud-stats {
    display: flex;
    flex-wrap: wrap;
    gap: 1.25rem;
    align-items: center;
  }

  .hud-stat {
    display: flex;
    flex-direction: column;
  }

  .hud-label {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #c8b68e;
  }

  .hud-value {
    font-size: 1.15rem;
    font-weight: 700;
    color: #f7e6bd;
  }

  .hud-refill {
    background: rgba(227, 193, 123, 0.16);
    border: 1px solid rgba(227, 193, 123, 0.5);
    color: #f7e6bd;
    padding: 0.45rem 0.85rem;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s ease;
  }

  .hud-refill:hover {
    background: rgba(227, 193, 123, 0.28);
  }

  .roulette-arena {
    display: grid;
    grid-template-columns: 340px 1fr;
    gap: 1.5rem;
    align-items: stretch;
  }

  @media (max-width: 920px) {
    .roulette-arena {
      grid-template-columns: 1fr;
    }
  }

  .wheel-panel {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
    gap: 0.85rem;
    padding: 1.15rem;
    border-radius: 14px;
    background: rgba(7, 20, 15, 0.8);
    border: 1px solid rgba(227, 193, 123, 0.28);
    box-sizing: border-box;
  }

  #rouletteCanvas {
    width: 305px;
    height: 305px;
    aspect-ratio: 1 / 1;
    max-width: 100%;
    display: block;
    border-radius: 50%;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.65);
  }

  .history-block {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.45rem;
    width: 100%;
  }

  .history-strip {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.35rem;
    min-height: 28px;
  }

  .hist-pill {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.76rem;
    font-weight: 700;
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.3);
  }

  .hist-pill.red { background: #b92b27; }
  .hist-pill.black { background: #1c1f24; }
  .hist-pill.green { background: #15803d; }

  .table-panel {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 1rem;
  }

  .chips-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
  }

  .chip-group {
    display: flex;
    gap: 0.55rem;
    flex-wrap: wrap;
  }

  .chip-btn {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border: 3px dashed #fff;
    font-weight: 800;
    font-size: 0.82rem;
    color: #fff;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.45);
    transition: transform 0.15s ease, box-shadow 0.15s ease;
  }

  .chip-btn[data-chip="5"] { background: #2563eb; }
  .chip-btn[data-chip="10"] { background: #dc2626; }
  .chip-btn[data-chip="25"] { background: #16a34a; }
  .chip-btn[data-chip="100"] { background: #18181b; border-color: #facc15; color: #fde047; }

  .chip-btn.active {
    transform: translateY(-4px) scale(1.08);
    box-shadow: 0 0 0 3px #f7e6bd, 0 8px 16px rgba(0, 0, 0, 0.6);
  }

  .bet-grid-wrap {
    overflow-x: auto;
    padding-bottom: 0.25rem;
  }

  .bet-board {
    display: grid;
    grid-template-columns: 46px repeat(12, minmax(38px, 1fr));
    gap: 3px;
    min-width: 540px;
    user-select: none;
  }

  .bet-cell {
    position: relative;
    min-height: 42px;
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 5px;
    color: #fff;
    font-weight: 700;
    font-size: 0.88rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: filter 0.15s ease, transform 0.1s ease;
  }

  .bet-cell:hover {
    filter: brightness(1.2);
  }

  .bet-cell.green {
    grid-row: 1 / span 3;
    background: #15803d;
  }

  .bet-cell.red { background: #b92b27; }
  .bet-cell.black { background: #1e2229; }
  .bet-cell.outside {
    background: rgba(14, 52, 37, 0.9);
    font-size: 0.78rem;
    letter-spacing: 0.03em;
  }

  .bet-cell.dozen-1 { grid-column: 2 / span 4; }
  .bet-cell.dozen-2 { grid-column: 6 / span 4; }
  .bet-cell.dozen-3 { grid-column: 10 / span 4; }

  .bet-cell.even-1 { grid-column: 2 / span 2; }
  .bet-cell.even-2 { grid-column: 4 / span 2; }
  .bet-cell.even-3 { grid-column: 6 / span 2; background: #b92b27; }
  .bet-cell.even-4 { grid-column: 8 / span 2; background: #1e2229; }
  .bet-cell.even-5 { grid-column: 10 / span 2; }
  .bet-cell.even-6 { grid-column: 12 / span 2; }

  .bet-badge {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    min-width: 26px;
    height: 26px;
    padding: 0 5px;
    border-radius: 999px;
    background: #facc15;
    color: #18181b;
    border: 2px solid #18181b;
    font-size: 0.72rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.65);
    pointer-events: none;
  }

  .action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 0.65rem;
    align-items: center;
  }

  .btn-spin {
    background: linear-gradient(135deg, #e3c17b, #c79a44);
    color: #16120a;
    border: none;
    padding: 0.65rem 1.35rem;
    border-radius: 9px;
    font-weight: 800;
    font-size: 0.95rem;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(227, 193, 123, 0.35);
  }

  .btn-spin:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }

  .btn-secondary {
    background: rgba(255, 255, 255, 0.1);
    color: #f4ead2;
    border: 1px solid rgba(255, 255, 255, 0.25);
    padding: 0.6rem 1rem;
    border-radius: 9px;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: pointer;
  }

  .btn-secondary:hover:not(:disabled) {
    background: rgba(255, 255, 255, 0.18);
  }

  .btn-secondary:disabled {
    opacity: 0.45;
    cursor: not-allowed;
  }

  .roulette-banner {
    padding: 0.75rem 1rem;
    border-radius: 10px;
    background: rgba(10, 25, 18, 0.85);
    border: 1px solid rgba(227, 193, 123, 0.3);
    font-weight: 600;
    color: #f7e6bd;
    text-align: center;
  }
</style>
</head>
<body class="roulette-page">
<main class="board">
 <header>
  <a href="../index.php" class="heading">Roulette VIP</a>
  <div class="top-icons" id="topNavIcons">
   <a class="auth-btn" href="../index.php">← Tableau</a>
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
 <p class="intro">FAITES VOS JEUX · Roulette Européenne (Clic gauche : miser · Clic droit : retirer)</p>

 <section class="page-content">
  <div class="roulette-wrapper">
   <!-- Barre d'informations du joueur -->
   <div class="roulette-hud">
    <div class="hud-stats">
     <div class="hud-stat">
      <span class="hud-label">Joueur</span>
      <span class="hud-value" id="hudPlayerName">Visiteur</span>
     </div>
     <div class="hud-stat">
      <span class="hud-label">Solde</span>
      <span class="hud-value" id="hudBalance">1000 €</span>
     </div>
     <div class="hud-stat">
      <span class="hud-label">Mise totale</span>
      <span class="hud-value" id="hudTotalBet">0 €</span>
     </div>
     <div class="hud-stat">
      <span class="hud-label">Dernier gain</span>
      <span class="hud-value" id="hudLastWin">0 €</span>
     </div>
    </div>
    <button type="button" class="hud-refill" id="refillBtn">+ 500 € (Recharge)</button>
   </div>

   <div class="roulette-arena">
    <!-- Roue & historique -->
    <div class="wheel-panel">
     <canvas id="rouletteCanvas" width="540" height="540"></canvas>
     <div class="history-block">
      <span class="hud-label">Derniers tirages</span>
      <div class="history-strip" id="historyStrip"></div>
     </div>
    </div>

    <!-- Jetons & Tapis de mise -->
    <div class="table-panel">
     <div class="chips-bar">
      <span class="hud-label">Valeur du jeton :</span>
      <div class="chip-group" id="chipSelector">
       <button type="button" class="chip-btn active" data-chip="5">5€</button>
       <button type="button" class="chip-btn" data-chip="10">10€</button>
       <button type="button" class="chip-btn" data-chip="25">25€</button>
       <button type="button" class="chip-btn" data-chip="100">100€</button>
      </div>
     </div>

     <div class="bet-grid-wrap">
      <div class="bet-board" id="betBoard"></div>
     </div>

     <div class="action-buttons">
      <button type="button" class="btn-spin" id="spinBtn">Lancer la roulette</button>
      <button type="button" class="btn-secondary" id="clearBetsBtn">Effacer les mises</button>
      <button type="button" class="btn-secondary" id="rebetBtn" disabled>Rejouer la mise</button>
     </div>

     <div class="roulette-banner" id="resultBanner" aria-live="polite">
      Sélectionnez un jeton puis cliquez sur le tapis pour placer vos mises.
     </div>
    </div>
   </div>
  </div>
 </section>

 <footer>Une expérience à découvrir · Depuis la table</footer>
</main>

<script>
(function () {
  const WHEEL_NUMBERS = [
    0, 32, 15, 19, 4, 21, 2, 25, 17, 34, 6, 27, 13, 36, 11, 30, 8, 23, 10,
    5, 24, 16, 33, 1, 20, 14, 31, 9, 22, 18, 29, 7, 28, 12, 35, 3, 26
  ];
  const RED_NUMBERS = new Set([1, 3, 5, 7, 9, 12, 14, 16, 18, 19, 21, 23, 25, 27, 30, 32, 34, 36]);
  const ARC = (2 * Math.PI) / WHEEL_NUMBERS.length;

  let currentUser = <?= json_encode($user, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
  let balance = 1000;
  let selectedChip = 5;
  let bets = new Map();
  let lastBets = new Map();
  let isSpinning = false;
  let wheelAngle = -Math.PI / 2 - ARC / 2;
  let ballAngle = -Math.PI / 2;
  let ballRadiusRatio = 0.84;

  const canvas = document.getElementById('rouletteCanvas');
  const ctx = canvas.getContext('2d');
  const betBoard = document.getElementById('betBoard');
  const hudPlayerName = document.getElementById('hudPlayerName');
  const hudBalance = document.getElementById('hudBalance');
  const hudTotalBet = document.getElementById('hudTotalBet');
  const hudLastWin = document.getElementById('hudLastWin');
  const resultBanner = document.getElementById('resultBanner');
  const historyStrip = document.getElementById('historyStrip');
  const spinBtn = document.getElementById('spinBtn');
  const clearBetsBtn = document.getElementById('clearBetsBtn');
  const rebetBtn = document.getElementById('rebetBtn');
  const refillBtn = document.getElementById('refillBtn');

  function loadSession() {
    if (currentUser && currentUser.name) {
      balance = typeof currentUser.balance === 'number' ? currentUser.balance : 1000;
      const camp = currentUser.gender === 'marsien' ? '👽 Martien' : '👨‍🚀 Humain';
      hudPlayerName.textContent = `${currentUser.name} (${camp})`;
    } else {
      balance = 1000;
      hudPlayerName.textContent = 'Visiteur';
    }
    updateHud(0);
  }

  function saveBalance() {
    if (!currentUser) return;
    currentUser.balance = balance;
    fetch('roulette.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ balance })
    }).catch(() => {});
  }

  function getTotalBet() {
    let sum = 0;
    bets.forEach(v => (sum += v));
    return sum;
  }

  function updateHud(lastWin) {
    hudBalance.textContent = `${balance} €`;
    hudTotalBet.textContent = `${getTotalBet()} €`;
    if (typeof lastWin === 'number') {
      hudLastWin.textContent = `${lastWin} €`;
    }
  }

  function buildBetBoard() {
    betBoard.innerHTML = '';

    // Case 0
    const zeroBtn = createBetCell('num_0', '0', 'green');
    betBoard.appendChild(zeroBtn);

    // Nombres 1 à 36 disposés sur 3 lignes (3,6,9... en haut ; 2,5,8... au milieu ; 1,4,7... au bas)
    for (let row = 0; row < 3; row++) {
      for (let col = 0; col < 12; col++) {
        const num = col * 3 + (3 - row);
        const color = RED_NUMBERS.has(num) ? 'red' : 'black';
        betBoard.appendChild(createBetCell(`num_${num}`, String(num), color));
      }
    }

    // Douzaines
    betBoard.appendChild(createBetCell('dozen_1', '1ère 12 (1–12)', 'outside dozen-1'));
    betBoard.appendChild(createBetCell('dozen_2', '2e 12 (13–24)', 'outside dozen-2'));
    betBoard.appendChild(createBetCell('dozen_3', '3e 12 (25–36)', 'outside dozen-3'));

    // Chances simples
    betBoard.appendChild(createBetCell('low', '1 à 18', 'outside even-1'));
    betBoard.appendChild(createBetCell('even', 'PAIR', 'outside even-2'));
    betBoard.appendChild(createBetCell('red', 'ROUGE', 'outside even-3'));
    betBoard.appendChild(createBetCell('black', 'NOIR', 'outside even-4'));
    betBoard.appendChild(createBetCell('odd', 'IMPAIR', 'outside even-5'));
    betBoard.appendChild(createBetCell('high', '19 à 36', 'outside even-6'));
  }

  function createBetCell(key, label, extraClass) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = `bet-cell ${extraClass}`;
    btn.dataset.betKey = key;
    btn.textContent = label;

    btn.addEventListener('click', () => {
      if (isSpinning) return;
      if (balance < selectedChip) {
        resultBanner.textContent = 'Solde insuffisant pour ce jeton. Utilisez le bouton « + 500 € » ou un jeton plus petit.';
        return;
      }
      balance -= selectedChip;
      bets.set(key, (bets.get(key) || 0) + selectedChip);
      saveBalance();
      renderBadges();
      updateHud();
    });

    btn.addEventListener('contextmenu', e => {
      e.preventDefault();
      if (isSpinning) return;
      const current = bets.get(key) || 0;
      if (current <= 0) return;
      const refund = Math.min(current, selectedChip);
      balance += refund;
      if (current - refund === 0) bets.delete(key);
      else bets.set(key, current - refund);
      saveBalance();
      renderBadges();
      updateHud();
    });

    return btn;
  }

  function renderBadges() {
    document.querySelectorAll('.bet-cell').forEach(cell => {
      const old = cell.querySelector('.bet-badge');
      if (old) old.remove();
      const amount = bets.get(cell.dataset.betKey) || 0;
      if (amount > 0) {
        const badge = document.createElement('span');
        badge.className = 'bet-badge';
        badge.textContent = `${amount}€`;
        cell.appendChild(badge);
      }
    });
  }

  function drawWheel() {
    const w = canvas.width;
    const h = canvas.height;
    const cx = w / 2;
    const cy = h / 2;
    const outerR = cx - 26;
    const numberR = outerR * 0.78;
    const innerR = outerR * 0.52;

    ctx.clearRect(0, 0, w, h);

    // Cadre bois / or
    ctx.beginPath();
    ctx.arc(cx, cy, outerR + 12, 0, Math.PI * 2);
    ctx.fillStyle = '#3b2313';
    ctx.fill();
    ctx.lineWidth = 4;
    ctx.strokeStyle = '#e3c17b';
    ctx.stroke();

    // Quartiers numérotés
    for (let i = 0; i < WHEEL_NUMBERS.length; i++) {
      const num = WHEEL_NUMBERS[i];
      const start = wheelAngle + i * ARC;
      const end = start + ARC;

      ctx.beginPath();
      ctx.moveTo(cx, cy);
      ctx.arc(cx, cy, outerR, start, end);
      ctx.closePath();

      if (num === 0) ctx.fillStyle = '#15803d';
      else if (RED_NUMBERS.has(num)) ctx.fillStyle = '#b92b27';
      else ctx.fillStyle = '#181b20';

      ctx.fill();
      ctx.lineWidth = 1.5;
      ctx.strokeStyle = '#d4af37';
      ctx.stroke();

      // Texte du numéro
      ctx.save();
      ctx.translate(cx, cy);
      ctx.rotate(start + ARC / 2);
      ctx.fillStyle = '#ffffff';
      ctx.font = 'bold 16px sans-serif';
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillText(String(num), numberR, 0);
      ctx.restore();
    }

    // Moyeu central
    ctx.beginPath();
    ctx.arc(cx, cy, innerR, 0, Math.PI * 2);
    ctx.fillStyle = '#25170e';
    ctx.fill();
    ctx.lineWidth = 4;
    ctx.strokeStyle = '#e3c17b';
    ctx.stroke();

    ctx.beginPath();
    ctx.arc(cx, cy, 22, 0, Math.PI * 2);
    ctx.fillStyle = '#e3c17b';
    ctx.fill();

    // Bille blanche
    const bx = cx + Math.cos(ballAngle) * (outerR * ballRadiusRatio);
    const by = cy + Math.sin(ballAngle) * (outerR * ballRadiusRatio);
    ctx.beginPath();
    ctx.arc(bx, by, 9, 0, Math.PI * 2);
    ctx.fillStyle = '#ffffff';
    ctx.fill();
    ctx.lineWidth = 2;
    ctx.strokeStyle = '#64748b';
    ctx.stroke();

    // Repère doré bien visible en haut
    ctx.beginPath();
    ctx.moveTo(cx - 12, 8);
    ctx.lineTo(cx + 12, 8);
    ctx.lineTo(cx, 28);
    ctx.closePath();
    ctx.fillStyle = '#facc15';
    ctx.fill();
    ctx.lineWidth = 2;
    ctx.strokeStyle = '#1c1208';
    ctx.stroke();
  }

  function evaluateWinnings(winningNumber) {
    const isRed = RED_NUMBERS.has(winningNumber);
    const isBlack = winningNumber !== 0 && !isRed;
    let totalReturn = 0;

    bets.forEach((amount, key) => {
      if (key.startsWith('num_')) {
        if (Number(key.slice(4)) === winningNumber) totalReturn += amount * 36;
      } else if (key === 'dozen_1' && winningNumber >= 1 && winningNumber <= 12) {
        totalReturn += amount * 3;
      } else if (key === 'dozen_2' && winningNumber >= 13 && winningNumber <= 24) {
        totalReturn += amount * 3;
      } else if (key === 'dozen_3' && winningNumber >= 25 && winningNumber <= 36) {
        totalReturn += amount * 3;
      } else if (winningNumber !== 0) {
        if (key === 'low' && winningNumber >= 1 && winningNumber <= 18) totalReturn += amount * 2;
        if (key === 'high' && winningNumber >= 19 && winningNumber <= 36) totalReturn += amount * 2;
        if (key === 'even' && winningNumber % 2 === 0) totalReturn += amount * 2;
        if (key === 'odd' && winningNumber % 2 === 1) totalReturn += amount * 2;
        if (key === 'red' && isRed) totalReturn += amount * 2;
        if (key === 'black' && isBlack) totalReturn += amount * 2;
      }
    });

    return totalReturn;
  }

  function addHistoryBadge(num) {
    const pill = document.createElement('span');
    const colorClass = num === 0 ? 'green' : RED_NUMBERS.has(num) ? 'red' : 'black';
    pill.className = `hist-pill ${colorClass}`;
    pill.textContent = String(num);
    historyStrip.prepend(pill);
    while (historyStrip.children.length > 10) {
      historyStrip.lastElementChild.remove();
    }
  }

  function spinWheel() {
    if (isSpinning) return;
    const totalStaked = getTotalBet();
    if (totalStaked <= 0) {
      resultBanner.textContent = 'Placez au moins un jeton sur le tapis avant de lancer la roue !';
      return;
    }

    isSpinning = true;
    spinBtn.disabled = true;
    clearBetsBtn.disabled = true;
    rebetBtn.disabled = true;

    lastBets = new Map(bets);

    const winIndex = Math.floor(Math.random() * WHEEL_NUMBERS.length);
    const winningNumber = WHEEL_NUMBERS[winIndex];

    const startWheel = wheelAngle;
    const targetMod = (((-Math.PI / 2 - (winIndex + 0.5) * ARC) % (2 * Math.PI)) + 2 * Math.PI) % (2 * Math.PI);
    const currentMod = ((startWheel % (2 * Math.PI)) + 2 * Math.PI) % (2 * Math.PI);
    const delta = (targetMod - currentMod + 2 * Math.PI) % (2 * Math.PI);
    const finalWheel = startWheel + 6 * 2 * Math.PI + delta;

    const startBall = -Math.PI / 2;
    const finalBall = -Math.PI / 2 - 8 * 2 * Math.PI;

    const duration = 3800;
    const startTime = performance.now();

    resultBanner.textContent = 'Rien ne va plus… la bille tourne !';

    function animate(now) {
      const t = Math.min((now - startTime) / duration, 1);
      const ease = 1 - Math.pow(1 - t, 3.5);

      wheelAngle = startWheel + (finalWheel - startWheel) * ease;
      ballAngle = startBall + (finalBall - startBall) * ease;
      ballRadiusRatio = t < 0.65 ? 0.86 : 0.86 - ((t - 0.65) / 0.35) * 0.22;

      drawWheel();

      if (t < 1) {
        requestAnimationFrame(animate);
      } else {
        const payout = evaluateWinnings(winningNumber);
        balance += payout;
        bets.clear();
        renderBadges();
        saveBalance();
        addHistoryBadge(winningNumber);
        updateHud(payout);

        const colorName = winningNumber === 0 ? 'Vert' : RED_NUMBERS.has(winningNumber) ? 'Rouge' : 'Noir';
        if (payout > 0) {
          resultBanner.textContent = `Numéro gagnant : ${winningNumber} (${colorName}) — Félicitations, vous remportez ${payout} € !`;
        } else {
          resultBanner.textContent = `Numéro gagnant : ${winningNumber} (${colorName}) — Pas de gain sur ce tour.`;
        }

        isSpinning = false;
        spinBtn.disabled = false;
        clearBetsBtn.disabled = false;
        rebetBtn.disabled = lastBets.size === 0;
      }
    }

    requestAnimationFrame(animate);
  }

  // Sélection des jetons
  document.querySelectorAll('.chip-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.chip-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      selectedChip = Number(btn.dataset.chip);
    });
  });

  spinBtn.addEventListener('click', spinWheel);

  clearBetsBtn.addEventListener('click', () => {
    if (isSpinning) return;
    balance += getTotalBet();
    bets.clear();
    saveBalance();
    renderBadges();
    updateHud();
    resultBanner.textContent = 'Mises effacées et remboursées.';
  });

  rebetBtn.addEventListener('click', () => {
    if (isSpinning || lastBets.size === 0) return;
    let needed = 0;
    lastBets.forEach(v => (needed += v));
    if (balance < needed) {
      resultBanner.textContent = 'Solde insuffisant pour rejouer exactement la même mise.';
      return;
    }
    balance += getTotalBet();
    bets = new Map(lastBets);
    balance -= needed;
    saveBalance();
    renderBadges();
    updateHud();
    resultBanner.textContent = 'Dernière mise replacée sur le tapis.';
  });

  refillBtn.addEventListener('click', () => {
    if (isSpinning) return;
    balance += 500;
    saveBalance();
    updateHud();
    resultBanner.textContent = '+ 500 € ajoutés à votre solde !';
  });

  buildBetBoard();
  loadSession();
  drawWheel();
})();
</script>
</body>
</html>
```[cite: 44]