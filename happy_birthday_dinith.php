<?php
$name = "Dinith";
$wishes = [
    "May your life shine as bright as the stars you just caught — boundless, brilliant, and beautiful! 🌟",
    "Every candle flame you lit tonight is a wish sent straight to the universe — may every single one come true! 🕯️",
    "You popped those balloons like you pop off every single day — effortlessly amazing! 🎈",
    "Another year older, infinitely more legendary. Here's to YOU, Dinith — keep being extraordinary! 🎂",
    "May this year be your best chapter yet — filled with laughter, love, adventures, and every dream made real! ✨"
];
$age_message = "A whole new year of being absolutely incredible starts RIGHT NOW!";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Happy Birthday <?= $name ?>! 🎂</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Raleway:wght@300;400;600;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --gold: #FFD700;
    --gold2: #FFA500;
    --gold-dim: #8B6914;
    --dark: #06061a;
    --dark2: #0d0d2b;
    --purple: #1a0533;
    --pink: #ff6eb4;
    --cyan: #00e5ff;
    --white: #f0eeff;
  }

  html, body {
    width: 100%; min-height: 100vh;
    background: var(--dark);
    color: var(--white);
    font-family: 'Raleway', sans-serif;
    overflow-x: hidden;
  }

  /* ── STAR FIELD ── */
  #starfield {
    position: fixed; inset: 0; z-index: 0; pointer-events: none;
    overflow: hidden;
  }
  .bg-star {
    position: absolute; border-radius: 50%;
    background: white; opacity: 0;
    animation: twinkle var(--dur, 3s) ease-in-out infinite var(--delay, 0s);
  }
  @keyframes twinkle {
    0%,100% { opacity: 0; transform: scale(0.6); }
    50% { opacity: var(--op, 0.7); transform: scale(1); }
  }

  /* ── SCREENS ── */
  .screen {
    position: relative; z-index: 1;
    display: none; flex-direction: column;
    align-items: center; justify-content: center;
    min-height: 100vh; padding: 2rem 1rem;
    text-align: center;
  }
  .screen.active { display: flex; }

  /* ── TYPOGRAPHY ── */
  .display-title {
    font-family: 'Cinzel Decorative', serif;
    font-size: clamp(2rem, 6vw, 4rem);
    font-weight: 900;
    background: linear-gradient(135deg, var(--gold), var(--gold2), #fff, var(--gold));
    background-size: 300% 300%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: shimmer 4s ease infinite;
    text-shadow: none;
    line-height: 1.2;
    margin-bottom: 0.5rem;
  }
  @keyframes shimmer {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }
  .sub-title {
    font-family: 'Dancing Script', cursive;
    font-size: clamp(1.2rem, 3vw, 1.8rem);
    color: rgba(255,215,0,0.75);
    margin-bottom: 2rem;
  }
  .level-badge {
    display: inline-block;
    background: linear-gradient(135deg, #1a0a3b, #2d0f5e);
    border: 1px solid var(--gold-dim);
    border-radius: 50px;
    padding: 6px 20px;
    font-size: 0.75rem;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 1.5rem;
  }
  .instruction {
    font-size: 1rem; font-weight: 300;
    color: rgba(240,238,255,0.7);
    max-width: 480px;
    line-height: 1.7;
    margin-bottom: 2rem;
  }

  /* ── PROGRESS ── */
  .progress-wrap {
    display: flex; align-items: center; gap: 12px;
    margin-bottom: 2.5rem;
  }
  .progress-bar {
    width: 220px; height: 6px;
    background: rgba(255,255,255,0.1);
    border-radius: 3px; overflow: hidden;
  }
  .progress-fill {
    height: 100%; width: 0%;
    background: linear-gradient(90deg, var(--gold2), var(--gold));
    border-radius: 3px;
    transition: width 0.4s ease;
  }
  .progress-text { font-size: 0.85rem; color: var(--gold); font-weight: 600; }

  /* ── BUTTONS ── */
  .btn-magic {
    cursor: pointer;
    background: linear-gradient(135deg, #b8860b, #ffd700, #ff8c00, #ffd700, #b8860b);
    background-size: 300% 300%;
    border: none; border-radius: 60px;
    padding: 18px 52px;
    font-family: 'Cinzel Decorative', serif;
    font-size: 1.05rem; font-weight: 700;
    color: #1a0a00;
    letter-spacing: 1px;
    box-shadow: 0 0 30px rgba(255,165,0,0.5), 0 0 60px rgba(255,165,0,0.2);
    animation: shimmer 3s ease infinite, pulse-glow 2s ease-in-out infinite;
    transition: transform 0.2s;
    margin-top: 1rem;
  }
  .btn-magic:hover { transform: scale(1.05); }
  .btn-magic:active { transform: scale(0.97); }
  @keyframes pulse-glow {
    0%,100% { box-shadow: 0 0 30px rgba(255,165,0,0.5), 0 0 60px rgba(255,165,0,0.2); }
    50% { box-shadow: 0 0 50px rgba(255,165,0,0.8), 0 0 100px rgba(255,165,0,0.4); }
  }

  /* ══════════════════════════════
     SCREEN 0 — INTRO
  ══════════════════════════════ */
  #screen-intro .big-emoji {
    font-size: 5rem; margin-bottom: 1rem;
    animation: float 3s ease-in-out infinite;
  }
  @keyframes float {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
  }
  #screen-intro .tagline {
    font-size: 0.85rem; letter-spacing: 4px;
    text-transform: uppercase; color: rgba(255,255,255,0.4);
    margin-bottom: 3rem;
  }
  .orb {
    position: absolute; border-radius: 50%;
    filter: blur(80px); pointer-events: none; z-index: -1;
  }
  .orb1 { width: 400px; height: 400px; background: rgba(100,0,200,0.25); top: -100px; left: -100px; }
  .orb2 { width: 350px; height: 350px; background: rgba(255,100,0,0.15); bottom: -80px; right: -80px; }
  .orb3 { width: 300px; height: 300px; background: rgba(0,150,255,0.12); top: 30%; left: 60%; }

  /* ══════════════════════════════
     SCREEN 1 — CATCH THE STARS
  ══════════════════════════════ */
  #star-arena {
    position: relative;
    width: min(600px, 92vw); height: 320px;
    background: radial-gradient(ellipse at 50% 50%, #0a0228 0%, #060618 100%);
    border-radius: 20px;
    border: 1px solid rgba(255,215,0,0.15);
    overflow: hidden;
    margin-bottom: 1.5rem;
    box-shadow: inset 0 0 60px rgba(100,0,200,0.15);
  }
  .catch-star {
    position: absolute;
    font-size: 2rem;
    cursor: pointer;
    filter: brightness(0.35) saturate(0.2);
    transition: filter 0.1s, transform 0.1s;
    user-select: none;
    animation: drift var(--dd, 4s) ease-in-out infinite var(--doff, 0s);
  }
  .catch-star:hover { filter: brightness(0.7) saturate(0.6) drop-shadow(0 0 8px gold); }
  .catch-star.caught {
    filter: brightness(1.2) drop-shadow(0 0 14px gold) drop-shadow(0 0 28px orange) !important;
    animation: spin-caught 0.5s ease forwards !important;
    pointer-events: none;
    cursor: default;
  }
  @keyframes spin-caught {
    0% { transform: scale(1) rotate(0deg); }
    50% { transform: scale(1.8) rotate(180deg); }
    100% { transform: scale(1.3) rotate(360deg); }
  }
  @keyframes drift {
    0%,100% { transform: translateY(0px) translateX(0px); }
    25% { transform: translateY(-10px) translateX(5px); }
    75% { transform: translateY(8px) translateX(-5px); }
  }
  .burst {
    position: absolute; pointer-events: none; z-index: 10;
    animation: burst-anim 0.6s ease forwards;
    font-size: 1.5rem;
  }
  @keyframes burst-anim {
    0% { opacity: 1; transform: scale(0.5); }
    60% { opacity: 1; transform: scale(1.5); }
    100% { opacity: 0; transform: scale(2); }
  }

  /* ══════════════════════════════
     SCREEN 2 — LIGHT THE CANDLES
  ══════════════════════════════ */
  .cake-scene {
    position: relative;
    width: min(480px, 92vw);
    margin-bottom: 1.5rem;
  }
  .candles-row {
    display: flex; justify-content: center;
    gap: 28px; margin-bottom: 0;
  }
  .candle-wrap {
    display: flex; flex-direction: column;
    align-items: center; cursor: pointer;
    transition: transform 0.2s;
  }
  .candle-wrap:hover { transform: scale(1.05); }
  .candle-wrap.lit .flame-wrap { opacity: 1; }
  .candle-wrap.lit .candle-body { filter: brightness(1.2); }
  .flame-wrap {
    opacity: 0; transition: opacity 0.3s;
    display: flex; flex-direction: column; align-items: center;
    margin-bottom: -2px;
  }
  .flame {
    width: 14px; height: 26px;
    background: radial-gradient(ellipse at 50% 80%, #fff 0%, #FFD700 30%, #FF8C00 70%, transparent 100%);
    border-radius: 50% 50% 30% 30%;
    animation: flicker 0.15s ease-in-out infinite alternate;
    position: relative;
  }
  .flame::after {
    content: '';
    position: absolute; bottom: 0; left: 50%; transform: translateX(-50%);
    width: 4px; height: 12px;
    background: linear-gradient(to top, #1a0a00, transparent);
    border-radius: 2px;
  }
  @keyframes flicker {
    0% { transform: scaleX(1) scaleY(1); opacity: 1; }
    100% { transform: scaleX(0.9) scaleY(1.05) rotate(2deg); opacity: 0.95; }
  }
  .glow-ring {
    width: 22px; height: 8px;
    background: radial-gradient(ellipse, rgba(255,200,0,0.6) 0%, transparent 70%);
    margin-bottom: -4px;
    opacity: 0;
    transition: opacity 0.3s;
    animation: glow-pulse 1s ease-in-out infinite;
  }
  .candle-wrap.lit .glow-ring { opacity: 1; }
  @keyframes glow-pulse {
    0%,100% { transform: scaleX(1); }
    50% { transform: scaleX(1.2); }
  }
  .candle-body {
    width: 18px; height: 64px;
    border-radius: 3px 3px 2px 2px;
    position: relative;
    box-shadow: inset -3px 0 0 rgba(0,0,0,0.2);
  }
  .candle-wick {
    width: 2px; height: 10px;
    background: #333;
    border-radius: 1px;
    margin: 0 auto;
    position: relative; top: 4px;
    transition: background 0.3s;
  }
  .candle-wrap.lit .candle-wick { background: #ff6600; }
  .candle-drip {
    width: 8px; height: 10px;
    background: inherit;
    position: absolute; bottom: -8px; left: 4px;
    border-radius: 0 0 4px 4px;
    opacity: 0; transition: opacity 0.5s 0.3s;
  }
  .candle-wrap.lit .candle-drip { opacity: 0.9; }

  .cake-body {
    background: linear-gradient(180deg, #2a0a3e 0%, #1a0628 100%);
    border: 2px solid rgba(255,215,0,0.3);
    border-radius: 12px 12px 4px 4px;
    padding: 18px 20px 20px;
    margin-top: 8px;
    position: relative;
    box-shadow: 0 4px 30px rgba(100,0,200,0.3), inset 0 0 30px rgba(150,0,255,0.1);
  }
  .cake-layer {
    height: 32px;
    border-radius: 4px;
    position: relative; overflow: hidden;
    margin-bottom: 6px;
  }
  .cake-layer::after {
    content: '';
    position: absolute; inset: 0;
    background: repeating-linear-gradient(90deg, transparent, transparent 20px, rgba(255,255,255,0.03) 20px, rgba(255,255,255,0.03) 21px);
  }
  .frosting {
    height: 12px;
    background: linear-gradient(90deg, #fff 0%, #f0d0ff 50%, #fff 100%);
    border-radius: 8px 8px 0 0;
    position: relative;
    margin-bottom: -4px;
    z-index: 1;
  }
  .frosting::before {
    content: '';
    position: absolute; bottom: -6px; left: 0; right: 0;
    height: 12px;
    background: radial-gradient(ellipse 24px 12px at 12px 0, #fff 60%, transparent 70%),
                radial-gradient(ellipse 24px 12px at 36px 0, #fff 60%, transparent 70%),
                radial-gradient(ellipse 24px 12px at 60px 0, #fff 60%, transparent 70%),
                radial-gradient(ellipse 24px 12px at 84px 0, #fff 60%, transparent 70%),
                radial-gradient(ellipse 24px 12px at 108px 0, #fff 60%, transparent 70%),
                radial-gradient(ellipse 24px 12px at 132px 0, #fff 60%, transparent 70%),
                radial-gradient(ellipse 24px 12px at 156px 0, #fff 60%, transparent 70%),
                radial-gradient(ellipse 24px 12px at 180px 0, #fff 60%, transparent 70%),
                radial-gradient(ellipse 24px 12px at 204px 0, #fff 60%, transparent 70%),
                radial-gradient(ellipse 24px 12px at 228px 0, #fff 60%, transparent 70%),
                radial-gradient(ellipse 24px 12px at 252px 0, #fff 60%, transparent 70%),
                radial-gradient(ellipse 24px 12px at 276px 0, #fff 60%, transparent 70%);
  }
  .cake-plate {
    height: 10px;
    background: linear-gradient(180deg, #555 0%, #333 100%);
    border-radius: 0 0 6px 6px;
    margin-top: 2px;
  }
  .cake-name {
    font-family: 'Dancing Script', cursive;
    font-size: 1.3rem; color: var(--gold);
    text-align: center; margin-top: 4px;
    text-shadow: 0 0 10px rgba(255,215,0,0.5);
  }

  /* ══════════════════════════════
     SCREEN 3 — POP THE BALLOONS
  ══════════════════════════════ */
  #balloon-stage {
    position: relative;
    width: min(560px, 92vw); height: 380px;
    margin-bottom: 1.5rem;
    overflow: hidden;
  }
  .balloon-wrap {
    position: absolute; bottom: -20px;
    display: flex; flex-direction: column;
    align-items: center;
    animation: rise var(--rise-dur, 6s) ease-in-out infinite var(--rise-off, 0s);
    cursor: pointer;
    transition: transform 0.15s;
  }
  .balloon-wrap:hover .balloon { filter: brightness(1.2); }
  @keyframes rise {
    0%,100% { transform: translateX(0px); }
    25% { transform: translateX(var(--sway1, 15px)); }
    75% { transform: translateX(var(--sway2, -15px)); }
  }
  .balloon {
    width: 70px; height: 84px;
    border-radius: 50% 50% 45% 45%;
    position: relative;
    box-shadow: inset -10px -8px 0 rgba(0,0,0,0.12), inset 10px 8px 0 rgba(255,255,255,0.15);
    transition: transform 0.2s;
  }
  .balloon::before {
    content: '';
    position: absolute; top: 14px; left: 14px;
    width: 18px; height: 12px;
    background: rgba(255,255,255,0.3);
    border-radius: 50%;
    transform: rotate(-30deg);
  }
  .balloon::after {
    content: '';
    position: absolute; bottom: -4px; left: 50%; transform: translateX(-50%);
    width: 10px; height: 10px;
    background: inherit;
    border-radius: 50%;
    filter: brightness(0.7);
  }
  .balloon-string {
    width: 1px; height: 80px;
    background: rgba(255,255,255,0.4);
    margin-top: -2px;
  }
  .pop-burst {
    position: absolute;
    width: 80px; height: 80px;
    border-radius: 50%;
    pointer-events: none;
    display: none;
  }
  .pop-burst.active {
    display: block;
    animation: pop-explode 0.45s ease forwards;
  }
  @keyframes pop-explode {
    0% { transform: scale(0); opacity: 1; }
    50% { transform: scale(1.5); opacity: 0.8; }
    100% { transform: scale(2.5); opacity: 0; }
  }

  /* ══════════════════════════════
     SCREEN 4 — WISH BUTTON
  ══════════════════════════════ */
  #screen-wish .stars-collect {
    display: flex; gap: 10px; margin-bottom: 2rem; flex-wrap: wrap; justify-content: center;
  }
  #screen-wish .stars-collect span {
    font-size: 2rem;
    filter: drop-shadow(0 0 8px gold);
    animation: float 2s ease-in-out infinite var(--fi, 0s);
  }
  .all-done-text {
    font-size: 1rem; font-weight: 300;
    color: rgba(240,238,255,0.65);
    max-width: 400px; line-height: 1.7;
    margin-bottom: 2rem;
  }

  /* ══════════════════════════════
     SCREEN 5 — THE REVEAL
  ══════════════════════════════ */
  #screen-reveal {
    background: radial-gradient(ellipse at 30% 40%, #1a0042 0%, #060618 60%, #06061a 100%);
    min-height: 100vh;
  }
  .reveal-name {
    font-family: 'Cinzel Decorative', serif;
    font-size: clamp(3rem, 10vw, 7rem);
    font-weight: 900;
    background: linear-gradient(135deg, #ffd700, #ff8c00, #ff6eb4, #ffd700);
    background-size: 300% 300%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: shimmer 3s ease infinite;
    line-height: 1.1; margin-bottom: 0.5rem;
    opacity: 0;
  }
  .reveal-hb {
    font-family: 'Cinzel Decorative', serif;
    font-size: clamp(1.5rem, 4vw, 2.5rem);
    font-weight: 400;
    color: rgba(255,255,255,0.8);
    letter-spacing: 6px;
    text-transform: uppercase;
    margin-bottom: 1.5rem;
    opacity: 0;
  }
  .wishes-card {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,215,0,0.2);
    border-radius: 20px;
    padding: 2rem 2.5rem;
    max-width: 560px;
    text-align: left;
    margin: 1.5rem auto;
    opacity: 0;
    backdrop-filter: blur(10px);
  }
  .wish-item {
    display: flex; align-items: flex-start;
    gap: 12px; margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    font-size: 0.92rem; line-height: 1.65;
    color: rgba(240,238,255,0.82);
  }
  .wish-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
  .wish-icon { font-size: 1.3rem; flex-shrink: 0; margin-top: 1px; }
  .from-line {
    font-family: 'Dancing Script', cursive;
    font-size: 1.6rem; color: var(--gold);
    margin-top: 1.5rem; opacity: 0;
    text-shadow: 0 0 20px rgba(255,215,0,0.4);
  }

  /* confetti */
  .confetti {
    position: fixed;
    width: 10px; height: 10px;
    top: -20px;
    pointer-events: none;
    z-index: 100;
    animation: conf-fall var(--cf-dur, 3s) linear var(--cf-del, 0s) infinite;
  }
  @keyframes conf-fall {
    0% { top: -20px; transform: rotate(0deg) translateX(0); opacity: 1; }
    100% { top: 110vh; transform: rotate(720deg) translateX(var(--cf-x, 50px)); opacity: 0; }
  }
  /* fireworks */
  .fw {
    position: fixed; pointer-events: none; z-index: 90;
    border-radius: 50%;
    animation: fw-pop 0.7s ease-out var(--fw-del, 0s) infinite;
  }
  @keyframes fw-pop {
    0% { transform: scale(0); opacity: 1; }
    60% { opacity: 0.8; }
    100% { transform: scale(var(--fw-size, 3)); opacity: 0; }
  }

  .reveal-anim { animation: reveal-in 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
  @keyframes reveal-in {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* ── NAV dots ── */
  .nav-dots {
    position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%);
    display: flex; gap: 8px; z-index: 50;
  }
  .nav-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: rgba(255,255,255,0.2);
    transition: background 0.3s, transform 0.3s;
  }
  .nav-dot.done { background: rgba(255,215,0,0.5); }
  .nav-dot.active { background: var(--gold); transform: scale(1.4); }
</style>
</head>
<body>

<!-- Static starfield -->
<div id="starfield"></div>

<!-- Nav dots -->
<div class="nav-dots" id="navDots"></div>

<!-- ════════════════════════════════════════════
     SCREEN 0: INTRO
════════════════════════════════════════════ -->
<div class="screen active" id="screen-intro">
  <div class="orb orb1"></div>
  <div class="orb orb2"></div>
  <div class="orb orb3"></div>

  <div class="big-emoji">🎂</div>
  <div class="level-badge">✦ A special surprise ✦</div>
  <h1 class="display-title">For <?= $name ?></h1>
  <p class="sub-title">Something magical is waiting for you...</p>
  <p class="tagline">Complete the journey to unlock your birthday gift</p>
  <br>
  <button class="btn-magic" onclick="goToScreen(1)">Begin the Journey ✨</button>
</div>

<!-- ════════════════════════════════════════════
     SCREEN 1: CATCH THE STARS
════════════════════════════════════════════ -->
<div class="screen" id="screen-stars">
  <div class="level-badge">⚡ Level 1 of 3</div>
  <h1 class="display-title" style="font-size: clamp(1.6rem,4vw,2.8rem);">Catch the Stars</h1>
  <p class="sub-title">They're hiding in the dark...</p>
  <p class="instruction">Eight stars are scattered in the cosmos — dim and waiting. Click each one to make it shine! Collect all 8 to proceed.</p>

  <div class="progress-wrap">
    <div class="progress-bar"><div class="progress-fill" id="star-progress"></div></div>
    <span class="progress-text" id="star-count">0 / 8</span>
  </div>

  <div id="star-arena"></div>
</div>

<!-- ════════════════════════════════════════════
     SCREEN 2: LIGHT THE CANDLES
════════════════════════════════════════════ -->
<div class="screen" id="screen-candles">
  <div class="level-badge">🕯️ Level 2 of 3</div>
  <h1 class="display-title" style="font-size: clamp(1.6rem,4vw,2.8rem);">Light the Candles</h1>
  <p class="sub-title">Every flame is a wish...</p>
  <p class="instruction">Six candles stand on the birthday cake — unlit, patient. Click each one to bring it to life! Light all 6 to continue.</p>

  <div class="progress-wrap">
    <div class="progress-bar"><div class="progress-fill" id="candle-progress"></div></div>
    <span class="progress-text" id="candle-count">0 / 6</span>
  </div>

  <div class="cake-scene">
    <div class="candles-row" id="candlesRow"></div>
    <div class="cake-body">
      <div class="frosting"></div>
      <div class="cake-layer" style="background: linear-gradient(180deg, #3d0d72, #2a0850);"></div>
      <div class="frosting" style="height:8px; background: linear-gradient(90deg, #ffb3de, #ff6eb4, #ffb3de);"></div>
      <div class="cake-layer" style="background: linear-gradient(180deg, #5c1aab, #3d0d72);"></div>
      <div class="frosting" style="height:8px; background: linear-gradient(90deg, #fffde7, #ffd700, #fffde7);"></div>
      <div class="cake-layer" style="background: linear-gradient(180deg, #2a0850, #1a0533);"></div>
      <div class="cake-plate"></div>
      <div class="cake-name">Happy Birthday, <?= $name ?>! 🎂</div>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════════
     SCREEN 3: POP THE BALLOONS
════════════════════════════════════════════ -->
<div class="screen" id="screen-balloons">
  <div class="level-badge">🎈 Level 3 of 3</div>
  <h1 class="display-title" style="font-size: clamp(1.6rem,4vw,2.8rem);">Pop the Balloons!</h1>
  <p class="sub-title">Let joy burst through the sky...</p>
  <p class="instruction">Five balloons float up — each holding a secret colour. POP them all to release the magic inside!</p>

  <div class="progress-wrap">
    <div class="progress-bar"><div class="progress-fill" id="balloon-progress"></div></div>
    <span class="progress-text" id="balloon-count">0 / 5</span>
  </div>

  <div id="balloon-stage"></div>
</div>

<!-- ════════════════════════════════════════════
     SCREEN 4: MAKE A WISH
════════════════════════════════════════════ -->
<div class="screen" id="screen-wish">
  <div class="level-badge">✨ Final Step</div>
  <h1 class="display-title" style="font-size: clamp(1.6rem,4vw,2.8rem);">You Did It, <?= $name ?>!</h1>
  <p class="sub-title">The stars are yours — all of them</p>

  <div class="stars-collect" id="collectedStars"></div>

  <p class="all-done-text">
    You caught the stars. You lit the flames. You popped the balloons.<br>
    Now there's one final thing left to do...<br>
    <strong style="color: var(--gold);">Press the button and receive your birthday gift.</strong>
  </p>

  <button class="btn-magic" id="wishBtn" onclick="triggerReveal()">
    ✨ Make a Wish, <?= $name ?>! ✨
  </button>
</div>

<!-- ════════════════════════════════════════════
     SCREEN 5: THE REVEAL
════════════════════════════════════════════ -->
<div class="screen" id="screen-reveal">
  <p class="reveal-hb" id="rvHB">Happy Birthday</p>
  <h1 class="reveal-name" id="rvName"><?= $name ?>!</h1>

  <div class="wishes-card" id="rvCard">
    <?php foreach ($wishes as $i => $w): ?>
    <div class="wish-item">
      <span class="wish-icon"><?= ['🌟','🕯️','🎈','🎂','✨'][$i] ?></span>
      <span><?= htmlspecialchars($w) ?></span>
    </div>
    <?php endforeach; ?>
  </div>

  <p class="from-line" id="rvFrom">
    <?= htmlspecialchars($age_message) ?>
    <br><span style="font-size:1rem; color: rgba(255,215,0,0.6); font-family: 'Raleway', sans-serif; letter-spacing: 2px;">— With all the love in the universe 💫</span>
  </p>
</div>

<!-- ═══════════════════════════════════════════════════ -->
<script>
const TOTAL_SCREENS = 6;
let currentScreen = 0;
let starsCollected = 0;
let candlesLit = 0;
let balloonsPopped = 0;

// ── NAV DOTS ──
const navDotsEl = document.getElementById('navDots');
const labels = ['intro','stars','candles','balloons','wish','reveal'];
labels.forEach((_, i) => {
  const d = document.createElement('div');
  d.className = 'nav-dot' + (i === 0 ? ' active' : '');
  d.id = 'dot-' + i;
  navDotsEl.appendChild(d);
});

function updateDots(s) {
  labels.forEach((_, i) => {
    const d = document.getElementById('dot-' + i);
    d.className = 'nav-dot' + (i < s ? ' done' : '') + (i === s ? ' active' : '');
  });
}

function goToScreen(n) {
  document.querySelectorAll('.screen').forEach(s => s.classList.remove('active'));
  const screens = ['screen-intro','screen-stars','screen-candles','screen-balloons','screen-wish','screen-reveal'];
  document.getElementById(screens[n]).classList.add('active');
  currentScreen = n;
  updateDots(n);
  if (n === 1) buildStarArena();
  if (n === 2) buildCake();
  if (n === 3) buildBalloons();
  if (n === 4) buildWishScreen();
}

// ── STARFIELD BACKGROUND ──
(function buildStarfield() {
  const sf = document.getElementById('starfield');
  for (let i = 0; i < 120; i++) {
    const s = document.createElement('div');
    s.className = 'bg-star';
    const sz = Math.random() * 2.5 + 0.5;
    s.style.cssText = `
      width:${sz}px; height:${sz}px;
      left:${Math.random()*100}%; top:${Math.random()*100}%;
      --dur:${(Math.random()*4+2).toFixed(1)}s;
      --delay:${(Math.random()*5).toFixed(1)}s;
      --op:${(Math.random()*0.5+0.3).toFixed(2)};
    `;
    sf.appendChild(s);
  }
})();

// ═══════════════════════
// LEVEL 1 — CATCH STARS
// ═══════════════════════
function buildStarArena() {
  if (starsCollected > 0) return;
  const arena = document.getElementById('star-arena');
  arena.innerHTML = '';
  const emojis = ['⭐','🌟','✨','💫','⭐','🌟','✨','💫'];
  const positions = [
    [8,12],[62,8],[22,55],[50,45],[80,18],[70,60],[35,28],[88,50]
  ];
  emojis.forEach((em, i) => {
    const s = document.createElement('div');
    s.className = 'catch-star';
    s.textContent = em;
    s.style.cssText = `
      left:${positions[i][0]}%; top:${positions[i][1]}%;
      --dd:${(Math.random()*2+3).toFixed(1)}s;
      --doff:${(Math.random()*2).toFixed(1)}s;
    `;
    s.addEventListener('click', function(e) {
      if (s.classList.contains('caught')) return;
      s.classList.add('caught');
      starsCollected++;
      // burst
      const b = document.createElement('div');
      b.className = 'burst';
      b.textContent = '💥';
      b.style.left = (positions[i][0]) + '%';
      b.style.top = (positions[i][1]) + '%';
      arena.appendChild(b);
      setTimeout(() => b.remove(), 700);
      updateStarProgress();
    });
    arena.appendChild(s);
  });
}

function updateStarProgress() {
  document.getElementById('star-progress').style.width = (starsCollected / 8 * 100) + '%';
  document.getElementById('star-count').textContent = starsCollected + ' / 8';
  if (starsCollected >= 8) {
    setTimeout(() => goToScreen(2), 900);
  }
}

// ═══════════════════════
// LEVEL 2 — LIGHT CANDLES
// ═══════════════════════
const candleColors = [
  ['#ff6b9d','#c94070'],
  ['#00d4ff','#0090cc'],
  ['#ffd700','#cc9900'],
  ['#a855f7','#7c3aed'],
  ['#34d399','#059669'],
  ['#f97316','#c2410c'],
];

function buildCake() {
  if (candlesLit > 0) return;
  const row = document.getElementById('candlesRow');
  row.innerHTML = '';
  candleColors.forEach((cols, i) => {
    const wrap = document.createElement('div');
    wrap.className = 'candle-wrap';
    wrap.innerHTML = `
      <div class="flame-wrap">
        <div class="flame"></div>
        <div class="glow-ring" style="background:radial-gradient(ellipse, ${cols[0]}88 0%, transparent 70%);"></div>
      </div>
      <div class="candle-wick"></div>
      <div class="candle-body" style="background: linear-gradient(180deg, ${cols[0]}, ${cols[1]});">
        <div class="candle-drip" style="background: ${cols[0]};"></div>
      </div>
    `;
    wrap.addEventListener('click', () => {
      if (wrap.classList.contains('lit')) return;
      wrap.classList.add('lit');
      candlesLit++;
      updateCandleProgress();
    });
    row.appendChild(wrap);
  });
}

function updateCandleProgress() {
  document.getElementById('candle-progress').style.width = (candlesLit / 6 * 100) + '%';
  document.getElementById('candle-count').textContent = candlesLit + ' / 6';
  if (candlesLit >= 6) {
    setTimeout(() => goToScreen(3), 900);
  }
}

// ═══════════════════════
// LEVEL 3 — POP BALLOONS
// ═══════════════════════
const bColors = ['#ff6b9d','#00d4ff','#ffd700','#a855f7','#34d399'];
const bPositions = [9,27,47,67,83];
const bDurs = [5,7,6,8,5.5];
const bSwayPairs = [[20,-18],[14,-20],[18,-14],[22,-16],[16,-22]];
const bDelays = [0,1,0.5,1.5,0.8];
const bYOff = [40,20,60,30,50];

function buildBalloons() {
  if (balloonsPopped > 0) return;
  const stage = document.getElementById('balloon-stage');
  stage.innerHTML = '';
  bColors.forEach((col, i) => {
    const wrap = document.createElement('div');
    wrap.className = 'balloon-wrap';
    wrap.style.cssText = `
      left:${bPositions[i]}%;
      bottom:${bYOff[i]}px;
      --rise-dur:${bDurs[i]}s;
      --rise-off:${bDelays[i]}s;
      --sway1:${bSwayPairs[i][0]}px;
      --sway2:${bSwayPairs[i][1]}px;
    `;
    wrap.innerHTML = `
      <div class="balloon" style="background: radial-gradient(ellipse at 35% 30%, ${col}dd, ${col}88);
        box-shadow: inset -8px -6px 0 rgba(0,0,0,0.15), inset 8px 6px 0 rgba(255,255,255,0.2);"></div>
      <div class="balloon-string"></div>
    `;
    const burst = document.createElement('div');
    burst.className = 'pop-burst';
    burst.style.cssText = `background: radial-gradient(circle, ${col}ff 0%, ${col}44 50%, transparent 70%); top:0; left:0;`;
    wrap.appendChild(burst);

    wrap.addEventListener('click', () => {
      if (wrap.dataset.popped) return;
      wrap.dataset.popped = '1';
      burst.classList.add('active');
      wrap.querySelector('.balloon').style.display = 'none';
      wrap.querySelector('.balloon-string').style.display = 'none';
      wrap.style.cursor = 'default';
      balloonsPopped++;
      // particles
      for (let p = 0; p < 8; p++) {
        const pt = document.createElement('div');
        const angle = (p / 8) * 360;
        const dist = 40 + Math.random() * 40;
        pt.style.cssText = `
          position:absolute; width:8px; height:8px; border-radius:50%;
          background:${col}; top:35px; left:31px;
          animation: none; transition: transform 0.4s ease, opacity 0.4s ease;
          transform-origin: center;
        `;
        wrap.appendChild(pt);
        setTimeout(() => {
          const rad = angle * Math.PI / 180;
          pt.style.transform = `translate(${Math.cos(rad)*dist}px, ${Math.sin(rad)*dist}px) scale(0.3)`;
          pt.style.opacity = '0';
        }, 10);
        setTimeout(() => pt.remove(), 500);
      }
      updateBalloonProgress();
    });
    stage.appendChild(wrap);
  });
}

function updateBalloonProgress() {
  document.getElementById('balloon-progress').style.width = (balloonsPopped / 5 * 100) + '%';
  document.getElementById('balloon-count').textContent = balloonsPopped + ' / 5';
  if (balloonsPopped >= 5) {
    setTimeout(() => goToScreen(4), 800);
  }
}

// ═══════════════════════
// SCREEN 4 — MAKE A WISH
// ═══════════════════════
function buildWishScreen() {
  const c = document.getElementById('collectedStars');
  c.innerHTML = '';
  const emojis = ['⭐','🌟','✨','💫','⭐','🌟','✨','💫'];
  emojis.forEach((em, i) => {
    const s = document.createElement('span');
    s.textContent = em;
    s.style.setProperty('--fi', (i * 0.25) + 's');
    c.appendChild(s);
  });
}

// ═══════════════════════
// SCREEN 5 — THE REVEAL
// ═══════════════════════
function triggerReveal() {
  document.getElementById('wishBtn').disabled = true;
  document.getElementById('wishBtn').textContent = '🌟 Loading the magic...';
  setTimeout(() => goToScreen(5), 600);
  setTimeout(animateReveal, 800);
}

function animateReveal() {
  spawnConfetti();
  spawnFireworks();

  const hb = document.getElementById('rvHB');
  const nm = document.getElementById('rvName');
  const card = document.getElementById('rvCard');
  const from = document.getElementById('rvFrom');

  setTimeout(() => { hb.classList.add('reveal-anim'); hb.style.opacity = '1'; }, 300);
  setTimeout(() => { nm.classList.add('reveal-anim'); nm.style.opacity = '1'; }, 700);
  setTimeout(() => { card.classList.add('reveal-anim'); card.style.opacity = '1'; }, 1200);
  setTimeout(() => { from.classList.add('reveal-anim'); from.style.opacity = '1'; }, 2200);
}

function spawnConfetti() {
  const cols = ['#FFD700','#FF6EB4','#00E5FF','#A855F7','#34D399','#F97316','#fff'];
  const shapes = ['circle','square','triangle'];
  for (let i = 0; i < 80; i++) {
    const c = document.createElement('div');
    const col = cols[Math.floor(Math.random() * cols.length)];
    const size = 6 + Math.random() * 8;
    c.className = 'confetti';
    c.style.cssText = `
      left:${Math.random()*100}%;
      width:${size}px; height:${size}px;
      background:${col};
      border-radius:${Math.random() > 0.5 ? '50%' : '2px'};
      --cf-dur:${(2.5 + Math.random()*3).toFixed(1)}s;
      --cf-del:${(Math.random()*3).toFixed(1)}s;
      --cf-x:${(Math.random()*200 - 100).toFixed(0)}px;
      opacity: 0.9;
    `;
    document.body.appendChild(c);
  }
}

function spawnFireworks() {
  const fwData = [
    { x:'20%', y:'20%', c:'#FFD700', s:4 },
    { x:'75%', y:'15%', c:'#FF6EB4', s:3.5 },
    { x:'50%', y:'30%', c:'#00E5FF', s:5 },
    { x:'85%', y:'35%', c:'#A855F7', s:3 },
    { x:'15%', y:'40%', c:'#34D399', s:4.5 },
  ];
  fwData.forEach((f, i) => {
    const fw = document.createElement('div');
    fw.className = 'fw';
    fw.style.cssText = `
      left:${f.x}; top:${f.y};
      width:60px; height:60px;
      background:radial-gradient(circle, ${f.c}ff 0%, ${f.c}88 40%, transparent 70%);
      --fw-del:${(i * 0.4).toFixed(1)}s;
      --fw-size:${f.s};
      margin-left:-30px; margin-top:-30px;
    `;
    document.body.appendChild(fw);
  });
}
</script>
</body>
</html>
