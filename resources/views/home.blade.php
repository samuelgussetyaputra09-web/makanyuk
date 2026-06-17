<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Waroeng Djadoel - Rasa Lawas, Selera Kekinian</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,600;0,700;0,900;1,600;1,700&family=Work+Sans:wght@400;500;600;700;800&family=Special+Elite&display=swap" rel="stylesheet">
<style>

/* ─── RESET ─────────────────────────────────────────────── */
*, *::before, *::after {
    margin: 0; padding: 0;
    box-sizing: border-box;
    font-family: 'Work Sans', sans-serif;
}
html { scroll-behavior: smooth; }

:root{
    --cream: #f3e7c9;
    --cream-light: #fbf4e2;
    --green: #1f3d2b;
    --green-dark: #122719;
    --maroon: #8a2e22;
    --maroon-dark: #6a2118;
    --gold: #c89636;
    --gold-light: #e3c477;
    --ink: #2b2018;
    --ink-soft: #6e5f48;
    --line: #d8c597;
}

body {
    background-color: var(--cream);
    background-image:
        radial-gradient(circle at 8% 12%, rgba(200,150,54,0.07) 0%, transparent 38%),
        radial-gradient(circle at 92% 78%, rgba(138,46,34,0.06) 0%, transparent 40%),
        repeating-linear-gradient(125deg, rgba(43,32,24,0.015) 0px, rgba(43,32,24,0.015) 1px, transparent 1px, transparent 4px);
    color: var(--ink);
    overflow-x: hidden;
}
h1, h2, h3, .display { font-family: 'Fraunces', serif; }
.stamp-font { font-family: 'Special Elite', monospace; }

::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: var(--cream); }
::-webkit-scrollbar-thumb { background: var(--maroon); border-radius: 10px; }

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation-duration: 0.001ms !important; animation-iteration-count: 1 !important; }
}

a:focus-visible, button:focus-visible { outline: 3px solid var(--gold); outline-offset: 2px; }

/* ─── STAMP LOGO (signature motif) ──────────────────────── */
.logo-stamp {
    width: 40px; height: 40px; border-radius: 50%;
    background: var(--maroon);
    border: 3px double var(--gold-light);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 18px; transform: rotate(-7deg);
    flex-shrink: 0;
    box-shadow: 0 2px 6px rgba(43,32,24,0.25);
}

/* ─── NAVBAR ─────────────────────────────────────────────── */
.navbar {
    position: sticky; top: 0; z-index: 999;
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px 7%;
    background: rgba(251,244,226,0.94);
    backdrop-filter: blur(14px);
    border-bottom: 2px solid var(--line);
}
.logo {
    font-family: 'Fraunces', serif;
    font-size: 21px; font-weight: 800; color: var(--green);
    letter-spacing: -0.5px; display: flex; align-items: center; gap: 12px;
    text-transform: uppercase;
}
.nav-links { display: flex; gap: 30px; align-items: center; }
.nav-links a {
    text-decoration: none; color: var(--ink-soft);
    font-weight: 600; font-size: 13.5px;
    letter-spacing: .3px;
    transition: color .2s;
}
.nav-links a:hover { color: var(--maroon); }
.login-btn {
    background: var(--green); color: var(--cream-light); border: none;
    padding: 11px 26px; border-radius: 6px;
    font-size: 13px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase;
    cursor: pointer;
    font-family: 'Work Sans', sans-serif;
    box-shadow: 0 4px 14px rgba(31,61,43,0.3);
    transition: transform .15s, background .2s;
}
.login-btn:hover { background: var(--green-dark); transform: translateY(-1px); }

/* ─── HERO ───────────────────────────────────────────────── */
.hero {
    min-height: 90vh;
    display: grid;
    grid-template-columns: 1.05fr 0.95fr;
    align-items: center;
    padding: 56px 7%;
    gap: 40px;
    position: relative;
    overflow: hidden;
    border-bottom: 2px solid var(--line);
}
.hero-left { position: relative; z-index: 2; }

.hero-badge {
    display: inline-flex; align-items: center; gap: 9px;
    background: var(--cream-light); border: 1.5px dashed var(--maroon);
    color: var(--maroon-dark); padding: 8px 18px; border-radius: 30px;
    font-family: 'Special Elite', monospace;
    font-size: 12px; letter-spacing: .5px; margin-bottom: 26px;
    transform: rotate(-1.5deg);
}

.hero h1 {
    font-size: 4.6rem; font-weight: 900;
    line-height: 0.98; letter-spacing: -2px;
    margin-bottom: 22px;
}
.hero h1 .t1 { color: var(--ink); display: block; }
.hero h1 .t2 { color: var(--maroon); display: block; font-style: italic; }
.hero h1 .t3 { color: var(--green); display: block; font-size: 2.5rem; font-weight: 700; margin-top: 6px; }

.hero-desc {
    font-size: 15.5px; color: var(--ink-soft); line-height: 1.8;
    margin-bottom: 32px; max-width: 460px;
}

.hero-btns { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 38px; }

.btn-main {
    background: var(--maroon); color: var(--cream-light); border: none;
    padding: 15px 30px; border-radius: 6px;
    font-size: 14px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase;
    cursor: pointer;
    font-family: 'Work Sans', sans-serif;
    box-shadow: 0 8px 22px rgba(138,46,34,0.3);
    transition: transform .15s, box-shadow .2s;
    display: flex; align-items: center; gap: 8px;
}
.btn-main:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(138,46,34,0.4); }

.btn-sec {
    background: var(--cream-light); color: var(--green);
    border: 2px solid var(--green);
    padding: 13px 26px; border-radius: 6px;
    font-size: 14px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase;
    cursor: pointer;
    font-family: 'Work Sans', sans-serif;
    transition: background .2s, color .2s;
    display: flex; align-items: center; gap: 8px;
}
.btn-sec:hover { background: var(--green); color: var(--cream-light); }

/* quick picks row — old price-tag chips */
.quick-picks { display: flex; gap: 10px; flex-wrap: wrap; }
.qpick {
    background: var(--cream-light); border: 1.5px solid var(--line);
    border-radius: 30px; padding: 8px 16px 8px 12px;
    display: flex; align-items: center; gap: 8px;
    font-size: 12.5px; font-weight: 600; color: var(--ink);
    box-shadow: 0 2px 8px rgba(43,32,24,0.06);
    cursor: pointer; transition: border-color .2s, transform .15s;
}
.qpick::before {
    content:''; width: 7px; height: 7px; border-radius: 50%;
    border: 1.5px solid var(--maroon); flex-shrink: 0;
}
.qpick:hover { border-color: var(--maroon); transform: translateY(-2px); }
.qpick-price { color: var(--maroon); font-weight: 800; font-family: 'Special Elite', monospace; }

/* HERO RIGHT — vintage plate & tag composition */
.hero-right {
    position: relative; z-index: 2;
    display: flex; align-items: center; justify-content: center;
    height: 480px;
}
.food-board { position: relative; width: 360px; height: 360px; }

.main-circle {
    position: absolute; top: 50%; left: 50%;
    transform: translate(-50%,-50%);
    width: 196px; height: 196px; border-radius: 50%;
    background: var(--cream-light);
    border: 8px double var(--gold);
    display: flex; align-items: center; justify-content: center;
    font-size: 84px;
    box-shadow: 0 18px 44px rgba(43,32,24,0.18);
    animation: pulse-scale 4s ease-in-out infinite;
}
.main-circle::before {
    content: '';
    position: absolute; inset: 14px;
    border: 2px dashed var(--maroon);
    border-radius: 50%;
}
@keyframes pulse-scale { 0%,100%{transform:translate(-50%,-50%) rotate(0deg)} 50%{transform:translate(-50%,-50%) rotate(2deg)} }

.orbit-item {
    position: absolute;
    width: 74px; height: 74px; border-radius: 50%;
    background: var(--cream-light);
    border: 4px double var(--maroon);
    display: flex; align-items: center; justify-content: center;
    font-size: 28px;
    box-shadow: 0 6px 18px rgba(43,32,24,0.12);
    animation: floatItem 4.5s ease-in-out infinite;
}
.orbit-item:nth-child(2) { top: -4px; left: 138px; animation-delay: 0s; transform: rotate(-6deg); }
.orbit-item:nth-child(3) { top: 58px; right: -16px; animation-delay: .6s; transform: rotate(5deg); }
.orbit-item:nth-child(4) { bottom: 28px; right: 14px; animation-delay: 1.2s; transform: rotate(-4deg); }
.orbit-item:nth-child(5) { bottom: 6px; left: 24px; animation-delay: 1.8s; transform: rotate(6deg); }
.orbit-item:nth-child(6) { top: 78px; left: -16px; animation-delay: 2.4s; transform: rotate(-5deg); }
@keyframes floatItem { 0%,100%{transform:translateY(0) rotate(var(--r,0deg))} 50%{transform:translateY(-9px) rotate(var(--r,0deg))} }

/* ticket-stub floating cards */
.float-card {
    position: absolute;
    background: var(--cream-light);
    border: 2px dashed var(--maroon);
    border-radius: 10px;
    padding: 9px 14px;
    display: flex; align-items: center; gap: 10px;
    box-shadow: 0 8px 20px rgba(43,32,24,0.12);
    animation: floatItem 5s ease-in-out infinite;
    white-space: nowrap;
}
.float-card:nth-of-type(1) { bottom: 12px; left: -46px; animation-delay: 0s; transform: rotate(-3deg); }
.float-card:nth-of-type(2) { top: 4px; right: -38px; animation-delay: 1s; transform: rotate(2deg); }
.float-card:nth-of-type(3) { bottom: 104px; right: -56px; animation-delay: 2s; transform: rotate(-2deg); }

.fc-icon { font-size: 24px; }
.fc-label { font-size: 10px; color: var(--ink-soft); font-weight: 700; text-transform: uppercase; letter-spacing: .4px; }
.fc-val { font-size: 14px; font-weight: 800; color: var(--ink); font-family: 'Special Elite', monospace; }
.fc-price { font-size: 13px; font-weight: 800; color: var(--maroon); font-family: 'Fraunces', serif; }

/* ─── STATS ──────────────────────────────────────────────── */
.stats-bar {
    display: grid; grid-template-columns: repeat(4,1fr);
    background: var(--green);
}
.stat-item {
    padding: 34px 18px; text-align: center;
    border-right: 1px solid rgba(243,231,201,0.18);
    transition: background .2s;
}
.stat-item:last-child { border-right: none; }
.stat-item:hover { background: var(--green-dark); }
.stat-num { font-family: 'Fraunces', serif; font-size: 2.1rem; font-weight: 800; color: var(--gold-light); letter-spacing: -.5px; }
.stat-label { font-size: 12px; color: rgba(243,231,201,0.7); margin-top: 5px; font-weight: 600; letter-spacing: .3px; }

/* ─── SHARED SECTION ─────────────────────────────────────── */
.section { padding: 86px 7%; }

.eyebrow {
    display: block;
    font-family: 'Special Elite', monospace;
    font-size: 12px; letter-spacing: 2.5px;
    color: var(--maroon); text-transform: uppercase; margin-bottom: 8px;
}
.eyebrow::after {
    content: ''; display: block; width: 44px; height: 3px;
    background: var(--gold); margin-top: 10px; border-radius: 2px;
}
.sec-title {
    font-size: 2.5rem; font-weight: 800;
    letter-spacing: -1px; line-height: 1.12;
    margin-bottom: 48px; color: var(--ink);
}
.sec-title em { color: var(--maroon); font-style: italic; font-weight: 700; }

/* ─── HOW IT WORKS ───────────────────────────────────────── */
.how-section { background: var(--cream-light); border-top: 2px solid var(--line); border-bottom: 2px solid var(--line); }
.steps-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 0; position: relative; }
.steps-grid::before {
    content: '';
    position: absolute;
    top: 48px; left: calc(16.66% + 12px); right: calc(16.66% + 12px);
    height: 2px;
    background: repeating-linear-gradient(90deg, var(--maroon) 0, var(--maroon) 9px, transparent 9px, transparent 18px);
}
.step-card { padding: 34px 26px; text-align: center; }
.step-num {
    width: 62px; height: 62px; border-radius: 50%;
    background: var(--maroon); color: var(--cream-light);
    font-family: 'Fraunces', serif;
    font-size: 21px; font-weight: 800;
    border: 3px double var(--gold-light);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 18px;
    box-shadow: 0 8px 22px rgba(138,46,34,0.28);
    position: relative; z-index: 1;
}
.step-icon { font-size: 26px; margin-bottom: 12px; display: block; }
.step-title { font-family: 'Fraunces', serif; font-size: 17px; font-weight: 700; margin-bottom: 8px; }
.step-desc { font-size: 13px; color: var(--ink-soft); line-height: 1.7; max-width: 240px; margin: 0 auto; }

/* ─── FEATURES ───────────────────────────────────────────── */
.features-section { background: var(--cream); }
.features-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 20px; }
.feat-card {
    background: var(--cream-light); border-radius: 14px;
    border: 1.5px solid var(--line);
    padding: 34px 26px;
    transition: transform .25s, box-shadow .25s;
}
.feat-card:hover { transform: translateY(-6px); box-shadow: 0 18px 40px rgba(43,32,24,0.1); }
.feat-icon {
    width: 56px; height: 56px; border-radius: 50%;
    background: var(--cream);
    border: 3px double var(--gold);
    display: flex; align-items: center; justify-content: center;
    font-size: 25px; margin-bottom: 20px;
}
.feat-title { font-family: 'Fraunces', serif; font-size: 17px; font-weight: 700; margin-bottom: 10px; }
.feat-desc { font-size: 13px; color: var(--ink-soft); line-height: 1.75; }

/* ─── MENU ───────────────────────────────────────────────── */
.menu-section { background: var(--cream-light); border-top: 2px solid var(--line); }
.menu-top { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 34px; }
.menu-top .sec-title { margin-bottom: 0; }
.see-all {
    font-size: 13.5px; font-weight: 700; color: var(--maroon);
    text-decoration: none; border-bottom: 2px solid var(--maroon);
    padding-bottom: 2px; white-space: nowrap;
}
.menu-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 22px 18px; }
.menu-card {
    background: var(--cream); border-radius: 14px;
    border: 1.5px solid var(--line);
    padding: 20px; display: flex; align-items: center; gap: 16px;
    cursor: pointer;
    transition: transform .2s, box-shadow .2s, border-color .2s;
    position: relative;
}
.menu-card:hover {
    transform: translateY(-4px);
    border-color: var(--gold);
    box-shadow: 0 14px 32px rgba(43,32,24,0.1);
}
.menu-emoji-box {
    width: 76px; height: 76px; border-radius: 10px; flex-shrink: 0;
    background: var(--cream-light); border: 1.5px solid var(--line);
    display: flex; align-items: center; justify-content: center;
    font-size: 38px; position: relative;
}
.menu-emoji-box::before, .menu-emoji-box::after {
    content: ''; position: absolute; width: 0; height: 0;
    border-style: solid;
}
.menu-emoji-box::before {
    top: -1px; left: -1px;
    border-width: 11px 11px 0 0;
    border-color: var(--gold) transparent transparent transparent;
}
.menu-emoji-box::after {
    bottom: -1px; right: -1px;
    border-width: 0 0 11px 11px;
    border-color: transparent transparent var(--gold) transparent;
}
.menu-card:hover .menu-emoji-box { transform: scale(1.05); }
.menu-info { flex: 1; min-width: 0; }
.menu-name { font-family: 'Fraunces', serif; font-size: 16.5px; font-weight: 700; margin-bottom: 4px; }
.menu-desc { font-size: 11.5px; color: var(--ink-soft); margin-bottom: 12px; line-height: 1.5; }
.menu-foot { display: flex; align-items: center; justify-content: space-between; }
.menu-price { font-family: 'Special Elite', monospace; font-size: 16px; font-weight: 700; color: var(--maroon); }

/* stamp badge — signature element, imprinted on card corner */
.stamp-badge {
    position: absolute; top: -12px; right: 12px;
    width: 56px; height: 56px; border-radius: 50%;
    background: var(--cream-light);
    border: 2.5px double var(--maroon);
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    transform: rotate(-9deg);
    box-shadow: 0 4px 10px rgba(43,32,24,0.18);
    font-family: 'Special Elite', monospace;
    color: var(--maroon-dark);
    line-height: 1.15;
}
.stamp-badge .sb-icon { font-size: 13px; }
.stamp-badge .sb-text { font-size: 8px; letter-spacing: .3px; text-transform: uppercase; text-align: center; }

.add-btn {
    width: 34px; height: 34px; border-radius: 50%;
    background: var(--green); border: none; color: var(--cream-light);
    font-size: 20px; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 12px rgba(31,61,43,0.3);
    transition: transform .15s, background .15s; flex-shrink: 0;
}
.add-btn:hover { background: var(--green-dark); transform: scale(1.12); }

/* ─── PROMO BANNER — coupon/ticket style ────────────────── */
.promo-section { padding: 0 7% 86px; background: var(--cream-light); }
.promo-band {
    background: var(--green);
    border-radius: 8px; padding: 44px 56px;
    display: flex; align-items: center; justify-content: space-between;
    position: relative; overflow: hidden;
}
.promo-band::before {
    content: '';
    position: absolute; left: -16px; top: 50%; transform: translateY(-50%);
    width: 32px; height: 32px; border-radius: 50%;
    background: var(--cream-light);
}
.promo-band::after {
    content: '';
    position: absolute; right: -16px; top: 50%; transform: translateY(-50%);
    width: 32px; height: 32px; border-radius: 50%;
    background: var(--cream-light);
}
.promo-left { position: relative; z-index: 1; }
.promo-tag {
    display: inline-block;
    font-family: 'Special Elite', monospace;
    border: 1.5px dashed var(--gold-light); color: var(--gold-light);
    font-size: 11px; letter-spacing: 1.5px;
    padding: 5px 14px; border-radius: 30px; margin-bottom: 14px;
}
.promo-band h3 { font-family: 'Fraunces', serif; font-size: 1.9rem; font-weight: 800; color: var(--cream-light); margin-bottom: 8px; }
.promo-band p { font-size: 13.5px; color: rgba(243,231,201,0.78); }
.promo-btn {
    background: var(--cream-light); color: var(--maroon);
    border: none; padding: 14px 30px; border-radius: 6px;
    font-size: 14px; font-weight: 800; letter-spacing: .4px; text-transform: uppercase;
    cursor: pointer;
    font-family: 'Work Sans', sans-serif;
    box-shadow: 0 6px 18px rgba(0,0,0,0.2);
    transition: transform .15s;
    position: relative; z-index: 1; white-space: nowrap; flex-shrink: 0;
    border-left: 2px dashed var(--maroon);
    margin-left: 28px;
}
.promo-btn:hover { transform: translateY(-2px); }
.promo-emoji { position: absolute; right: 190px; top: 50%; transform: translateY(-50%); font-size: 64px; z-index: 1; opacity: .9; }

/* ─── TESTIMONIALS ───────────────────────────────────────── */
.testi-section { background: var(--cream); }
.testi-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 18px; }
.testi-card {
    background: var(--cream-light); border-radius: 12px;
    border: 1.5px solid var(--line); padding: 26px;
    transition: transform .2s, box-shadow .2s;
    position: relative;
}
.testi-card:hover { transform: translateY(-4px); box-shadow: 0 14px 32px rgba(43,32,24,0.08); }
.testi-stars { color: var(--gold); font-size: 15px; letter-spacing: 3px; margin-bottom: 12px; }
.testi-text { font-size: 13.5px; color: var(--ink-soft); line-height: 1.75; font-style: italic; margin-bottom: 18px; font-family: 'Fraunces', serif; }
.testi-author { display: flex; align-items: center; gap: 12px; }
.t-avatar {
    width: 40px; height: 40px; border-radius: 50%; flex-shrink: 0;
    background: var(--maroon);
    border: 2px double var(--gold-light);
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 800; color: var(--cream-light);
    font-family: 'Special Elite', monospace;
}
.t-name { font-size: 13.5px; font-weight: 700; }
.t-loc { font-size: 11.5px; color: var(--ink-soft); }

/* ─── CTA ────────────────────────────────────────────────── */
.cta-section {
    background: var(--green);
    padding: 96px 7%;
    text-align: center;
    position: relative; overflow: hidden;
}
.cta-section::before {
    content: '';
    position: absolute; inset: 0;
    background: repeating-linear-gradient(
        45deg, transparent, transparent 38px,
        rgba(243,231,201,0.035) 38px, rgba(243,231,201,0.035) 76px
    );
}
.cta-inner { position: relative; z-index: 1; }
.cta-food { display: flex; justify-content: center; gap: 14px; font-size: 44px; margin-bottom: 30px; }
.bounce { display: inline-block; animation: bnc 1.6s ease-in-out infinite; }
@keyframes bnc { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
.cta-section h2 { font-family: 'Fraunces', serif; font-size: 3rem; font-weight: 800; color: var(--cream-light); letter-spacing: -1px; margin-bottom: 14px; }
.cta-section p { font-size: 15px; color: rgba(243,231,201,0.78); margin-bottom: 34px; }
.cta-btn {
    background: var(--cream-light); color: var(--maroon);
    border: 3px double var(--gold-light);
    padding: 15px 40px; border-radius: 8px;
    font-size: 15px; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; cursor: pointer;
    font-family: 'Work Sans', sans-serif;
    box-shadow: 0 12px 30px rgba(0,0,0,0.2);
    transition: transform .15s, box-shadow .2s;
    display: inline-flex; align-items: center; gap: 8px;
}
.cta-btn:hover { transform: translateY(-3px); box-shadow: 0 18px 38px rgba(0,0,0,0.25); }
.cta-note { font-family: 'Special Elite', monospace; font-size: 12px; color: rgba(243,231,201,0.55); margin-top: 18px; letter-spacing: .3px; }

/* ─── FOOTER ─────────────────────────────────────────────── */
footer {
    background: var(--cream-light);
    border-top: 2px solid var(--line);
    padding: 30px 7%;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 14px;
}
.footer-logo { font-family: 'Fraunces', serif; font-size: 19px; font-weight: 800; color: var(--green); display: flex; align-items: center; gap: 10px; text-transform: uppercase; }
.footer-links { display: flex; gap: 22px; }
.footer-links a { font-size: 12.5px; color: var(--ink-soft); text-decoration: none; font-weight: 600; transition: color .2s; }
.footer-links a:hover { color: var(--maroon); }
.footer-copy { font-family: 'Special Elite', monospace; font-size: 11.5px; color: var(--ink-soft); }

/* ─── RESPONSIVE ─────────────────────────────────────────── */
@media (max-width: 900px) {
    .hero { grid-template-columns: 1fr; min-height: auto; padding: 50px 5% 44px; }
    .hero h1 { font-size: 2.9rem; }
    .hero h1 .t3 { font-size: 1.9rem; }
    .hero-right { height: 280px; }
    .main-circle { width: 130px; height: 130px; font-size: 58px; }
    .orbit-item { width: 58px; height: 58px; font-size: 22px; }
    .float-card { display: none; }
    .steps-grid::before { display: none; }
    .stats-bar { grid-template-columns: repeat(2,1fr); }
    .stat-item:nth-child(2) { border-right: none; }
    .steps-grid,
    .features-grid,
    .testi-grid { grid-template-columns: 1fr; }
    .menu-grid { grid-template-columns: 1fr; }
    .sec-title { font-size: 1.9rem; }
    .cta-section h2 { font-size: 2.1rem; }
    .nav-links { display: none; }
    .promo-band { flex-direction: column; gap: 22px; text-align: center; padding: 36px 28px; }
    .promo-btn { margin-left: 0; border-left: none; border-top: 2px dashed var(--maroon); padding-top: 18px; }
    .promo-emoji { display: none; }
    footer { flex-direction: column; text-align: center; }
    .menu-top { flex-direction: column; align-items: flex-start; gap: 12px; }
}

</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo"><span class="logo-stamp">🍛</span> Waroeng Djadoel</div>
    <div class="nav-links">
        <a href="#how">Cara Pesan</a>
        <a href="#menu">Menu</a>
        <a href="#testi">Testimoni</a>
    </div>
   <button class="login-btn"
    onclick="window.location.href='/login'">
    Login
</button>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-left">
        <div class="hero-badge">🥢 Warisan Dapur Sedjak 1965</div>
        <h1>
            <span class="t1">Resep Lawas,</span>
            <span class="t2">Rasa Djoss!</span>
            <span class="t3">Tinggal Klik, Langsung Pesan.</span>
        </h1>
        <p class="hero-desc">
            Nasi goreng kampung, sate ayam bakar bumbu rempah, sampai es jeruk peras segar — semua resep keluarga turun-temurun, kini bisa dipesan dengan cara jaman sekarang.
        </p>
        <div class="hero-btns">
            <button class="btn-main" onclick="document.getElementById('menu').scrollIntoView({behavior:'smooth'})">
                📜 Lihat Menu
            </button>
            <button class="btn-sec" onclick="window.location.href='/admin/orders/create'">
                🛒 Pesan Sekarang
            </button>
        </div>
        <div class="quick-picks">
            <div class="qpick">Nasi Goreng <span class="qpick-price">Rp18k</span></div>
            <div class="qpick">Sate Ayam <span class="qpick-price">Rp22k</span></div>
            <div class="qpick">Es Jeruk <span class="qpick-price">Rp8k</span></div>
        </div>
    </div>

    <div class="hero-right">
        <div class="food-board">
            <div class="main-circle">🍛</div>
            <div class="orbit-item">🍚</div>
            <div class="orbit-item">🍢</div>
            <div class="orbit-item">🍗</div>
            <div class="orbit-item">🍊</div>
            <div class="orbit-item">🧊</div>
        </div>
        <div class="float-card">
            <div class="fc-icon">⭐</div>
            <div>
                <div class="fc-label">Rating Kami</div>
                <div class="fc-val">4.9 / 5.0</div>
            </div>
        </div>
        <div class="float-card">
            <div class="fc-icon">🔥</div>
            <div>
                <div class="fc-label">Paling Laris</div>
                <div class="fc-price">Nasi Goreng</div>
            </div>
        </div>
        <div class="float-card">
            <div class="fc-icon">🍽️</div>
            <div>
                <div class="fc-label">Porsi Hari Ini</div>
                <div class="fc-val">128 Porsi</div>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<div class="stats-bar">
    <div class="stat-item">
        <div class="stat-num">1965</div>
        <div class="stat-label">Berdiri Sedjak</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">60+</div>
        <div class="stat-label">Tahun Pengalaman</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">1000+</div>
        <div class="stat-label">Porsi Tersaji/Hari</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">4.9★</div>
        <div class="stat-label">Rating Pelanggan</div>
    </div>
</div>

<!-- HOW IT WORKS -->
<section class="section how-section" id="how">
    <div style="text-align:center">
        <div class="eyebrow" style="display:inline-block">Cara Pemesanan</div>
        <div class="sec-title">Pesan itu <em>Gampang Banget</em></div>
    </div>
    <div class="steps-grid">
        <div class="step-card">
            <div class="step-num">1</div>
            <span class="step-icon">📋</span>
            <div class="step-title">Pilih Menu</div>
            <div class="step-desc">Jelajahi menu andalan dapur kami, dari nasi goreng sampai es jeruk peras.</div>
        </div>
        <div class="step-card">
            <div class="step-num">2</div>
            <span class="step-icon">🛒</span>
            <div class="step-title">Tambahkan ke Keranjang</div>
            <div class="step-desc">Tinggal klik tombol + dan menu langsung masuk keranjang. Sesimpel itu.</div>
        </div>
        <div class="step-card">
            <div class="step-num">3</div>
            <span class="step-icon">✅</span>
            <div class="step-title">Konfirmasi & Bayar</div>
            <div class="step-desc">Cek pesanan, pilih pembayaran, dan selesai! Masakan segera disiapkan.</div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="section features-section" id="about">
    <div class="eyebrow">Keunggulan Kami</div>
    <div class="sec-title">Kenapa Pilih <em>Waroeng Djadoel?</em></div>
    <div class="features-grid">
        <div class="feat-card">
            <div class="feat-icon">📜</div>
            <div class="feat-title">Resep Asli Keluarga</div>
            <div class="feat-desc">Diturunkan dari dapur nenek sejak 1965, dijaga rasanya hingga sekarang tanpa berubah.</div>
        </div>
        <div class="feat-card">
            <div class="feat-icon">🌿</div>
            <div class="feat-title">Bumbu Rempah Pilihan</div>
            <div class="feat-desc">Diracik segar setiap pagi dari pasar langganan, tanpa penyedap instan sama sekali.</div>
        </div>
        <div class="feat-card">
            <div class="feat-icon">📱</div>
            <div class="feat-title">Pesan Tinggal Klik</div>
            <div class="feat-desc">Cara lama rasanya, cara baru pesannya. Buka, pilih, bayar, makanan siap diantar.</div>
        </div>
    </div>
</section>

<!-- MENU -->
<section class="section menu-section" id="menu">
    <div class="menu-top">
        <div>
            <div class="eyebrow">Menu Andalan</div>
            <div class="sec-title">Yang Bikin Kamu<br><em>Balik Lagi Terus</em></div>
        </div>
        <a href="/admin/orders/create" class="see-all">Lihat Semua →</a>
    </div>
    <div class="menu-grid">
        <div class="menu-card" onclick="window.location.href='/admin/orders/create'">
            <div class="stamp-badge"><span class="sb-icon">🔥</span><span class="sb-text">Laris</span></div>
            <div class="menu-emoji-box">🍛</div>
            <div class="menu-info">
                <div class="menu-name">Nasi Goreng Kampoeng</div>
                <div class="menu-desc">Wangi bumbu arang, telur mata sapi, taburan kerupuk renyah</div>
                <div class="menu-foot">
                    <div class="menu-price">Rp 18.000</div>
                    <button class="add-btn" onclick="event.stopPropagation()">+</button>
                </div>
            </div>
        </div>
        <div class="menu-card" onclick="window.location.href='/admin/orders/create'">
            <div class="stamp-badge"><span class="sb-icon">⭐</span><span class="sb-text">Favorit</span></div>
            <div class="menu-emoji-box">🍚</div>
            <div class="menu-info">
                <div class="menu-name">Nasi Kuning Spesial</div>
                <div class="menu-desc">Gurih kunyit pilihan, lauk lengkap ala syukuran rumah</div>
                <div class="menu-foot">
                    <div class="menu-price">Rp 17.000</div>
                    <button class="add-btn" onclick="event.stopPropagation()">+</button>
                </div>
            </div>
        </div>
        <div class="menu-card" onclick="window.location.href='/admin/orders/create'">
            <div class="stamp-badge"><span class="sb-icon">🍢</span><span class="sb-text">Jagoan</span></div>
            <div class="menu-emoji-box">🍢</div>
            <div class="menu-info">
                <div class="menu-name">Sate Ayam Bakar</div>
                <div class="menu-desc">10 tusuk, bumbu kacang kental, dibakar di atas arang</div>
                <div class="menu-foot">
                    <div class="menu-price">Rp 22.000</div>
                    <button class="add-btn" onclick="event.stopPropagation()">+</button>
                </div>
            </div>
        </div>
        <div class="menu-card" onclick="window.location.href='/admin/orders/create'">
            <div class="stamp-badge"><span class="sb-icon">🏷️</span><span class="sb-text">Asli 1965</span></div>
            <div class="menu-emoji-box">🍗</div>
            <div class="menu-info">
                <div class="menu-name">Ayam Goreng Lengkuas</div>
                <div class="menu-desc">Renyah di luar, wangi lengkuas dan bawang di dalam</div>
                <div class="menu-foot">
                    <div class="menu-price">Rp 20.000</div>
                    <button class="add-btn" onclick="event.stopPropagation()">+</button>
                </div>
            </div>
        </div>
        <div class="menu-card" onclick="window.location.href='/admin/orders/create'">
            <div class="stamp-badge"><span class="sb-icon">🧊</span><span class="sb-text">Segar</span></div>
            <div class="menu-emoji-box">🥤</div>
            <div class="menu-info">
                <div class="menu-name">Es Teh Manis</div>
                <div class="menu-desc">Teh seduh asli, manis pas, dingin menyegarkan</div>
                <div class="menu-foot">
                    <div class="menu-price">Rp 6.000</div>
                    <button class="add-btn" onclick="event.stopPropagation()">+</button>
                </div>
            </div>
        </div>
        <div class="menu-card" onclick="window.location.href='/admin/orders/create'">
            <div class="stamp-badge"><span class="sb-icon">🍊</span><span class="sb-text">Mantap</span></div>
            <div class="menu-emoji-box">🍊</div>
            <div class="menu-info">
                <div class="menu-name">Es Jeruk Peras</div>
                <div class="menu-desc">Diperas langsung dari jeruk segar, tanpa perasa tambahan</div>
                <div class="menu-foot">
                    <div class="menu-price">Rp 8.000</div>
                    <button class="add-btn" onclick="event.stopPropagation()">+</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PROMO BANNER -->
<div class="promo-section">
    <div class="promo-band">
        <div class="promo-left">
            <div class="promo-tag">🎟️ KUPON PERTAMA</div>
            <h3>Pesan Pertama? Gratis Es Teh!</h3>
            <p>Order pertama kamu dapat bonus Es Teh Manis gratis. Jangan sampai kehabisan!</p>
        </div>
        <div class="promo-emoji">🎁</div>
        <button class="promo-btn" onclick="window.location.href='/admin/orders/create'">
            Klaim Sekarang →
        </button>
    </div>
</div>

<!-- TESTIMONIALS -->
<section class="section testi-section" id="testi">
    <div class="eyebrow">Testimoni</div>
    <div class="sec-title">Kata Mereka yang<br><em>Sudah Cobain</em></div>
    <div class="testi-grid">
        <div class="testi-card">
            <div class="testi-stars">★★★★★</div>
            <div class="testi-text">"Nasi goreng kampoengnya beneran kayak masakan rumah. Sehari bisa pesan dua kali, nggak bosen-bosen."</div>
            <div class="testi-author">
                <div class="t-avatar">RN</div>
                <div>
                    <div class="t-name">Rizky Nugroho</div>
                    <div class="t-loc">Jakarta Selatan</div>
                </div>
            </div>
        </div>
        <div class="testi-card">
            <div class="testi-stars">★★★★★</div>
            <div class="testi-text">"Sate ayamnya dibakar pas, bumbu kacangnya kental dan gurih. Pesannya juga gampang banget."</div>
            <div class="testi-author">
                <div class="t-avatar">SA</div>
                <div>
                    <div class="t-name">Sari Andriani</div>
                    <div class="t-loc">Depok, Jawa Barat</div>
                </div>
            </div>
        </div>
        <div class="testi-card">
            <div class="testi-stars">★★★★★</div>
            <div class="testi-text">"Nasi kuningnya mirip banget sama buatan ibu saya dulu. Sudah rekomendasiin ke semua tetangga."</div>
            <div class="testi-author">
                <div class="t-avatar">BW</div>
                <div>
                    <div class="t-name">Budi Wijaya</div>
                    <div class="t-loc">Bekasi</div>
                </div>
            </div>
        </div>
        <div class="testi-card">
            <div class="testi-stars">★★★★★</div>
            <div class="testi-text">"Ayam goreng lengkuasnya wangi banget, renyah sampai tulang. Es jeruknya juga seger banget pas siang hari."</div>
            <div class="testi-author">
                <div class="t-avatar">DN</div>
                <div>
                    <div class="t-name">Dinda Nuraini</div>
                    <div class="t-loc">Bogor</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="cta-inner">
        <div class="cta-food">
            <span class="bounce" style="animation-delay:.0s">🍛</span>
            <span class="bounce" style="animation-delay:.2s">🍢</span>
            <span class="bounce" style="animation-delay:.4s">🍗</span>
            <span class="bounce" style="animation-delay:.6s">🍚</span>
            <span class="bounce" style="animation-delay:.8s">🍊</span>
        </div>
        <h2>Perut Udah Bunyi? 👀</h2>
        <p>Jangan tunggu makin lapar. Pesan sekarang, masakan rumah siap dalam hitungan menit!</p>
        <button class="cta-btn" onclick="window.location.href='/admin/orders/create'">
            🛒 Yuk, Pesan Sekarang!
        </button>
        <div class="cta-note">✓ Tanpa daftar dulu &nbsp;·&nbsp; ✓ Pembayaran aman &nbsp;·&nbsp; ✓ Proses cepat</div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-logo"><span class="logo-stamp" style="width:32px;height:32px;font-size:14px;">🍛</span> Waroeng Djadoel</div>
    <div class="footer-links">
        <a href="#how">Cara Pesan</a>
        <a href="#menu">Menu</a>
        <a href="#testi">Testimoni</a>
        <a href="/admin">Admin</a>
    </div>
    <div class="footer-copy">© 2026 Waroeng Djadoel — Resep Lawas, Selera Kekinian.</div>
</footer>

</body>
</html>