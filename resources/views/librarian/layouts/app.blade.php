<!DOCTYPE html>
<html lang="ru" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Кабинет библиотекаря — kitob.tj</title>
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
:root{
--fb:'Golos Text',system-ui,sans-serif; --fd:'Unbounded',var(--fb);
--bg:#F1F0E9; --tint:rgba(14,110,92,.07); --dot:rgba(20,31,27,.045);
--surface:#FFFFFF; --surface2:#F7F6F0; --surface3:#EFEDE4;
--ink:#13201B; --ink2:#4B5852; --ink3:#7E8C84; --line:#DDD9CE; --line2:#E9E6DC;
--green:#0B5A4C; --green2:#0E6E5C; --green-soft:rgba(14,110,92,.10);
--gold:#BD881C; --gold2:#D9A62E; --gold-soft:rgba(217,166,46,.14);
--red:#B23A32; --red-soft:rgba(178,58,50,.10); --ok:#2F7D4E; --ok-soft:rgba(47,125,78,.12); --warn:#A9761A; --warn-soft:rgba(169,118,26,.12);
--shadow:0 1px 2px rgba(20,31,27,.05),0 10px 28px -16px rgba(20,31,27,.18);
--shadow-sm:0 1px 2px rgba(20,31,27,.06);
--side:#0A2A23; --side-line:rgba(255,255,255,.07); --side-ink:#CDDDD4; --side-dim:#7E9A8F; --side-active:rgba(217,166,46,.14);
--r:13px; --r-sm:9px;
}
[data-theme="dark"]{
--bg:#0B1310; --tint:rgba(64,190,160,.06); --dot:rgba(231,238,233,.035);
--surface:#121C18; --surface2:#16221D; --surface3:#1B2823;
--ink:#E8EEE9; --ink2:#AAB8B0; --ink3:#76857D; --line:#24332D; --line2:#1C2823;
--green:#2FA98C; --green2:#3BC0A0; --green-soft:rgba(59,192,160,.13);
--gold:#E2B14A; --gold2:#EAC264; --gold-soft:rgba(226,177,74,.14);
--red:#E07A6F; --red-soft:rgba(224,122,111,.13); --ok:#5CC08A; --ok-soft:rgba(92,192,138,.13); --warn:#E2B14A; --warn-soft:rgba(226,177,74,.13);
--shadow:0 1px 2px rgba(0,0,0,.4),0 14px 34px -18px rgba(0,0,0,.6);
--shadow-sm:0 1px 2px rgba(0,0,0,.4);
}
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%}
body{font-family:var(--fb);color:var(--ink);background:var(--bg);
background-image:radial-gradient(1100px 460px at 88% -8%,var(--tint),transparent 60%);
-webkit-font-smoothing:antialiased;font-size:14px;line-height:1.5}
a{color:inherit;text-decoration:none}
button{font-family:inherit;cursor:pointer;border:0;background:none;color:inherit}
input,select{font-family:inherit;font-size:13px;color:var(--ink)}
::-webkit-scrollbar{width:10px;height:10px}
::-webkit-scrollbar-thumb{background:var(--line);border-radius:8px;border:2px solid transparent;background-clip:padding-box}
:focus-visible{outline:2px solid var(--gold2);outline-offset:2px;border-radius:4px}
.app{display:flex;min-height:100vh}
/* ===== SIDEBAR ===== */
.sidebar{width:254px;flex:0 0 254px;background:var(--side);color:var(--side-ink);display:flex;flex-direction:column;
position:sticky;top:0;height:100vh;z-index:60;transition:transform .3s cubic-bezier(.2,.7,.3,1)}
.s-logo{display:flex;gap:11px;align-items:center;padding:17px 17px 15px;border-bottom:1px solid var(--side-line)}
.s-logo img{width:40px;height:40px;border-radius:10px;background:#fff;padding:3px;box-shadow:0 4px 12px rgba(0,0,0,.3)}
.s-logo b{font-family:var(--fd);font-weight:700;font-size:15px;letter-spacing:.02em;color:#fff;display:block;line-height:1.1}
.s-logo span{font-size:9.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--side-dim);display:block;margin-top:3px}
.s-school{margin:14px 13px 6px;background:rgba(255,255,255,.05);border:1px solid var(--side-line);border-left:3px solid var(--gold2);border-radius:11px;padding:11px 13px}
.s-school .l{font-size:9px;letter-spacing:.15em;text-transform:uppercase;color:var(--gold2);font-weight:700}
.s-school .v{font-size:12.5px;font-weight:600;color:#fff;margin-top:4px;line-height:1.35}
.s-school .s{font-size:10.5px;color:var(--side-dim);margin-top:3px;display:flex;align-items:center;gap:5px}
.s-school .s svg{width:11px;height:11px;stroke:currentColor;fill:none;stroke-width:2}
.s-nav{flex:1;overflow-y:auto;padding:10px 12px}
.s-group{font-size:10px;letter-spacing:.16em;text-transform:uppercase;color:var(--side-dim);padding:14px 12px 6px;font-weight:600}
.s-group:first-child{padding-top:4px}
.s-item{display:flex;align-items:center;gap:11px;padding:9px 12px;border-radius:var(--r-sm);color:var(--side-ink);
font-size:13.5px;font-weight:500;position:relative;margin:1px 0;transition:background .15s,color .15s;width:100%;text-align:left}
.s-item svg{width:18px;height:18px;flex:0 0 18px;stroke:currentColor;fill:none;stroke-width:1.8;opacity:.85}
.s-item:hover{background:rgba(255,255,255,.06);color:#fff}
.s-item.active{background:var(--side-active);color:var(--gold2)}
.s-item.active::before{content:"";position:absolute;left:-12px;top:8px;bottom:8px;width:3px;border-radius:0 3px 3px 0;background:var(--gold2)}
.s-item .pill{margin-left:auto;background:var(--red);color:#fff;font-size:10.5px;font-weight:700;min-width:19px;height:19px;
border-radius:10px;display:grid;place-items:center;padding:0 5px}
.s-item .sent-dot{margin-left:auto;width:7px;height:7px;border-radius:50%;background:var(--ok);flex:0 0 7px;box-shadow:0 0 0 3px rgba(47,125,78,.22)}
.lang-pick{display:flex;flex-direction:column;gap:5px;min-width:200px}
.lang-pick>span{font-size:10.5px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--ink3)}
.lang-pick select{padding:9px 11px;border:1px solid var(--line);border-radius:9px;background:var(--surface);color:var(--ink);font-size:13px}
.lang-pick select:focus{outline:none;border-color:var(--green);box-shadow:0 0 0 3px rgba(29,106,69,.13)}
.s-send{padding:10px 12px 4px;border-top:1px solid var(--side-line)}
.s-send-btn{display:flex;align-items:center;justify-content:center;gap:9px;width:100%;padding:10px 12px;border-radius:var(--r-sm);
background:var(--gold2);color:#2A1E05;font-size:13px;font-weight:700;transition:filter .15s,transform .1s}
.s-send-btn svg{width:16px;height:16px;stroke:currentColor;fill:none}
.s-send-btn:hover{filter:brightness(1.07)}
.s-send-btn:active{transform:translateY(1px)}
.s-send-hint{font-size:10.5px;color:var(--side-dim);text-align:center;padding:7px 0 4px}
.s-user{border-top:1px solid var(--side-line);padding:13px 14px;display:flex;align-items:center;gap:11px}
.s-user .ava{width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,var(--gold2),var(--gold));
color:#1a1206;display:grid;place-items:center;font-weight:700;font-size:13px;flex:0 0 38px}
.s-user .nm{font-size:13px;font-weight:600;color:#fff;line-height:1.2}
.s-user .rl{font-size:10.5px;color:var(--side-dim)}
.s-user .out{margin-left:auto;width:32px;height:32px;border-radius:8px;display:grid;place-items:center;color:var(--side-dim);transition:.15s}
.s-user .out:hover{background:rgba(255,255,255,.08);color:#fff}
.s-user .out svg{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:1.8}
/* ===== MAIN ===== */
.main{flex:1;min-width:0;display:flex;flex-direction:column}
.sysline{background:var(--side);color:#A9C2B8;font-size:10.5px;letter-spacing:.08em;text-transform:uppercase;
padding:6px 24px;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
.sysline b{color:var(--gold2);font-weight:600}
.sysline .dot{display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--ok);margin-right:6px;vertical-align:middle;box-shadow:0 0 0 3px rgba(92,192,138,.25)}
.topbar{position:sticky;top:0;z-index:40;background:color-mix(in srgb,var(--surface) 88%,transparent);
backdrop-filter:blur(10px);border-bottom:1px solid var(--line);padding:0 24px;height:66px;display:flex;align-items:center;gap:14px}
.burger{display:none;width:40px;height:40px;border-radius:10px;place-items:center}
.burger svg{width:20px;height:20px;stroke:var(--ink);fill:none;stroke-width:1.9}
.t-title{min-width:0}
.t-title .cr{font-size:11px;color:var(--ink3);letter-spacing:.04em}
.t-title h1{font-family:var(--fd);font-weight:600;font-size:18px;letter-spacing:-.01em;line-height:1.15;margin-top:1px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.t-right{margin-left:auto;display:flex;align-items:center;gap:8px}
.t-search{position:relative}
.t-search svg{position:absolute;left:11px;top:50%;transform:translateY(-50%);width:16px;height:16px;stroke:var(--ink3);fill:none;stroke-width:1.8}
.t-search input{width:248px;background:var(--surface2);border:1px solid var(--line2);border-radius:10px;padding:9px 12px 9px 34px;transition:.18s}
.t-search input:focus{border-color:var(--green2);background:var(--surface);width:280px}
.t-search .kbd{position:absolute;right:9px;top:50%;transform:translateY(-50%);font-size:10px;color:var(--ink3);border:1px solid var(--line);border-radius:5px;padding:1px 5px}
.icon-btn{width:40px;height:40px;border-radius:10px;display:grid;place-items:center;color:var(--ink2);transition:.15s;position:relative}
.icon-btn:hover{background:var(--surface2);color:var(--ink)}
.icon-btn:active{transform:scale(.94)}
.icon-btn svg{width:19px;height:19px;stroke:currentColor;fill:none;stroke-width:1.8}
.icon-btn .moon{display:none}
[data-theme="dark"] .icon-btn .sun{display:none}
[data-theme="dark"] .icon-btn .moon{display:block}
.bell-wrap,.user-wrap{position:relative}
.bell-wrap .bdg{position:absolute;top:6px;right:6px;min-width:16px;height:16px;border-radius:9px;background:var(--red);color:#fff;
font-size:9.5px;font-weight:700;display:grid;place-items:center;padding:0 4px;border:2px solid var(--surface)}
.bell-wrap .bdg::after{content:"";position:absolute;inset:-3px;border-radius:11px;border:2px solid var(--red);opacity:.6;animation:pulse 2s infinite}
@keyframes pulse{0%{transform:scale(.8);opacity:.7}70%{transform:scale(1.5);opacity:0}100%{opacity:0}}
.user-btn{display:flex;align-items:center;gap:9px;padding:5px 9px 5px 5px;border-radius:11px;transition:.15s}
.user-btn:hover{background:var(--surface2)}
.user-btn .ava{width:32px;height:32px;border-radius:9px;background:linear-gradient(135deg,var(--green2),var(--green));color:#fff;display:grid;place-items:center;font-weight:700;font-size:12px}
.user-btn svg{width:15px;height:15px;stroke:var(--ink3);fill:none;stroke-width:2}
.drop{position:absolute;right:0;top:calc(100% + 9px);background:var(--surface);border:1px solid var(--line);border-radius:12px;
box-shadow:var(--shadow);min-width:290px;padding:6px;opacity:0;visibility:hidden;transform:translateY(-6px);transition:.18s;z-index:70}
.drop.open{opacity:1;visibility:visible;transform:none}
.drop-h{padding:9px 11px 7px;font-size:10.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--ink3);font-weight:600}
.drop-item{display:flex;align-items:center;gap:11px;padding:9px 11px;border-radius:9px;font-size:13px;transition:.12s;width:100%;text-align:left}
.drop-item:hover{background:var(--surface2)}
.drop-item .di-ic{width:30px;height:30px;border-radius:8px;background:var(--surface2);display:grid;place-items:center;flex:0 0 30px}
.drop-item .di-ic svg{width:15px;height:15px;stroke:var(--green2);fill:none;stroke-width:1.8}
.drop-item .di-t{font-weight:600;line-height:1.25}
.drop-item .di-s{font-size:11px;color:var(--ink3)}
.drop-sep{height:1px;background:var(--line2);margin:5px 6px}
.content{flex:1;padding:24px;max-width:1440px;width:100%;margin:0 auto;
background-image:radial-gradient(var(--dot) 1px,transparent 1px);background-size:24px 24px}
.page{display:none}
.page.active{display:block}
.rv{opacity:0;transform:translateY(12px)}
.rv.in{opacity:1;transform:none;transition:opacity .5s cubic-bezier(.2,.7,.3,1),transform .5s cubic-bezier(.2,.7,.3,1)}
.grid{display:grid;gap:18px}
.cols-12{grid-template-columns:repeat(12,1fr)}
.span-4{grid-column:span 4}.span-5{grid-column:span 5}.span-7{grid-column:span 7}.span-8{grid-column:span 8}.span-12{grid-column:span 12}
.card{background:var(--surface);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow-sm);overflow:hidden}
.card-h{display:flex;align-items:center;gap:12px;padding:16px 18px;border-bottom:1px solid var(--line2);flex-wrap:wrap}
.card-h .ch-ic{width:34px;height:34px;border-radius:9px;background:var(--green-soft);display:grid;place-items:center;flex:0 0 34px}
.card-h .ch-ic svg{width:17px;height:17px;stroke:var(--green2);fill:none;stroke-width:1.8}
.card-h .ch-t{font-size:14px;font-weight:700;line-height:1.2}
.card-h .ch-s{font-size:11.5px;color:var(--ink3);margin-top:1px}
.card-h .ch-act{margin-left:auto;display:flex;gap:7px;align-items:center;flex-wrap:wrap}
.card-b{padding:18px}
/* buttons */
.btn{display:inline-flex;align-items:center;gap:7px;padding:9px 14px;border-radius:10px;font-size:13px;font-weight:600;
transition:.15s;white-space:nowrap;border:1px solid transparent}
.btn svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:1.9}
.btn:active{transform:translateY(1px)}
.btn-primary{background:var(--green2);color:#fff;box-shadow:0 6px 16px -8px var(--green)}
.btn-primary:hover{background:var(--green);transform:translateY(-1px)}
.btn-gold{background:var(--gold2);color:#1a1206;box-shadow:0 6px 16px -8px var(--gold)}
.btn-gold:hover{filter:brightness(1.05);transform:translateY(-1px)}
.btn-ghost{background:var(--surface2);color:var(--ink);border-color:var(--line2)}
.btn-ghost:hover{background:var(--surface3);border-color:var(--line)}
.btn-danger{background:var(--red);color:#fff}
.btn-danger:hover{filter:brightness(1.08)}
.btn-sm{padding:6px 10px;font-size:12px;border-radius:8px}
.btn-link{color:var(--green2);font-weight:600;font-size:12.5px;display:inline-flex;align-items:center;gap:5px;background:none}
.btn-link svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2}
.btn-link:hover{color:var(--green)}
.ib{width:32px;height:32px;border-radius:8px;display:grid;place-items:center;color:var(--ink2);transition:.14s;position:relative}
.ib:hover{background:var(--surface2);color:var(--ink)}
.ib svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:1.8}
.ib.ok:hover{background:var(--ok-soft);color:var(--ok)}
.ib.no:hover{background:var(--red-soft);color:var(--red)}
.ib.warn:hover{background:var(--warn-soft);color:var(--warn)}
.ib[data-tip]:hover::after{content:attr(data-tip);position:absolute;bottom:calc(100% + 6px);left:50%;transform:translateX(-50%);
background:var(--ink);color:var(--bg);font-size:10.5px;padding:4px 8px;border-radius:6px;white-space:nowrap;z-index:5;pointer-events:none}
.ib.rot svg{transition:transform .25s}
.ib.rot.open svg{transform:rotate(180deg)}
/* badges / tags */
.badge{display:inline-flex;align-items:center;gap:5px;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:600;line-height:1.4}
.badge::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
.b-ok{background:var(--ok-soft);color:var(--ok)}.b-warn{background:var(--warn-soft);color:var(--warn)}
.b-red{background:var(--red-soft);color:var(--red)}.b-gold{background:var(--gold-soft);color:var(--gold)}
.b-neu{background:var(--surface3);color:var(--ink2)}.b-grn{background:var(--green-soft);color:var(--green2)}
.tag{display:inline-block;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:600;background:var(--surface3);color:var(--ink2)}
/* ===== ПАСПОРТ ШКОЛЫ ===== */
.passport{position:relative;background:var(--surface);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow);
overflow:hidden;border-left:4px solid var(--gold2)}
.passport::after{content:"";position:absolute;right:-26px;bottom:-30px;width:210px;height:210px;opacity:.05;pointer-events:none;
background:url('https://image.qwenlm.ai/public_source/0401ab40-3ae9-4a89-b9d3-626c47ee9289/13b06f11c-a14d-4dfd-8140-c96c17279a14.png') center/contain no-repeat}
.pp-grid{display:grid;grid-template-columns:1.35fr .65fr;gap:0}
.pp-left{padding:22px 26px}
.pp-kick{font-size:10.5px;letter-spacing:.16em;text-transform:uppercase;color:var(--gold);font-weight:700;display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.pp-kick .chip{background:var(--ok-soft);color:var(--ok);border-radius:20px;padding:2px 9px;font-size:10px;letter-spacing:.05em;display:inline-flex;align-items:center;gap:4px}
.pp-kick .chip::before{content:"";width:5px;height:5px;border-radius:50%;background:var(--ok)}
.pp-left h2{font-family:var(--fd);font-weight:600;font-size:clamp(17px,1.9vw,22px);margin-top:9px;letter-spacing:-.01em;line-height:1.25}
.pp-meta{display:flex;gap:22px;flex-wrap:wrap;margin-top:13px}
.pp-meta div b{font-weight:800;font-size:16px;display:block;font-variant-numeric:tabular-nums}
.pp-meta div span{font-size:10.5px;letter-spacing:.07em;text-transform:uppercase;color:var(--ink3);font-weight:600}
.pp-acts{display:flex;gap:8px;flex-wrap:wrap;margin-top:18px;position:relative;z-index:1}
.pp-right{border-left:1px solid var(--line2);padding:22px 26px;background:var(--surface2);display:flex;flex-direction:column;justify-content:center}
.pp-right .pr-l{font-size:10.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--ink3);font-weight:700}
.pp-right .pr-v{font-family:var(--fd);font-weight:700;font-size:clamp(30px,3vw,40px);letter-spacing:-.02em;margin:6px 0 10px;font-variant-numeric:tabular-nums}
.pp-right .pr-v small{font-size:.5em;color:var(--ink3);font-weight:600}
.pbar{height:8px;border-radius:6px;background:var(--surface3);overflow:hidden;position:relative}
.pbar span{display:block;height:100%;border-radius:6px;width:0;transition:width 1s cubic-bezier(.2,.7,.3,1)}
.p-ok{background:var(--ok)}.p-warn{background:var(--gold2)}.p-red{background:var(--red)}
.pp-right .pr-s{font-size:11.5px;color:var(--ink3);margin-top:9px}
.pp-right .pr-s b{color:var(--red)}
/* KPI */
.kpis{display:grid;grid-template-columns:repeat(7,1fr);gap:12px;margin:18px 0}
.kpi{background:var(--surface);border:1px solid var(--line);border-radius:12px;padding:14px 15px;box-shadow:var(--shadow-sm);transition:.18s;position:relative;overflow:hidden}
.kpi:hover{transform:translateY(-3px);box-shadow:var(--shadow);border-color:var(--gold2)}
.kpi::after{content:"";position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--line)}
.kpi.grn::after{background:var(--green2)}.kpi.gld::after{background:var(--gold2)}.kpi.red::after{background:var(--red)}
.kpi .kl{font-size:9.5px;letter-spacing:.08em;text-transform:uppercase;color:var(--ink3);font-weight:700}
.kpi .kv{font-weight:800;font-size:21px;margin-top:7px;font-variant-numeric:tabular-nums;letter-spacing:-.01em}
.kpi .ks{font-size:10.5px;color:var(--ink3);margin-top:3px}
/* tables */
.twrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:13px}
thead th{text-align:left;font-size:10.5px;letter-spacing:.08em;text-transform:uppercase;color:var(--ink3);font-weight:600;
padding:11px 16px;border-bottom:1px solid var(--line);background:var(--surface2);white-space:nowrap}
tbody td{padding:12px 16px;border-bottom:1px solid var(--line2);vertical-align:middle}
tbody tr{transition:background .12s}
tbody tr:hover{background:var(--surface2)}
tbody tr:last-child td{border-bottom:0}
td.num,th.num{text-align:right;font-variant-numeric:tabular-nums}
.ttl{font-weight:600}.sub{font-size:11.5px;color:var(--ink3);margin-top:1px}
tr.hide{display:none}
.empty{padding:40px;text-align:center;color:var(--ink3)}
.row-act{display:flex;gap:3px;justify-content:flex-end}
/* condition chips */
.cchip{display:inline-block;min-width:27px;text-align:center;font-size:11px;font-weight:700;padding:2px 7px;border-radius:6px;margin:1px 3px 1px 0;font-variant-numeric:tabular-nums;cursor:default;transition:transform .12s}
.cchip:hover{transform:translateY(-2px)}
.cc-n{background:var(--green-soft);color:var(--green2)}
.cc-g{background:var(--ok-soft);color:var(--ok)}
.cc-o{background:var(--gold-soft);color:var(--gold)}
.cc-d{background:var(--warn-soft);color:var(--warn)}
.cc-w{background:var(--surface3);color:var(--ink3);text-decoration:line-through}
/* steppers */
.stp{display:inline-flex;align-items:center;border:1px solid var(--line);border-radius:9px;overflow:hidden;background:var(--surface)}
.stp button{width:29px;height:30px;font-size:15px;font-weight:700;color:var(--ink2);transition:.13s;display:grid;place-items:center;line-height:1}
.stp button:hover{background:var(--green-soft);color:var(--green2)}
.stp button:active{transform:scale(.85)}
.stp b{min-width:38px;text-align:center;font-size:13px;font-variant-numeric:tabular-nums}
.stpb{display:flex;flex-direction:column;gap:6px}
.stpl{font-size:10px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--ink3)}
.drow{display:none}
.drow.open{display:table-row}
.drow td{background:var(--surface2)!important;border-bottom:1px solid var(--line)!important}
.dgrid{display:flex;gap:20px;flex-wrap:wrap;align-items:flex-end;padding:6px 2px}
.dact{margin-left:auto;display:flex;gap:9px;align-items:flex-end;flex-wrap:wrap}
tr.expanded{background:var(--surface2)}
/* filters */
.frow{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.sel{position:relative}
.sel select{appearance:none;background:var(--surface2);border:1px solid var(--line2);border-radius:9px;padding:8px 30px 8px 12px;font-weight:500;cursor:pointer;transition:.14s}
.sel select:hover{border-color:var(--line)}
.sel select:focus{border-color:var(--green2);background:var(--surface)}
.sel::after{content:"";position:absolute;right:12px;top:50%;width:7px;height:7px;border-right:1.8px solid var(--ink3);border-bottom:1.8px solid var(--ink3);transform:translateY(-70%) rotate(45deg);pointer-events:none}
.search-in{position:relative}
.search-in svg{position:absolute;left:10px;top:50%;transform:translateY(-50%);width:15px;height:15px;stroke:var(--ink3);fill:none;stroke-width:1.8}
.search-in input{background:var(--surface2);border:1px solid var(--line2);border-radius:9px;padding:8px 12px 8px 32px;width:200px;transition:.16s}
.search-in input:focus{border-color:var(--green2);background:var(--surface);width:230px}
/* page head */
.phead{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:18px;flex-wrap:wrap}
.phead h2{font-family:var(--fd);font-weight:600;font-size:21px;letter-spacing:-.01em}
.phead p{color:var(--ink3);font-size:13px;margin-top:4px;max-width:660px}
.phead .ph-act{display:flex;gap:9px;align-items:center;flex-wrap:wrap}
.scope{display:inline-flex;align-items:center;gap:6px;background:var(--green-soft);color:var(--green2);font-size:11px;font-weight:700;
border-radius:20px;padding:4px 11px;margin-top:9px}
.scope svg{width:12px;height:12px;stroke:currentColor;fill:none;stroke-width:2.2}
/* info banner */
.info-b{display:flex;gap:13px;align-items:flex-start;background:var(--gold-soft);border:1px solid color-mix(in srgb,var(--gold2) 40%,transparent);
border-left:4px solid var(--gold2);border-radius:11px;padding:14px 16px;margin-bottom:16px;font-size:12.5px;color:var(--ink2)}
.info-b svg{width:17px;height:17px;stroke:var(--gold);fill:none;stroke-width:2;flex:0 0 17px;margin-top:1px}
.info-b b{color:var(--ink)}
/* lists */
.litem{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--line2)}
.litem:last-child{border-bottom:0}
.litem .li-mid{flex:1;min-width:0}
.litem .li-t{font-weight:600;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.litem .li-s{font-size:11.5px;color:var(--ink3);margin-top:1px}
.litem .li-act{display:flex;gap:4px;align-items:center}
/* log */
.log-i{display:flex;gap:11px;padding:11px 0;border-bottom:1px solid var(--line2);font-size:12.5px;align-items:flex-start}
.log-i:last-child{border-bottom:0}
.log-i .lt{color:var(--ink3);font-size:10.5px;white-space:nowrap;padding-top:3px;font-variant-numeric:tabular-nums;min-width:76px}
/* charts */
.chbox{position:relative;height:290px}
.chbox.tall{height:330px}
/* need summary */
.nsum{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px}
.ns{background:var(--surface);border:1px solid var(--line);border-radius:12px;padding:16px 18px;box-shadow:var(--shadow-sm);position:relative;overflow:hidden;transition:.18s}
.ns:hover{transform:translateY(-3px);box-shadow:var(--shadow)}
.ns .nl{font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--ink3);font-weight:700}
.ns .nv{font-weight:800;font-size:24px;margin-top:7px;font-variant-numeric:tabular-nums;letter-spacing:-.01em}
.ns .nsu{font-size:11px;color:var(--ink3);margin-top:3px}
.ns.hot{background:var(--side);border-color:var(--side);color:#fff}
.ns.hot .nl{color:var(--gold2)}.ns.hot .nsu{color:#8FAE9F}
/* dropzone */
.dzone{border:2px dashed var(--line);border-radius:14px;padding:36px 24px;text-align:center;transition:.2s;background:var(--surface2);cursor:pointer}
.dzone:hover,.dzone.drag{border-color:var(--green2);background:var(--green-soft)}
.dzone svg{width:38px;height:38px;stroke:var(--green2);fill:none;stroke-width:1.6;margin-bottom:11px}
.dzone h4{font-size:15px;font-weight:700}
.dzone p{font-size:12px;color:var(--ink3);margin-top:5px}
.iprog{height:8px;border-radius:6px;background:var(--surface3);overflow:hidden;margin-top:16px;display:none}
.iprog i{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--green2),var(--gold2));transition:width .12s linear}
.exrow{display:flex;align-items:center;gap:13px;padding:13px 0;border-bottom:1px solid var(--line2)}
.exrow:last-child{border-bottom:0}
.exrow .ei{width:36px;height:36px;border-radius:9px;background:var(--green-soft);display:grid;place-items:center;flex:0 0 36px}
.exrow .ei svg{width:17px;height:17px;stroke:var(--green2);fill:none;stroke-width:1.8}
.exrow .et{font-weight:600;font-size:13px}
.exrow .es{font-size:11px;color:var(--ink3)}
.exrow .btn{margin-left:auto}
/* modal */
.modal{position:fixed;inset:0;z-index:100;display:grid;place-items:center;padding:20px;opacity:0;visibility:hidden;transition:.2s}
.modal.open{opacity:1;visibility:visible}
.modal .back{position:absolute;inset:0;background:rgba(6,20,16,.55);backdrop-filter:blur(3px)}
.modal .panel{position:relative;background:var(--surface);border:1px solid var(--line);border-radius:16px;box-shadow:var(--shadow);
width:100%;max-width:540px;max-height:90vh;overflow:auto;transform:scale(.96) translateY(8px);transition:.25s cubic-bezier(.2,.7,.3,1)}
.modal.open .panel{transform:none}
.modal .panel.wide{max-width:660px}
.modal .panel.onboarding{max-width:900px}
.onboarding-table{width:100%;border-collapse:collapse;font-size:13px}
.onboarding-table th,.onboarding-table td{border:1px solid var(--line);padding:7px 9px;text-align:left;vertical-align:middle}
.onboarding-table th{background:var(--surface2);font-size:11px;color:var(--ink3)}
.onboarding-table td:first-child{width:44px;text-align:center;font-weight:700}
.onboarding-table input,.onboarding-table select{width:100%;min-width:140px;border:0;background:transparent;color:var(--ink);font:inherit;outline:0}
.omor-table{width:100%;min-width:850px;border-collapse:collapse}
.omor-table th,.omor-table td{border:1px solid var(--line);padding:7px;text-align:center}
.omor-table thead th{background:var(--surface2);font-size:11px;color:var(--ink2)}
.omor-table tbody td:first-child{font-weight:700}
.omor-table tfoot th{background:var(--gold-soft);font-weight:800}
.omor-input{width:72px;min-width:0;border:0;background:transparent;text-align:center;color:var(--ink);font:inherit;outline:0}
.m-h{display:flex;align-items:center;gap:12px;padding:18px 22px;border-bottom:1px solid var(--line2)}
.m-h h3{font-family:var(--fd);font-weight:600;font-size:17px}
.m-h .m-x{margin-left:auto}
.m-b{padding:22px}
.m-f{display:flex;justify-content:flex-end;gap:9px;padding:16px 22px;border-top:1px solid var(--line2)}
.field{display:flex;flex-direction:column;gap:6px;margin-bottom:14px}
.field label{font-size:11.5px;font-weight:600;color:var(--ink2)}
.field input,.field select{background:var(--surface2);border:1px solid var(--line2);border-radius:9px;padding:10px 12px;transition:.14s}
.field select{appearance:none;background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%237E8C84' stroke-width='2.5'><path d='M6 9l6 6 6-6'/></svg>");background-repeat:no-repeat;background-position:right 12px center;padding-right:32px}
.field input:focus,.field select:focus{border-color:var(--green2);background:var(--surface)}
.bk-info{background:var(--surface2);border:1px solid var(--line2);border-radius:11px;padding:14px 16px;margin-bottom:16px}
.bk-info .bt{font-weight:700;font-size:14px}
.bk-info .bs{font-size:12px;color:var(--ink3);margin-top:3px}
.bk-info .tags{margin-top:9px;display:flex;gap:6px;flex-wrap:wrap}
/* toasts */
#toasts{position:fixed;top:80px;right:22px;z-index:200;display:flex;flex-direction:column;gap:10px;max-width:340px}
.toast{display:flex;gap:11px;align-items:flex-start;background:var(--surface);border:1px solid var(--line);border-left:4px solid var(--green2);
border-radius:11px;padding:13px 15px;box-shadow:var(--shadow);animation:tin .35s cubic-bezier(.2,.8,.3,1)}
.toast.err{border-left-color:var(--red)}.toast.warn{border-left-color:var(--gold2)}
.toast .t-ic{width:24px;height:24px;border-radius:7px;display:grid;place-items:center;flex:0 0 24px;background:var(--green-soft)}
.toast .t-ic svg{width:14px;height:14px;stroke:var(--green2);fill:none;stroke-width:2}
.toast.err .t-ic{background:var(--red-soft)}.toast.err .t-ic svg{stroke:var(--red)}
.toast.warn .t-ic{background:var(--warn-soft)}.toast.warn .t-ic svg{stroke:var(--gold)}
.toast .t-t{font-weight:600;font-size:13px;line-height:1.3}
.toast .t-s{font-size:11.5px;color:var(--ink3);margin-top:2px}
@keyframes tin{from{opacity:0;transform:translateX(30px)}to{opacity:1;transform:none}}
.toast.out{animation:tout .3s forwards}
@keyframes tout{to{opacity:0;transform:translateX(30px)}}
#overlay{position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:55;opacity:0;visibility:hidden;transition:.25s}
#overlay.open{opacity:1;visibility:visible}
.foot{text-align:center;color:var(--ink3);font-size:11px;padding:22px;border-top:1px solid var(--line2);margin-top:8px}
.foot b{color:var(--ink2)}
@media(max-width:1280px){.span-4{grid-column:span 6}.span-5,.span-7{grid-column:span 12}.kpis{grid-template-columns:repeat(4,1fr)}.pp-grid{grid-template-columns:1fr}.pp-right{border-left:0;border-top:1px solid var(--line2)}}
@media(max-width:1080px){
.sidebar{position:fixed;left:0;top:0;transform:translateX(-100%);box-shadow:0 0 40px rgba(0,0,0,.4)}
.app.side-open .sidebar{transform:none}
.burger{display:grid}
.t-search input{width:170px}.t-search input:focus{width:200px}
}
@media(max-width:760px){
.t-search{display:none}
.content{padding:16px}
.topbar{padding:0 14px}
.sysline{padding:6px 14px}
.span-4,.span-5,.span-7,.span-8{grid-column:span 12}
.kpis{grid-template-columns:1fr 1fr}
.nsum{grid-template-columns:1fr 1fr}
.t-title h1{font-size:16px}
}
@media(max-width:460px){.kpis,.nsum{grid-template-columns:1fr}}
</style>
</head>
<body>
@if ($accessPending)
<div style="position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;padding:24px;background:rgba(8,30,24,.62);backdrop-filter:blur(3px)">
<div style="max-width:520px;padding:30px;border-radius:16px;background:#fff;color:#13201B;box-shadow:0 24px 60px rgba(0,0,0,.35);text-align:center">
<h1 style="margin:0 0 12px;font-size:23px">Заявка отправлена</h1>
<p style="margin:0;color:#4B5852;line-height:1.6">Ваш личный кабинет будет доступен после одобрения заявки администратором. Мы сообщим вам, когда доступ будет разрешён.</p>
</div>
</div>
@endif
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
<defs>
<symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></symbol>
<symbol id="i-stack" viewBox="0 0 24 24"><path d="m12 2 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 17l9 5 9-5"/></symbol>
<symbol id="i-book" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/></symbol>
<symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/></symbol>
<symbol id="i-swap" viewBox="0 0 24 24"><path d="M16 3h5v5M21 3l-7 7M8 21H3v-5M3 21l7-7"/></symbol>
<symbol id="i-chart" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 14 3-3 3 3 5-6"/></symbol>
<symbol id="i-journal" viewBox="0 0 24 24"><path d="M8 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2h-3"/><rect x="7" y="2" width="10" height="4" rx="1"/><path d="M8 11h8M8 15h5"/></symbol>
<symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></symbol>
<symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></symbol>
<symbol id="i-moon" viewBox="0 0 24 24"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></symbol>
<symbol id="i-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 0 1-3.4 0"/></symbol>
<symbol id="i-chev" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
<symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
<symbol id="i-trash" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6M10 11v6M14 11v6"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
<symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
<symbol id="i-down" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></symbol>
<symbol id="i-up" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/></symbol>
<symbol id="i-out" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></symbol>
<symbol id="i-alert" viewBox="0 0 24 24"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/></symbol>
<symbol id="i-file" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></symbol>
<symbol id="i-menu" viewBox="0 0 24 24"><path d="M3 12h18M3 6h18M3 18h18"/></symbol>
<symbol id="i-arrow" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></symbol>
<symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/></symbol>
<symbol id="i-box" viewBox="0 0 24 24"><path d="M21 8v13H3V8"/><path d="M1 3h22v5H1z"/><path d="M10 12h4"/></symbol>
<symbol id="i-edit" viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></symbol>
</defs>
</svg>
<div class="app" id="app">
<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
<div class="s-logo">
<img src="https://image.qwenlm.ai/public_source/0401ab40-3ae9-4a89-b9d3-626c47ee9289/13b06f11c-a14d-4dfd-8140-c96c17279a14.png" alt="Герб ЕИС УБФ">
<div><b>kitob.tj</b><span>Учёт библиотечного фонда</span></div>
</div>
<div class="s-school">
<div class="l">Ваша организация</div>
<div class="v">{{ auth()->user()->school?->name ?? 'Школа не указана' }}</div>
<div class="s"><svg><use href="#i-shield"/></svg>Доступ только к своей библиотеке</div>
</div>
@php
    // Какие формы уже ушли администратору — показываем прямо в меню
    $navSent = \DB::table('form_submissions')->where('user_id', auth()->id())->pluck('form_key');
@endphp
<nav class="s-nav">
<div class="s-group">Формы</div>
<button class="s-item" data-act="onboarding-open"><svg><use href="#i-file"/></svg>Анкета библиотеки
    @if($navSent->contains('anketa'))<span class="sent-dot" title="Отправлена администратору"></span>@endif
</button>
<button class="s-item" data-nav="omor"><svg><use href="#i-chart"/></svg>Форма «Омор»
    @if($navSent->contains('omor'))<span class="sent-dot" title="Отправлена администратору"></span>@endif
</button>
<button class="s-item" data-nav="report"><svg><use href="#i-file"/></svg>Отчётная форма
    @if($navSent->contains('report'))<span class="sent-dot" title="Отправлена администратору"></span>@endif
</button>
<button class="s-item" data-nav="materials"><svg><use href="#i-box"/></svg>Эҳтиёҷоти маводҳо
    @if($navSent->contains('materials'))<span class="sent-dot" title="Отправлена администратору"></span>@endif
</button>

<div class="s-group">Инструменты</div>
<button class="s-item" data-nav="io"><svg><use href="#i-swap"/></svg>Импорт и экспорт</button>
<button class="s-item" data-nav="journal"><svg><use href="#i-journal"/></svg>Журнал операций</button>
</nav>

<div class="s-send">
<button class="s-send-btn" id="btnSendToAdmin" type="button">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<path d="M22 2 11 13"></path>
<path d="M22 2 15 22 11 13 2 9 22 2z"></path>
</svg>
Отправить администратору
</button>
<div class="s-send-hint">Отправлено форм: {{ $navSent->count() }} из 4</div>
</div>
<div class="s-user">
<div class="ava">{{ substr(auth()->user()->name, 0, 2) }}</div>
<div><div class="nm">{{ auth()->user()->name }}</div><div class="rl">Библиотекарь</div></div>
<button class="out" data-act="logout" data-tip="Выход"><svg><use href="#i-out"/></svg></button>
</div>
</aside>
<div id="overlay"></div>
<div class="main">
<header class="topbar">
<button class="burger" id="burger" aria-label="Меню"><svg><use href="#i-menu"/></svg></button>
<div class="t-title"><span class="cr" id="crumb">Кабинет библиотекаря · Обзор</span><h1 id="pageTitle">Панель библиотекаря</h1></div>
<div class="t-right">
<div class="t-search">
<svg><use href="#i-search"/></svg>
<input id="globalSearch" type="text" placeholder="Поиск по разделу…">
<span class="kbd">/</span>
</div>
<button class="icon-btn" id="themeBtn" data-act="theme" aria-label="Сменить тему">
<svg class="sun"><use href="#i-sun"/></svg><svg class="moon"><use href="#i-moon"/></svg>
</button>
<div class="user-wrap">
<button class="user-btn" id="userBtn"><span class="ava">{{ substr(auth()->user()->name, 0, 2) }}</span><svg><use href="#i-chev"/></svg></button>
<div class="drop" id="userDrop" style="min-width:250px">
<div style="padding:12px 12px 10px;border-bottom:1px solid var(--line2)">
<div style="display:flex;gap:11px;align-items:center">
<div class="ava" style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,var(--green2),var(--green));color:#fff;display:grid;place-items:center;font-weight:700">{{ substr(auth()->user()->name, 0, 2) }}</div>
<div><div style="font-weight:700;font-size:13px">{{ auth()->user()->name }}</div><div style="font-size:11px;color:var(--ink3)">{{ auth()->user()->email }}</div></div>
</div>
<div style="margin-top:9px"><span class="badge b-ok">Учётная запись подтверждена</span></div>
</div>
<button class="drop-item" data-act="nav" data-page="journal"><div class="di-ic"><svg><use href="#i-journal"/></svg></div><div class="di-t">Журнал операций</div></button>
<button class="drop-item" data-act="export-fund"><div class="di-ic"><svg><use href="#i-down"/></svg></div><div class="di-t">Экспорт фонда в Excel</div></button>
<button class="drop-item" data-act="nav" data-page="need"><div class="di-ic"><svg><use href="#i-target"/></svg></div><div class="di-t">Потребность в учебниках</div></button>
<div class="drop-sep"></div>
<script>
(function () {
var btn  = document.getElementById('userBtn');
var drop = document.getElementById('userDrop');
if (!btn || !drop) return;
btn.addEventListener('click', function (e) {
e.stopPropagation();
drop.classList.toggle('open');
});
drop.addEventListener('click', function (e) {
var item = e.target.closest('.drop-item');
if (item && item.dataset.act === 'nav') {
drop.classList.remove('open');
}
});
document.addEventListener('click', function (e) {
if (!drop.contains(e.target) && e.target !== btn) {
drop.classList.remove('open');
}
});
document.addEventListener('keydown', function (e) {
if (e.key === 'Escape') drop.classList.remove('open');
});
})();
</script>
<button type="button" class="drop-item" data-act="logout"
onclick="event.stopPropagation(); (function(){var f=document.createElement('form');f.method='POST';f.action='{{ route('logout') }}';var t=document.createElement('input');t.type='hidden';t.name='_token';t.value='{{ csrf_token() }}';f.appendChild(t);document.body.appendChild(f);f.submit();})()"
style="color:var(--red); background:none; border:none; cursor:pointer; width:100%; text-align:left; display:flex; align-items:center;">
<div class="di-ic" style="background:var(--red-soft); display:flex; align-items:center; justify-content:center;">
<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
<polyline points="16 17 21 12 16 7"></polyline>
<line x1="21" y1="12" x2="9" y2="12"></line>
</svg>
</div>
<div class="di-t">Завершить сеанс</div>
</button>          </div>
</div>
</div>
</header>
<main class="content">
<section class="page" id="page-omor" data-title="Форма «Омор»" data-crumb="Кабинет библиотекаря · Данные">
<style>
#page-omor{
--ink:#26332c; --muted:#7a7360; --line:#c9c2ae; --head:#f6f3ec;
--green:#1d6a45; --green-soft:#eaf5ee; --paper:#fffdf8;
}
#page-omor .omor-flash{
margin:0 0 14px; padding:12px 16px; border-radius:10px;
font-size:13px; font-weight:600; line-height:1.5;
}
#page-omor .omor-flash.ok{ background:#eaf5ee; border:1px solid #b9d8c6; color:#1d6a45; }
#page-omor .omor-flash.err{ background:#fbeeec; border:1px solid #e5b7ae; color:#a13322; }
#page-omor .omor-flash ul{ margin:0; padding-left:18px; }
#page-omor .omor-school{
width:130px; height:36px; padding:6px 10px; box-sizing:border-box;
font:inherit; font-size:13px; font-weight:600; text-align:center; color:var(--ink);
background:var(--paper); border:1.5px solid #ddd6c6; border-radius:9px; outline:none;
transition:border-color .18s, box-shadow .18s, background .18s;
}
#page-omor .omor-school:hover{ border-color:#c9c0aa; }
#page-omor .omor-school:focus{ border-color:var(--green); background:#fff; box-shadow:0 0 0 3px rgba(29,106,69,.13); }
#page-omor .twrap{ overflow-x:auto; padding:0 16px 6px; }
#page-omor .omor-table{
width:100%; min-width:640px; border-collapse:collapse; background:#fff;
}
#page-omor .omor-table th,
#page-omor .omor-table td{
border:1px solid var(--line);
padding:4px 6px;
text-align:center; vertical-align:middle;
font-size:12.5px; line-height:1.4;
}
#page-omor .omor-table thead th{ background:var(--head); font-weight:700; font-size:11.5px; padding:8px 6px; }
#page-omor .omor-table tbody td:first-child{ width:44px; font-weight:700; color:var(--muted); background:var(--head); }
#page-omor .omor-table tfoot th{ background:var(--head); font-weight:800; color:var(--green); padding:8px 6px; }
#page-omor .omor-input{
display:block; width:100%; min-height:30px; padding:4px 2px; box-sizing:border-box;
border:none; background:transparent; border-radius:0;
font:inherit; font-size:13px; font-weight:600; text-align:center; color:var(--ink);
outline:none;
}
#page-omor .omor-input::placeholder{ color:#c2bba7; font-weight:400; }
#page-omor .omor-input:focus{ background:var(--green-soft); box-shadow:inset 0 0 0 2px rgba(29,106,69,.4); }
#page-omor .omor-input[placeholder]:not(:placeholder-shown){ color:var(--green); }
#page-omor .omor-input::-webkit-outer-spin-button,
#page-omor .omor-input::-webkit-inner-spin-button{ -webkit-appearance:none; margin:0; }
#page-omor .omor-input{ -moz-appearance:textfield; appearance:textfield; }
</style>
<div class="phead rv"><div><h2>Омор</h2><p>Шумораи умумии синф, хонандагон (аз ҷумла духтарон) ва забони таълим.</p></div></div>
@if (session('success'))
<div class="omor-flash ok">{{ session('success') }}</div>
@endif
@if ($errors->any())
<div class="omor-flash err"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
@php
$statistic = $statisticsData ?? [];
$languageLabels = ['tajik' => 'тоҷикӣ', 'uzbek' => 'ӯзбекӣ', 'russian' => 'русӣ'];
$omorLanguages = isset($studyLanguage) && array_key_exists($studyLanguage, $languageLabels)
? [$studyLanguage]
: ['tajik', 'uzbek', 'russian'];
@endphp
<form method="POST" action="{{ route('library.statistics.store') }}" class="card rv">
@csrf
<div class="card-h">
<div class="ch-ic"><svg><use href="#i-file"/></svg></div>
<div>
<div class="ch-t">Омор дар МТМУ № <span id="omor-school-num"></span></div>
<div class="ch-s">Ба ҳолати {{ now()->format('d.m.Y') }}</div>
</div>
<div class="ch-act">
<input name="school_number" class="omor-school"
value="{{ old('school_number', data_get($statistic, 'school_number')) }}"
placeholder="№ муассиса">
</div>
</div>
<div class="twrap">
<table class="omor-table">
<thead>
<tr>
<th rowspan="2">№</th>
@foreach ($omorLanguages as $language)<th colspan="3">{{ $languageLabels[$language] }}</th>@endforeach
</tr>
<tr>
@foreach ($omorLanguages as $language)<th>Синфҳо</th><th>Хонанда</th><th>Духтарон</th>@endforeach
</tr>
</thead>
<tbody>
@foreach (range(1, 11) as $grade)
<tr>
<td>{{ $grade }}</td>
@foreach ($omorLanguages as $language)
@foreach (['classes', 'students', 'girls'] as $field)
<td>
<input class="omor-input" min="0" inputmode="numeric" type="number" placeholder="0"
name="stats[{{ $grade }}][{{ $language }}][{{ $field }}]"
value="{{ old("stats.$grade.$language.$field", data_get($statistic, "stats.$grade.$language.$field")) }}">
</td>
@endforeach
@endforeach
</tr>
@endforeach
</tbody>
<tfoot>
<tr>
<th>Ҳамагӣ</th>
@foreach ($omorLanguages as $language)
@foreach (['classes', 'students', 'girls'] as $field)
<th data-total="{{ $language }}-{{ $field }}">0</th>
@endforeach
@endforeach
</tr>
</tfoot>
</table>
</div>
<div class="m-f">
<button class="btn btn-primary" type="submit"><svg><use href="#i-check"/></svg>Захира кардан</button>
</div>
</form>
<script>
(function () {
var input = document.querySelector('#page-omor input[name="school_number"]');
var span  = document.getElementById('omor-school-num');
if (!input || !span) return;
var sync = function () { span.textContent = input.value.trim(); };
input.addEventListener('input', sync);
sync();
})();
</script>
<script>
(function () {
function recalc() {
var root = document.getElementById('page-omor');
if (!root) return;
var sums = {};
root.querySelectorAll('input.omor-input').forEach(function (inp) {
var m = (inp.getAttribute('name') || '').match(/^stats\[\d+\]\[([a-z]+)\]\[([a-z]+)\]$/i);
if (!m) return;
var key = m[1] + '-' + m[2];
sums[key] = (sums[key] || 0) + (parseInt(inp.value, 10) || 0);
});
root.querySelectorAll('[data-total]').forEach(function (cell) {
var v = String(sums[cell.getAttribute('data-total')] || 0);
if (cell.textContent !== v) cell.textContent = v;
});
}
document.addEventListener('input', function (e) {
if (e.target && e.target.closest && e.target.closest('#page-omor')) recalc();
});
if (!window.__omorObserver) {
window.__omorObserver = new MutationObserver(recalc);
window.__omorObserver.observe(document.body, { childList: true, subtree: true });
}
recalc();
})();
</script>
</section>
<!-- ============ ОТЧЁТНАЯ ФОРМА ============ -->
<section class="page" id="page-report" data-title="Отчётная форма" data-crumb="Кабинет библиотекаря · Отчётная форма">
<style>
#page-report .twrap { overflow: auto; max-height: 75vh; }
#page-report table.omor-table { width: 100% !important; min-width: 0 !important; table-layout: fixed; border-collapse: collapse; }
#page-report .omor-table th,
#page-report .omor-table td {
padding: 2px 3px !important; min-width: 0 !important;
font-size: 11.5px; line-height: 1.35; text-align: center;
vertical-align: middle; white-space: normal !important;
overflow-wrap: break-word; border: 1px solid #e6e1d4;
}
#page-report .omor-table thead th {
padding: 6px 4px !important; font-size: 10px; font-weight: 600;
letter-spacing: .02em; text-transform: none; vertical-align: middle;
background: #f6f3ec; border-bottom: 2px solid #ddd6c6;
position: sticky; z-index: 6;
box-shadow: 0 2px 0 #ddd6c6;
}
#page-report .omor-table thead tr:first-child th { top: 0; }
#page-report .omor-table thead tr:first-child th[colspan] { height: 27px; box-sizing: border-box; }
#page-report .omor-table thead tr:nth-child(2) th { top: 27px; }
#page-report .omor-table th:first-child,
#page-report .omor-table td:first-child {
width: 34px !important; max-width: 34px;
font-size: 11px; font-weight: 600; color: #666;
}
#page-report .omor-table tbody td:nth-child(2) { text-align: left; padding-left: 8px !important; }
#page-report .omor-input {
width: 100%; min-width: 0; height: 26px;
padding: 2px; font-size: 11.5px;
text-align: center; box-sizing: border-box;
}
#page-report .omor-input[type=number]::-webkit-inner-spin-button,
#page-report .omor-input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
#page-report .omor-input[type=number] { -moz-appearance: textfield; }
#page-report .omor-input[readonly] {
background-color: #f0f0f0;
color: #888;
cursor: not-allowed;
border-color: #ddd;
}
#page-report .omor-table tr.trow td {
background: #33cc66; font-weight: 700; color: #06371c;
border-top: 2px solid #1fa855;
}
#page-report .omor-table tr.trow td:nth-child(2) { text-align: left; padding-left: 8px !important; }
#page-report .omor-table tr.trow .omor-input { background: transparent; font-weight: 700; }
</style>
@php
$reportBooks = $reportBooks ?? collect();
$savedRows = $savedRows ?? \DB::table('report_rows')
->where('user_id', auth()->id())
->orderBy('row_number')
->get()
->keyBy('row_number')
->toArray();
$gradeTotals = [];
if (isset($omorStudents) && is_array($omorStudents)) {
$gradeTotals = $omorStudents;
} elseif (session()->has('omor_students')) {
$gradeTotals = session('omor_students');
}
$reportRows = collect();
foreach ($reportBooks->groupBy('grade') as $grade => $books) {
foreach ($books as $book) {
$reportRows->push($book);
}
if (is_numeric($grade) && (int) $grade >= 1 && (int) $grade <= 11) {
$reportRows->push('total:' . $grade);
}
}
$reportRows->push('grand');
$cols = [
['students_2026', 'number', 1],
['until_2020',    'number', 1],
['y2021', 'number', 1], ['y2022', 'number', 1], ['y2023', 'number', 1],
['y2024', 'number', 1], ['y2025', 'number', 1], ['y2026', 'number', 1], ['y2027', 'number', 1],
['total_books',    'number', 1],
['excess',         'number', 1],
['stability_2026', 'number', 1],
['coverage_percent', 'text', 0],
['worn_out',         'text', 0],
['students_2027',  'number', 1],
['stability_2027', 'number', 1],
];
@endphp
<script>
window.OMOR_DATA = @json($gradeTotals);
</script>
@php
    $reportLangs = ['tajik' => 'Тоҷикӣ', 'russian' => 'Русӣ', 'uzbek' => 'Ӯзбекӣ'];
    $curLang = $reportLanguage ?? null;
@endphp
<div class="phead rv">
<div>
<h2>Отчётная форма</h2>
<p>Маълумоти омори дар бораи фанҳои таълимӣ ва таъминот бо китобҳои дарсӣ.</p>
</div>
<div class="ph-act">
<label class="lang-pick">
<span>Забони таълим</span>
<select onchange="location.href = this.value">
<option value="{{ route('library.index') }}?lang=all#report" {{ $curLang ? '' : 'selected' }}>Ҳама забонҳо</option>
@foreach ($reportLangs as $code => $title)
<option value="{{ route('library.index') }}?lang={{ $code }}#report" {{ $curLang === $code ? 'selected' : '' }}>{{ $title }}</option>
@endforeach
</select>
</label>
</div>
</div>
@if (session('success'))
<div style="margin:0 0 14px;padding:12px 16px;border-radius:10px;background:#eaf5ee;border:1px solid #b9d8c6;color:#1d6a45;font-size:13px;font-weight:600">
{{ session('success') }}
</div>
@endif
<form method="POST" action="{{ route('library.report.store') }}">
@csrf
<div class="card rv">
<div class="card-h">
<div class="ch-ic"><svg><use href="#i-file"/></svg></div>
<div>
<div class="ch-t">Сведения об учебных предметах</div>
<div class="ch-s">Заполните таблицу по образцу, добавленному администратором.</div>
</div>
</div>
<div class="twrap">
<table class="omor-table">
<colgroup>
<col style="width:34px">
<col style="width:15%">
<col style="width:6.5%">
<col style="width:5%">
<col style="width:4%"><col style="width:4%"><col style="width:4%">
<col style="width:4%"><col style="width:4%"><col style="width:4%"><col style="width:4%">
<col style="width:5.5%">
<col style="width:5%">
<col style="width:5%">
<col style="width:4.5%">
<col style="width:5.5%">
<col style="width:6.5%">
<col style="width:6%">
</colgroup>
<thead>
<tr>
<th rowspan="2">№ р/т</th>
<th rowspan="2">Номгӯи фанҳои таълимӣ</th>
<th rowspan="2">Шумораи хонандагон ба ҳолати 01.10.2026</th>
<th rowspan="2">то соли 2020</th>
<th colspan="7">Солҳо</th>
<th rowspan="2">Ҳамагӣ китоб дарсӣ</th>
<th rowspan="2">Аз миқдор зиёд</th>
<th rowspan="2">Эҳтиёчот соли 2026</th>
<th rowspan="2">Таъминнот бо %</th>
<th rowspan="2">Фарсудшуда ё корношоям</th>
<th rowspan="2">Шумораи хонандагон ба соли таҳсили 2027-2028</th>
<th rowspan="2">Эҳтиёҷоти соли таҳсили 2027-2028</th>
</tr>
<tr>
<th>2021</th><th>2022</th><th>2023</th><th>2024</th><th>2025</th><th>2026</th><th>2027</th>
</tr>
</thead>
<tbody>
@forelse($reportRows as $i => $entry)
@php
$row     = $i + 1;
$isBook  = is_object($entry);
$isTotal = is_string($entry);
$label   = ($entry === 'grand') ? 'Ҷамъи умумӣ' : 'Ҷамъ';
$group   = ($entry === 'grand') ? 'all' : 'g' . substr($entry, 6);
$gradeNum = $isBook ? (int)$entry->grade : 0;
$roTotal = $isTotal ? ' readonly tabindex="-1"' : '';
$s       = $savedRows[$row] ?? null;
@endphp
<tr @if($isTotal) class="trow" data-sum="{{ $group }}"
@elseif($isBook) data-group="g{{ $entry->grade }}" data-grade="{{ $gradeNum }}"
@endif>
<td>{{ $row }}</td>
<td>
@if($isBook)
<input type="hidden" name="report[{{ $row }}][subject]" value="{{ $entry->title }}">
{{ $entry->title }}
@elseif($isTotal)
<input type="hidden" name="report[{{ $row }}][subject]" value="{{ $label }}">
<strong>{{ $label }}</strong>
@endif
</td>
@foreach($cols as $c)
@php
$isLockedGrade1 = ($gradeNum === 1) && in_array($c[0], ['students_2027', 'stability_2027']);
$currentRo = ($isTotal || $isLockedGrade1) ? ' readonly tabindex="-1"' : '';
@endphp
<td>
<input type="{{ $c[1] }}"
name="report[{{ $row }}][{{ $c[0] }}]"
value="{{ old('report.' . $row . '.' . $c[0], $s->{$c[0]} ?? '') }}"
class="omor-input"
@if($c[2]) data-col="{{ $c[0] }}" @endif {!! $currentRo !!}>
</td>
@endforeach
</tr>
@empty
<tr><td colspan="18">Китобҳо дар БД нестанд — аввал онҳоро илова кунед.</td></tr>
@endforelse
</tbody>
</table>
</div>
<div class="m-f">
<button class="btn btn-primary" type="submit"><svg><use href="#i-check"/></svg>Сохранить</button>
</div>
</div>
</form>
<script>
document.addEventListener('DOMContentLoaded', function () {
const table = document.querySelector('#page-report table.omor-table');
if (!table) return;
const WORN_PERCENT = null;
const COL = {
students: 2, old: 3, years: [4, 5, 6, 7, 8, 9, 10], total: 11, excess: 12, need26: 13, percent: 14, worn: 15, stud27: 16, need27: 17
};
const num = v => { const n = parseFloat(String(v).replace(',', '.')); return isNaN(n) ? 0 : n; };
const getVal = cell => { if (!cell) return 0; const i = cell.querySelector('input'); return num(i ? i.value : cell.textContent); };
const setVal = (cell, v) => {
if (!cell) return;
const i = cell.querySelector('input');
if (i) { if (String(i.value) !== String(v)) i.value = v; } else { cell.textContent = v; }
};
const isTotalRow = row => row.classList.contains('trow');
function recalcRow(row) {
if (isTotalRow(row)) return;
const students = getVal(row.cells[COL.students]);
const stud27   = getVal(row.cells[COL.stud27]);
let total = getVal(row.cells[COL.old]);
COL.years.forEach(i => total += getVal(row.cells[i]));
const worn = (WORN_PERCENT === null) ? getVal(row.cells[COL.worn]) : Math.round(total * WORN_PERCENT);
const usable = total - worn;
setVal(row.cells[COL.total],   total);
setVal(row.cells[COL.excess],  Math.max(0, usable - students));
setVal(row.cells[COL.need26],  Math.max(0, students - usable));
setVal(row.cells[COL.percent], students > 0 ? Math.max(0, Math.round(usable / students * 100)) : 0);
const input27 = row.cells[COL.need27].querySelector('input');
if (input27 && !input27.hasAttribute('readonly')) {
setVal(row.cells[COL.need27],  Math.max(0, stud27 - usable));
}
if (WORN_PERCENT !== null) setVal(row.cells[COL.worn], worn);
}
table.addEventListener('input', e => {
const row = e.target.closest('tr');
if (row) recalcRow(row);
});
function syncOmorData() {
const data = window.OMOR_DATA || {};
if (Object.keys(data).length === 0) return;
const rows = table.querySelectorAll('tbody tr');
rows.forEach(row => {
if (isTotalRow(row)) return;
const grade = parseInt(row.getAttribute('data-grade'), 10);
if (!grade) return;
if (data[grade]) { setVal(row.cells[COL.students], data[grade]); }
if (grade >= 2 && data[grade - 1]) {
const prevStudents = data[grade - 1];
const cell27 = row.cells[COL.stud27];
const inp27 = cell27.querySelector('input');
if (inp27 && !inp27.hasAttribute('readonly')) { setVal(cell27, prevStudents); }
}
recalcRow(row);
});
}
syncOmorData();
});
</script>
</section>
<!-- ============ ЭҲТИЁҶОТИ МАВОДҲО ============ -->
<section class="page" id="page-materials" data-title="Эҳтиёҷоти маводҳо" data-crumb="Кабинет библиотекаря · Эҳтиёҷоти маводҳо">
<style>
#page-materials{
--ink:#26332c; --muted:#7a7360; --line:#e3ddcc; --head:#f6f3ec;
--green:#1d6a45; --green-soft:#eaf5ee; --paper:#fffdf8;
}
#page-materials .mat-flash{
margin:0 0 14px; padding:12px 16px; border-radius:10px;
background:var(--green-soft); border:1px solid #b9d8c6; color:var(--green);
font-size:13px; font-weight:600;
}
#page-materials .mat-top{
display:flex; align-items:center; justify-content:space-between; gap:14px;
padding:14px 18px; background:linear-gradient(180deg,#fbf9f2,#fffdf8);
border-bottom:1px solid var(--line);
}
#page-materials .mt-label{ font-size:13px; font-weight:600; color:var(--muted); }
#page-materials .mt-label strong{ font-size:18px; font-weight:800; color:var(--green); margin-left:4px; }
#page-materials .mt-field{ display:flex; align-items:center; gap:8px; }
#page-materials .mt-field span{
font-size:10.5px; font-weight:800; letter-spacing:.08em; text-transform:uppercase; color:var(--muted);
}
#page-materials .mt-field input{
width:110px; height:36px; padding:6px 10px; box-sizing:border-box;
font:inherit; font-size:14px; font-weight:700; text-align:center; color:var(--ink);
background:#fff; border:1.5px solid #ddd6c6; border-radius:9px; outline:none;
transition:border-color .18s, box-shadow .18s;
}
#page-materials .mt-field input:focus{ border-color:var(--green); box-shadow:0 0 0 3px rgba(29,106,69,.13); }
#page-materials .table-shell{
margin:16px 18px 0; background:#fff;
border:1px solid var(--line); border-radius:12px; overflow:auto;
box-shadow:0 1px 3px rgba(38,51,44,.06);
}
#page-materials .mat-table{ width:100%; min-width:520px; border-collapse:separate; border-spacing:0; }
#page-materials .mat-table thead th{
padding:10px 14px; background:var(--head); text-align:center;
font-size:10.5px; font-weight:800; letter-spacing:.09em; text-transform:uppercase;
color:var(--muted); border-bottom:1px solid var(--line);
}
#page-materials .mat-table thead th:nth-child(2){ text-align:left; }
#page-materials .mat-table tbody td{
padding:7px 14px; border-bottom:1px solid #efe9db; text-align:center;
font-size:13px; color:var(--ink); vertical-align:middle;
background:#fff; transition:background .15s;
}
#page-materials .mat-table tbody tr:last-child td{ border-bottom:none; }
#page-materials .mat-table tbody tr:nth-child(even) td{ background:#fcfaf4; }
#page-materials .mat-table tbody tr:hover td{ background:var(--green-soft); }
#page-materials .mat-table td:first-child{ width:56px; }
#page-materials .row-num{
display:inline-flex; align-items:center; justify-content:center;
width:26px; height:26px; border-radius:50%;
background:#fff; border:1px solid var(--line);
font-size:11px; font-weight:800; color:var(--muted); transition:all .15s;
}
#page-materials .mat-table tbody tr:hover .row-num{ border-color:var(--green); color:var(--green); }
#page-materials .mat-table td:nth-child(2){ text-align:left; }
#page-materials .name-wrap{ display:inline-flex; align-items:center; gap:9px; font-weight:600; }
#page-materials .name-wrap svg{
width:15px; height:15px; flex:none; color:#a49b85;
fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round;
}
#page-materials .qty{
width:96px; height:34px; margin:0 auto; box-sizing:border-box;
font:inherit; font-size:13px; font-weight:700; text-align:center; color:var(--ink);
background:#fff; border:1.5px solid #ddd6c6; border-radius:9px; outline:none;
transition:border-color .18s, box-shadow .18s;
}
#page-materials .qty:focus{ border-color:var(--green); box-shadow:0 0 0 3px rgba(29,106,69,.13); }
#page-materials .qty::placeholder{ color:#c2bba7; font-weight:400; }
#page-materials .name-input{
width:100%; height:34px; padding:6px 10px; box-sizing:border-box;
font:inherit; font-size:12.5px; font-weight:600; color:var(--ink);
background:#fff; border:1.5px solid #ddd6c6; border-radius:9px; outline:none;
transition:border-color .18s, box-shadow .18s;
}
#page-materials .name-input:focus{ border-color:var(--green); box-shadow:0 0 0 3px rgba(29,106,69,.13); }
#page-materials .mat-note{
display:flex; gap:10px; align-items:flex-start;
margin:14px 18px 0; padding:12px 14px;
background:#fbf7ea; border:1px solid #eadfc2; border-left:4px solid #d9a53a;
border-radius:10px; font-size:12.5px; line-height:1.6; color:#5c5545;
}
#page-materials .mat-note strong{ color:#8a6a1d; white-space:nowrap; }
#page-materials .mat-director{ display:flex; align-items:center; gap:12px; margin:14px 18px 16px; }
#page-materials .md-label{ font-size:12px; font-weight:700; color:var(--muted); white-space:nowrap; }
#page-materials .mat-director input{
flex:1; max-width:420px; height:38px; padding:8px 12px; box-sizing:border-box;
font:inherit; font-size:13px; font-weight:600; color:var(--ink);
background:#fff; border:1.5px solid #ddd6c6; border-radius:9px; outline:none;
transition:border-color .18s, box-shadow .18s;
}
#page-materials .mat-director input:focus{ border-color:var(--green); box-shadow:0 0 0 3px rgba(29,106,69,.13); }
#page-materials input[type=number]::-webkit-inner-spin-button,
#page-materials input[type=number]::-webkit-outer-spin-button{ -webkit-appearance:none; margin:0; }
#page-materials input[type=number]{ -moz-appearance:textfield; appearance:textfield; }
</style>
@php
$materialNames = [
1 => 'Дафтарчаи аъзогии китобхона',
2 => 'Варақаи шахсӣ (с 1)',
3 => 'Журнали бақайдгирии давомот ва барномаи давраи мутобиқшавӣ (с1)',
4 => 'Ман китобхон мешавам (с1)',
5 => 'Дафтари пешбурди корҳои тарбиявӣ (роҳбари синф)',
6 => 'Дафтари мушоҳида ва таҳлили дарс (омӯзгор)',
7 => 'Дафтари фаъолияти мураббӣ (МТТ)',
8 => 'Дафтари қайди машғулиятҳо барои МТТ ва МПК',
];
$savedMaterials = $savedMaterials ?? \DB::table('library_materials')
->where('user_id', auth()->id())
->orderBy('row_number')
->get()
->keyBy('row_number')
->toArray();
$firstSaved = collect($savedMaterials)->first();
$savedSchoolNumber = $firstSaved->school_number ?? '';
$savedDirector = $firstSaved->director ?? '';
@endphp
<div class="phead rv">
<div>
<h2>Маълумот дар бораи эҳтиёҷоти маводҳои таълимӣ</h2>
<p>барои омӯзгорон ва хонандагон дар МТМУ</p>
</div>
</div>
@if (session('success'))
<div class="mat-flash">{{ session('success') }}</div>
@endif
<form method="POST" action="{{ route('library.materials.store') }}">
@csrf
<div class="card rv">
<div class="card-h">
<div class="ch-ic"><svg><use href="#i-file"/></svg></div>
<div>
<div class="ch-t">Эҳтиёҷоти маводҳои таълимӣ</div>
<div class="ch-s">Миқдори маводҳоро мувофиқи эҳтиёҷот пур кунед.</div>
</div>
</div>
<div class="mat-top">
<div class="mt-label">дар МТМУ № <strong id="schoolNumView">{{ $savedSchoolNumber }}</strong></div>
<label class="mt-field">
<span>№ муассиса</span>
<input type="number" min="1" name="school_number" id="schoolNumInput"
value="{{ old('school_number', $savedSchoolNumber) }}" placeholder="—">
</label>
</div>
<div class="table-shell">
<table class="mat-table">
<colgroup>
<col style="width:56px">
<col>
<col style="width:150px">
</colgroup>
<thead>
<tr>
<th>№</th>
<th>Номгӯи маводҳо</th>
<th>Миқдор</th>
</tr>
</thead>
<tbody>
@foreach(range(1, 8) as $row)
@php $s = $savedMaterials[$row] ?? null; @endphp
<tr>
<td><span class="row-num">{{ $row }}</span></td>
<td>
<input type="hidden" name="materials[{{ $row }}][name]" value="{{ $materialNames[$row] }}">
<span class="name-wrap"><svg><use href="#i-file"/></svg>{{ $materialNames[$row] }}</span>
</td>
<td>
<input type="number" min="0" class="qty" name="materials[{{ $row }}][quantity]"
value="{{ old('materials.'.$row.'.quantity', $s->quantity ?? '') }}" placeholder="0">
</td>
</tr>
@endforeach
@foreach($savedMaterials as $r => $m)
@if($r > 8 && (filled($m->name) || filled($m->quantity)))
<tr>
<td><span class="row-num">{{ $r }}</span></td>
<td>
<input type="text" class="name-input" name="materials[{{ $r }}][name]"
value="{{ old('materials.'.$r.'.name', $m->name) }}" placeholder="Номи мавод…">
</td>
<td>
<input type="number" min="0" class="qty" name="materials[{{ $r }}][quantity]"
value="{{ old('materials.'.$r.'.quantity', $m->quantity) }}" placeholder="0">
</td>
</tr>
@endif
@endforeach
</tbody>
</table>
</div>
<div class="mat-note">
<strong>Эзоҳ:</strong>
<span>Дар вақти пур намудани миқдори синф, омӯзгор, мураббия хонанда ба назар гирифта шуда, маводҳои таълимии эҳтиёҷ дошта дуруст қайд карда шавад.</span>
</div>
{{-- ── Поля, добавленные администратором в эту форму ── --}}
@php
    $matFields = \App\Models\CustomFormField::where('form_key', 'materials')->orderBy('order')->get();
    $matAnswers = $matFields->isEmpty() ? [] : \Illuminate\Support\Facades\DB::table('form_values')
        ->where('user_id', auth()->id())
        ->whereIn('field_id', $matFields->pluck('id'))
        ->pluck('value', 'field_id')
        ->all();
@endphp
@if ($matFields->isNotEmpty())
<div class="table-shell">
<table class="mat-table">
<colgroup><col style="width:56px"><col><col style="width:150px"></colgroup>
<thead><tr><th>№</th><th>Нишондоди иловагӣ</th><th>Маълумот</th></tr></thead>
<tbody>
@foreach ($matFields as $field)
@php $answer = old('custom.' . $field->id, $matAnswers[$field->id] ?? ''); @endphp
<tr>
<td><span class="row-num">{{ $loop->iteration }}</span></td>
<td>
<span class="name-wrap"><svg><use href="#i-file"/></svg>{{ $field->label }}
@if ($field->required)<b style="color:#b23a32"> *</b>@endif
</span>
</td>
<td>
@if ($field->type === 'select')
<select class="qty" name="custom[{{ $field->id }}]" @if($field->required) required @endif>
<option value="">—</option>
@foreach ((array) $field->options as $option)
<option value="{{ $option }}" {{ (string) $answer === (string) $option ? 'selected' : '' }}>{{ $option }}</option>
@endforeach
</select>
@elseif ($field->type === 'textarea')
<textarea class="qty" name="custom[{{ $field->id }}]" rows="2" @if($field->required) required @endif>{{ $answer }}</textarea>
@else
<input type="{{ $field->type === 'number' ? 'number' : 'text' }}" class="qty"
       name="custom[{{ $field->id }}]" value="{{ $answer }}" @if($field->required) required @endif>
@endif
</td>
</tr>
@endforeach
</tbody>
</table>
</div>
@endif

<div class="mat-director">
<span class="md-label">Директори муассиса:</span>
<input type="text" name="director" value="{{ old('director', $savedDirector) }}" placeholder="Ному насаб">
</div>
<div class="m-f">
<button class="btn btn-primary" type="submit"><svg><use href="#i-check"/></svg>Сохранить</button>
</div>
</div>
</form>
<script>
(function () {
var inp  = document.getElementById('schoolNumInput');
var view = document.getElementById('schoolNumView');
if (!inp || !view) return;
inp.addEventListener('input', function () {
view.textContent = inp.value.trim();
});
view.textContent = inp.value;
})();
</script>
</section>
<!-- ============ ИМПОРТ / ЭКСПОРТ ============ -->
<section class="page" id="page-io" data-title="Импорт и экспорт" data-crumb="Кабинет библиотекаря · Данные">
@php
$ioBooks = collect();
try { $ioBooks = \App\Models\Book::all(); } catch (\Throwable $e) { $ioBooks = collect(); }
$applyUrl = url('library/import/apply');
@endphp
<div class="phead rv">
<div><h2>Импорт и экспорт данных</h2><p>Загрузка фонда из Excel, массовое обновление количества и состояний, выгрузка отчётов и шаблонов.</p></div>
</div>
<div class="grid cols-12">
<div class="card span-7 rv">
<div class="card-h"><div class="ch-ic"><svg><use href="#i-up"/></svg></div><div><div class="ch-t">Импорт из Excel</div><div class="ch-s">Форматы: .csv, .txt (для .xlsx — сохраните лист как CSV) · до 10 000 строк</div></div></div>
<div class="card-b">
<div class="dzone" id="dzone">
<svg><use href="#i-up"/></svg>
<h4>Перетащите файл сюда или нажмите для выбора</h4>
<p>Колонки: Учебник · Класс · Изменение (+20 / -5) · Состояние</p>
<div class="iprog" id="iprog"><i id="iprogBar"></i></div>
</div>
<input type="file" id="fileInput" accept=".csv,.txt" hidden>
<div style="display:flex;gap:9px;margin-top:14px;flex-wrap:wrap">
<button class="btn btn-ghost btn-sm" id="demoFileBtn"><svg><use href="#i-file"/></svg>Использовать демо-файл</button>
<button class="btn btn-ghost btn-sm" data-act="export-template"><svg><use href="#i-down"/></svg>Скачать шаблон импорта</button>
</div>
<div id="importPreview" style="display:none;margin-top:18px">
<div style="font-weight:700;font-size:13px;margin-bottom:9px">Предварительный просмотр · <span id="impFile" style="color:var(--ink3);font-weight:500"></span></div>
<div class="twrap" style="border:1px solid var(--line2);border-radius:10px">
<table><thead><tr><th>Учебник</th><th class="num">Класс</th><th class="num">Изменение</th><th>Состояние</th></tr></thead><tbody id="tbodyImport"></tbody></table>
</div>
<div style="display:flex;gap:9px;margin-top:13px;justify-content:flex-end">
<button class="btn btn-ghost btn-sm" id="impCancel">Отмена</button>
<button class="btn btn-primary btn-sm" id="impApply"><svg><use href="#i-check"/></svg>Применить изменения</button>
</div>
</div>
</div>
</div>
<div class="card span-5 rv">
<div class="card-h"><div class="ch-ic"><svg><use href="#i-down"/></svg></div><div><div class="ch-t">Экспорт в Excel</div><div class="ch-s">Выгрузка данных вашей библиотеки</div></div></div>
<div class="card-b">
<div class="exrow"><div class="ei"><svg><use href="#i-stack"/></svg></div><div><div class="et">Полный библиотечный фонд</div><div class="es">Все позиции с разбивкой по состояниям</div></div><button class="btn btn-ghost btn-sm" data-act="export-fund"><svg><use href="#i-down"/></svg>Скачать</button></div>
<div class="exrow"><div class="ei" style="background:var(--gold-soft)"><svg style="stroke:var(--gold)"><use href="#i-target"/></svg></div><div><div class="et">Потребность в новых учебниках</div><div class="es">Расчёт дефицита по классам</div></div><button class="btn btn-ghost btn-sm" data-act="export-need"><svg><use href="#i-down"/></svg>Скачать</button></div>
<div class="exrow"><div class="ei"><svg><use href="#i-chart"/></svg></div><div><div class="et">Статистика школы</div><div class="es">Сводные показатели библиотеки</div></div><button class="btn btn-ghost btn-sm" data-act="export-stats"><svg><use href="#i-down"/></svg>Скачать</button></div>
<div class="exrow"><div class="ei"><svg><use href="#i-file"/></svg></div><div><div class="et">Шаблон для импорта</div><div class="es">Форма с примерами заполнения</div></div><button class="btn btn-ghost btn-sm" data-act="export-template"><svg><use href="#i-down"/></svg>Скачать</button></div>
</div>
</div>
</div>
<script>
(function () {
var S = document.getElementById('page-io');
if (!S) return;
var BOOKS = {!! json_encode($ioBooks->map(function ($b) {
return ['title' => $b->title, 'grade' => $b->grade, 'qty' => $b->quantity ?? 0, 'cond' => $b->condition ?? ''];
})->values()->all(), JSON_UNESCAPED_UNICODE) !!};
var CSRF = {!! json_encode(csrf_token()) !!};
var APPLY_URL = {!! json_encode($applyUrl) !!};
var dzone = S.querySelector('#dzone'), fileInput = S.querySelector('#fileInput'),
preview = S.querySelector('#importPreview'), tbody = S.querySelector('#tbodyImport'),
impFile = S.querySelector('#impFile'), bar = S.querySelector('#iprogBar');
var pendingRows = [];
function esc(s) { s = (s === null || s === undefined) ? '' : String(s); var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
function downloadCSV(filename, rows) {
var csv = '\uFEFF';
rows.forEach(function (r) {
csv += r.map(function (c) {
c = (c === null || c === undefined) ? '' : String(c);
return '"' + c.replace(/"/g, '""') + '"';
}).join(';') + '\r\n';
});
var blob = new Blob([csv], { type: 'text/csv;charset=utf-8' });
var a = document.createElement('a');
a.href = URL.createObjectURL(blob);
a.download = filename;
a.click();
URL.revokeObjectURL(a.href);
}
function parseCSV(text) {
var lines = text.split(/\r?\n/).filter(function (l) { return l.trim() !== ''; });
if (!lines.length) return [];
var delim = (lines[0].split(';').length - 1) >= (lines[0].split(',').length - 1) ? ';' : ',';
var rows = [];
lines.forEach(function (l, idx) {
var c = l.split(delim).map(function (x) { return x.trim().replace(/^"(.*)"$/, '$1'); });
if (idx === 0 && /учебник|номгӯ|title/i.test(c[0])) return;
if (!c[0]) return;
rows.push({ title: c[0], grade: c[1] || '', change: c[2] || '0', condition: c[3] || '' });
});
return rows;
}
function showPreview(rows, name) {
pendingRows = rows;
impFile.textContent = name + ' · строк: ' + rows.length;
tbody.innerHTML = '';
rows.forEach(function (r) {
var tr = document.createElement('tr');
tr.innerHTML = '<td>' + esc(r.title) + '</td><td class="num">' + esc(r.grade) + '</td><td class="num">' + esc(r.change) + '</td><td>' + esc(r.condition) + '</td>';
tbody.appendChild(tr);
});
preview.style.display = 'block';
}
function handleFile(file) {
if (!file) return;
if (/\.xlsx?$/i.test(file.name)) { alert('Для .xlsx: в Excel нажмите Файл → Сохранить как → CSV, затем загрузите CSV-файл.'); return; }
if (bar) bar.style.width = '60%';
var rd = new FileReader();
rd.onload = function () {
if (bar) bar.style.width = '100%';
setTimeout(function () { if (bar) bar.style.width = '0'; }, 400);
showPreview(parseCSV(String(rd.result)), file.name);
};
rd.readAsText(file, 'utf-8');
}
dzone.addEventListener('click', function () { fileInput.click(); });
fileInput.addEventListener('change', function () { handleFile(fileInput.files[0]); fileInput.value = ''; });
['dragover', 'dragenter'].forEach(function (ev) { dzone.addEventListener(ev, function (e) { e.preventDefault(); }); });
dzone.addEventListener('drop', function (e) { e.preventDefault(); handleFile(e.dataTransfer.files[0]); });
S.querySelector('#demoFileBtn').addEventListener('click', function () {
showPreview([
{ title: 'Алифбо', grade: '1', change: '+20', condition: 'нав' },
{ title: 'Математика', grade: '1', change: '-5', condition: 'фарсуда' },
{ title: 'Забони модарӣ', grade: '2', change: '+15', condition: '' }
], 'демо-файл.csv');
});
S.querySelector('#impCancel').addEventListener('click', function () { preview.style.display = 'none'; pendingRows = []; });
S.querySelector('#impApply').addEventListener('click', function () {
if (!pendingRows.length) return;
fetch(APPLY_URL, {
method: 'POST',
headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
body: JSON.stringify({ rows: pendingRows })
}).then(function (r) { return r.json(); }).then(function (d) {
alert('Готово! Импортировано строк: ' + (d.count || pendingRows.length));
preview.style.display = 'none'; pendingRows = [];
}).catch(function () { alert('Ошибка сохранения. Проверьте маршрут library/import/apply и метод importApply в контроллере.'); });
});
S.querySelectorAll('[data-act]').forEach(function (btn) {
btn.addEventListener('click', function () {
var act = btn.getAttribute('data-act');
if (act === 'export-template') {
downloadCSV('import_template.csv', [
['Учебник', 'Класс', 'Изменение', 'Состояние'],
['Алифбо', '1', '+20', 'нав'],
['Математика', '2', '-5', 'фарсуда'],
['Хониши адабӣ', '3', '10', '']
]);
} else if (act === 'export-fund') {
var r1 = [['Учебник', 'Класс', 'Количество', 'Состояние']];
BOOKS.forEach(function (b) { r1.push([b.title, b.grade, b.qty, b.cond]); });
downloadCSV('fund.csv', r1);
} else if (act === 'export-need') {
var r2 = [['Учебник', 'Класс', 'Текущее кол-во', 'Не хватает (до 10)']];
BOOKS.forEach(function (b) {
var q = Number(b.qty) || 0;
if (q < 10) r2.push([b.title, b.grade, q, 10 - q]);
});
downloadCSV('need.csv', r2);
} else if (act === 'export-stats') {
var g = {};
BOOKS.forEach(function (b) {
var k = b.grade || '—';
g[k] = g[k] || { t: 0, q: 0 };
g[k].t++; g[k].q += Number(b.qty) || 0;
});
var r3 = [['Класс', 'Названий', 'Всего экземпляров']];
Object.keys(g).sort(function (a, b) { return a - b; }).forEach(function (k) { r3.push([k, g[k].t, g[k].q]); });
downloadCSV('stats.csv', r3);
}
});
});
})();
</script>
</section>
<!-- ============ ЖУРНАЛ ============ -->
<section class="page" id="page-journal" data-title="Журнал операций" data-crumb="Кабинет библиотекаря · Данные">
<div class="phead rv">
<div><h2>Журнал операций библиотеки</h2><p>Все ваши действия в системе фиксируются: добавление, изменение количества, смена состояний, списание, импорт, экспорт и формирование потребности.</p></div>
<div class="ph-act"><button class="btn btn-ghost" data-act="export-journal"><svg><use href="#i-down"/></svg>Выгрузить журнал</button></div>
</div>
<div class="card rv">
<div class="card-h">
<div class="ch-ic"><svg><use href="#i-journal"/></svg></div>
<div><div class="ch-t">Записей: <span id="jourCount">0</span></div></div>
<div class="ch-act frow">
<div class="sel"><select id="jAct"><option value="">Все действия</option></select></div>
<div class="search-in"><svg><use href="#i-search"/></svg><input id="jourSearch" placeholder="Поиск по описанию…"></div>
</div>
</div>
<div class="twrap"><table><thead><tr><th>Дата и время</th><th>Действие</th><th>Описание</th></tr></thead><tbody id="tbodyJournal"></tbody></table></div>
</div>
</section>
<div class="foot">© 2026 <b>kitob.tj</b> · Единая информационная система учёта библиотечного фонда общеобразовательных учреждений · данные демонстрационные</div>
</main>
</div>
</div>

{{-- ========================================== --}}
{{-- ИСПРАВЛЕННЫЙ БЛОК АНКЕТЫ (БЕЗ БЛОКИРОВКИ)    --}}
{{-- ========================================== --}}
@if ($showOnboarding || !empty($libraryProfile))
<!-- MODAL: первичная анкета библиотеки -->
<style>
.onboarding-table tr.is-disabled td { opacity: .45; }
.onboarding-table tr.is-disabled input,
.onboarding-table tr.is-disabled select { background: #f3f4f6; }
</style>

@if (session('success'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('onboardingModal');
        if(modal) modal.classList.add('open');
    });
</script>
@endif

<div class="modal {{ session('success') ? 'open' : '' }}" id="onboardingModal" aria-modal="true" role="dialog" aria-labelledby="onboardingTitle">
<div class="back" data-close="onboardingModal"></div>
<div class="panel onboarding">
<form method="POST" action="{{ route('library.profile.store') }}">
@csrf
<div class="m-h"><div><h3 id="onboardingTitle">МАЪЛУМОТ</h3><div style="font-size:12px;color:var(--ink3);margin-top:3px">дар бораи китобхонаи муассисаи таълимӣ</div></div></div>
<div class="m-b">
    
    @if (session('success'))
        <div class="info-b" style="margin:0 0 14px; background: var(--ok-soft); border-color: var(--ok); color: var(--ok);">
            <svg><use href="#i-check"/></svg>
            <div>{{ session('success') }}</div>
        </div>
    @else
        <div class="info-b" style="margin:0 0 14px"><svg><use href="#i-file"/></svg><div>Пас аз тасдиқи дархост, лутфан маълумоти ибтидоии китобхонаро пур кунед. Шумо метавонед майдонҳои иловагиро дар поён илова кунед.</div></div>
    @endif

        @php
    $profile = $libraryProfile ?? [];
    $remainingSec = 0; 
    $profileEditable = true; 
    
    $onboardingFields = [
        'Суроғаи пурраи муассисаи таълимӣ' => 'address',
        'Китобхонаи таълимӣ дорад, миқдор' => 'school_libraries',
        'Масоҳати китобхонаи таълимӣ, м²' => 'school_library_area',
        'Ҳолати техникии бинои китобхонаи таълимӣ' => 'school_library_condition',
        'Китобхонаи бачаӣ дорад, миқдор' => 'children_libraries',
        'Масоҳати китобхонаи бачаӣ, м²' => 'children_library_area',
        'Ҳолати техникии бинои китобхонаи бачаӣ' => 'children_library_condition',
        'Кироатхона дорад (алоҳида)' => 'reading_room',
        'Миқдори ҷойи нишаст дар кироатхона' => 'reading_room_seats',
        'Воҳиди кории китобдорӣ' => 'librarian_positions',
        'Мудири китобхона воҳиди корӣ' => 'library_manager_positions',
        'Китобдор воҳиди корӣ' => 'librarian_staff_positions',
        'Маблағи дар соли ҷорӣ барои харидории китобҳои бадеӣ' => 'fiction_budget',
        'Хароҷот дар соли ҷорӣ' => 'current_expenses',
        'Таъминот бо компютер' => 'computers',
        'Таъминот бо принтер' => 'printers',
        'Шумораи умумии хонандагон дар муассиса' => 'students_total',
        'Таъминот бо китобҳои дарсӣ (%)' => 'textbook_coverage',
        'Теъдоди китобҳои дарсӣ' => 'textbooks_total',
        'Теъдоди китобҳои бадеӣ' => 'fiction_books_total',
        'Шумораи умумии китобдор дар муассиса' => 'librarians_total',
        'Дар панҷ соли охир чанд маротиба китобдор иваз шудааст' => 'staff_changes_5_years',
        'Бо барномаи Word кор карда метавонад' => 'word_skill',
        'Бо барномаи Excel кор карда метавонад' => 'excel_skill',
        'Бо барномаи Библиник кор карда метавонад' => 'biblionik_skill',
        'Бо барномаи КМ-1 кор карда метавонад' => 'km1_skill',
        'Бо барномаи ОК кор карда метавонад' => 'ok_skill',
    ];
    $choiceFields = ['school_library_condition', 'children_library_condition', 'reading_room', 'word_skill', 'excel_skill', 'biblionik_skill', 'km1_skill', 'ok_skill'];
    $skillFields = ['reading_room', 'word_skill', 'excel_skill', 'biblionik_skill', 'km1_skill', 'ok_skill'];

    // --- ПОЛЯ, ДОБАВЛЕННЫЕ АДМИНОМ (custom_form_fields) ---
    // Название такого поля задаёт администратор, поэтому библиотекарь его не редактирует —
    // он заполняет только значение. Ответы уходят в form_values через SaveCustomFieldsMiddleware.
    $adminFields = collect();
    $adminAnswers = [];
    try {
        $adminFields = \App\Models\CustomFormField::where('form_key', 'anketa')->orderBy('order')->get();

        if ($adminFields->isNotEmpty()) {
            $adminAnswers = \Illuminate\Support\Facades\DB::table('form_values')
                ->where('user_id', auth()->id())
                ->whereIn('field_id', $adminFields->pluck('id'))
                ->pluck('value', 'field_id')
                ->all();
        }
    } catch (\Exception $e) {}

    // --- СОБСТВЕННЫЕ ДОП. ПОЛЯ ПОЛЬЗОВАТЕЛЯ ---
    $userCustom = $profile['custom'] ?? [];
    $userLabels = [];
    $userValues = [];
    if (is_array($userCustom) && !empty($userCustom)) {
        if (isset($userCustom[0]['label']) || (is_object($userCustom[0]) && isset($userCustom[0]->label))) {
             $userLabels = array_column((array)$userCustom, 'label');
             $userValues = array_column((array)$userCustom, 'value');
        } else {
             $userLabels = array_keys($userCustom);
             $userValues = array_values($userCustom);
        }
    }

    $customLabels = old('custom_labels', $userLabels);
    $customValues = old('custom_values', $userValues);
    $customTotal = min(8, max(count($customLabels), count($customValues)));
    @endphp

    {{-- Fieldset без disabled --}}
    <fieldset style="border:0;padding:0;margin:0;min-width:0">
    <div class="twrap">
    <table class="onboarding-table">
    <thead><tr><th>№</th><th>Нишондод</th><th>Маълумот</th></tr></thead>
    <tbody>
    {{-- Убран required --}}
    <tr><td>1.</td><td>Муассиса</td><td><input name="institution" value="{{ old('institution', $profile['institution'] ?? auth()->user()->school?->name) }}"></td></tr>

    @foreach ($onboardingFields as $label => $key)
    <tr>
    <td>{{ $loop->iteration + 1 }}.</td>
    <td>{{ $label }}</td>
    <td>
    @if (in_array($key, $choiceFields, true))
    @php
    $options = in_array($key, $skillFields, true)
    ? ['ҳа', 'не', 'қисман']
    : ['хуб', 'қаноатбахш', 'таъмирталаб'];
    @endphp
    <select name="values[{{ $key }}]">
    <option value="">—</option>
    @foreach ($options as $option)
    <option value="{{ $option }}" {{ old('values.' . $key, $profile[$key] ?? '') === $option ? 'selected' : '' }}>{{ $option }}</option>
    @endforeach
    </select>
    @else
    <input name="values[{{ $key }}]" value="{{ old('values.' . $key, $profile[$key] ?? '') }}">
    @endif
    </td>
    </tr>
    @endforeach

    {{-- ── ПОЛЯ ОТ АДМИНИСТРАТОРА: подпись фиксирована, заполняется только значение ── --}}
    @foreach ($adminFields as $adminField)
    @php $answer = old('custom.' . $adminField->id, $adminAnswers[$adminField->id] ?? ''); @endphp
    <tr>
    <td>{{ count($onboardingFields) + $loop->iteration + 1 }}.</td>
    <td>
    {{ $adminField->label }}
    @if ($adminField->required)<span style="color:var(--red)"> *</span>@endif
    </td>
    <td>
    @if ($adminField->type === 'select')
    <select name="custom[{{ $adminField->id }}]" @if($adminField->required) required @endif>
    <option value="">—</option>
    @foreach ((array) $adminField->options as $option)
    <option value="{{ $option }}" {{ (string) $answer === (string) $option ? 'selected' : '' }}>{{ $option }}</option>
    @endforeach
    </select>
    @elseif ($adminField->type === 'textarea')
    <textarea name="custom[{{ $adminField->id }}]" rows="2" @if($adminField->required) required @endif>{{ $answer }}</textarea>
    @else
    <input type="{{ $adminField->type === 'number' ? 'number' : 'text' }}"
           name="custom[{{ $adminField->id }}]"
           value="{{ $answer }}"
           @if($adminField->required) required @endif>
    @endif
    </td>
    </tr>
    @endforeach

    {{-- ── АВТОМАТИЧЕСКОЕ ПОЯВЛЕНИЕ СОХРАНЕННЫХ ДОП. СТРОК ── --}}
    @for ($i = 0; $i < $customTotal; $i++)
    <tr class="custom-row">
    <td></td>
    <td><input name="custom_labels[]" value="{{ $customLabels[$i] ?? '' }}" placeholder="Номи нишондоди иловагӣ"></td>
    <td>
    <div class="cell-flex">
    <input name="custom_values[]" value="{{ $customValues[$i] ?? '' }}">
    <button type="button" class="row-remove" title="Нест кардан">&times;</button>
    </div>
    </td>
    </tr>
    @endfor
    </tbody>

    <tfoot>
    <tr>
    <td colspan="3" style="padding-top:8px">
    <button type="button" class="btn btn-ghost" id="addRowBtn">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
    Илова кардани майдон
    </button>
    <span id="rowsLeftHint" style="font-size:12px;color:var(--ink3);margin-left:6px">{{ $customTotal }} / 8</span>
    </td>
    </tr>
    </tfoot>
    </table>
    </div>
    </fieldset>
</div>
<div class="m-f">
    <button class="btn btn-primary" type="submit" id="saveBtn"><svg><use href="#i-check"/></svg>Захира кардан</button>
    <button class="btn btn-ghost" type="button" data-close="onboardingModal">Пӯшидан</button>
</div>
</form>
</div>
</div>

<style>
.onboarding-table .cell-flex{display:flex;align-items:center;gap:6px}
.onboarding-table .cell-flex input{flex:1;min-width:0}
.onboarding-table .row-remove{flex:0 0 auto;width:26px;height:26px;border:1px solid #d7dce3;border-radius:6px;background:#fff;color:var(--ink3);cursor:pointer;line-height:1; display:flex; align-items:center; justify-content:center; font-size:16px;}
.onboarding-table .row-remove:hover{color:#c0392b;border-color:#c0392b}
#addRowBtn svg{vertical-align:-2px;margin-right:4px}
#addRowBtn:disabled{opacity:.5;pointer-events:none}
</style>

<script>
(function () {
var MAX_CUSTOM = 8;
var modal = document.getElementById('onboardingModal');
if (!modal) return;
var tbody  = modal.querySelector('.onboarding-table tbody');
var addBtn = document.getElementById('addRowBtn');
var hint   = document.getElementById('rowsLeftHint');
if (!tbody || !addBtn) return;

function customRows() { return tbody.querySelectorAll('tr.custom-row'); }

function refresh() {
var rows = tbody.querySelectorAll('tr');
for (var i = 0; i < rows.length; i++) {
    if (rows[i].cells.length) {
        if(!rows[i].classList.contains('custom-row')) {
            rows[i].cells[0].textContent = (i + 1) + '.';
        } else {
            rows[i].cells[0].textContent = '';
        }
    }
}
var n = customRows().length;
if (hint) hint.textContent = n + ' / ' + MAX_CUSTOM;
addBtn.disabled = n >= MAX_CUSTOM;
}

function bindRemove(btn) {
btn.addEventListener('click', function () { btn.closest('tr').remove(); refresh(); });
}

function makeRow() {
var tr = document.createElement('tr');
tr.className = 'custom-row';
tr.innerHTML =
'<td></td>' +
'<td><input name="custom_labels[]" placeholder="Номи нишондоди иловагӣ"></td>' +
'<td><div class="cell-flex"><input name="custom_values[]">' +
'<button type="button" class="row-remove" title="Нест кардан">&times;</button></div></td>';
bindRemove(tr.querySelector('.row-remove'));
return tr;
}

addBtn.addEventListener('click', function () {
if (customRows().length >= MAX_CUSTOM) return;
var tr = makeRow();
tbody.appendChild(tr);
refresh();
tr.querySelector('input').focus();
});

tbody.querySelectorAll('tr.custom-row .row-remove').forEach(bindRemove);
refresh();
})();
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
/* ===== Автоблокировка связанных полей (опционально) ===== */
const deps = {
    reading_room: {
        targets: ['reading_room_seats'],
        blockWhen: v => v === 'не',
    },
    school_libraries: {
        targets: ['school_library_area', 'school_library_condition'],
        blockWhen: v => v.trim() === '' || v.trim() === '0',
    },
    children_libraries: {
        targets: ['children_library_area', 'children_library_condition'],
        blockWhen: v => v.trim() === '' || v.trim() === '0',
    },
};

const getField = key => document.querySelector(`[name="values[${key}]"]`);

const apply = key => {
    const src = getField(key);
    if (!src) return;
    const block = deps[key].blockWhen(src.value);
    deps[key].targets.forEach(t => {
        const el = getField(t);
        if (!el) return;
        el.disabled = block;
        el.closest('tr')?.classList.toggle('is-disabled', block);
    });
};

Object.keys(deps).forEach(key => {
    const src = getField(key);
    if (!src) return;
    src.addEventListener('change', () => apply(key));
    src.addEventListener('input',  () => apply(key));
    apply(key);
});

/* Таймер и полная блокировка формы УДАЛЕНЫ */
});
</script>
@endif

<!-- MODAL: подтверждение -->
<div class="modal" id="confirmModal">
<div class="back" data-close="confirmModal"></div>
<div class="panel" style="max-width:430px">
<div class="m-h"><h3 id="cTitle">Подтверждение</h3></div>
<div class="m-b"><p id="cMsg" style="color:var(--ink2);line-height:1.6"></p></div>
<div class="m-f"><button class="btn btn-ghost" data-close="confirmModal">Отмена</button><button class="btn btn-danger" id="cYes">Подтвердить</button></div>
</div>
</div>

<div id="toasts"></div>

<script>
const CATALOG=[
{id:1,t:'Букварь',a:'Городецкая И. Н.',g:1,s:'Русский язык',lang:'Русский',y:2023,norm:1},
{id:2,t:'Русский язык. 5 класс',a:'Баранов М. Т.',g:5,s:'Русский язык',lang:'Русский',y:2022,norm:1},
{id:3,t:'Математика. 6 класс',a:'Виленкин Н. Я.',g:6,s:'Математика',lang:'Русский',y:2021,norm:1},
{id:4,t:'Алгебра. 8 класс',a:'Макарычев Ю. Н.',g:8,s:'Математика',lang:'Русский',y:2023,norm:1},
{id:5,t:'Геометрия. 10 класс',a:'Атанасян Л. С.',g:10,s:'Математика',lang:'Русский',y:2020,norm:1},
{id:6,t:'Физика. 9 класс',a:'Пёрышкин А. В.',g:9,s:'Физика',lang:'Русский',y:2022,norm:1},
{id:7,t:'Химия. 8 класс',a:'Габриелян О. С.',g:8,s:'Химия',lang:'Русский',y:2021,norm:1},
{id:8,t:'История России. 10 класс',a:'Торкунов А. В.',g:10,s:'История',lang:'Русский',y:2023,norm:1},
{id:9,t:'Информатика. 7 класс',a:'Босова Л. Л.',g:7,s:'Информатика',lang:'Русский',y:2022,norm:1},
{id:10,t:'Литература. 5 класс',a:'Коровина В. Я.',g:5,s:'Литература',lang:'Русский',y:2021,norm:1},
{id:11,t:'Биология. 6 класс',a:'Пономарёва И. Н.',g:6,s:'Биология',lang:'Русский',y:2020,norm:1},
{id:12,t:'Английский язык. 3 класс',a:'Кузовлев В. П.',g:3,s:'Иностранный язык',lang:'Английский',y:2022,norm:1},
{id:13,t:'Обществознание. 9 класс',a:'Боголюбов Л. Н.',g:9,s:'Обществознание',lang:'Русский',y:2023,norm:1},
{id:14,t:'География. 9 класс',a:'Баринова И. И.',g:9,s:'География',lang:'Русский',y:2022,norm:1}
];
let fid=100;
let FUND=[
{id:1,bk:1,nw:30,good:62,ok:28,dam:12,off:8},
{id:2,bk:2,nw:22,good:58,ok:30,dam:9,off:5},
{id:3,bk:3,nw:26,good:54,ok:27,dam:8,off:4},
{id:4,bk:4,nw:18,good:47,ok:22,dam:7,off:3},
{id:5,bk:6,nw:16,good:44,ok:21,dam:8,off:4},
{id:6,bk:7,nw:14,good:41,ok:19,dam:9,off:5},
{id:7,bk:8,nw:15,good:40,ok:18,dam:6,off:3},
{id:8,bk:10,nw:20,good:49,ok:24,dam:5,off:2},
{id:9,bk:11,nw:17,good:43,ok:20,dam:7,off:3},
{id:10,bk:9,nw:15,good:39,ok:17,dam:6,off:3},
{id:11,bk:5,nw:10,good:30,ok:14,dam:8,off:6},
{id:12,bk:12,nw:19,good:46,ok:22,dam:6,off:2},
{id:13,bk:14,nw:12,good:38,ok:18,dam:9,off:5}
];
CATALOG.splice(0, CATALOG.length, ...<?php echo json_encode($catalogData ?? [], JSON_UNESCAPED_UNICODE); ?>);
FUND = <?php echo json_encode($fundData ?? [], JSON_UNESCAPED_UNICODE); ?>;
const NEED_BKS=CATALOG.map(book=>book.id);
const ACT_LABEL={create:['Добавление','b-grn'],edit:['Изменение','b-gold'],state:['Состояние','b-gold'],writeoff:['Списание','b-warn'],delete:['Удаление','b-red'],import:['Импорт','b-grn'],export:['Экспорт','b-neu'],need:['Потребность','b-grn'],login:['Вход','b-neu']};
let LOG=[
{dt:'26.07.2026 12:40',act:'import',obj:'Импорт Excel: обновлено 214 позиций фонда'},
{dt:'26.07.2026 10:15',act:'edit',obj:'Изменение количества: «Математика. 6 класс» (+15 экз.)'},
{dt:'25.07.2026 16:02',act:'writeoff',obj:'Списано 12 экз.: «Химия. 8 класс»'},
{dt:'25.07.2026 11:30',act:'create',obj:'Добавлено в фонд: «Букварь» (30 экз.)'},
{dt:'24.07.2026 14:20',act:'export',obj:'Экспорт отчёта по школе в Excel'},
{dt:'24.07.2026 09:05',act:'login',obj:'Вход в систему, сеанс подтверждён'}
];
LOG = <?php echo json_encode($operationData ?? [], JSON_UNESCAPED_UNICODE); ?>;
let DEMANDS=[{id:1,name:'Потребность на 2026/2027 учебный год',date:'15.06.2026',items:9,total:284,status:'Направлена'}];
const IMP_DEMO=[{bk:3,q:15,c:'good'},{bk:4,q:10,c:'nw'},{bk:6,q:6,c:'good'},{bk:10,q:8,c:'ok'},{bk:1,q:12,c:'nw'}];
const ui={page:'overview',openRow:null,addBk:null,addQty:10,charts:{},statsInit:false,confirmCb:null,impRows:null};

const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
const fmt=n=>Number(n).toLocaleString('ru-RU');
const esc=s=>String(s).replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const bk=id=>CATALOG.find(c=>c.id===id);
const total=f=>f.nw+f.good+f.ok+f.dam+f.off;
const usable=f=>f.nw+f.good+f.ok;
function toast(t,s,type='ok'){
const el=document.createElement('div');el.className='toast '+type;
const ic=type==='err'?'i-x':type==='warn'?'i-alert':'i-check';
el.innerHTML=`<div class="t-ic"><svg><use href="#${ic}"/></svg></div><div><div class="t-t">${esc(t)}</div>${s?`<div class="t-s">${esc(s)}</div>`:''}</div>`;
$('#toasts').appendChild(el);
setTimeout(()=>{el.classList.add('out');setTimeout(()=>el.remove(),300)},3400);
}
function confirmDlg(title,msg,cb,danger=true){
$('#cTitle').textContent=title;$('#cMsg').textContent=msg;ui.confirmCb=cb;
const y=$('#cYes');y.className='btn '+(danger?'btn-danger':'btn-primary');y.textContent=danger?'Подтвердить':'Выполнить';
openModal('confirmModal');
}
function openModal(id){$('#'+id).classList.add('open')}
function closeModal(id){$('#'+id).classList.remove('open')}
function nowStamp(){const n=new Date(),p=x=>String(x).padStart(2,'0');return `${p(n.getDate())}.${p(n.getMonth()+1)}.${n.getFullYear()} ${p(n.getHours())}:${p(n.getMinutes())}`}
function logAct(act,obj){
LOG.unshift({dt:nowStamp(),act,obj});if(ui.page==='journal')renderJournal();if(ui.page==='overview')renderLog();
fetch("{{ route('library.operations.store') }}",{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},body:JSON.stringify({action:act,description:obj})}).catch(()=>{});
}
function downloadBlob(content,name,type='text/csv;charset=utf-8'){const b=new Blob([content],{type});const u=URL.createObjectURL(b);const a=document.createElement('a');a.href=u;a.download=name;a.click();URL.revokeObjectURL(u)}
function fundRequest(url,body={},method='POST'){
return fetch(url,{method,headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},body:method==='DELETE'?null:JSON.stringify(body)})
.then(async r=>{const data=await r.json();if(!r.ok)throw new Error(data.message||'Ошибка сохранения');return data});
}

function needRows(){
return NEED_BKS.map(id=>{
const b=bk(id);const st=STUDENTS[b.g]||0;const req=st*b.norm;
const rows=FUND.filter(f=>f.bk===id);
const av=rows.reduce((s,f)=>s+usable(f),0);
const def=Math.max(0,req-av);
const prov=req?Math.min(100,Math.round(av/req*100)):100;
return {bk:id,b,st,req,av,def,prov,inFund:rows.length>0};
});
}
function schoolTotals(){
const copies=FUND.reduce((s,f)=>s+total(f),0);
const us=FUND.reduce((s,f)=>s+usable(f),0);
const dam=FUND.reduce((s,f)=>s+f.dam,0);
const off=FUND.reduce((s,f)=>s+f.off,0);
const students=Object.values(STUDENTS).reduce((a,b)=>a+b,0);
const nr=needRows();
const reqT=nr.reduce((s,r)=>s+r.req,0);
const avT=nr.reduce((s,r)=>s+r.av,0);
const defT=nr.reduce((s,r)=>s+r.def,0);
const prov=reqT?Math.round(avT/reqT*100):100;
return {copies,us,dam,off,students,reqT,avT,defT,prov,titles:FUND.length};
}

function navTo(page){
ui.page=page;
$$('.s-item').forEach(a=>a.classList.toggle('active',a.dataset.nav===page));
$$('.page').forEach(p=>p.classList.toggle('active',p.id==='page-'+page));
const sec=$('#page-'+page);
$('#pageTitle').textContent=sec.dataset.title;$('#crumb').textContent=sec.dataset.crumb;
reveal(sec);
if(page==='overview'){renderOverview();runCounters(sec);}
if(page==='fund')renderFund();
if(page==='catalog')renderCatalog();
if(page==='need')renderNeed();
if(page==='journal')renderJournal();
if(page==='omor')updateOmorTotals();
if(page==='stats'){renderStatKpis();renderTopDef();if(!ui.statsInit){buildStatCharts();ui.statsInit=true}else resizeCharts();}
closeSidebar();$$('.drop').forEach(x=>x.classList.remove('open'));
window.scrollTo({top:0,behavior:'smooth'});
}
function reveal(sec){sec.querySelectorAll('.rv').forEach((el,i)=>{el.classList.remove('in');void el.offsetWidth;el.style.transitionDelay=(i*45)+'ms';el.classList.add('in')})}
function resizeCharts(){Object.values(ui.charts).forEach(c=>{try{c.resize()}catch(e){}})}

function runCounters(scope){
scope.querySelectorAll('.cnt').forEach(el=>{
const to=parseFloat(el.dataset.to||el.textContent.replace(/\D/g,''))||0;
const dec=parseInt(el.dataset.dec||0);const start=performance.now(),dur=900;
function step(t){const p=Math.min(1,(t-start)/dur);const e=1-Math.pow(1-p,3);const v=to*e;
el.textContent=dec?v.toFixed(dec).replace('.',','):fmt(Math.round(v));
if(p<1)requestAnimationFrame(step);}
requestAnimationFrame(step);
});
}
function setCnt(id,val){const el=$('#'+id);el.dataset.to=val;runCounters(el.parentElement);}

function renderOverview(){
const t=schoolTotals();
setCnt('pmStudents',t.students);setCnt('pmCopies',t.copies);setCnt('pmTitles',t.titles);setCnt('pmProv',t.prov);
const bar=$('#pmProvBar');bar.className=t.prov>=85?'p-ok':t.prov>=70?'p-warn':'p-red';
bar.dataset.w=t.prov;requestAnimationFrame(()=>requestAnimationFrame(()=>bar.style.width=t.prov+'%'));
$('#pmDeficit').textContent=fmt(t.defT)+' экз.';
$('#kpiGrid').innerHTML=[
['Учеников',fmt(t.students),'в 11 классах','grn'],
['Экземпляров',fmt(t.copies),'всего в фонде',''],
['Пригодных',fmt(t.us),'новые + хорошие + удовл.','grn'],
['Повреждённых',fmt(t.dam),'требуют оценки','gld'],
['Списанных',fmt(t.off),'исключены из фонда',''],
['Обеспеченность',t.prov+'%','по формуле системы','grn'],
['Дефицит',fmt(t.defT),'необходимо закупить','red']
].map(k=>`<div class="kpi ${k[3]}"><div class="kl">${k[0]}</div><div class="kv">${k[1]}</div><div class="ks">${k[2]}</div></div>`).join('');
renderCritical();renderLog();updateDonut(t);
}
function renderCritical(){
const crit=needRows().filter(r=>r.prov<80).sort((a,b)=>a.prov-b.prov).slice(0,5);
$('#criticalList').innerHTML=crit.length?crit.map(r=>{
const cls=r.prov<60?'p-red':'p-warn';
return `<div class="litem"><div class="li-mid"><div class="li-t">${esc(r.b.t)}</div><div class="li-s">${r.b.g} класс · не хватает ${fmt(r.def)} экз.</div>
<div class="pbar" style="margin-top:7px"><span class="${cls}" data-w="${r.prov}"></span></div></div>
<div style="text-align:right;min-width:56px"><div style="font-weight:800;color:${r.prov<60?'var(--red)':'var(--warn)'}">${r.prov}%</div></div></div>`;
}).join(''):`<div class="empty">Дефицита нет ✓</div>`;
animBars($('#criticalList'));
}
function renderLog(){
$('#logList').innerHTML=LOG.slice(0,6).map(j=>{
const[,cls]=ACT_LABEL[j.act]||['—','b-neu'];
return `<div class="log-i"><span class="lt">${j.dt.slice(0,10)}</span><span class="badge ${cls}" style="flex:0 0 auto">${ACT_LABEL[j.act][0]}</span><span style="color:var(--ink2)">${esc(j.obj)}</span></div>`;
}).join('');
}
function animBars(scope){scope.querySelectorAll('.pbar span').forEach(sp=>{const w=sp.dataset.w;sp.style.width='0';requestAnimationFrame(()=>requestAnimationFrame(()=>sp.style.width=w+'%'))})}

function renderCatalog(){
const g=$('#cGrade').value,s=$('#cSubject').value,q=($('#catSearch').value||$('#globalSearch').value||'').toLowerCase();
let list=CATALOG.filter(b=>(!g||b.g==g)&&(!s||b.s===s)&&(!q||(b.t+b.a).toLowerCase().includes(q)));
$('#catCount').textContent=list.length;
$('#tbodyCatalog').innerHTML=list.map(b=>{
const rows=FUND.filter(f=>f.bk===b.id);const inF=rows.reduce((s,f)=>s+total(f),0);
return `<tr><td><div class="ttl">${esc(b.t)}</div><div class="sub">${esc(b.a)}</div></td>
<td class="num"><span class="tag">${b.g} кл.</span></td><td>${esc(b.s)}</td><td>${esc(b.lang)}</td>
<td class="num">${b.y}</td><td class="num">${b.norm}</td>
<td class="num">${rows.length?`<b>${fmt(inF)}</b> экз.`:'<span class="sub">нет в фонде</span>'}</td>
<td class="num"><button class="btn btn-primary btn-sm" data-act="add-open" data-id="${b.id}"><svg><use href="#i-plus"/></svg>В фонд</button></td></tr>`;
}).join('')||`<tr><td colspan="8" class="empty">Учебники не найдены</td></tr>`;
}

function renderNeed(){
const nr=needRows();const t=schoolTotals();
$('#needSummary').innerHTML=`
<div class="ns"><div class="nl">Требуется всего</div><div class="nv">${fmt(t.reqT)}</div><div class="nsu">экземпляров по нормативу</div></div>
<div class="ns"><div class="nl">Пригодно в фонде</div><div class="nv">${fmt(t.avT)}</div><div class="nsu">новые, хорошие, удовлетворительные</div></div>
<div class="ns hot"><div class="nl">Дефицит</div><div class="nv" style="color:var(--gold2)">${fmt(t.defT)}</div><div class="nsu">экземпляров необходимо закупить</div></div>
<div class="ns"><div class="nl">Обеспеченность</div><div class="nv">${t.prov}%</div><div class="nsu">пригодные ÷ требуемое × 100</div></div>`;
const q=($('#globalSearch').value||'').toLowerCase();
let list=nr.filter(r=>!q||r.b.t.toLowerCase().includes(q));
$('#tbodyNeed').innerHTML=list.map(r=>{
const cls=r.prov>=85?'p-ok':r.prov>=70?'p-warn':'p-red';
const st=r.prov>=85?['Обеспечена','b-ok']:r.prov>=70?['Частично','b-warn']:r.inFund?['Дефицит','b-red']:['Нет в фонде','b-red'];
return `<tr><td><div class="ttl">${esc(r.b.t)}</div><div class="sub">${esc(r.b.a)}</div></td>
<td class="num"><span class="tag">${r.b.g} кл.</span></td><td class="num">${fmt(r.st)}</td><td class="num">${r.b.norm}</td>
<td class="num"><b>${fmt(r.req)}</b></td><td class="num">${fmt(r.av)}</td>
<td class="num" style="color:${r.def>0?'var(--red)':'var(--ok)'};font-weight:700">${r.def>0?'−'+fmt(r.def):'0'}</td>
<td><div style="display:flex;align-items:center;gap:8px"><div class="pbar" style="flex:1"><span class="${cls}" data-w="${r.prov}"></span></div><span style="font-size:12px;font-weight:700;min-width:36px;text-align:right">${r.prov}%</span></div></td>
<td><span class="badge ${st[1]}">${st[0]}</span></td></tr>`;
}).join('');
animBars($('#tbodyNeed'));
renderDemands();
const crit=nr.filter(r=>r.prov<70).length;$('#navNeed').textContent=crit;$('#navNeed').style.display=crit?'grid':'none';
}
function renderDemands(){
$('#tbodyDemands').innerHTML=DEMANDS.map(d=>`<tr><td><div class="ttl">${esc(d.name)}</div></td><td>${d.date}</td>
<td class="num">${d.items}</td><td class="num"><b>${fmt(d.total)}</b></td>
<td><span class="badge ${d.status==='Направлена'?'b-grn':'b-gold'}">${d.status}</span></td>
<td class="num"><button class="ib" data-act="demand-dl" data-id="${d.id}" data-tip="Скачать CSV"><svg><use href="#i-down"/></svg></button></td></tr>`).join('');
}
function openNeedModal(){
const nr=needRows().filter(r=>r.def>0).sort((a,b)=>b.def-a.def);
const tot=nr.reduce((s,r)=>s+r.def,0);
$('#needBody').innerHTML=`
<div class="field"><label>Период заявки</label><select id="ndPeriod"><option>2026/2027 учебный год</option><option>I полугодие 2026/2027</option><option>Дозакупка — текущий период</option></select></div>
<div class="twrap" style="border:1px solid var(--line2);border-radius:10px;max-height:280px;overflow:auto">
<table><thead><tr><th>Учебник</th><th class="num">Класс</th><th class="num">Дефицит</th></tr></thead>
<tbody>${nr.map(r=>`<tr><td>${esc(r.b.t)}</td><td class="num">${r.b.g}</td><td class="num" style="font-weight:700;color:var(--red)">${fmt(r.def)} экз.</td></tr>`).join('')}</tbody></table>
</div>
<div class="info-b" style="margin:14px 0 0"><svg><use href="#i-target"/></svg><div>Итого к закупке: <b>${fmt(tot)} экз.</b> по ${nr.length} наименованиям. Заявка будет зафиксирована в журнале и доступна для экспорта.</div></div>`;
ui.needDraft={items:nr.length,total:tot,rows:nr};
openModal('needModal');
}

function renderJournal(){
const a=$('#jAct').value,q=($('#jourSearch').value||$('#globalSearch').value||'').toLowerCase();
let list=LOG.filter(j=>(!a||j.act===a)&&(!q||j.obj.toLowerCase().includes(q)));
$('#jourCount').textContent=list.length;
$('#tbodyJournal').innerHTML=list.map(j=>{const[l,cls]=ACT_LABEL[j.act]||[j.act,'b-neu'];
return `<tr><td style="white-space:nowrap;font-variant-numeric:tabular-nums">${j.dt}</td><td><span class="badge ${cls}">${l}</span></td><td>${esc(j.obj)}</td></tr>`;
}).join('')||`<tr><td colspan="3" class="empty">Записей нет</td></tr>`;
}
function updateOmorTotals(){
$$('#page-omor [data-total]').forEach(cell=>{
const [language,field]=cell.dataset.total.split('-');
cell.textContent=[...document.querySelectorAll(`input[name$="[${language}][${field}]"]`)].reduce((sum,input)=>sum+(Number(input.value)||0),0);
});
}

function renderStatKpis(){
const t=schoolTotals();
$('#statKpis').innerHTML=`
<div class="ns"><div class="nl">Обеспеченность</div><div class="nv">${t.prov}%</div><div class="nsu">пригодные ÷ потребность</div></div>
<div class="ns hot"><div class="nl">Дефицит</div><div class="nv" style="color:var(--gold2)">${fmt(t.defT)}</div><div class="nsu">экземпляров к закупке</div></div>
<div class="ns"><div class="nl">Списано (всего)</div><div class="nv">${fmt(t.off)}</div><div class="nsu">исключено из фонда</div></div>
<div class="ns"><div class="nl">Новые экземпляры</div><div class="nv">${fmt(FUND.reduce((s,f)=>s+f.nw,0))}</div><div class="nsu">поступили за учебный год</div></div>`;
}
function renderTopDef(){
const top=needRows().filter(r=>r.def>0).sort((a,b)=>b.def-a.def).slice(0,6);
$('#tbodyTopDef').innerHTML=top.map(r=>{
const cls=r.prov>=85?'p-ok':r.prov>=70?'p-warn':'p-red';
return `<tr><td><div class="ttl">${esc(r.b.t)}</div></td><td class="num"><span class="tag">${r.b.g} кл.</span></td>
<td class="num">${fmt(r.req)}</td><td class="num">${fmt(r.av)}</td>
<td class="num" style="font-weight:700;color:var(--red)">−${fmt(r.def)}</td>
<td><div style="display:flex;align-items:center;gap:8px"><div class="pbar" style="flex:1"><span class="${cls}" data-w="${r.prov}"></span></div><span style="font-size:12px;font-weight:700;min-width:36px;text-align:right">${r.prov}%</span></div></td></tr>`;
}).join('');
animBars($('#tbodyTopDef'));
}

function parseImport(name){
const prog=$('#iprog'),bar=$('#iprogBar');prog.style.display='block';bar.style.width='0';
let p=0;const iv=setInterval(()=>{p+=Math.random()*16+5;if(p>=100){p=100;clearInterval(iv);
setTimeout(()=>{prog.style.display='none';ui.impRows=IMP_DEMO;
$('#impFile').textContent=name+' · 5 строк';
$('#tbodyImport').innerHTML=IMP_DEMO.map(r=>{const b=bk(r.bk);
return `<tr><td><div class="ttl">${esc(b.t)}</div></td><td class="num">${b.g}</td><td class="num" style="color:var(--ok);font-weight:700">+${r.q} экз.</td><td><span class="tag">${COND[r.c]}</span></td></tr>`;}).join('');
$('#importPreview').style.display='block';
toast('Файл обработан','Обнаружено 5 строк для обновления фонда','ok');},350);}
bar.style.width=p+'%';},110);
}
function uploadImport(file){
if(!file)return;
const form=new FormData();form.append('file',file);
const prog=$('#iprog'),bar=$('#iprogBar');prog.style.display='block';bar.style.width='45%';
fetch("{{ route('library.fund.import') }}",{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},body:form})
.then(async r=>{const data=await r.json();if(!r.ok)throw new Error(data.message||'Ошибка импорта');return data})
.then(data=>{bar.style.width='100%';toast('Импорт завершён',data.message+(data.errors?.length?` Ошибок: ${data.errors.length}.`:''),'ok');setTimeout(()=>location.reload(),600)})
.catch(e=>{prog.style.display='none';toast('Не удалось импортировать',e.message,'err')});
}
function applyImport(){
if(!ui.impRows)return;let n=0;
ui.impRows.forEach(r=>{const row=FUND.find(f=>f.bk===r.bk);
if(row){row[r.c]+=r.q}else{FUND.push({id:++fid,bk:r.bk,nw:r.c==='nw'?r.q:0,good:r.c==='good'?r.q:0,ok:r.c==='ok'?r.q:0,dam:0,off:0})}
n+=r.q;});
logAct('import',`Импорт Excel: добавлено/обновлено ${n} экз. (${ui.impRows.length} позиций)`);
ui.impRows=null;$('#importPreview').style.display='none';
afterFundChange();toast('Импорт завершён',`В фонд внесено ${n} экземпляров`,'ok');
}

function exportFund(){window.location.href="{{ route('library.fund.export') }}";}
function exportNeed(){let c='\uFEFFУчебник;Класс;Учеников;Норма;Требуется;Пригодно;Дефицит;Обеспеченность%\n';
needRows().forEach(r=>c+=`"${r.b.t}";${r.b.g};${r.st};${r.b.norm};${r.req};${r.av};${r.def};${r.prov}\n`);
downloadBlob(c,'potrebnost_sch14.csv');logAct('export','Экспорт расчёта потребности');toast('Потребность выгружена','potrebnost_sch14.csv','ok');}
function exportStats(){const t=schoolTotals();
const rows=[['Обучающихся',fmt(t.students)],['Классов','11'],['Экземпляров всего',fmt(t.copies)],['Пригодных',fmt(t.us)],['Повреждённых',fmt(t.dam)],['Списанных',fmt(t.off)],['Обеспеченность',t.prov+'%'],['Дефицит',fmt(t.defT)+' экз.']];
let c='\uFEFFПоказатель;Значение\n';rows.forEach(r=>c+=`"${r[0]}";"${r[1]}"\n`);
downloadBlob(c,'statistika_sch14.csv');logAct('export','Экспорт статистики школы');toast('Статистика выгружена','statistika_sch14.csv','ok');}
function exportTemplate(){downloadBlob('\uFEFFНазвание учебника;Класс;Количество;Состояние\n"Математика. 6 класс";6;15;Хорошее состояние\n"Букварь";1;10;Новая\n','shablon_importa.csv');
toast('Шаблон скачан','shablon_importa.csv','ok');}
function exportJournal(){let c='\uFEFFДата;Действие;Описание\n';LOG.forEach(j=>c+=`"${j.dt}";"${j.act}";"${j.obj}"\n`);
downloadBlob(c,'journal_sch14.csv');toast('Журнал выгружен','journal_sch14.csv','ok');}

function refreshBadges(){
const crit=needRows().filter(r=>r.prov<70).sort((a,b)=>a.prov-b.prov);
$('#bellBadge').textContent=crit.length;$('#bellBadge').style.display=crit.length?'grid':'none';
$('#navNeed').textContent=crit.length;$('#navNeed').style.display=crit.length?'grid':'none';
$('#bellList').innerHTML=crit.length?crit.slice(0,4).map(r=>`
<button class="drop-item" data-act="nav" data-page="need"><div class="di-ic" style="background:var(--red-soft)"><svg style="stroke:var(--red)"><use href="#i-alert"/></svg></div>
<div style="flex:1;min-width:0"><div class="di-t">${esc(r.b.t)}</div><div class="di-s">${r.b.g} класс · обеспеченность ${r.prov}% · дефицит ${fmt(r.def)} экз.</div></div></button>`).join('')
:`<div style="padding:14px;text-align:center;color:var(--ink3);font-size:12.5px">Критического дефицита нет</div>`;
}

function populateFilters(){
const fg=$('#fGrade'),cg=$('#cGrade');
if(fg.options.length<=1){const o=[...Array(11)].map((_,i)=>`<option value="${i+1}">${i+1} класс</option>`).join('');fg.innerHTML='<option value="">Все классы</option>'+o;cg.innerHTML='<option value="">Все классы</option>'+o;}
const cs=$('#cSubject');
if(cs.options.length<=1)cs.innerHTML='<option value="">Все предметы</option>'+[...new Set(CATALOG.map(b=>b.s))].sort((a,b)=>a.localeCompare(b,'ru')).map(s=>`<option>${s}</option>`).join('');
const ja=$('#jAct');
if(ja.options.length<=1)ja.innerHTML='<option value="">Все действия</option>'+Object.entries(ACT_LABEL).map(([k,v])=>`<option value="${k}">${v[0]}</option>`).join('');
}

function setTheme(t){document.documentElement.dataset.theme=t;localStorage.setItem('eis-theme',t);rebuildCharts();}

document.addEventListener('click',e=>{
const nav=e.target.closest('[data-nav]');if(nav){navTo(nav.dataset.nav);return}
const close=e.target.closest('[data-close]');if(close){closeModal(close.dataset.close);return}
const a=e.target.closest('[data-act]');if(!a)return;const act=a.dataset.act,id=+a.dataset.id;
switch(act){
case 'nav':navTo(a.dataset.page);break;
case 'theme':setTheme(document.documentElement.dataset.theme==='dark'?'light':'dark');break;
case 'logout':confirmDlg('Завершение сеанса','Вы действительно хотите завершить сеанс работы в кабинете библиотекаря?',()=>{closeModal('confirmModal');toast('Сеанс завершён','Для продолжения работы выполните вход','warn')},false);break;
case 'onboarding-open':openModal('onboardingModal');break;
case 'tog':{ui.openRow=ui.openRow===id?null:id;renderFund();break}
case 'qty':{const f=FUND.find(x=>x.id===id);const d=+a.dataset.d;
fundRequest("{{ route('library.fund.adjust') }}",{textbook_id:f.bk,status:'good',delta:d}).then(()=>location.reload()).catch(e=>toast('Не удалось изменить количество',e.message,'err'));break}
case 'cqty':{const f=FUND.find(x=>x.id===id);const c=a.dataset.c;const d=+a.dataset.d;
const statuses={nw:'new',good:'good',ok:'satisfactory',dam:'damaged',off:'written_off'};
fundRequest("{{ route('library.fund.adjust') }}",{textbook_id:f.bk,status:statuses[c],delta:d}).then(()=>location.reload()).catch(e=>toast('Не удалось изменить состояние',e.message,'err'));break}
case 'wo':{const f=FUND.find(x=>x.id===id);
if(f.dam===0){toast('Нет повреждённых экземпляров','Нечего списывать','warn');return}
const n=f.dam;confirmDlg('Списание учебников',`Списать ${n} повреждённых экз. «${bk(f.bk).t}»? Они будут переведены в состояние «Списанная».`,()=>{
fundRequest("{{ url('/library/fund') }}/" + f.bk + "/write-off").then(()=>location.reload()).catch(e=>toast('Не удалось списать книги',e.message,'err'));});break}
case 'fdel':{const f=FUND.find(x=>x.id===id);
confirmDlg('Удаление позиции',`Удалить «${bk(f.bk).t}» из фонда школы? Действие необратимо.`,()=>{
fundRequest("{{ url('/library/fund') }}/" + f.bk,{},"DELETE").then(()=>location.reload()).catch(e=>toast('Не удалось удалить позицию',e.message,'err'));});break}
case 'add-open':{const b=bk(id);ui.addBk=id;ui.addQty=10;$('#addQty').textContent=10;
$('#addTitle').textContent=b.t;$('#addAuthor').textContent=b.a+' · '+b.y+' г.';
$('#addTags').innerHTML=`<span class="tag">${b.g} класс</span><span class="tag">${b.s}</span><span class="tag">${b.lang} язык</span><span class="tag">норма: ${b.norm}/уч.</span>`;
openModal('addModal');break}
case 'q':{ui.addQty=Math.max(1,Math.min(500,ui.addQty+ +a.dataset.d));$('#addQty').textContent=ui.addQty;break}
case 'add-save':{const b=bk(ui.addBk);const q=ui.addQty;
fetch("{{ route('library.fund.store') }}",{
method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
body:JSON.stringify({textbook_id:ui.addBk,quantity:q,status:'new'})
}).then(async r=>{if(!r.ok)throw new Error((await r.json()).message||'Ошибка сохранения');return r.json()})
.then(()=>{closeModal('addModal');toast('Учебник добавлен в фонд',`${b.t} · +${q} экз.`,'ok');setTimeout(()=>location.reload(),500)})
.catch(e=>toast('Не удалось сохранить',e.message,'err'));break}
case 'need-open':openNeedModal();break;
case 'need-save':{const d=ui.needDraft;
fundRequest("{{ route('library.purchase-requests.store') }}",{period:$('#ndPeriod').value}).then(result=>{closeModal('needModal');toast('Заявка отправлена',`Администратору отправлено ${result.total} экз.`,'ok');setTimeout(()=>location.reload(),500)}).catch(e=>toast('Не удалось отправить заявку',e.message,'err'));
break;
DEMANDS.unshift({id:++fid,name:`Потребность — ${$('#ndPeriod').value}`,date:'26.07.2026',items:d.items,total:d.total,status:'Сформирована'});
closeModal('needModal');renderDemands();
logAct('need',`Сформирована заявка: ${d.items} позиций, ${fmt(d.total)} экз.`);
let c='\uFEFFУчебник;Класс;Дефицит\n';d.rows.forEach(r=>c+=`"${r.b.t}";${r.b.g};${r.def}\n`);
downloadBlob(c,'zayavka_potrebnost.csv');
toast('Заявка сформирована',`${d.items} позиций · ${fmt(d.total)} экз. · CSV выгружен`,'ok');break}
case 'demand-dl':{const d=DEMANDS.find(x=>x.id===id);
let c='\uFEFFЗаявка;Дата;Позиций;Экземпляров\n';c+=`"${d.name}";"${d.date}";${d.items};${d.total}\n`;
downloadBlob(c,`zayavka_${d.id}.csv`);toast('Заявка скачана',d.name,'ok');break}
case 'export-fund':exportFund();break;
case 'export-need':exportNeed();break;
case 'export-stats':exportStats();break;
case 'export-template':exportTemplate();break;
case 'export-journal':exportJournal();break;
}
});

$('#globalSearch').addEventListener('input',()=>{const p=ui.page;
if(p==='fund')renderFund();else if(p==='catalog')renderCatalog();else if(p==='need')renderNeed();else if(p==='journal')renderJournal();});
$('#fundSearch').addEventListener('input',renderFund);
$('#fGrade').addEventListener('change',renderFund);
$('#fCond').addEventListener('change',renderFund);
$('#catSearch').addEventListener('input',renderCatalog);
$('#cGrade').addEventListener('change',renderCatalog);
$('#cSubject').addEventListener('change',renderCatalog);
$('#jAct').addEventListener('change',renderJournal);
$('#jourSearch').addEventListener('input',renderJournal);
$$('.omor-input').forEach(input=>input.addEventListener('input',updateOmorTotals));

const dz=$('#dzone');
dz.addEventListener('click',()=>$('#fileInput').click());
dz.addEventListener('dragover',e=>{e.preventDefault();dz.classList.add('drag')});
dz.addEventListener('dragleave',()=>dz.classList.remove('drag'));
dz.addEventListener('drop',e=>{e.preventDefault();dz.classList.remove('drag');uploadImport(e.dataTransfer.files[0]);});
$('#fileInput').addEventListener('change',e=>uploadImport(e.target.files[0]));
$('#demoFileBtn').addEventListener('click',()=>parseImport('fond_sch14_demo.xlsx'));
$('#impApply').addEventListener('click',applyImport);
$('#impCancel').addEventListener('click',()=>{ui.impRows=null;$('#importPreview').style.display='none'});

function toggleDrop(id){const d=$('#'+id);const open=d.classList.contains('open');$$('.drop').forEach(x=>x.classList.remove('open'));if(!open)d.classList.add('open')}
$('#bellBtn').addEventListener('click',e=>{e.stopPropagation();toggleDrop('bellDrop')});
$('#userBtn').addEventListener('click',e=>{e.stopPropagation();toggleDrop('userDrop')});
document.addEventListener('click',e=>{if(!e.target.closest('.drop')&&!e.target.closest('#bellBtn')&&!e.target.closest('#userBtn'))$$('.drop').forEach(x=>x.classList.remove('open'))});

function closeSidebar(){$('#app').classList.remove('side-open');$('#overlay').classList.remove('open')}
$('#burger').addEventListener('click',()=>{$('#app').classList.toggle('side-open');$('#overlay').classList.toggle('open')});
$('#overlay').addEventListener('click',closeSidebar);

document.addEventListener('keydown',e=>{
if(e.key==='Escape'){$$('.modal.open').forEach(m=>m.classList.remove('open'));$$('.drop').forEach(x=>x.classList.remove('open'));closeSidebar()}
if(e.key==='/'&&!['INPUT','SELECT','TEXTAREA'].includes(document.activeElement.tagName)){e.preventDefault();$('#globalSearch').focus()}
});
$('#cYes').addEventListener('click',()=>{if(ui.confirmCb)ui.confirmCb()});

(function init(){
const saved=localStorage.getItem('eis-theme');if(saved)document.documentElement.dataset.theme=saved;
populateFilters();refreshBadges();
Chart.defaults.font.family="'Golos Text',sans-serif";
const initialPage = <?php echo json_encode(($selectedLanguage ?? null) ? 'catalog' : 'overview', JSON_UNESCAPED_UNICODE); ?>;
if(initialPage==='catalog')navTo('catalog');
else{renderOverview();runCounters($('#page-overview'));reveal($('#page-overview'));}
updateOmorTotals();
<?php if ($showOnboarding ?? false): ?>
openModal('onboardingModal');
<?php endif; ?>
})();
<?php if (session('status')): ?>
toast('Доступ разрешён', <?php echo json_encode(session('status'), JSON_UNESCAPED_UNICODE); ?>, 'ok');
<?php endif; ?>
<?php if (session('error')): ?>
toast('Не удалось сохранить анкету', <?php echo json_encode(session('error'), JSON_UNESCAPED_UNICODE); ?>, 'err');
<?php endif; ?>
</script>

@php
$sentKeys = \DB::table('form_submissions')
->where('user_id', auth()->id())
->pluck('form_key');
@endphp
<div class="send-overlay" id="sendOverlay">
<form method="POST" action="{{ route('library.send') }}" class="send-modal">
@csrf
<div class="send-h">Отправка администратору</div>
<p class="send-p">Отметьте формы, которые хотите отправить:</p>
<label class="send-item">
<input type="checkbox" name="forms[]" value="anketa">
<span>Анкета библиотеки</span>
@if($sentKeys->contains('anketa')) <em>✔ отправлена</em> @endif
</label>
<label class="send-item">
<input type="checkbox" name="forms[]" value="omor">
<span>Форма «Омор»</span>
@if($sentKeys->contains('omor')) <em>✔ отправлена</em> @endif
</label>
<label class="send-item">
<input type="checkbox" name="forms[]" value="report">
<span>Отчётная форма</span>
@if($sentKeys->contains('report')) <em>✔ отправлена</em> @endif
</label>
<label class="send-item">
<input type="checkbox" name="forms[]" value="materials">
<span>Эҳтиёҷоти маводҳо</span>
@if($sentKeys->contains('materials')) <em>✔ отправлена</em> @endif
</label>
<div class="send-f">
<button type="button" class="btn" id="sendCancel">Отмена</button>
<button type="submit" class="btn btn-primary">Отправить</button>
</div>
</form>
</div>
<style>
.send-overlay{position:fixed;inset:0;background:rgba(25,22,14,.45);display:none;align-items:center;justify-content:center;z-index:1000}
.send-overlay.open{display:flex}
.send-modal{width:440px;max-width:92vw;max-height:86vh;overflow:auto;background:#fffdf8;border-radius:16px;box-shadow:0 24px 70px rgba(0,0,0,.28);padding:22px 22px 18px}
.send-h{font-size:17px;font-weight:700;margin-bottom:6px}
.send-p{font-size:12.5px;color:#777;margin-bottom:14px}
.send-item{display:flex;align-items:center;gap:10px;padding:10px 12px;border:1px solid #e6e1d4;border-radius:10px;margin-bottom:8px;cursor:pointer;background:#fbfaf6}
.send-item:hover{background:#f4f1e8}
.send-item input{width:16px;height:16px;accent-color:#1f6f54}
.send-item span{font-size:13.5px;flex:1}
.send-item em{font-style:normal;font-size:11px;color:#1f6f54}
.send-f{display:flex;justify-content:flex-end;gap:10px;margin-top:14px}
</style>
<script>
const sendOverlay = document.getElementById('sendOverlay');
document.getElementById('btnSendToAdmin').addEventListener('click', () => sendOverlay.classList.add('open'));
document.getElementById('sendCancel').addEventListener('click', () => sendOverlay.classList.remove('open'));
sendOverlay.addEventListener('click', e => { if (e.target === sendOverlay) sendOverlay.classList.remove('open'); });
</script>
<script>
(() => {
'use strict';
const ACTIONS = {
add:      { label: 'Добавление',               cls: 'jr-add' },
qty:      { label: 'Изменение количества',     cls: 'jr-qty' },
state:    { label: 'Смена состояния',          cls: 'jr-state' },
writeoff: { label: 'Списание',                 cls: 'jr-writeoff' },
import:   { label: 'Импорт',                   cls: 'jr-import' },
export:   { label: 'Экспорт',                  cls: 'jr-export' },
need:     { label: 'Формирование потребности', cls: 'jr-need' },
system:   { label: 'Система',                  cls: 'jr-system' },
};
const LS_KEY  = 'lib.journal.v1';
const LS_SEED = 'lib.journal.seeded.v1';
const MAX_KEEP = 3000;
const PAGE     = 150;
const $      = s => document.querySelector(s);
const tbody  = $('#tbodyJournal');
const jAct   = $('#jAct');
const jQ     = $('#jourSearch');
const jCount = $('#jourCount');
if (!tbody) return;

const load = () => {
try { const a = JSON.parse(localStorage.getItem(LS_KEY)); return Array.isArray(a) ? a : []; }
catch { return []; }
};
let items = load();
const save = () => localStorage.setItem(LS_KEY, JSON.stringify(items.slice(-MAX_KEEP)));
const state = { act: '', q: '', limit: PAGE };

const esc = s => String(s).replace(/[&<>"']/g,
c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const fmtD = new Intl.DateTimeFormat('ru-RU', { day:'2-digit', month:'2-digit', year:'numeric' });
const fmtT = new Intl.DateTimeFormat('ru-RU', { hour:'2-digit', minute:'2-digit', second:'2-digit' });
const fmt  = iso => { const d = new Date(iso); return fmtD.format(d) + ', ' + fmtT.format(d); };

function hl(text, q) {
if (!q) return esc(text);
const re = new RegExp(q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'ig');
let out = '', last = 0, m;
while ((m = re.exec(text))) {
out += esc(text.slice(last, m.index)) + '<mark>' + esc(m[0]) + '</mark>';
last = m.index + m[0].length;
if (!m[0].length) re.lastIndex++;
}
return out + esc(text.slice(last));
}
function toast(msg) {
if (window.showToast) return window.showToast(msg);
let box = document.querySelector('.jr-toast');
if (!box) { box = document.createElement('div'); box.className = 'jr-toast'; document.body.appendChild(box); }
box.textContent = msg; box.classList.add('on');
clearTimeout(box._t);
box._t = setTimeout(() => box.classList.remove('on'), 2600);
}

const visible = () => {
const q = state.q.trim().toLowerCase();
return items
.filter(e => (!state.act || e.type === state.act) &&
(!q || String(e.text).toLowerCase().includes(q)))
.sort((a, b) => b.ts.localeCompare(a.ts));
};
function render() {
const list = visible();
jCount.textContent = list.length === items.length
? String(items.length)
: `${list.length} из ${items.length}`;
if (!list.length) {
tbody.innerHTML = `<tr class="jr-empty"><td colspan="3">${
items.length ? 'Ничего не найдено — измените фильтр или запрос.' : 'Журнал пока пуст.'
}</td></tr>`;
return;
}
const shown = list.slice(0, state.limit);
let html = '';
for (const e of shown) {
const a = ACTIONS[e.type] || ACTIONS.system;
html += `<tr>
<td class="jr-date">${fmt(e.ts)}</td>
<td><span class="jr-badge ${a.cls}">${a.label}</span></td>
<td class="jr-text">${hl(e.text, state.q.trim())}</td>
</tr>`;
}
if (list.length > shown.length) {
html += `<tr><td colspan="3" class="jr-more">
<button class="btn btn-ghost" id="jrMore">Показать ещё ${Math.min(PAGE, list.length - shown.length)}…</button>
</td></tr>`;
}
tbody.innerHTML = html;
$('#jrMore')?.addEventListener('click', () => { state.limit += PAGE; render(); });
}

for (const [k, v] of Object.entries(ACTIONS))
jAct.insertAdjacentHTML('beforeend', `<option value="${k}">${v.label}</option>`);
jAct.addEventListener('change', () => { state.act = jAct.value; state.limit = PAGE; render(); });
let deb;
jQ.addEventListener('input', () => {
clearTimeout(deb);
deb = setTimeout(() => { state.q = jQ.value; state.limit = PAGE; render(); }, 180);
});

document.addEventListener('keydown', e => {
const t = document.activeElement;
if (e.key === '/' && !/INPUT|SELECT|TEXTAREA/.test(t?.tagName || '')) { e.preventDefault(); jQ?.focus(); }
});

function log(type, text, meta = {}, ts) {
const entry = {
id: Date.now().toString(36) + Math.random().toString(36).slice(2, 6),
ts: ts ? new Date(ts).toISOString() : new Date().toISOString(),
type: ACTIONS[type] ? type : 'system',
text: String(text ?? ''),
meta,
};
items.push(entry); save(); render();
document.dispatchEvent(new CustomEvent('journal:entry', { detail: entry }));
return entry;
}

function exportJournal() {
const rows = visible();
if (!rows.length) return toast('Журнал пуст — выгружать нечего');
const body = rows.map(r =>
[fmt(r.ts), (ACTIONS[r.type] || ACTIONS.system).label,
'"' + String(r.text).replace(/"/g, '""') + '"'].join(';'));
const blob = new Blob(['\uFEFF' + ['Дата и время;Действие;Описание', ...body].join('\r\n')],
{ type: 'text/csv;charset=utf-8' });
const url = URL.createObjectURL(blob);
const a = Object.assign(document.createElement('a'), {
href: url, download: `журнал-библиотеки-${new Date().toISOString().slice(0, 10)}.csv`
});
document.body.appendChild(a); a.click(); a.remove();
setTimeout(() => URL.revokeObjectURL(url), 4000);
log('export', `Выгружен журнал: ${rows.length} зап. (CSV)`);
toast(`Журнал выгружен: ${rows.length} зап.`);
}
document.addEventListener('click', e => {
if (e.target.closest('[data-act="export-journal"]')) exportJournal();
});

if (!items.length && !localStorage.getItem(LS_SEED)) {
const h = 36e5, now = Date.now();
[
['system',   'Журнал операций инициализирован', {}, 26*h],
['import',   'Импорт каталога из CSV: 128 позиций, 2 дубля пропущено', { file:'catalog.csv' }, 25*h],
['add',      'Добавлено издание «Война и мир» — Л. Н. Толстой, +12 экз.', {}, 22*h],
['qty',      '«Атлант расправил плечи» — количество изменено: 5 → 8', {}, 8*h],
['state',    '«Мастер и Маргарита» — состояние «в ремонте» → «доступна»', {}, 4*h],
['writeoff', 'Списано 3 экз. «Химия. 10 класс» — причина: ветхость', {}, 2*h],
['need',     'Сформирована потребность: «Информатика. 9 класс» — не хватает 6 экз.', {}, 4e6],
].forEach(([t, x, m, back]) => log(t, x, m, now - back));
localStorage.setItem(LS_SEED, '1');
}

window.LibraryJournal = {
log,
export: exportJournal,
all: () => items.slice(),
clear: () => { items = []; save(); render(); log('system', 'Журнал очищен'); },
};
render();
})();
</script>
<script>
(function () {
function secByTitle(t) {
var found = null;
document.querySelectorAll('section.page').forEach(function (p) {
if (!found && (p.getAttribute('data-title') || '').trim() === t) found = p;
});
return found;
}
function isVisible(p) { return !!(p.offsetWidth || p.offsetHeight || p.getClientRects().length); }
document.addEventListener('click', function (e) {
var b = e.target.closest('.s-item');
if (!b) return;
var t = (b.textContent || '').trim();
try { if (secByTitle(t)) localStorage.setItem('rb_nav', t); } catch (err) {}
});
window.addEventListener('DOMContentLoaded', function () {
// #хеш (после смены языка) важнее последнего открытого раздела
var hash = (location.hash || '').replace('#', '');
var hashSec = hash ? document.getElementById('page-' + hash) : null;
if (hashSec) {
    var nav = document.querySelector('.s-item[data-nav="' + hash + '"]');
    if (nav) { nav.click(); return; }
}

var t = 'Форма «Омор»';
try { t = localStorage.getItem('rb_nav') || t; } catch (err) {}
var btn = null;
document.querySelectorAll('.s-item').forEach(function (b) {
if (!btn && (b.textContent || '').trim() === t) btn = b;
});
if (btn) btn.click();
setTimeout(function () {
var any = false;
document.querySelectorAll('section.page').forEach(function (p) { if (isVisible(p)) any = true; });
if (any) return;
var sec = secByTitle(t) || document.querySelector('section.page');
if (!sec) return;
document.querySelectorAll('section.page').forEach(function (p) {
var on = (p === sec);
p.classList.toggle('active', on);
p.style.display = on ? '' : 'none';
});
}, 100);
});
})();
</script>
</body>
</html>