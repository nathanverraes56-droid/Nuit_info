<?php
session_start();
$user = $_SESSION['user'] ?? null;
$isMartian = ($user && ($user['gender'] ?? '') === 'marsien');
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mission Mars — Navigation</title>
<link rel="stylesheet" href="src/css/style.css">
<style>
  /* --- Mise en page existante du tableau --- */
  .cards {
    position: relative;
    z-index: 1;
    max-width: 1180px;
    margin: 0 auto;
    display: flex !important;
    flex-direction: column !important;
    gap: 36px;
  }
  .photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .cards-row {
    display: flex !important;
    flex-direction: row !important;
    justify-content: center !important;
    align-items: stretch;
    gap: clamp(16px, 2.5vw, 38px);
    width: 100%;
  }
  .cards-row .polaroid {
    flex: 1 1 0;
    max-width: 235px;
    min-width: 0;
    margin: 0;
    grid-column: auto !important;
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
  }
  @media (max-width: 760px) {
    .cards-row {
      flex-wrap: wrap !important;
    }
    .cards-row .polaroid {
      flex: 0 1 calc(50% - 16px);
      max-width: 230px;
    }
  }

  body.is-zooming {
    overflow: hidden;
  }

  main.board {
    will-change: transform, opacity;
    transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.7s ease;
  }

  body.intro-playing main.board {
    transform: scale(0.95);
    opacity: 0.35;
  }

  /* Polaroïd ciblé pendant le zoom / dézoom standard */
  .polaroid.is-zoom-target {
    position: relative;
    z-index: 50;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.75);
  }

  /* Mise en valeur spéciale du polaroïd Casino */
  .polaroid[data-special="casino"].is-zoom-target {
    box-shadow:
      0 0 0 3px #facc15,
      0 0 45px rgba(250, 204, 21, 0.9),
      0 0 90px rgba(22, 163, 74, 0.65);
    animation: casinoCardPulse 0.7s cubic-bezier(0.22, 1, 0.36, 1);
  }

  @keyframes casinoCardPulse {
    0%   { transform: scale(1) rotate(0deg); }
    35%  { transform: scale(1.12) rotate(-3deg); }
    70%  { transform: scale(1.06) rotate(2deg); }
    100% { transform: scale(1) rotate(0deg); }
  }

  /* =========================================================
     1. ANIMATION D'ENTRÉE DANS LE MUSÉE
     ========================================================= */
  .museum-intro {
    position: fixed;
    inset: 0;
    z-index: 9999;
    overflow: hidden;
    background: #0a0b0e;
    perspective: 1400px;
    opacity: 1;
    transition: opacity 0.85s ease;
    user-select: none;
  }

  .museum-intro[hidden] {
    display: none !important;
  }

  .museum-intro.fade-out {
    opacity: 0;
    pointer-events: none;
  }

  .museum-corridor {
    position: absolute;
    inset: 0;
    background:
      radial-gradient(ellipse at 50% 18%, rgba(255, 224, 163, 0.22) 0%, rgba(255, 200, 120, 0.06) 38%, transparent 68%),
      linear-gradient(180deg, #0d0f14 0%, #171920 48%, #0c0d10 100%);
    transform-origin: 50% 45%;
    transform: scale(1);
    transition: transform 2.35s cubic-bezier(0.25, 0.1, 0.25, 1);
    will-change: transform;
  }

  .museum-intro.approaching .museum-corridor {
    transform: scale(3.15);
  }

  .museum-intro.entering-canvas .museum-corridor {
    transform: scale(5.4);
    transition: transform 0.95s cubic-bezier(0.4, 0, 0.8, 1);
  }

  .gallery-spotlight {
    position: absolute;
    top: -5%;
    left: 50%;
    transform: translateX(-50%);
    width: min(760px, 95vw);
    height: 85%;
    background: conic-gradient(
      from 162deg at 50% 0%,
      transparent 0deg,
      rgba(255, 232, 179, 0.16) 14deg,
      rgba(255, 232, 179, 0.24) 18deg,
      rgba(255, 232, 179, 0.16) 22deg,
      transparent 36deg
    );
    pointer-events: none;
  }

  .gallery-walls {
    position: absolute;
    inset: 0;
    pointer-events: none;
  }
  .gallery-walls::before,
  .gallery-walls::after {
    content: "";
    position: absolute;
    top: 12%;
    bottom: 24%;
    width: 14vw;
    border-top: 2px solid rgba(212, 175, 55, 0.18);
    border-bottom: 3px solid rgba(212, 175, 55, 0.22);
    background: linear-gradient(90deg, rgba(0, 0, 0, 0.55), transparent);
  }
  .gallery-walls::before {
    left: 0;
    transform: skewY(14deg);
  }
  .gallery-walls::after {
    right: 0;
    background: linear-gradient(-90deg, rgba(0, 0, 0, 0.55), transparent);
    transform: skewY(-14deg);
  }

  .gallery-floor {
    position: absolute;
    left: -25%;
    right: -25%;
    bottom: -14%;
    height: 44%;
    background-color: #12100e;
    background-image:
      linear-gradient(180deg, rgba(10, 11, 14, 0.92) 0%, rgba(18, 16, 14, 0.35) 55%, rgba(255, 224, 163, 0.08) 100%),
      repeating-linear-gradient(90deg, rgba(255, 255, 255, 0.03) 0 48px, rgba(0, 0, 0, 0.35) 48px 96px),
      repeating-linear-gradient(0deg, rgba(255, 255, 255, 0.03) 0 36px, rgba(0, 0, 0, 0.35) 36px 72px);
    transform: perspective(520px) rotateX(68deg);
    border-top: 2px solid rgba(212, 175, 55, 0.25);
  }

  .velvet-rope {
    position: absolute;
    left: 50%;
    top: 69%;
    transform: translateX(-50%);
    width: min(460px, 74vw);
    height: 38px;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    pointer-events: none;
  }
  .stanchion {
    width: 8px;
    height: 38px;
    border-radius: 4px 4px 0 0;
    background: linear-gradient(90deg, #9a7428, #f3d486, #8b6520);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.7);
  }
  .rope-curve {
    flex: 1;
    height: 18px;
    margin: 0 -2px 14px;
    border-bottom: 5px solid #7f1d1d;
    border-radius: 0 0 50% 50%;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.6);
  }

  .painting-stage {
    position: absolute;
    left: 50%;
    top: 45%;
    transform: translate(-50%, -50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
  }

  .ornate-frame {
    width: min(350px, 68vw);
    aspect-ratio: 16 / 10;
    padding: 14px;
    border-radius: 6px;
    background: linear-gradient(135deg, #c99e44 0%, #6e4f16 32%, #e8c775 52%, #5c4010 78%, #b88b32 100%);
    box-shadow:
      0 24px 60px rgba(0, 0, 0, 0.85),
      0 0 0 2px #3b2708,
      inset 0 0 0 3px #2d1d06;
  }

  .canvas-preview {
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at center, #144533 0%, #0a291e 100%);
    border: 2px solid #231807;
    box-shadow: inset 0 0 24px rgba(0, 0, 0, 0.75);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 12px;
    position: relative;
    overflow: hidden;
  }

  .canvas-title-tag {
    background: #f3e7c9;
    color: #1f1a12;
    font-family: Georgia, serif;
    font-style: italic;
    font-weight: 700;
    font-size: clamp(0.62rem, 1.3vw, 0.85rem);
    padding: 4px 10px;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.45);
    transform: rotate(-1.5deg);
  }

  .mini-polaroids {
    display: flex;
    gap: 6px;
    align-items: center;
    justify-content: center;
  }

  .mini-card {
    width: clamp(26px, 4.5vw, 38px);
    height: clamp(32px, 5.5vw, 46px);
    background: #f5ebd6;
    padding: 3px 3px 8px;
    box-shadow: 0 3px 6px rgba(0, 0, 0, 0.5);
  }
  .mini-card:nth-child(1) { transform: rotate(-4deg); }
  .mini-card:nth-child(2) { transform: rotate(2deg); }
  .mini-card:nth-child(3) { transform: rotate(-2deg); }
  .mini-card:nth-child(4) { transform: rotate(4deg); }

  .mini-card span {
    display: block;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #1e3a5f, #9a3412);
  }

  .museum-plaque {
    padding: 5px 14px;
    border-radius: 3px;
    background: linear-gradient(180deg, #e5c474, #b58d38);
    color: #1c1406;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.75);
    border: 1px solid #594112;
  }

  .museum-doors {
    position: absolute;
    inset: 0;
    display: flex;
    transform-style: preserve-3d;
    pointer-events: none;
  }

  .door {
    position: relative;
    width: 50%;
    height: 100%;
    background: linear-gradient(180deg, #1d140e 0%, #2b1d14 50%, #170f0a 100%);
    border: 4px solid #3d291a;
    box-shadow: inset 0 0 50px rgba(0, 0, 0, 0.85);
    transition: transform 1.45s cubic-bezier(0.35, 0, 0.15, 1);
    display: flex;
    align-items: center;
    justify-content: center;
    will-change: transform;
  }

  .door-left {
    transform-origin: left center;
    border-right: 2px solid #d4af37;
  }

  .door-right {
    transform-origin: right center;
    border-left: 2px solid #d4af37;
  }

  .museum-intro.doors-open .door-left {
    transform: rotateY(-108deg);
  }

  .museum-intro.doors-open .door-right {
    transform: rotateY(108deg);
  }

  .door-panel {
    width: 72%;
    height: 76%;
    border: 3px solid rgba(212, 175, 55, 0.45);
    border-radius: 4px;
    background: radial-gradient(circle at center, rgba(255, 215, 130, 0.12), rgba(0, 0, 0, 0.45));
    box-shadow: inset 0 0 25px rgba(0, 0, 0, 0.8);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 1.5rem;
  }

  .door-handle {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 14px;
    height: 92px;
    border-radius: 999px;
    background: linear-gradient(90deg, #8a641d, #f5d785, #7d5918);
    box-shadow: 0 6px 14px rgba(0, 0, 0, 0.8);
  }
  .door-left .door-handle { right: 22px; }
  .door-right .door-handle { left: 22px; }

  .door-sign {
    position: absolute;
    top: 22%;
    left: 50%;
    transform: translateX(-50%);
    padding: 0.7rem 1.5rem;
    background: rgba(16, 13, 10, 0.92);
    border: 2px solid #d4af37;
    border-radius: 4px;
    color: #f6e2a8;
    text-align: center;
    letter-spacing: 0.16em;
    font-size: clamp(0.75rem, 1.5vw, 0.95rem);
    font-weight: 700;
    text-transform: uppercase;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.85);
    transition: opacity 0.45s ease;
    white-space: nowrap;
  }
  .door-sign small {
    display: block;
    margin-top: 4px;
    font-size: 0.68rem;
    color: #c5a454;
    letter-spacing: 0.22em;
  }
  .museum-intro.doors-open .door-sign {
    opacity: 0;
  }

  .skip-intro-btn {
    position: absolute;
    right: 22px;
    bottom: 22px;
    z-index: 10;
    padding: 0.55rem 1.1rem;
    border-radius: 999px;
    border: 1px solid rgba(227, 193, 123, 0.55);
    background: rgba(12, 16, 20, 0.82);
    color: #f7e6bd;
    font: inherit;
    font-size: 0.82rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    cursor: pointer;
    backdrop-filter: blur(6px);
    transition: background 0.2s ease, transform 0.15s ease;
  }
  .skip-intro-btn:hover {
    background: rgba(227, 193, 123, 0.22);
    transform: translateY(-1px);
  }

  /* =========================================================
     2. BANGER SPÉCIAL CASINO (OVERLAY SUR LE ZOOM)
     ========================================================= */
  .casino-banger-layer {
    position: fixed;
    inset: 0;
    z-index: 9997;
    pointer-events: none;
    overflow: hidden;
    opacity: 0;
    transition: opacity 0.35s ease;
  }

  .casino-banger-layer[hidden] {
    display: none !important;
  }

  .casino-banger-layer.active {
    opacity: 1;
  }

  /* Vignettage vert émeraude & doré VIP */
  .casino-vip-vignette {
    position: absolute;
    inset: 0;
    background: radial-gradient(
      circle at var(--cx, 50%) var(--cy, 50%),
      transparent 10%,
      rgba(6, 46, 27, 0.45) 45%,
      rgba(4, 18, 11, 0.92) 95%
    );
    transition: background 0.6s ease;
  }

  .casino-banger-layer.diving .casino-vip-vignette {
    background: radial-gradient(
      circle at var(--cx, 50%) var(--cy, 50%),
      rgba(250, 204, 21, 0.28) 0%,
      rgba(10, 56, 33, 0.96) 52%,
      #051a10 100%
    );
  }

  /* Bandeau Néon VIP en haut */
  .casino-vip-banner {
    position: absolute;
    top: 8%;
    left: 50%;
    transform: translateX(-50%) translateY(-20px) scale(0.85);
    padding: 0.7rem 1.8rem;
    border-radius: 999px;
    background: linear-gradient(180deg, rgba(24, 18, 8, 0.95), rgba(10, 8, 4, 0.95));
    border: 2px solid #facc15;
    color: #fef08a;
    font-weight: 900;
    font-size: clamp(0.85rem, 2.2vw, 1.2rem);
    letter-spacing: 0.2em;
    text-transform: uppercase;
    white-space: nowrap;
    box-shadow:
      0 0 28px rgba(250, 204, 21, 0.85),
      0 0 60px rgba(234, 179, 8, 0.45),
      inset 0 0 14px rgba(250, 204, 21, 0.35);
    animation: vipBannerDrop 0.45s cubic-bezier(0.18, 1.35, 0.4, 1) forwards;
  }

  @keyframes vipBannerDrop {
    to {
      transform: translateX(-50%) translateY(0) scale(1);
    }
  }

  /* Roue de roulette holographique verrouillée sur le polaroïd */
  .casino-wheel-anchor {
    position: absolute;
    left: var(--cx, 50%);
    top: var(--cy, 50%);
    transform: translate(-50%, -50%) scale(0.55);
    width: 340px;
    height: 340px;
    transition: transform 0.95s cubic-bezier(0.35, 0, 0.2, 1);
  }

  .casino-banger-layer.active .casino-wheel-anchor {
    transform: translate(-50%, -50%) scale(1);
  }

  .casino-banger-layer.diving .casino-wheel-anchor {
    transform: translate(-50%, -50%) scale(4.8);
  }

  .casino-wheel-ring {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    border: 5px solid #facc15;
    background: repeating-conic-gradient(
      from 0deg,
      rgba(220, 38, 38, 0.34) 0deg 9.73deg,
      rgba(15, 23, 42, 0.45) 9.73deg 19.46deg
    );
    box-shadow:
      0 0 35px rgba(250, 204, 21, 0.8),
      inset 0 0 30px rgba(250, 204, 21, 0.55);
    animation: wheelSpinFast 1.15s cubic-bezier(0.25, 0.8, 0.35, 1) infinite;
  }

  /* Bille blanche de roulette en orbite inverse */
  .casino-wheel-ball-track {
    position: absolute;
    inset: 14px;
    border-radius: 50%;
    animation: ballSpinReverse 0.72s linear infinite;
  }

  .casino-wheel-ball {
    position: absolute;
    top: -6px;
    left: 50%;
    transform: translateX(-50%);
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: radial-gradient(circle at 35% 35%, #ffffff, #cbd5e1);
    box-shadow: 0 0 14px #ffffff, 0 0 24px #facc15;
  }

  @keyframes wheelSpinFast {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
  }

  @keyframes ballSpinReverse {
    from { transform: rotate(360deg); }
    to   { transform: rotate(0deg); }
  }

  /* Explosion de jetons, pièces d'or et cartes */
  .casino-burst-item {
    position: absolute;
    left: var(--cx, 50%);
    top: var(--cy, 50%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 900;
    animation: casinoBurst var(--dur, 1.1s) cubic-bezier(0.16, 1, 0.3, 1) var(--delay, 0s) forwards;
    will-change: transform, opacity;
  }

  .casino-burst-item.chip {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    border: 3px dashed #ffffff;
    color: #ffffff;
    font-size: 0.72rem;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.75);
  }

  .casino-burst-item.coin {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: radial-gradient(circle at 30% 30%, #fef9c3, #facc15 55%, #a16207 100%);
    border: 2px solid #fef08a;
    color: #713f12;
    font-size: 0.9rem;
    box-shadow: 0 0 16px rgba(250, 204, 21, 0.7);
  }

  .casino-burst-item.playing-card {
    width: 44px;
    height: 60px;
    border-radius: 6px;
    background: #ffffff;
    border: 2px solid #eab308;
    font-size: 1rem;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.75);
  }

  @keyframes casinoBurst {
    0% {
      transform: translate(-50%, -50%) scale(0.2) rotate(0deg);
      opacity: 0;
    }
    20% {
      opacity: 1;
    }
    100% {
      transform: translate(calc(-50% + var(--tx)), calc(-50% + var(--ty))) scale(1.25) rotate(var(--rot, 540deg));
      opacity: 0;
    }
  }

  /* =========================================================
     LIEN MENTIONS LÉGALES DYNAMIQUE SELON L'UTILISATEUR
     ========================================================= */
  footer {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 1.25rem;
  }

  footer .legal-link,
  footer .legal-link:visited {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 1.1rem;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    text-decoration: none;
    backdrop-filter: blur(8px);
    transition: transform 0.2s ease, box-shadow 0.25s ease, background 0.25s ease, border-color 0.25s ease, color 0.25s ease;
  }

  footer .legal-link:hover {
    transform: translateY(-2px);
  }

  footer .legal-icon {
    font-size: 1rem;
    line-height: 1;
  }

  /* 1. Visiteur non connecté (Style Musée Doré) */
  footer .legal-link.legal-guest,
  footer .legal-link.legal-guest:visited {
    background: rgba(18, 15, 10, 0.78);
    border: 1px solid rgba(229, 196, 116, 0.45);
    color: #f3d486;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
  }
  footer .legal-link.legal-guest:hover {
    background: rgba(229, 196, 116, 0.18);
    border-color: #f3d486;
    box-shadow: 0 8px 24px rgba(212, 175, 55, 0.28);
  }

  /* 2. Utilisateur Terrien (Style Orbital Turquoise) */
  footer .legal-link.legal-earth,
  footer .legal-link.legal-earth:visited {
    background: rgba(11, 28, 34, 0.82);
    border: 1px solid rgba(45, 212, 191, 0.5);
    color: #5eead4;
    box-shadow: 0 6px 20px rgba(45, 212, 191, 0.18);
  }
  footer .legal-link.legal-earth:hover {
    background: rgba(45, 212, 191, 0.2);
    border-color: #2dd4bf;
    color: #f0fdfa;
    box-shadow: 0 8px 26px rgba(45, 212, 191, 0.4);
  }

  /* 3. Utilisateur Martien (Style Rouge / Corail Martien) */
  footer .legal-link.legal-martian,
  footer .legal-link.legal-martian:visited {
    background: rgba(38, 14, 14, 0.84);
    border: 1px solid rgba(251, 113, 133, 0.55);
    color: #fda4af;
    box-shadow: 0 6px 20px rgba(244, 63, 94, 0.22);
  }
  footer .legal-link.legal-martian:hover {
    background: rgba(251, 113, 133, 0.22);
    border-color: #fb7185;
    color: #fff1f2;
    box-shadow: 0 8px 26px rgba(251, 113, 133, 0.45);
  }
</style>
</head>
<body>

<!-- =========================================================
     1. SCÈNE D'ENTRÉE DANS LE MUSÉE
     ========================================================= -->
<div class="museum-intro" id="museumIntro" hidden aria-hidden="true">
  <div class="museum-corridor">
    <div class="gallery-spotlight"></div>
    <div class="gallery-walls"></div>
    <div class="gallery-floor"></div>

    <div class="painting-stage">
      <div class="ornate-frame">
        <div class="canvas-preview">
          <div class="canvas-title-tag">Que se passera-t-il dans 20 ans ?</div>
          <div class="mini-polaroids">
            <div class="mini-card"><span></span></div>
            <div class="mini-card"><span></span></div>
            <div class="mini-card"><span></span></div>
            <div class="mini-card"><span></span></div>
          </div>
        </div>
      </div>
      <div class="museum-plaque">Salle 2148 · Archive Interactive</div>
    </div>

    <div class="velvet-rope">
      <span class="stanchion"></span>
      <span class="rope-curve"></span>
      <span class="stanchion"></span>
    </div>
  </div>

  <div class="museum-doors">
    <div class="door door-left">
      <div class="door-panel"></div>
      <span class="door-handle"></span>
    </div>
    <div class="door door-right">
      <div class="door-panel"></div>
      <span class="door-handle"></span>
    </div>
    <div class="door-sign">
      Musée des Archives Spatiales
      <small>Entrée de l'exposition</small>
    </div>
  </div>

  <button type="button" class="skip-intro-btn" id="skipIntroBtn">Passer l'intro →</button>
</div>

<!-- =========================================================
     2. OVERLAY SPÉCIAL CASINO VIP
     ========================================================= -->
<div class="casino-banger-layer" id="casinoBangerLayer" hidden aria-hidden="true">
  <div class="casino-vip-vignette"></div>
  <div class="casino-vip-banner">★ MARS CASINO · FAITES VOS JEUX ★</div>
  <div class="casino-wheel-anchor">
    <div class="casino-wheel-ring"></div>
    <div class="casino-wheel-ball-track">
      <span class="casino-wheel-ball"></span>
    </div>
  </div>
  <div id="casinoBurstContainer"></div>
</div>

<!-- =========================================================
     3. CONTENU PRINCIPAL (LE TABLEAU)
     ========================================================= -->
<main class="board" id="mainBoard">
 <header>
  <div class="heading">Que se passera-t-il dans 20 ans ?</div>
  <div class="top-icons">
   <button type="button" class="auth-btn" id="replayIntroBtn" title="Rejouer l'entrée dans le musée">🏛️ Revoir l'entrée</button>
   <?php if ($user): ?>
    <span class="auth-btn" style="cursor: default;">
     <?= $isMartian ? '👽' : '👨‍🚀' ?> <?= htmlspecialchars($user['name']) ?>
    </span>
    <a class="auth-btn primary" href="pages/deconnexion.php">Déconnexion</a>
   <?php else: ?>
    <a class="auth-btn" href="pages/connexion.php">Connexion</a>
    <a class="auth-btn primary" href="pages/inscription.php">Créer un compte</a>
   <?php endif; ?>
  </div>
 </header>
 <p class="intro">Choisissez votre prochaine destination</p>
 <svg class="string-art" viewBox="0 0 1000 650" preserveAspectRatio="none" aria-hidden="true">
  <path d="M130 150 L375 150 L625 150 L870 150 L250 480 L500 480 L750 480 L130 150 M375 150 L500 480 L625 150"/>
 </svg>
 <nav class="cards" aria-label="Navigation principale">
  <div class="cards-row row-4">
    <a class="polaroid" href="pages/dechetespace.php" aria-label="1. La solution aux déchets">
      <div class="photo"><img src="src/images/espace.png" alt="La solution aux déchets"></div>
      <div class="caption">1. La solution aux déchets</div>
    </a>

    <a class="polaroid" href="pages/velo.php" aria-label="3. La superbe invention : le vélo">
      <div class="photo"><img src="src/images/velo.png" alt="Le vélo"></div>
      <div class="caption">3. La superbe invention : le vélo</div>
    </a>

    <a class="polaroid" href="pages/traduction.php" aria-label="5. Le traducteur">
      <div class="photo"><img src="src/images/traducteur.png" alt="Le traducteur"></div>
      <div class="caption">5. Le traducteur</div>
    </a>

    <a class="polaroid" href="pages/conseilinter.php" aria-label="7. Vivons ensemble">
      <div class="photo"><img src="src/images/ensemble.png" alt="Vivons ensemble"></div>
      <div class="caption">7. Vivons ensemble</div>
    </a>
  </div>

  <div class="cards-row row-3">
    <a class="polaroid" href="pages/arrivermars.php" aria-label="2. Rencontre sur Mars">
      <div class="photo"><img src="src/images/mars-premier-pas.png" alt="Rencontre sur Mars"></div>
      <div class="caption">2. Rencontre sur Mars</div>
    </a>

    <a class="polaroid" href="pages/chaussette.php" aria-label="4. Une autre peau">
      <div class="photo"><img src="src/images/choque.png" alt="Une autre peau"></div>
      <div class="caption">4. Une autre peau</div>
    </a>

    <a class="polaroid" data-special="casino" href="pages/roulette.php" aria-label="6. Allons jouer !">
      <div class="photo"><img src="src/images/casino.png" alt="Allons jouer"></div>
      <div class="caption">6. Allons jouer !</div>
    </a>
  </div>
 </nav>
 <p class="note">Survolez une photo pour la mettre en évidence, puis cliquez pour ouvrir la rubrique correspondante.</p>
 <?php
   $legalClass = 'legal-guest';
   $legalIcon  = '⚖️';
   $legalLabel = 'Mentions Légales';

   if ($user) {
     if ($isMartian) {
       $legalClass = 'legal-martian';
       $legalIcon  = '👽';
       $legalLabel = 'Mentions Légales · Code Martien';
     } else {
       $legalClass = 'legal-earth';
       $legalIcon  = '👨‍🚀';
       $legalLabel = 'Mentions Légales · Charte Terrestre';
     }
   }
 ?>
 <footer>
   <a class="legal-link <?= $legalClass ?>" href="pages/mentionslegales.php">
     <span class="legal-icon" aria-hidden="true"><?= $legalIcon ?></span>
     <span><?= $legalLabel ?></span>
   </a>
 </footer>
</main>

<script>
(function () {
  const INTRO_SEEN_KEY = 'museum_intro_seen_v1';
  const ZOOM_TARGET_KEY = 'museum_zoom_polaroid_href';

  const board = document.getElementById('mainBoard');
  const intro = document.getElementById('museumIntro');
  const skipBtn = document.getElementById('skipIntroBtn');
  const replayBtn = document.getElementById('replayIntroBtn');

  const casinoLayer = document.getElementById('casinoBangerLayer');
  const casinoBurst = document.getElementById('casinoBurstContainer');

  let introTimers = [];
  let isZooming = false;

  /* ---------------------------------------------------------
     SON SYNTHÉTISÉ CASINO (Bille de roulette + Accord Jackpot)
     --------------------------------------------------------- */
  function playCasinoSound() {
    try {
      const AudioCtx = window.AudioContext || window.webkitAudioContext;
      if (!AudioCtx) return;
      const ctx = new AudioCtx();
      const now = ctx.currentTime;

      // 1. Cliquetis accélérés de la bille sur les cases de la roulette
      for (let i = 0; i < 14; i++) {
        const t = now + i * (0.065 - i * 0.0022);
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = 'triangle';
        osc.frequency.setValueAtTime(950 + i * 45, t);
        gain.gain.setValueAtTime(0.08, t);
        gain.gain.exponentialRampToValueAtTime(0.001, t + 0.035);
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start(t);
        osc.stop(t + 0.04);
      }

      // 2. Accord doré VIP (Do majeur 9) au moment de la plongée
      const chord = [523.25, 659.25, 783.99, 987.77, 1174.66];
      chord.forEach((freq, idx) => {
        const start = now + 0.45 + idx * 0.055;
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(freq, start);
        gain.gain.setValueAtTime(0.07, start);
        gain.gain.exponentialRampToValueAtTime(0.0008, start + 0.75);
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start(start);
        osc.stop(start + 0.78);
      });
    } catch (err) {
      // Ignore si l'audio est bloqué par le navigateur
    }
  }

  /* ---------------------------------------------------------
     EFFET VISUEL SPÉCIAL CASINO VIP
     --------------------------------------------------------- */
  function triggerCasinoBanger(screenX, screenY) {
    casinoLayer.style.setProperty('--cx', `${screenX}px`);
    casinoLayer.style.setProperty('--cy', `${screenY}px`);
    casinoLayer.classList.remove('active', 'diving');
    casinoLayer.hidden = false;
    casinoBurst.innerHTML = '';

    const chips = [
      { bg: '#2563eb', border: '#ffffff', label: '5€' },
      { bg: '#dc2626', border: '#ffffff', label: '10€' },
      { bg: '#16a34a', border: '#ffffff', label: '25€' },
      { bg: '#18181b', border: '#facc15', label: '100€' }
    ];
    const cards = [
      { text: 'A♠', color: '#0f172a' },
      { text: 'A♥', color: '#dc2626' },
      { text: 'A♦', color: '#dc2626' },
      { text: 'A♣', color: '#0f172a' }
    ];

    // Génère 44 éléments (jetons, pièces d'or, cartes d'As) qui jaillissent en 360°
    for (let i = 0; i < 44; i++) {
      const el = document.createElement('span');
      const angle = (Math.PI * 2 * i) / 44 + (Math.random() - 0.5) * 0.25;
      const dist = 210 + Math.random() * 340;
      const tx = Math.cos(angle) * dist;
      const ty = Math.sin(angle) * dist;

      el.style.setProperty('--tx', `${tx}px`);
      el.style.setProperty('--ty', `${ty}px`);
      el.style.setProperty('--dur', `${0.85 + Math.random() * 0.45}s`);
      el.style.setProperty('--delay', `${Math.random() * 0.16}s`);
      el.style.setProperty('--rot', `${(Math.random() > 0.5 ? 1 : -1) * (360 + Math.random() * 360)}deg`);

      const type = i % 3;
      if (type === 0) {
        const c = chips[i % chips.length];
        el.className = 'casino-burst-item chip';
        el.style.background = c.bg;
        el.style.borderColor = c.border;
        el.textContent = c.label;
      } else if (type === 1) {
        el.className = 'casino-burst-item coin';
        el.textContent = '€';
      } else {
        const card = cards[i % cards.length];
        el.className = 'casino-burst-item playing-card';
        el.style.color = card.color;
        el.textContent = card.text;
      }

      casinoBurst.appendChild(el);
    }

    void casinoLayer.offsetWidth;
    casinoLayer.classList.add('active');
    playCasinoSound();

    setTimeout(() => {
      casinoLayer.classList.add('diving');
    }, 520);
  }

  /* ---------------------------------------------------------
     OUTILS DE CALCUL DE ZOOM / DÉZOOM SUR UN POLAROÏD
     --------------------------------------------------------- */
  function getCardMetrics(card) {
    board.style.transition = 'none';
    board.style.transform = 'none';
    const boardRect = board.getBoundingClientRect();
    const cardRect = card.getBoundingClientRect();
    const originX = (cardRect.left - boardRect.left) + (cardRect.width / 2);
    const originY = (cardRect.top - boardRect.top) + (cardRect.height / 2);
    const screenX = cardRect.left + (cardRect.width / 2);
    const screenY = cardRect.top + (cardRect.height / 2);
    return {
      origin: `${originX}px ${originY}px`,
      screenX,
      screenY
    };
  }

  function resetBoardStyles() {
    document.body.classList.remove('is-zooming');
    board.style.transition = '';
    board.style.transform = '';
    board.style.transformOrigin = '';
    board.style.opacity = '';
    casinoLayer.hidden = true;
    casinoLayer.classList.remove('active', 'diving');
    casinoBurst.innerHTML = '';
    document.querySelectorAll('.polaroid.is-zoom-target').forEach(el => {
      el.classList.remove('is-zoom-target');
    });
    isZooming = false;
  }

  // ZOOM AVANT : plonge dans le polaroïd cliqué
  function zoomIntoCard(card, href) {
    if (isZooming) return;
    isZooming = true;

    sessionStorage.setItem(ZOOM_TARGET_KEY, href);

    const { origin, screenX, screenY } = getCardMetrics(card);
    const isCasino = card.dataset.special === 'casino';

    document.body.classList.add('is-zooming');
    card.classList.add('is-zoom-target');

    board.style.transformOrigin = origin;
    board.style.transform = 'scale(1)';
    board.style.opacity = '1';

    void board.offsetWidth;

    if (isCasino) {
      // Séquence Banger VIP pour le Casino : verrouillage -> explosion -> plongée caméra
      triggerCasinoBanger(screenX, screenY);

      setTimeout(() => {
        board.style.transition = 'transform 0.72s cubic-bezier(0.45, 0, 0.2, 1), opacity 0.6s ease';
        board.style.transform = 'scale(6.4)';
        board.style.opacity = '0';
      }, 480);

      setTimeout(() => {
        window.location.href = href;
      }, 1160);
    } else {
      // Zoom direct fluide pour les autres polaroïds
      const duration = 540;
      board.style.transition = `transform ${duration}ms cubic-bezier(0.4, 0, 0.2, 1), opacity ${duration - 60}ms ease`;
      board.style.transform = 'scale(5.4)';
      board.style.opacity = '0';

      setTimeout(() => {
        window.location.href = href;
      }, duration - 40);
    }
  }

  // DÉZOOM ARRIÈRE : recule depuis le dernier polaroïd visité vers le tableau entier
  function playReturnDezoom() {
    const savedHref = sessionStorage.getItem(ZOOM_TARGET_KEY);
    if (!savedHref) return false;

    sessionStorage.removeItem(ZOOM_TARGET_KEY);

    const targetCard = document.querySelector(`.polaroid[href="${savedHref}"]`);
    if (!targetCard) {
      resetBoardStyles();
      return false;
    }

    isZooming = true;
    const { origin } = getCardMetrics(targetCard);

    document.body.classList.add('is-zooming');
    targetCard.classList.add('is-zoom-target');

    board.style.transformOrigin = origin;
    board.style.transform = 'scale(5.6)';
    board.style.opacity = '0';

    void board.offsetWidth;

    board.style.transition = 'transform 0.82s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.55s ease';
    board.style.transform = 'scale(1)';
    board.style.opacity = '1';

    setTimeout(() => {
      resetBoardStyles();
    }, 840);

    return true;
  }

  document.querySelectorAll('.polaroid').forEach(card => {
    card.addEventListener('click', e => {
      if (e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
      e.preventDefault();
      zoomIntoCard(card, card.getAttribute('href'));
    });
  });

  // Gère aussi le bouton "Précédent" du navigateur
  window.addEventListener('pageshow', e => {
    if (e.persisted) {
      isZooming = false;
      if (!playReturnDezoom()) {
        resetBoardStyles();
      }
    }
  });

  /* ---------------------------------------------------------
     ANIMATION D'ENTRÉE DANS LE MUSÉE
     --------------------------------------------------------- */
  function clearIntroTimers() {
    introTimers.forEach(id => clearTimeout(id));
    introTimers = [];
  }

  function finishIntro() {
    clearIntroTimers();
    sessionStorage.setItem(INTRO_SEEN_KEY, '1');
    document.body.classList.remove('intro-playing');
    intro.classList.add('fade-out');

    introTimers.push(setTimeout(() => {
      intro.hidden = true;
      intro.classList.remove('doors-open', 'approaching', 'entering-canvas', 'fade-out');
    }, 850));
  }

  function startIntro() {
    clearIntroTimers();
    resetBoardStyles();
    intro.classList.remove('doors-open', 'approaching', 'entering-canvas', 'fade-out');
    intro.hidden = false;
    document.body.classList.add('intro-playing');

    void intro.offsetWidth;

    introTimers.push(setTimeout(() => intro.classList.add('doors-open'), 180));
    introTimers.push(setTimeout(() => intro.classList.add('approaching'), 1150));
    introTimers.push(setTimeout(() => {
      intro.classList.add('entering-canvas');
      document.body.classList.remove('intro-playing');
    }, 3050));
    introTimers.push(setTimeout(() => finishIntro(), 3650));
  }

  skipBtn.addEventListener('click', finishIntro);
  replayBtn.addEventListener('click', startIntro);

  const didDezoom = playReturnDezoom();
  if (!didDezoom && !sessionStorage.getItem(INTRO_SEEN_KEY)) {
    startIntro();
  }
})();
</script>
</body>
</html>