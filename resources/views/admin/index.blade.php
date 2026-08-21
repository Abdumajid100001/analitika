<!DOCTYPE html>
<html lang="ru" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Кабинет администратора — kitob.tj</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/golos-text@latest/cyrillic-400-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/golos-text@latest/cyrillic-500-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/golos-text@latest/cyrillic-600-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/golos-text@latest/cyrillic-700-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/golos-text@latest/cyrillic-800-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/unbounded@latest/cyrillic-500-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/unbounded@latest/cyrillic-600-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/unbounded@latest/cyrillic-700-normal.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<style>
:root {
--fb: 'Golos Text',system-ui,sans-serif;
--fd: 'Unbounded',var(--fb);
--bg: #F1F0E9;
--tint: rgba(14,110,92,.07);
--dot: rgba(20,31,27,.045);
--surface: #FFFFFF;
--surface2: #F7F6F0;
--surface3: #EFEDE4;
--ink: #13201B;
--ink2: #4B5852;
--ink3: #7E8C84;
--line: #DDD9CE;
--line2: #E9E6DC;
--green: #0B5A4C;
--green2: #0E6E5C;
--green-ink: #073B32;
--green-soft: rgba(14,110,92,.10);
--gold: #BD881C;
--gold2: #D9A62E;
--gold-soft: rgba(217,166,46,.14);
--red: #B23A32;
--red-soft: rgba(178,58,50,.10);
--ok: #2F7D4E;
--ok-soft: rgba(47,125,78,.12);
--warn: #A9761A;
--warn-soft: rgba(169,118,26,.12);
--shadow: 0 1px 2px rgba(20,31,27,.05),0 10px 28px -16px rgba(20,31,27,.18);
--shadow-sm: 0 1px 2px rgba(20,31,27,.06);
--side: #0A2A23;
--side2: #0D352C;
--side-line: rgba(255,255,255,.07);
--side-ink: #CDDDD4;
--side-dim: #7E9A8F;
--side-active: rgba(217,166,46,.14);
--r: 13px;
--r-sm: 9px;
}
[data-theme="dark"] {
--bg: #0B1310;
--tint: rgba(64,190,160,.06);
--dot: rgba(231,238,233,.035);
--surface: #121C18;
--surface2: #16221D;
--surface3: #1B2823;
--ink: #E8EEE9;
--ink2: #AAB8B0;
--ink3: #76857D;
--line: #24332D;
--line2: #1C2823;
--green: #2FA98C;
--green2: #3BC0A0;
--green-soft: rgba(59,192,160,.13);
--gold: #E2B14A;
--gold2: #EAC264;
--gold-soft: rgba(226,177,74,.14);
--red: #E07A6F;
--red-soft: rgba(224,122,111,.13);
--ok: #5CC08A;
--ok-soft: rgba(92,192,138,.13);
--warn: #E2B14A;
--warn-soft: rgba(226,177,74,.13);
--shadow: 0 1px 2px rgba(0,0,0,.4),0 14px 34px -18px rgba(0,0,0,.6);
--shadow-sm: 0 1px 2px rgba(0,0,0,.4);
}
* { box-sizing: border-box; margin: 0; padding: 0 }
html, body { height: 100% }
body { font-family: var(--fb); color: var(--ink); background: var(--bg); background-image: radial-gradient(1100px 460px at 88% -8%,var(--tint),transparent 60%); -webkit-font-smoothing: antialiased; font-size: 14px; line-height: 1.5 }
a { color: inherit; text-decoration: none }
button { font-family: inherit; cursor: pointer; border: 0; background: none; color: inherit }
input, select, textarea { font-family: inherit; font-size: 13px; color: var(--ink) }
::-webkit-scrollbar { width: 10px; height: 10px }
::-webkit-scrollbar-thumb { background: var(--line); border-radius: 8px; border: 2px solid transparent; background-clip: padding-box }
::-webkit-scrollbar-thumb:hover { background: var(--ink3); background-clip: padding-box }
:focus-visible { outline: 2px solid var(--gold2); outline-offset: 2px; border-radius: 4px }
.app { display: flex; min-height: 100vh }

/* SIDEBAR */
.sidebar { width: 252px; flex: 0 0 252px; background: var(--side); color: var(--side-ink); display: flex; flex-direction: column; position: sticky; top: 0; height: 100vh; z-index: 60; transition: transform .3s cubic-bezier(.2,.7,.3,1) }
.s-logo { display: flex; gap: 11px; align-items: center; padding: 18px 18px 16px; border-bottom: 1px solid var(--side-line) }
.s-logo img { width: 40px; height: 40px; border-radius: 10px; background: #fff; padding: 3px; box-shadow: 0 4px 12px rgba(0,0,0,.3) }
.s-logo b { font-family: var(--fd); font-weight: 700; font-size: 15px; letter-spacing: .02em; color: #fff; display: block; line-height: 1.1 }
.s-nav { flex: 1; overflow-y: auto; padding: 14px 12px }
.s-badge { margin-left: auto; min-width: 20px; height: 19px; padding: 0 6px; border-radius: 10px; background: var(--gold2); color: #2A1E05; font-size: 11px; font-weight: 700; display: inline-grid; place-items: center; }
.s-item.active .s-badge { background: var(--gold2); }
.s-group { font-size: 10px; letter-spacing: .16em; text-transform: uppercase; color: var(--side-dim); padding: 14px 12px 6px; font-weight: 600 }
.s-item { display: flex; align-items: center; gap: 11px; padding: 9px 12px; border-radius: var(--r-sm); color: var(--side-ink); font-size: 13.5px; font-weight: 500; position: relative; margin: 1px 0; transition: background .15s,color .15s; cursor: pointer; }
.s-item svg { width: 18px; height: 18px; flex: 0 0 18px; stroke: currentColor; fill: none; stroke-width: 1.8; opacity: .85 }
.s-item:hover { background: rgba(255,255,255,.06); color: #fff }
.s-item.active { background: var(--side-active); color: var(--gold2) }
.s-item.active svg { opacity: 1 }
.s-item.active::before { content: ""; position: absolute; left: -12px; top: 8px; bottom: 8px; width: 3px; border-radius: 0 3px 3px 0; background: var(--gold2) }
.s-user { border-top: 1px solid var(--side-line); padding: 13px 14px; display: flex; align-items: center; gap: 11px }
.s-user .ava { width: 38px; height: 38px; border-radius: 10px; background: linear-gradient(135deg,var(--gold2),var(--gold)); color: #1a1206; display: grid; place-items: center; font-weight: 700; font-size: 13px; flex: 0 0 38px }
.s-user .nm { font-size: 13px; font-weight: 600; color: #fff; line-height: 1.2 }
.s-user .rl { font-size: 10.5px; color: var(--side-dim) }
.s-user .out { margin-left: auto; width: 32px; height: 32px; border-radius: 8px; display: grid; place-items: center; color: var(--side-dim); transition: .15s }
.s-user .out:hover { background: rgba(255,255,255,.08); color: #fff }
.s-user .out svg { width: 17px; height: 17px; stroke: currentColor; fill: none; stroke-width: 1.8 }

/* MAIN */
.main { flex: 1; min-width: 0; display: flex; flex-direction: column }
.topbar { position: sticky; top: 0; z-index: 40; background: color-mix(in srgb,var(--surface) 88%,transparent); backdrop-filter: blur(10px); border-bottom: 1px solid var(--line); padding: 0 24px; height: 66px; display: flex; align-items: center; gap: 14px }
.burger { display: none; width: 40px; height: 40px; border-radius: 10px; place-items: center }
.burger svg { width: 20px; height: 20px; stroke: var(--ink); fill: none; stroke-width: 1.9 }
.t-title { min-width: 0 }
.t-title .cr { font-size: 11px; color: var(--ink3); letter-spacing: .04em }
.t-title h1 { font-family: var(--fd); font-weight: 600; font-size: 18px; letter-spacing: -.01em; line-height: 1.15; margin-top: 1px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis }
.t-right { margin-left: auto; display: flex; align-items: center; gap: 8px }
.t-search { position: relative }
.t-search svg { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; stroke: var(--ink3); fill: none; stroke-width: 1.8 }
.t-search input { width: 248px; background: var(--surface2); border: 1px solid var(--line2); border-radius: 10px; padding: 9px 12px 9px 34px; transition: .18s }
.t-search input:focus { border-color: var(--green2); background: var(--surface); width: 280px }
.icon-btn { width: 40px; height: 40px; border-radius: 10px; display: grid; place-items: center; color: var(--ink2); transition: .15s; position: relative }
.icon-btn:hover { background: var(--surface2); color: var(--ink) }
.icon-btn svg { width: 19px; height: 19px; stroke: currentColor; fill: none; stroke-width: 1.8 }
.icon-btn .moon { display: none }
[data-theme="dark"] .icon-btn .sun { display: none }
[data-theme="dark"] .icon-btn .moon { display: block }

/* User Dropdown */
.user-wrap { position: relative; }
.user-btn { display: flex; align-items: center; gap: 9px; padding: 5px 9px 5px 5px; border-radius: 11px; transition: .15s; cursor: pointer; }
.user-btn:hover { background: var(--surface2) }
.user-btn .ava { width: 32px; height: 32px; border-radius: 9px; background: linear-gradient(135deg,var(--green2),var(--green)); color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 12px }
.drop { position: absolute; right: 0; top: calc(100% + 9px); background: var(--surface); border: 1px solid var(--line); border-radius: 12px; box-shadow: var(--shadow); min-width: 280px; padding: 6px; opacity: 0; visibility: hidden; transform: translateY(-6px); transition: .18s; z-index: 70 }
.drop.open { opacity: 1; visibility: visible; transform: none }
.drop-item { display: flex; align-items: center; gap: 11px; padding: 9px 11px; border-radius: 9px; font-size: 13px; transition: .12s; cursor: pointer; color: var(--ink); }
.drop-item:hover { background: var(--surface2) }
.drop-sep { height: 1px; background: var(--line2); margin: 5px 6px }

.content { flex: 1; padding: 24px; max-width: 1480px; width: 100%; margin: 0 auto; background-image: radial-gradient(var(--dot) 1px,transparent 1px); background-size: 24px 24px }

/* PAGES LOGIC */
.page { display: none; animation: fadeIn 0.3s ease; }
.page.active { display: block; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

.rv { opacity: 0; transform: translateY(12px) }
.rv.in { opacity: 1; transform: none; transition: opacity .5s cubic-bezier(.2,.7,.3,1),transform .5s cubic-bezier(.2,.7,.3,1) }

/* Cards & Tables */
.card { background: var(--surface); border: 1px solid var(--line); border-radius: var(--r); box-shadow: var(--shadow-sm); overflow: hidden }
.card-h { display: flex; align-items: center; gap: 12px; padding: 16px 18px; border-bottom: 1px solid var(--line2) }
.card-h .ch-ic { width: 34px; height: 34px; border-radius: 9px; background: var(--green-soft); display: grid; place-items: center; flex: 0 0 34px }
.card-h .ch-ic svg { width: 17px; height: 17px; stroke: var(--green2); fill: none; stroke-width: 1.8 }
.card-h .ch-t { font-size: 14px; font-weight: 700; line-height: 1.2 }
.card-h .ch-s { font-size: 11.5px; color: var(--ink3); margin-top: 1px }
.card-h .ch-act { margin-left: auto; display: flex; gap: 7px; align-items: center }
.card-b { padding: 18px }
.count-pill { display: inline-grid; place-items: center; min-width: 24px; height: 21px; padding: 0 8px; margin-left: 7px;
    border-radius: 11px; background: var(--green-soft); color: var(--green2); font-size: 11.5px; font-weight: 700 }

/* Сегментированный переключатель языка */
.seg { display: inline-flex; gap: 3px; padding: 3px; margin: 0 0 18px; border: 1px solid var(--line); border-radius: 11px;
    background: var(--surface2); flex-wrap: wrap }
.seg a { padding: 7px 15px; border-radius: 8px; font-size: 13px; font-weight: 600; color: var(--ink2); transition: .15s; white-space: nowrap }
.seg a:hover { background: var(--surface); color: var(--ink) }
.seg a.on { background: var(--surface); color: var(--green2); box-shadow: var(--shadow-sm) }

/* Таблица каталога */
.books-table { font-size: 13px }
.books-table thead th { position: sticky; top: 0; z-index: 2; background: var(--surface2);
    font-size: 10.5px; letter-spacing: .05em; text-transform: uppercase; color: var(--ink3); font-weight: 700;
    padding: 10px 12px; border-bottom: 1px solid var(--line) }
.books-table td { padding: 5px 12px; border-bottom: 1px solid var(--line2); vertical-align: middle }
.books-table tbody tr:hover td { background: var(--surface2) }
.books-table tbody tr:last-child td { border-bottom: 0 }
.books-table .rn { width: 54px; text-align: center; color: var(--ink3); font-variant-numeric: tabular-nums }
.row-acts { display: flex; gap: 4px; justify-content: center }
.books-scroll { max-height: 62vh; overflow: auto }

/* Поиск по каталогу */
.tfind { position: relative; margin-left: auto; }
.tfind input { width: 230px; padding: 8px 11px 8px 32px; border: 1px solid var(--line); border-radius: var(--r-sm);
    background: var(--surface); color: var(--ink); font-size: 13px }
.tfind input:focus { outline: none; border-color: var(--green2); box-shadow: 0 0 0 3px var(--green-soft) }
.tfind svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 15px; height: 15px;
    stroke: var(--ink3); fill: none; stroke-width: 2; pointer-events: none }

.btn { display: inline-flex; align-items: center; gap: 7px; padding: 9px 14px; border-radius: 10px; font-size: 13px; font-weight: 600; transition: .15s; white-space: nowrap; border: 1px solid transparent }
.btn svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 1.9 }
.btn-primary { background: var(--green2); color: #fff; box-shadow: 0 6px 16px -8px var(--green) }
.btn-gold { background: var(--gold2); color: #1a1206; }
.btn-ghost { background: var(--surface2); color: var(--ink); border-color: var(--line2) }
.tabs { display: flex; gap: 7px; flex-wrap: wrap }
.tab { padding: 7px 13px; border-radius: 9px; font-size: 12.5px; font-weight: 600; color: var(--ink2); background: var(--surface2); border: 1px solid var(--line2); transition: .14s; cursor: pointer; }
.tab.active { background: var(--green2); color: #fff; border-color: var(--green2) }
.twrap { overflow-x: auto }
table { width: 100%; border-collapse: collapse; font-size: 13px }
thead th { text-align: left; font-size: 10.5px; letter-spacing: .08em; text-transform: uppercase; color: var(--ink3); font-weight: 600; padding: 11px 16px; border-bottom: 1px solid var(--line); background: var(--surface2); white-space: nowrap; }
tbody td { padding: 12px 16px; border-bottom: 1px solid var(--line2); vertical-align: middle }
tbody tr:hover { background: var(--surface2) }
.cell-ava { display: flex; align-items: center; gap: 11px }
.cell-ava .av { width: 34px; height: 34px; border-radius: 9px; display: grid; place-items: center; font-weight: 700; font-size: 12px; flex: 0 0 34px; background: var(--green-soft); color: var(--green2) }
.badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.badge::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor }
.b-ok { background: var(--ok-soft); color: var(--ok) }
.b-warn { background: var(--warn-soft); color: var(--warn) }
.b-red { background: var(--red-soft); color: var(--red) }
.b-gold { background: var(--gold-soft); color: var(--gold) }
.b-neu { background: var(--surface3); color: var(--ink2) }
.tag { display: inline-block; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; background: var(--surface3); color: var(--ink2) }
.ib { width: 30px; height: 30px; border-radius: 8px; display: inline-grid; place-items: center; color: var(--ink2); transition: .14s; cursor: pointer; }
.ib:hover { background: var(--surface2); color: var(--ink) }
.ib svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 1.8 }
.phead { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 18px; flex-wrap: wrap }
.phead h2 { font-family: var(--fd); font-weight: 600; font-size: 21px; }
.phead p { color: var(--ink3); font-size: 13px; margin-top: 4px; }
.empty { padding: 40px; text-align: center; color: var(--ink3) }

/* Forms Tabs */
.forms-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin: 0 0 20px; border-bottom: 1px solid var(--line); padding-bottom: 10px; }

/* ===== СТИЛИ ДЛЯ АНКЕТЫ (ADMIN VIEW) ===== */
.onboarding-table { width: 100%; border-collapse: collapse; margin-top: 10px; }

/* ── Формы внутри панели ── */
.fgrid { display: grid; gap: 12px; align-items: end; }
.fld { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
.fld > span { font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: var(--ink3); }
.fld input, .fld select { width: 100%; padding: 9px 11px; border: 1px solid var(--line); border-radius: var(--r-sm); background: var(--surface); color: var(--ink); transition: border-color .15s, box-shadow .15s; }
.fld input:focus, .fld select:focus { outline: none; border-color: var(--green2); box-shadow: 0 0 0 3px var(--green-soft); }
.fld input:disabled { background: var(--surface2); color: var(--ink3); }
.fld-check { flex-direction: row; align-items: center; gap: 8px; padding-bottom: 10px; font-size: 13px; color: var(--ink2); cursor: pointer; }
.fld-check input { width: auto; }
.note { padding: 22px; margin: 0; color: var(--ink3); }
.cell-in { width: 100%; padding: 6px 8px; border: 1px solid transparent; border-radius: 6px; background: transparent; color: var(--ink); font-size: 13px; transition: border-color .15s, background .15s; }
.cell-in:hover { border-color: var(--line); background: var(--surface); }
.cell-in:focus { outline: none; border-color: var(--green2); background: var(--surface); box-shadow: 0 0 0 3px var(--green-soft); }
.books-table td { vertical-align: middle; }

.flash { padding: 12px 16px; margin-bottom: 14px; border-radius: var(--r-sm); border-left: 3px solid var(--ok); background: var(--ok-soft); color: var(--ink2); }

/* ── Чипы форм (таблица школ) ── */
.fchip { display: inline-flex; align-items: center; border: 1px solid var(--line); border-radius: 7px; overflow: hidden; background: var(--surface); }
.fchip a { padding: 4px 9px; font-size: 11px; color: var(--ink2); transition: background .15s; }
.fchip a:hover { background: var(--surface2); }
.fchip a.pdf { color: var(--red); font-weight: 700; border-left: 1px solid var(--line); }
.fchips { display: flex; flex-wrap: wrap; gap: 6px; }

/* ── Отправленные формы ── */
.sub-user { padding: 14px 18px; border-top: 1px solid var(--line2); }
.sub-user-h { font-weight: 600; color: var(--ink2); margin-bottom: 10px; }
.sub-user-h em { font-style: normal; font-weight: 400; font-size: 12px; color: var(--ink3); }
.sub-grid { display: flex; flex-wrap: wrap; gap: 10px; }
.sub-item { min-width: 215px; padding: 11px 13px; border: 1px solid var(--line); border-radius: var(--r-sm); background: var(--surface); transition: border-color .15s, box-shadow .15s; }
.sub-item:hover { border-color: var(--line); box-shadow: var(--shadow-sm); }
.sub-item.is-sent { border-left: 3px solid var(--ok); }
.sub-item .nm { font-size: 12.5px; font-weight: 600; color: var(--ink2); }
.sub-item .st { display: flex; align-items: center; gap: 7px; margin: 6px 0 8px; font-size: 11px; color: var(--ink3); }
.sub-act { display: flex; gap: 10px; font-size: 11px; }
.sub-act a { color: var(--ink2); }
.sub-act a:hover { color: var(--green2); }
.sub-act a.pdf { color: var(--red); font-weight: 700; }


.onboarding-table th, .onboarding-table td { border: 1px solid var(--line2); padding: 10px 12px; text-align: left; vertical-align: middle; }
.onboarding-table th { background: var(--surface2); font-weight: 600; color: var(--ink2); font-size: 12px; }
.onboarding-table td:first-child { width: 50px; text-align: center; font-weight: bold; color: var(--ink3); }
.onboarding-table input, .onboarding-table select, .onboarding-table textarea { 
    width: 100%; padding: 8px 10px; border: 1px solid var(--line); border-radius: 6px; 
    font-family: inherit; font-size: 13px; background: var(--surface); color: var(--ink);
}
.onboarding-table input:focus, .onboarding-table select:focus, .onboarding-table textarea:focus {
    border-color: var(--green2); outline: none;
}
.info-b { display: flex; gap: 10px; align-items: flex-start; padding: 12px; background: var(--surface2); border-radius: 8px; font-size: 13px; color: var(--ink2); margin-bottom: 15px; border-left: 3px solid var(--gold2); }
.info-b svg { width: 18px; height: 18px; stroke: var(--gold); fill: none; stroke-width: 2; flex-shrink: 0; margin-top: 2px; }

/* Литература Table Styles */
.lit-head { margin: 0 0 0; padding: 14px 18px; background: linear-gradient(180deg,#fbf9f2,#fffdf8); border: 1px solid var(--line); border-radius: 12px 12px 0 0; border-bottom: none; }
.lit-head h3 { margin: 0 0 4px; font-size: 14px; font-weight: 800; color: var(--ink); line-height: 1.45; }
.lit-head p { margin: 0; font-size: 12px; color: var(--ink3); }
.lit-shell { background: #fff; border: 1px solid var(--line); border-radius: 0 0 12px 12px; overflow: auto; max-height: 72vh; box-shadow: 0 1px 3px rgba(38,51,44,.06); }
table.lit-table { border-collapse: separate; border-spacing: 0; min-width: max-content; font-size: 12px; width: 100%; }
.lit-table th, .lit-table td { border-right: 1px solid #e6e0d0; border-bottom: 1px solid #e6e0d0; padding: 6px 8px; text-align: center; vertical-align: middle; color: var(--ink); background: #fff; white-space: nowrap; }
.lit-table thead th { position: sticky; top: 0; z-index: 3; background: #f6f3ec; border-bottom: 2px solid var(--line); font-size: 10.5px; font-weight: 800; text-transform: uppercase; color: var(--ink3); padding: 9px 8px; }
.lit-table thead th.sch { background: #ffec7a; color: #5c4b00; font-size: 12.5px; font-weight: 800; min-width: 46px; }
.lit-table tbody td.st { font-weight: 700; color: var(--green2); }
.lit-table tr.tot td { background: #e7e2d5; font-weight: 800; color: var(--ink); border-top: 1px solid var(--line); }

/* Омор Table Styles */
.omor-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.omor-table th, .omor-table td { border: 1px solid var(--line); padding: 8px; text-align: center; }
.omor-table th { background: var(--surface2); font-weight: 600; }
.omor-input { width: 100%; padding: 4px; border: 1px solid transparent; background: transparent; text-align: center; font-family: inherit; }
.omor-input:focus { border-color: var(--green2); background: #fff; outline: none; border-radius: 4px; }

@media(max-width:1080px) {
.sidebar { position: fixed; left: 0; top: 0; transform: translateX(-100%); box-shadow: 0 0 40px rgba(0,0,0,.4) }
.app.side-open .sidebar { transform: none }
.burger { display: grid }
}
</style>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
<defs>
<symbol id="i-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" /></symbol>
<symbol id="i-school" viewBox="0 0 24 24"><path d="M22 10 12 5 2 10l10 5 10-5Z" /><path d="M6 12v5c0 1 2.5 2.5 6 2.5s6-1.5 6-2.5v-5" /></symbol>
<symbol id="i-file" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" /><path d="M14 2v6h6M8 13h8M8 17h8M8 9h2" /></symbol>
<symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" /><path d="m21 21-4.3-4.3" /></symbol>
<symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" /><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" /></symbol>
<symbol id="i-moon" viewBox="0 0 24 24"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" /></symbol>
<symbol id="i-out" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" /></symbol>
<symbol id="i-menu" viewBox="0 0 24 24"><path d="M3 12h18M3 6h18M3 18h18" /></symbol>
<symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5" /></symbol>
<symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12" /></symbol>
<symbol id="i-ban" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="m5.6 5.6 12.8 12.8" /></symbol>
<symbol id="i-trash" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6M10 11v6M14 11v6" /></symbol>
<symbol id="i-down" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3" /></symbol>
<symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" /></symbol>
<symbol id="i-book" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" /><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" /></symbol>
<symbol id="i-alert" viewBox="0 0 24 24"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" /><path d="M12 9v4M12 17h.01" /></symbol>
</defs>
</svg>

<div class="app" id="app">
<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
<div class="s-logo">
<img src="https://image.qwenlm.ai/public_source/0401ab40-3ae9-4a89-b9d3-626c47ee9289/13b06f11c-a14d-4dfd-8140-c96c17279a14.png" alt="Logo">
<div><b>kitob.tj</b></div>
</div>
@php
    $pendingCount = $dashboardData['stats']['pending'] ?? 0;
    $sentCount = collect($schoolCards ?? [])->sum(fn ($c) => collect($c['users'])->sum(
        fn ($u) => collect($u['forms'])->where('submitted', true)->count()
    ));
@endphp
<nav class="s-nav">
<div class="s-group">Управление</div>
<a class="s-item active" data-nav="users"><svg><use href="#i-users" /></svg>Пользователи
    @if ($pendingCount)<span class="s-badge">{{ $pendingCount }}</span>@endif
</a>
<a class="s-item" data-nav="schools"><svg><use href="#i-school" /></svg>Школы</a>

<div class="s-group">Формы</div>
<a class="s-item" data-nav="submissions"><svg><use href="#i-check" /></svg>Отправленные
    @if ($sentCount)<span class="s-badge">{{ $sentCount }}</span>@endif
</a>
<a class="s-item" data-nav="fields"><svg><use href="#i-plus" /></svg>Конструктор полей</a>
<a class="s-item" data-nav="newform"><svg><use href="#i-file" /></svg>Сводный отчёт</a>

<div class="s-group">Учебники</div>
@foreach (['tajik' => 'Таджикский', 'russian' => 'Русский', 'uzbek' => 'Узбекский'] as $code => $title)
<a class="s-item {{ ($selectedLanguage ?? null) === $code ? 'active' : '' }}"
   href="{{ route('admin.textbooks.language', $code) }}#books">
<svg><use href="#i-book" /></svg>{{ $title }}
</a>
@endforeach
</nav>
<div class="s-user">
<div class="ava">{{ substr(auth()->user()->name, 0, 1) }}</div>
<div><div class="nm">{{ auth()->user()->name }}</div><div class="rl">Главный администратор</div></div>
<form action="{{ route('logout') }}" method="POST" style="display:inline;">
@csrf
<button type="submit" class="out" title="Выход"><svg><use href="#i-out" /></svg></button>
</form>
</div>
</aside>

<div class="main">
<header class="topbar">
<button class="burger" id="burger"><svg><use href="#i-menu" /></svg></button>
<div class="t-title">
<span class="cr" id="crumb">Главный администратор</span>
<h1 id="pageTitle">Пользователи</h1>
</div>
<div class="t-right">
<div class="t-search">
<svg><use href="#i-search" /></svg>
<input type="text" id="globalSearch" placeholder="Поиск по данным…">
</div>
<button class="icon-btn" id="themeBtn">
<svg class="sun"><use href="#i-sun" /></svg><svg class="moon"><use href="#i-moon" /></svg>
</button>
<div class="user-wrap">
<button class="user-btn" id="userBtn">
<div class="ava">{{ substr(auth()->user()->name, 0, 1) }}</div>
<span>Админ</span>
<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
</button>
<div class="drop" id="userDrop">
<div class="drop-item" style="flex-direction:column; align-items:flex-start; gap:4px;">
<strong>{{ auth()->user()->name }}</strong>
<span style="font-size:11px; color:var(--ink3)">{{ auth()->user()->email }}</span>
</div>
<div class="drop-sep"></div>
<a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="drop-item" style="color:var(--red)">
<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
Выйти
</a>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
</div>
</div>
</div>
</header>

<main class="content">

<!-- ============ PAGE: USERS ============ -->
<section class="page active" id="page-users" data-title="Пользователи" data-crumb="Главный администратор · Управление">
<div class="phead rv">
<div>
<h2>Управление пользователями</h2>
<p>Список всех зарегистрированных библиотекарей и администраторов.</p>
</div>
<div class="ph-act">
<button class="btn btn-ghost"><svg><use href="#i-down" /></svg>Экспорт</button>
</div>
</div>
<div class="card rv">
<div class="card-h">
<div class="tabs" id="usersTabs">
<button class="tab active" data-tab="all">Все</button>
<button class="tab" data-tab="pending">Ожидают</button>
<button class="tab" data-tab="approved">Активные</button>
<button class="tab" data-tab="blocked">Заблокированы</button>
</div>
</div>
<div class="twrap">
<table>
<thead>
<tr>
<th>Сотрудник</th>
<th>Образовательная организация</th>
<th>Email</th>
<th>Роль</th>
<th>Статус</th>
<th class="num">Действия</th>
</tr>
</thead>
<tbody id="tbodyUsers"></tbody>
</table>
</div>
</div>
</section>

<!-- ============ PAGE: SCHOOLS ============ -->
<section class="page" id="page-schools" data-title="Школы" data-crumb="Главный администратор · Школы">
<div class="phead rv">
<div>
<h2>Управление школами</h2>
<p>Список учебных заведений.</p>
</div>
</div>
<div class="card rv">
<div class="card-h">
<div class="ch-ic"><svg><use href="#i-school"></use></svg></div>
<div>
<div class="ch-t">Школы <span id="schCount">{{ $schools->count() }}</span></div>
</div>
<div class="ch-act">

</div>
</div>
<div class="twrap">
<table>
<thead>
<tr>

<th>Название / Библиотекарь</th>
<th>Статус</th>
<th>Формы</th>
</tr>
</thead>
<tbody>
@forelse($schools as $school)
<tr>
<td>
@php $lib = $school->users->where('role', 'librarian')->first(); @endphp
<div class="cell-ava">
    <div class="av">{{ $lib ? mb_strtoupper(mb_substr($lib->name, 0, 1)) : '?' }}</div>
    <div>
        <div class="ttl">{{ $lib->name ?? 'Не назначен' }}</div>
        <div class="sub">{{ $school->name }}</div>
    </div>
</div>
</td>
<td>
@if($school->status == 'active') <span class="badge b-ok">Активна</span>
@elseif($school->status == 'review') <span class="badge b-gold">На проверке</span>
@elseif($school->status == 'blocked') <span class="badge b-red">Заблокирована</span>
@else <span class="badge b-neu">{{ $school->status }}</span>
@endif
</td>
<td>
@php
    $formKeys = [
        'anketa' => 'Анкета библиотеки',
        'omor' => 'Форма «Омор»',
        'report' => 'Отчётная форма',
        'materials' => 'Эҳтиёҷоти маводҳо',
    ];
@endphp
<div class="fchips">
@foreach ($formKeys as $formKey => $formName)
    <span class="fchip">
        <a href="{{ route('admin.form-view', [$school->id, $formKey]) }}" target="_blank"
           title="Открыть «{{ $formName }}»">{{ $formName }}</a>
        <a class="pdf" href="{{ route('admin.form-view', [$school->id, $formKey]) }}?pdf=1"
           title="Скачать «{{ $formName }}» в PDF">PDF</a>
    </span>
@endforeach
</div>
</td>
</tr>
@empty
<tr><td colspan="4" class="empty">Нет школ</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>
</section>

<!-- ============ PAGE: FORMS ============ -->

<!-- ============ PAGE: NEW FORM (Фикс номеров школ) ============ -->
<!-- ============ PAGE: NEW FORM (СВОДНАЯ С АВТОЗАПОЛНЕНИЕМ ИЗ ОТЧЁТОВ) ============ -->
<section class="page" id="page-newform" data-title="Сводный отчёт" data-crumb="Главный администратор · Формы">
    @php
        $mySchools      = $schools ?? collect();
        $schoolCount    = count($mySchools);
        $items          = $reportCatalog ?? [];
        $booksMatrix    = $booksMatrix ?? [];
        $studentsMatrix = $studentsMatrix ?? [];
        $needMatrix     = $needMatrix ?? [];
        $reportLangs    = ['tajik' => 'Тоҷикӣ', 'russian' => 'Русӣ', 'uzbek' => 'Ӯзбекӣ'];
        $reportLang     = $reportLanguageKey ?? 'tajik';
        $showRowLang    = $reportLang === 'all';
    @endphp

    <div class="phead rv">
        <div>
            <h2>Сводный отчёт</h2>
            <p>Потребность в учебной литературе по школам — по языку обучения, как в «Омор». Предметов: {{ count($items) }}.</p>
        </div>
        <div class="ph-act">
            <label class="fld" style="min-width:210px">
                <span>Язык обучения</span>
                <select onchange="location.href = this.value">
                    @foreach ($reportLangs as $code => $title)
                        <option value="{{ route('admin.textbooks.language', $code) }}#newform"
                                {{ $reportLang === $code ? 'selected' : '' }}>{{ $title }}</option>
                    @endforeach
                    <option value="{{ route('admin.textbooks.language', 'all') }}#newform"
                            {{ $showRowLang ? 'selected' : '' }}>Все книги</option>
                </select>
            </label>
        </div>
    </div>

    <div class="card rv" style="padding: 0; border: none; box-shadow: none; background: transparent;">
        <form method="POST" action="#" style="padding: 0;">
            @csrf

            <div style="overflow-x: auto; width: 100%; background: #fff; border: 1px solid #000;">
                <table class="excel-table" style="width: 100%; border-collapse: collapse; font-family: 'Times New Roman', Times, serif; font-size: 13px; color: #000;">

                    <!-- ROW 1: Заголовок + НОМЕРА ШКОЛ ИЗ БД -->
                    <tr>
                        <td colspan="4" style="border: 1px solid #000; padding: 10px; text-align: center; font-weight: bold; vertical-align: middle; height: 80px; background: #fff; min-width: 500px;">
                            Маълумот<br>
                            дар бораи эҳтиёҷот ва норасоии адабиёти таълимӣ дар маорифи ноҳияи Бобоҷон<br>
                            Ғафуров барои соли таҳсили 2026 – 2027<br>
                            (Мухлат то 01.10.2025)
                        </td>

                        @forelse($mySchools as $sch)
                            <td style="border: 1px solid #000; background: #ffff00; text-align: center; font-weight: bold; vertical-align: middle; width: 40px; min-width: 40px;">
                                {{ $sch->number ?: $sch->id }}
                            </td>
                        @empty
                            @for($i=1; $i<=14; $i++)
                                <td style="border: 1px solid #000; background: #ffff00; text-align: center; font-weight: bold; vertical-align: middle; width: 40px;">{{ $i }}</td>
                            @endfor
                        @endforelse
                    </tr>

                    <!-- ROW 2: Заголовки колонок -->
                    <tr>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold; background: #ffec7a; width: 50px; vertical-align: middle;">№ р/т</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold; width: 250px; min-width: 250px; vertical-align: middle;">Номгӯйи фанҳои таълимӣ</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold; width: 120px; min-width: 120px; vertical-align: middle;">Шумораи<br>хонандагон ба<br>ҳолати 01.11.2025<br>(нафар)</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold; width: 120px; min-width: 120px; vertical-align: middle;">Адабиёти<br>таълимӣ барои<br>соли таҳсили<br>2026 – 2027<br>(нусха)</td>

                        @for($i=0; $i < $schoolCount; $i++)
                            <td style="border: 1px solid #000; background: #fff; width: 40px; min-width: 40px;"></td>
                        @endfor
                    </tr>

                    <!-- СТРОКИ С КНИГАМИ И АВТОЗАПОЛНЕНИЕМ -->
                    @foreach($items as $index => $item)
                        @php
                            $itemId       = $item['id'] ?? 0;
                            $autoStudents = (int) round(array_sum($studentsMatrix[$itemId] ?? []));
                            $autoNeed     = (int) round(array_sum($needMatrix[$itemId] ?? []));
                        @endphp
                        <tr>
                            <td style="border: 1px solid #000; text-align: center; padding: 4px; vertical-align: middle;">{{ $index + 1 }}</td>

                            <td style="border: 1px solid #000; padding: 4px 8px; vertical-align: middle;">
                                {{ $item['t'] ?? '—' }}
                                @if ($showRowLang && !empty($item['langs']))
                                    <span style="color:#777;font-size:11px;white-space:nowrap">
                                        · {{ collect($item['langs'])->map(fn ($l) => $reportLangs[$l] ?? $l)->implode(', ') }}
                                    </span>
                                @endif
                                <input type="hidden" name="rows[{{ $index }}][item_id]" value="{{ $itemId }}">
                            </td>

                            <!-- Колонка C: ученики (сумма по всем школам из их отчётов) -->
                            <td style="border: 1px solid #000; text-align: center; padding: 2px; background: #f9f9f9; vertical-align: middle;">
                                <input type="number" name="rows[{{ $index }}][students]" value="{{ $autoStudents ?: '' }}" placeholder="0"
                                       style="width: 100%; border: none; background: transparent; text-align: center; font-family: inherit; font-size: 13px; outline: none;">
                            </td>

                            <!-- Колонка D: эҳтиёҷот (сумма по всем школам из их отчётов) -->
                            <td style="border: 1px solid #000; text-align: center; padding: 2px; background: #f9f9f9; vertical-align: middle;">
                                <input type="number" name="rows[{{ $index }}][books]" value="{{ $autoNeed ?: '' }}" placeholder="0"
                                       style="width: 100%; border: none; background: transparent; text-align: center; font-family: inherit; font-size: 13px; outline: none;">
                            </td>

                            <!-- Колонки школ: АВТОМАТИЧЕСКИ из отчёта библиотекаря -->
                            @for($s=0; $s < $schoolCount; $s++)
                                @php
                                    $currSch = $mySchools[$s];
                                    $sId = is_object($currSch) ? $currSch->id : ($currSch['id'] ?? $s);
                                    $cellVal = $booksMatrix[$itemId][$sId] ?? '';
                                    $cellVal = ($cellVal !== null && $cellVal !== '') ? (int) round((float) $cellVal) : '';
                                @endphp
                                <td style="border: 1px solid #000; text-align: center; padding: 2px; vertical-align: middle;">
                                    <input type="number" name="rows[{{ $index }}][schools][{{ $sId }}]" value="{{ $cellVal }}" placeholder="0" min="0"
                                           style="width: 100%; border: none; background: transparent; text-align: center; font-family: inherit; font-size: 13px; outline: none;"
                                           onfocus="this.style.backgroundColor='#fff'"
                                           onblur="this.style.backgroundColor='transparent'">
                                </td>
                            @endfor
                        </tr>
                    @endforeach

                    <!-- Строка ИТОГО -->
                    <tr style="background-color: #d9d9d9; font-weight: bold;">
                        <td colspan="2" style="border: 1px solid #000; padding: 4px 8px; text-align: right; vertical-align: middle;">Ҷамъ (Итого):</td>
                        <td style="border: 1px solid #000; text-align: center; vertical-align: middle;">0</td>
                        <td style="border: 1px solid #000; text-align: center; vertical-align: middle;">0</td>
                        @for($i=0; $i < $schoolCount; $i++)
                            <td style="border: 1px solid #000; text-align: center; vertical-align: middle;">0</td>
                        @endfor
                    </tr>

                </table>
            </div>

            <div style="padding: 15px 20px; border-top: 1px solid #ccc; text-align: right; background: #f5f5f5;">
                <button class="btn btn-primary" type="submit">Сохранить отчет</button>
            </div>
        </form>
    </div>
</section>

<style>
    .excel-table input::-webkit-outer-spin-button,
    .excel-table input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .excel-table input[type=number] { -moz-appearance: textfield; }
    .excel-table td, .excel-table th { box-sizing: border-box; }
    .excel-table tr { height: 30px; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const table = document.querySelector('.excel-table');
        if (!table) return;
        const schoolCount = {{ $schoolCount }};

        function calculateTotals() {
            let totalStudents = 0, totalBooks = 0;
            let schoolTotals = new Array(schoolCount).fill(0);
            const rows = table.querySelectorAll('tbody tr');
            const lastRowIndex = rows.length - 1;

            rows.forEach((row, idx) => {
                if (idx === lastRowIndex) return;
                const sIn = row.cells[2]?.querySelector('input');
                if (sIn && sIn.value) totalStudents += parseFloat(sIn.value) || 0;
                const bIn = row.cells[3]?.querySelector('input');
                if (bIn && bIn.value) totalBooks += parseFloat(bIn.value) || 0;
                for (let i = 0; i < schoolCount; i++) {
                    const schIn = row.cells[4 + i]?.querySelector('input');
                    if (schIn && schIn.value) schoolTotals[i] += parseFloat(schIn.value) || 0;
                }
            });

            const totalRow = rows[lastRowIndex];
            if (totalRow) {
                totalRow.cells[2].textContent = totalStudents;
                totalRow.cells[3].textContent = totalBooks;
                for (let i = 0; i < schoolCount; i++) totalRow.cells[4 + i].textContent = schoolTotals[i];
            }
        }
        table.addEventListener('input', calculateTotals);
        calculateTotals();
    });
</script>

<!-- ============ PAGE: КОНСТРУКТОР ПОЛЕЙ ============ -->
<section class="page" id="page-fields"
         data-title="Конструктор полей"
         data-crumb="Главный администратор · Формы">
    <div class="phead rv">
        <div>
            <h2>Конструктор полей</h2>
            <p>Добавленные поля сразу появляются в форме отчёта у библиотекарей.</p>
        </div>
    </div>

    @if (session('status'))
        <div class="card rv flash">{{ session('status') }}</div>
    @endif

    <div class="card rv" style="margin-bottom:16px">
        <div class="card-h">
            <div class="ch-ic"><svg><use href="#i-plus"/></svg></div>
            <div>
                <div class="ch-t">Новое поле</div>
                <div class="ch-s">Библиотекарь увидит его подпись и заполнит только значение.</div>
            </div>
        </div>
        <div class="card-b">
            <form method="POST" action="{{ route('admin.custom-fields.store') }}"
                  class="fgrid" style="grid-template-columns:2fr 1fr 2fr auto auto">
                @csrf
                <label class="fld">
                    <span>Название поля</span>
                    <input type="text" name="label" required maxlength="255" placeholder="Шумораи ноутбукҳо">
                </label>
                <label class="fld">
                    <span>Тип</span>
                    <select name="type" id="cfType">
                        <option value="text">Текст</option>
                        <option value="number">Число</option>
                        <option value="select">Список</option>
                        <option value="textarea">Многострочный текст</option>
                    </select>
                </label>
                <label class="fld">
                    <span>Варианты (через запятую)</span>
                    <input type="text" name="options" id="cfOptions" placeholder="ҳа, не, қисман" disabled>
                </label>
                <label class="fld fld-check">
                    <input type="checkbox" name="required" value="1"> Обязательное
                </label>
                <button type="submit" class="btn btn-primary"><svg><use href="#i-check"/></svg>Добавить</button>
            </form>
        </div>
    </div>

    @php $fields = $customFields ?? collect(); @endphp
    <div class="card rv">
        <div class="card-h">
            <div class="ch-ic"><svg><use href="#i-file"/></svg></div>
            <div>
                <div class="ch-t">Добавленные поля<span class="count-pill">{{ $fields->count() }}</span></div>
                <div class="ch-s">Библиотекарь заполняет только значение — подпись задаёте вы</div>
            </div>
        </div>
        <div class="card-b" style="padding:0">
            @if ($fields->isEmpty())
                <p class="note">Дополнительные поля пока не добавлены.</p>
            @else
                <div class="twrap">
                    <table class="onboarding-table books-table">
                        <thead>
                            <tr>
                                <th class="rn">№</th>
                                <th style="text-align:left">Название поля</th>
                                <th style="width:170px">Тип</th>
                                <th style="width:130px;text-align:center">Обязательное</th>
                                <th style="width:90px;text-align:center">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fields as $field)
                                <tr>
                                    <td class="rn">{{ $loop->iteration }}</td>
                                    <td style="font-weight:500">
                                        {{ $field->label }}
                                        @if ($field->type === 'select' && $field->options)
                                            <span style="color:var(--ink3);font-size:12px">
                                                — {{ implode(', ', (array) $field->options) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ ['text' => 'Текст', 'number' => 'Число', 'select' => 'Список', 'textarea' => 'Многострочный текст'][$field->type] ?? $field->type }}</td>
                                    <td style="text-align:center">
                                        @if ($field->required)
                                            <span class="badge b-gold">Да</span>
                                        @else
                                            <span style="color:var(--ink3)">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="row-acts">
                                            <form method="POST"
                                                  action="{{ route('admin.custom-fields.destroy', $field->id) }}"
                                                  onsubmit="return confirm('Удалить поле «{{ $field->label }}»?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="ib" title="Удалить" style="color:var(--red)">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                         stroke-width="2.2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</section>

<script>
    // Поле «Варианты» имеет смысл только для типа «Список»
    (function () {
        var type = document.getElementById('cfType');
        var options = document.getElementById('cfOptions');
        if (!type || !options) return;

        function sync() {
            options.disabled = type.value !== 'select';
            if (options.disabled) options.value = '';
        }

        type.addEventListener('change', sync);
        sync();
    })();
</script>


<!-- ============ PAGE: КНИГИ ПО ЯЗЫКАМ ============ -->
@php
    $bookLanguages = ['tajik' => 'Таджикский', 'russian' => 'Русский', 'uzbek' => 'Узбекский'];
    $activeLanguage = $selectedLanguage ?? null;
    $bookList = collect($catalogData ?? []);
    $bookTitle = $activeLanguage ? $bookLanguages[$activeLanguage] : 'все языки';
@endphp
<section class="page" id="page-books"
         data-title="Учебники"
         data-crumb="Главный администратор · Учебники">
    <div class="phead rv">
        <div>
            <h2>Учебники — {{ $bookTitle }}</h2>
            <p>Каталог учебной литературы. Изменения сразу видны библиотекарям в отчётной форме.</p>
        </div>
    </div>

    <div class="seg rv">
        <a class="{{ $activeLanguage ? '' : 'on' }}"
           href="{{ route('admin.textbooks.language', 'all') }}#books">Все книги</a>
        @foreach ($bookLanguages as $code => $title)
            <a class="{{ $activeLanguage === $code ? 'on' : '' }}"
               href="{{ route('admin.textbooks.language', $code) }}#books">{{ $title }}</a>
        @endforeach
    </div>

    @if (session('status'))
        <div class="card rv flash">{{ session('status') }}</div>
    @endif

    <div class="card rv" style="margin-bottom:16px">
        <div class="card-h">
            <div class="ch-ic"><svg><use href="#i-plus"/></svg></div>
            <div>
                <div class="ch-t">Добавить учебник</div>
                <div class="ch-s">Книга попадёт в каталог выбранного языка обучения.</div>
            </div>
        </div>
        <div class="card-b">
            <form method="POST" action="{{ route('admin.books.store') }}"
                  class="fgrid" style="grid-template-columns:minmax(0,2fr) minmax(0,1fr) minmax(0,1fr) auto">
                @csrf
                <label class="fld">
                    <span>Название</span>
                    <input type="text" name="title" required maxlength="255" placeholder="Математика с. 7">
                </label>
                <label class="fld">
                    <span>Класс</span>
                    <select name="grade">
                        @for ($g = 1; $g <= 11; $g++)
                            <option value="{{ $g }}">{{ $g }} класс</option>
                        @endfor
                        <option value="0">Учебные материалы</option>
                    </select>
                </label>
                <label class="fld">
                    <span>Язык обучения</span>
                    <select name="language" required>
                        @foreach ($bookLanguages as $code => $title)
                            <option value="{{ $code }}" {{ $activeLanguage === $code ? 'selected' : '' }}>{{ $title }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="btn btn-primary"><svg><use href="#i-check"/></svg>Добавить</button>
            </form>
        </div>
    </div>

    <div class="card rv">
        <div class="card-h">
            <div class="ch-ic"><svg><use href="#i-book"/></svg></div>
            <div>
                <div class="ch-t">Каталог<span class="count-pill" id="bookCount">{{ $bookList->count() }}</span></div>
                <div class="ch-s">Правьте прямо в таблице — галочка сохраняет строку</div>
            </div>
            <div class="ch-act">
                <div class="tfind">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.2-3.2"/></svg>
                    <input type="search" id="bookFind" placeholder="Найти учебник…" autocomplete="off">
                </div>
            </div>
        </div>
        <div class="card-b" style="padding:0">
            @if ($bookList->isEmpty())
                <p class="note">Для этого языка учебники ещё не добавлены.</p>
            @else
                <div class="twrap books-scroll">
                    <table class="onboarding-table books-table" id="booksTable">
                        <thead>
                            <tr>
                                <th class="rn">№</th>
                                <th style="text-align:left">Название</th>
                                <th style="width:160px">Класс</th>
                                <th style="width:150px">Язык обучения</th>
                                <th style="width:90px;text-align:center">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bookList as $book)
                                @php $bookId = $book['id']; @endphp
                                <tr>
                                    <td class="rn">{{ $loop->iteration }}</td>
                                    <td>
                                        <input form="book-{{ $bookId }}" name="title" value="{{ $book['t'] }}"
                                               required maxlength="255" class="cell-in">
                                    </td>
                                    <td>
                                        <select form="book-{{ $bookId }}" name="grade" class="cell-in">
                                            @for ($g = 1; $g <= 11; $g++)
                                                <option value="{{ $g }}" {{ (int) ($book['grade'] ?? 0) === $g ? 'selected' : '' }}>{{ $g }} класс</option>
                                            @endfor
                                            <option value="0" {{ (int) ($book['grade'] ?? 0) === 0 ? 'selected' : '' }}>Учебные материалы</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select form="book-{{ $bookId }}" name="language" class="cell-in" required>
                                            @foreach ($bookLanguages as $code => $title)
                                                <option value="{{ $code }}" {{ ($book['lang'] ?? '') === $code ? 'selected' : '' }}>{{ $title }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <div class="row-acts">
                                            <form id="book-{{ $bookId }}" method="POST"
                                                  action="{{ route('admin.books.update', $bookId) }}">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="ib" title="Сохранить строку" style="color:var(--ok)">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                         stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.books.destroy', $bookId) }}"
                                                  onsubmit="return confirm('Удалить учебник «{{ $book['t'] }}»?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="ib" title="Удалить" style="color:var(--red)">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                         stroke-width="2.2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</section>

<script>
    // Поиск по каталогу: фильтруем строки по названию, не перезагружая страницу
    (function () {
        var find = document.getElementById('bookFind');
        var table = document.getElementById('booksTable');
        var counter = document.getElementById('bookCount');
        if (!find || !table) return;

        var rows = Array.prototype.slice.call(table.tBodies[0].rows);

        find.addEventListener('input', function () {
            var q = find.value.trim().toLowerCase();
            var shown = 0;

            rows.forEach(function (row) {
                var input = row.cells[1].querySelector('input');
                var title = input ? input.value : '';
                var hit = !q || title.toLowerCase().indexOf(q) !== -1;
                row.hidden = !hit;
                if (hit) row.cells[0].textContent = ++shown;
            });

            if (counter) counter.textContent = shown;
        });
    })();
</script>



<!-- ============ PAGE: ОТПРАВЛЕННЫЕ ФОРМЫ ============ -->
@php
    $cards = $schoolCards ?? collect();
    $sentTotal = $cards->sum(fn ($c) => collect($c['users'])->sum(
        fn ($u) => collect($u['forms'])->where('submitted', true)->count()
    ));
@endphp
<section class="page" id="page-submissions"
         data-title="Отправленные формы"
         data-crumb="Главный администратор · Формы">
    <div class="phead rv">
        <div>
            <h2>Отправленные формы</h2>
            <p>Что библиотекари отправили администратору. Всего отправлено: {{ $sentTotal }}.</p>
        </div>
    </div>

    @forelse ($cards as $card)
        @php
            $cardForms = collect($card['users'])->sum(fn ($u) => count($u['forms']));
            $cardSent = collect($card['users'])->sum(fn ($u) => collect($u['forms'])->where('submitted', true)->count());
        @endphp
        <div class="card rv" style="margin-bottom:14px">
            <div class="card-h">
                <div class="ch-ic"><svg><use href="#i-school"/></svg></div>
                <div>
                    <div class="ch-t">{{ $card['number'] ? '№ ' . $card['number'] . ' — ' : '' }}{{ $card['name'] }}</div>
                    <div class="ch-s">Отправлено форм: {{ $cardSent }} из {{ $cardForms }}</div>
                </div>
                <div class="ch-act">
                    @if ($cardSent)
                        <span class="badge b-ok">{{ $cardSent }}</span>
                    @else
                        <span class="badge b-neu">нет отправок</span>
                    @endif
                </div>
            </div>
            <div class="card-b" style="padding:0">
                @forelse ($card['users'] as $u)
                    <div class="sub-user">
                        <div class="sub-user-h">{{ $u['name'] }} <em>· {{ $u['email'] }}</em></div>
                        <div class="sub-grid">
                            @foreach ($u['forms'] as $f)
                                <div class="sub-item {{ $f['submitted'] ? 'is-sent' : '' }}">
                                    <div class="nm">{{ $f['name'] }}</div>
                                    <div class="st">
                                        @if ($f['submitted'])
                                            <span class="badge b-ok">Отправлена</span>
                                            <span>{{ substr((string) $f['date'], 0, 16) }}</span>
                                        @else
                                            <span class="badge b-neu">Не отправлена</span>
                                        @endif
                                    </div>
                                    <div class="sub-act">
                                        <a href="{{ route('admin.form-view', [$card['id'], $f['key']]) }}" target="_blank">Открыть</a>
                                        <a class="pdf" href="{{ route('admin.form-view', [$card['id'], $f['key']]) }}?pdf=1">PDF</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="note">У школы нет библиотекарей.</p>
                @endforelse
            </div>
        </div>
    @empty
        <div class="card rv"><p class="note">Школы ещё не добавлены.</p></div>
    @endforelse
</section>

</main>
</div>
</div>

<script>
// === 1. ПОЛУЧЕНИЕ ДАННЫХ ИЗ PHP (БАЗЫ ДАННЫХ) ===
const rawUsers = @json($usersData ?? []);

const S = {
    users: rawUsers.map(u => ({
        id: u.id,
        fio: u.fio,
        school: u.school,
        city: u.city,
        email: u.email,
        role: u.role,
        status: u.status,
        date: u.date
    }))
};

let currentTab = 'all';

// === 2. ЛОГИКА НАВИГАЦИИ (САЙДБАР) ===
// Смена языка перезагружает страницу; #хеш возвращает на тот же раздел.
// Без хеша (или с неизвестным) открываем «Пользователей».
function navFromHash() {
    const name = (location.hash || '').replace('#', '');
    navTo(name && document.getElementById('page-' + name) ? name : 'users');
}

function navTo(pageName) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    const target = document.getElementById('page-' + pageName);
    if(target) {
        target.classList.add('active');
        document.getElementById('pageTitle').textContent = target.dataset.title;
        document.getElementById('crumb').textContent = target.dataset.crumb;
        target.querySelectorAll('.rv').forEach(el => {
            el.classList.remove('in');
            void el.offsetWidth;
            el.classList.add('in');
        });
    }
    document.querySelectorAll('.s-item').forEach(item => {
        // Ссылки на каталог языка подсвечивает сервер — их не трогаем
        if(!item.dataset.nav) return;
        item.classList.toggle('active', item.dataset.nav === pageName);
    });
    if(pageName === 'users') renderUsers();
}

document.querySelectorAll('.s-item').forEach(item => {
    item.addEventListener('click', (e) => {
        const page = item.dataset.nav;
        // Пункты без data-nav (например, ссылки на каталог языка) — обычные ссылки
        if(!page) return;
        e.preventDefault();
        history.replaceState(null, '', '#' + page);
        navTo(page);
    });
});

window.addEventListener('hashchange', navFromHash);

// === 3. ОТРИСОВКА ПОЛЬЗОВАТЕЛЕЙ ===
function renderUsers() {
    const tbody = document.getElementById('tbodyUsers');
    if(!tbody) return;
    let list = S.users;
    if(currentTab !== 'all') list = list.filter(u => u.status === currentTab);
    const q = (document.getElementById('globalSearch').value || '').toLowerCase();
    if(q) list = list.filter(u => (u.fio + u.school + u.email + u.city).toLowerCase().includes(q));

    if(list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="empty">Пользователи не найдены</td></tr>`;
        return;
    }

    tbody.innerHTML = list.map(u => {
        let badgeClass = 'b-neu';
        let statusText = u.status;
        if(u.status === 'approved') { badgeClass = 'b-ok'; statusText = 'Активен'; }
        if(u.status === 'pending') { badgeClass = 'b-gold'; statusText = 'Ожидает'; }
        if(u.status === 'blocked') { badgeClass = 'b-red'; statusText = 'Заблокирован'; }
        const initials = u.fio.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
        return `
        <tr>
            <td><div class="cell-ava"><div class="av">${initials}</div><div class="ttl">${u.fio}</div></div></td>
            <td><div class="ttl">${u.school}</div><div class="sub" style="font-size:11px; color:var(--ink3)">${u.city}</div></td>
            <td>${u.email}</td>
            <td><span class="tag">${u.role}</span></td>
            <td><span class="badge ${badgeClass}">${statusText}</span></td>
            <td class="num">
                <div style="display:flex; gap:5px; justify-content:flex-end;">
                    ${u.status === 'pending' ? `<button class="ib" title="Подтвердить" style="color:var(--ok)"><svg><use href="#i-check"/></svg></button>` : ''}
                    <button class="ib" title="Блокировать" style="color:var(--red)"><svg><use href="#i-ban"/></svg></button>
                </div>
            </td>
        </tr>`;
    }).join('');
}

document.querySelectorAll('#usersTabs .tab').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('#usersTabs .tab').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentTab = btn.dataset.tab;
        renderUsers();
    });
});

document.getElementById('globalSearch').addEventListener('input', () => {
    if(document.getElementById('page-users').classList.contains('active')) renderUsers();
});

// === 6. АВТОПОДСЧЕТ В ТАБЛИЦЕ ЛИТЕРАТУРЫ (Для страницы Новая форма) ===
document.addEventListener('input', function(e) {
    if (!e.target.closest('#page-newform')) return;
    
    const table = e.target.closest('table');
    if (!table) return;

    const inputs = table.querySelectorAll('tbody input[type="number"]');
    const sums = {};

    inputs.forEach(input => {
        const match = input.name.match(/schools\]\[(\d+)\]$/);
        if (match) {
            const colIndex = match[1];
            const val = parseInt(input.value) || 0;
            sums[colIndex] = (sums[colIndex] || 0) + val;
        }
    });

    const totalCells = table.querySelectorAll('.sum-cell-new');
    totalCells.forEach(cell => {
        const col = cell.dataset.col;
        cell.textContent = sums[col] || 0;
    });
});

// === 7. ПРОЧЕЕ ===
const themeBtn = document.getElementById('themeBtn');
themeBtn.addEventListener('click', () => {
    const html = document.documentElement;
    html.setAttribute('data-theme', html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
});

const userBtn = document.getElementById('userBtn');
const userDrop = document.getElementById('userDrop');
userBtn.addEventListener('click', (e) => { e.stopPropagation(); userDrop.classList.toggle('open'); });
document.addEventListener('click', () => userDrop.classList.remove('open'));
document.getElementById('burger').addEventListener('click', () => document.getElementById('app').classList.toggle('side-open'));

document.addEventListener('DOMContentLoaded', navFromHash);
</script>
</body>
</html>