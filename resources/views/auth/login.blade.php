<!DOCTYPE html>
<html lang="ru" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Вход — kitob.tj</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/golos-text@latest/cyrillic-400-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/golos-text@latest/cyrillic-500-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/golos-text@latest/cyrillic-600-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/golos-text@latest/cyrillic-700-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/golos-text@latest/cyrillic-800-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/unbounded@latest/cyrillic-500-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/unbounded@latest/cyrillic-600-normal.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/css/unbounded@latest/cyrillic-700-normal.css">
<style>
/* === ВСТАВЛЕН ВЕСЬ ОРИГИНАЛЬНЫЙ CSS БЕЗ ИЗМЕНЕНИЙ === */
:root{--fb:'Golos Text',system-ui,sans-serif; --fd:'Unbounded',var(--fb);--bg:#F1F0E9; --tint:rgba(14,110,92,.08); --dot:rgba(20,31,27,.05);--surface:#FFFFFF; --surface2:#F7F6F0; --surface3:#EFEDE4;--ink:#13201B; --ink2:#4B5852; --ink3:#7E8C84; --line:#DDD9CE; --line2:#E9E6DC;--green:#0B5A4C; --green2:#0E6E5C; --green-soft:rgba(14,110,92,.10);--gold:#BD881C; --gold2:#D9A62E; --gold-soft:rgba(217,166,46,.15);--red:#B23A32; --red-soft:rgba(178,58,50,.10); --ok:#2F7D4E; --ok-soft:rgba(47,125,78,.12); --warn:#A9761A; --warn-soft:rgba(169,118,26,.13);--shadow:0 1px 2px rgba(20,31,27,.05),0 24px 50px -22px rgba(20,31,27,.28);--shadow-sm:0 1px 2px rgba(20,31,27,.06);--side:#0A2A23;}
[data-theme="dark"]{--bg:#0B1310; --tint:rgba(64,190,160,.07); --dot:rgba(231,238,233,.045);--surface:#121C18; --surface2:#16221D; --surface3:#1B2823;--ink:#E8EEE9; --ink2:#AAB8B0; --ink3:#76857D; --line:#24332D; --line2:#1C2823;--green:#2FA98C; --green2:#3BC0A0; --green-soft:rgba(59,192,160,.13);--gold:#E2B14A; --gold2:#EAC264; --gold-soft:rgba(226,177,74,.14);--red:#E07A6F; --red-soft:rgba(224,122,111,.13); --ok:#5CC08A; --ok-soft:rgba(92,192,138,.13); --warn:#E2B14A; --warn-soft:rgba(226,177,74,.13);--shadow:0 1px 2px rgba(0,0,0,.4),0 28px 60px -24px rgba(0,0,0,.7);--shadow-sm:0 1px 2px rgba(0,0,0,.4);}
*{box-sizing:border-box;margin:0;padding:0}body{font-family:var(--fb);color:var(--ink);background:var(--bg);font-size:14px;line-height:1.5;-webkit-font-smoothing:antialiased;min-height:100vh;overflow-x:hidden}button{font-family:inherit;cursor:pointer;border:0;background:none;color:inherit}input,select{font-family:inherit;font-size:13.5px;color:var(--ink)}::selection{background:var(--gold-soft)}:focus-visible{outline:2px solid var(--gold2);outline-offset:2px;border-radius:4px}
.bg-dots{position:fixed;inset:0;pointer-events:none;z-index:0;background-image:radial-gradient(var(--dot) 1px,transparent 1px);background-size:24px 24px}
.bg-glow{position:fixed;width:760px;height:760px;border-radius:50%;pointer-events:none;z-index:0;background:radial-gradient(circle,var(--tint),transparent 65%);animation:drift 18s ease-in-out infinite alternate}
.bg-glow.g1{top:-260px;right:-200px}.bg-glow.g2{bottom:-300px;left:-240px;animation-delay:-9s}
@keyframes drift{from{transform:translate(0,0) scale(1)}to{transform:translate(-90px,70px) scale(1.12)}}
.bg-emblem{position:fixed;right:-130px;bottom:-130px;width:540px;height:540px;opacity:.05;pointer-events:none;z-index:0;background:url('https://image.qwenlm.ai/public_source/0401ab40-3ae9-4a89-b9d3-626c47ee9289/13b06f11c-a14d-4dfd-8140-c96c17279a14.png') center/contain no-repeat;transition:transform .6s cubic-bezier(.2,.7,.3,1)}
.topline{position:absolute;top:0;left:0;right:0;display:flex;justify-content:space-between;align-items:center;gap:12px;padding:18px 26px;z-index:5}
.govline{font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:var(--ink3);font-weight:600}.govline b{color:var(--green2)}
.theme-btn{width:40px;height:40px;border-radius:10px;display:grid;place-items:center;color:var(--ink2);transition:.18s;border:1px solid var(--line2);background:var(--surface);box-shadow:var(--shadow-sm)}
.theme-btn:hover{color:var(--ink);border-color:var(--line);transform:rotate(14deg) translateY(-1px)}.theme-btn svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.8}
.theme-btn .moon{display:none}[data-theme="dark"] .theme-btn .sun{display:none}[data-theme="dark"] .theme-btn .moon{display:block}
.stage{min-height:100vh;display:grid;place-items:center;padding:76px 20px 40px;position:relative;z-index:1}
.form-card{width:100%;max-width:452px;background:var(--surface);border:1px solid var(--line);border-top:4px solid var(--gold2);border-radius:16px;box-shadow:var(--shadow);overflow:hidden;animation:cardIn .6s cubic-bezier(.2,.8,.3,1)}
@keyframes cardIn{from{opacity:0;transform:translateY(22px) scale(.98)}to{opacity:1;transform:none}}.form-card.shake{animation:shake .45s}
@keyframes shake{0%,100%{transform:translateX(0)}20%{transform:translateX(-9px)}40%{transform:translateX(8px)}60%{transform:translateX(-6px)}80%{transform:translateX(4px)}}
.fh{display:flex;gap:13px;align-items:center;padding:20px 24px 16px}.fh img{width:46px;height:46px;border-radius:11px;background:#fff;padding:4px;border:1px solid var(--line2);box-shadow:var(--shadow-sm);flex:0 0 46px}
.fh b{font-family:var(--fd);font-weight:700;font-size:16px;display:block;line-height:1.15;letter-spacing:.01em}.fh span{font-size:9.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--ink3);display:block;margin-top:4px;font-weight:600}
.fstatus{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:9px 24px;background:var(--surface2);border-top:1px solid var(--line2);border-bottom:1px solid var(--line2);font-size:10.5px;color:var(--ink3);font-weight:600;letter-spacing:.05em}
.fstatus .st{display:inline-flex;align-items:center;gap:7px;color:var(--ok)}.fstatus .st i{width:7px;height:7px;border-radius:50%;background:var(--ok);box-shadow:0 0 0 0 rgba(47,125,78,.5);animation:pl 2s infinite}
@keyframes pl{70%{box-shadow:0 0 0 8px rgba(47,125,78,0)}100%{box-shadow:0 0 0 0 rgba(47,125,78,0)}}#clock{font-variant-numeric:tabular-nums}
.fb{padding:24px}.fb h2{font-family:var(--fd);font-weight:600;font-size:22px;letter-spacing:-.01em}.fs{color:var(--ink3);font-size:12.5px;margin:7px 0 20px}
.field{display:flex;flex-direction:column;gap:6px;margin-bottom:15px}.field label{font-size:12px;font-weight:600;color:var(--ink2)}.req{color:var(--red)}
.inp{position:relative}.inp>svg.lead{position:absolute;left:13px;top:50%;transform:translateY(-50%);width:16px;height:16px;stroke:var(--ink3);fill:none;stroke-width:1.8;pointer-events:none;transition:stroke .15s}
.inp input:focus~svg.lead{stroke:var(--green2)}.inp input,.field select{width:100%;background:var(--surface2);border:1px solid var(--line2);border-radius:10px;padding:12px 13px;transition:.16s}
.inp.has-lead input{padding-left:40px}.inp input:focus,.field select:focus{border-color:var(--green2);background:var(--surface);box-shadow:0 0 0 3px var(--green-soft)}
.inp input.err,.field select.err{border-color:var(--red)!important;box-shadow:0 0 0 3px var(--red-soft)!important}
.eye{position:absolute;right:7px;top:50%;transform:translateY(-50%);width:32px;height:32px;border-radius:8px;display:grid;place-items:center;color:var(--ink3);transition:.14s}
.eye:hover{background:var(--surface3);color:var(--ink)}.eye svg{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:1.8}.eye .e-off{display:none}.eye.show .e-on{display:none}.eye.show .e-off{display:block}
.rowline{display:flex;justify-content:space-between;align-items:center;margin:4px 0 18px}
.chk{display:flex;gap:9px;align-items:center;font-size:12.5px;color:var(--ink2);cursor:pointer;user-select:none}.chk input{width:16px;height:16px;accent-color:var(--green2);cursor:pointer}
.lnk{font-size:12.5px;font-weight:600;color:var(--green2);transition:.14s;text-decoration:none}.lnk:hover{color:var(--gold)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 18px;border-radius:11px;font-size:14px;font-weight:700;transition:.16s;white-space:nowrap;border:1px solid transparent;position:relative}
.btn svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2}.btn:active{transform:translateY(1px)}
.btn-primary{background:var(--green2);color:#fff;box-shadow:0 10px 22px -10px var(--green)}.btn-primary:hover{background:var(--green);transform:translateY(-1px)}
.btn.wide{width:100%}.btn.loading{pointer-events:none;opacity:.85}.btn.loading::after{content:"";width:15px;height:15px;border:2.5px solid rgba(255,255,255,.35);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.form-foot{font-size:12.5px;color:var(--ink3);margin-top:18px;text-align:center}.form-foot a{color:var(--green2);font-weight:700;font-size:12.5px}.form-foot a:hover{text-decoration:underline}
.success{display:none}.success.show{display:block;animation:pop .5s cubic-bezier(.2,.8,.3,1)}
@keyframes pop{from{opacity:0;transform:scale(.95) translateY(12px)}to{opacity:1;transform:none}}
.okring{width:66px;height:66px;border-radius:50%;background:var(--ok-soft);display:grid;place-items:center;margin-bottom:18px}
.okring svg{width:30px;height:30px;stroke:var(--ok);fill:none;stroke-width:2.6;stroke-linecap:round;stroke-dasharray:34;stroke-dashoffset:34;animation:draw .7s .25s forwards}
@keyframes draw{to{stroke-dashoffset:0}}
.badge{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600}.badge::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
.b-ok{background:var(--ok-soft);color:var(--ok)}
.sess{display:flex;gap:13px;align-items:center;background:var(--surface2);border:1px solid var(--line2);border-radius:12px;padding:14px 16px;margin:16px 0}
.sess .ava{width:44px;height:44px;border-radius:11px;display:grid;place-items:center;font-weight:800;font-size:14px;flex:0 0 44px;color:#fff;background:linear-gradient(135deg,var(--green2),var(--green));text-transform:uppercase}
.sess .sn{font-weight:700;font-size:13.5px;word-break:break-all}.sess .ss{font-size:11.5px;color:var(--ink3);margin-top:2px}
.lprog{height:8px;border-radius:6px;background:var(--surface3);overflow:hidden;margin:6px 0 9px}.lprog i{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--green2),var(--gold2));transition:width .12s linear}
.lstep{font-size:11.5px;color:var(--ink3);min-height:17px}
.ff{padding:13px 24px;border-top:1px solid var(--line2);font-size:10.5px;color:var(--ink3);display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;background:var(--surface2)}.ff b{color:var(--ink2)}
.under{text-align:center;font-size:10.5px;color:var(--ink3);margin-top:16px;max-width:452px}
#toasts{position:fixed;top:22px;right:22px;z-index:200;display:flex;flex-direction:column;gap:10px;max-width:340px}
.toast{display:flex;gap:11px;align-items:flex-start;background:var(--surface);border:1px solid var(--line);border-left:4px solid var(--green2);border-radius:11px;padding:13px 15px;box-shadow:var(--shadow);animation:tin .35s cubic-bezier(.2,.8,.3,1)}
.toast.err{border-left-color:var(--red)}.toast .t-ic{width:24px;height:24px;border-radius:7px;display:grid;place-items:center;flex:0 0 24px;background:var(--green-soft)}
.toast .t-ic svg{width:14px;height:14px;stroke:var(--green2);fill:none;stroke-width:2}.toast.err .t-ic{background:var(--red-soft)}.toast.err .t-ic svg{stroke:var(--red)}
.toast .t-t{font-weight:600;font-size:13px;line-height:1.3}.toast .t-s{font-size:11.5px;color:var(--ink3);margin-top:2px}
@keyframes tin{from{opacity:0;transform:translateX(30px)}to{opacity:1;transform:none}}.toast.out{animation:tout .3s forwards}
@keyframes tout{to{opacity:0;transform:translateX(30px)}}
.ferr{font-size:11px;color:var(--red);font-weight:600;display:none}.ferr.on{display:block}
.hint-w{font-size:11px;color:var(--warn);font-weight:600;display:none;align-items:center;gap:6px}.hint-w.on{display:flex}.hint-w svg{width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;flex:0 0 13px}
@media(max-width:560px){.topline{padding:14px 16px}.govline span{display:none}.stage{padding:70px 14px 30px}.fb{padding:20px 18px}}
</style>
</head>
<body>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
<defs>
<symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></symbol>
<symbol id="i-moon" viewBox="0 0 24 24"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></symbol>
<symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></symbol>
<symbol id="i-lock" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></symbol>
<symbol id="i-eye" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></symbol>
<symbol id="i-eyeoff" viewBox="0 0 24 24"><path d="M17.94 17.94A10.4 10.4 0 0 1 12 20c-7 0-10-8-10-8a19.8 19.8 0 0 1 5.06-5.94M9.9 4.24A9.5 9.5 0 0 1 12 4c7 0 10 8 10 8a19.9 19.9 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24M1 1l22 22"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
<symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
<symbol id="i-alert" viewBox="0 0 24 24"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/></symbol>
<symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></symbol>
</defs>
</svg>

<div class="bg-dots"></div>
<div class="bg-glow g1"></div>
<div class="bg-glow g2"></div>
<div class="bg-emblem" id="emblem"></div>



<div class="stage">
  <div>
    <div class="form-card" id="formCard">
      <div class="fh">
        <img src="https://image.qwenlm.ai/public_source/0401ab40-3ae9-4a89-b9d3-626c47ee9289/13b06f11c-a14d-4dfd-8140-c96c17279a14.png" alt="Герб ЕИС УБФ">
        <div><b>kitob.tj</b><span>Единая система учёта библиотечного фонда</span></div>
      </div>
     
      <div class="fb">
        <!-- ======== ВХОД ======== -->
        <div class="panel active" id="panelLogin">
          <h2>Вход в систему</h2>
          <p class="fs">Используйте учётную запись, подтверждённую главным администратором.</p>

          <form id="loginForm" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field">
              <label for="lEmail">Электронная почта <span class="req">*</span></label>
              <div class="inp has-lead">
                <input type="email" id="lEmail" name="email" required placeholder="имя@школа.ru" autocomplete="username">
                <svg class="lead"><use href="#i-mail"/></svg>
              </div>
              <span class="ferr" id="eEmail">Укажите корректный адрес электронной почты</span>
            </div>
            <div class="field">
              <label for="lPass">Пароль <span class="req">*</span></label>
              <div class="inp has-lead">
                <input type="password" id="lPass" name="password" required placeholder="Введите пароль" autocomplete="current-password">
                <svg class="lead"><use href="#i-lock"/></svg>
                <button type="button" class="eye" id="lEye" aria-label="Показать пароль"><svg class="e-on"><use href="#i-eye"/></svg><svg class="e-off"><use href="#i-eyeoff"/></svg></button>
              </div>
              <span class="ferr" id="ePass">Пароль должен содержать не менее 6 символов</span>
              <span class="hint-w" id="capsHint"><svg><use href="#i-alert"/></svg>Включена клавиша Caps Lock</span>
            </div>
            <div class="rowline">
              <label class="chk"><input type="checkbox" name="remember" id="lRemember" checked>Запомнить меня</label>
              @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}" class="lnk">Забыли пароль?</a>
              @endif
            </div>
            <button type="submit" class="btn btn-primary wide" id="loginBtn"><svg><use href="#i-arrow"/></svg>Войти в кабинет</button>
          </form>
          <div class="form-foot">Нет учётной записи? <a href="{{ route('register') }}">Зарегистрироваться</a></div>
        </div>

        <!-- ======== УСПЕХ: ВХОД ======== -->
        <div class="success" id="loginSuccess">
          <div class="okring"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></div>
          <h2>Сеанс открыт</h2>
          <p class="fs">Аутентификация выполнена успешно. Идёт подготовка рабочего кабинета.</p>
          <div class="sess"><div class="ava" id="lsAva">—</div><div><div class="sn" id="lsName">—</div><div class="ss">Учётная запись подтверждена</div></div><span class="badge b-ok" style="margin-left:auto">в системе</span></div>
          <div class="lprog"><i id="lsBar"></i></div>
          <div class="lstep" id="lsStep">Проверка прав доступа…</div>
          <div style="display:flex;gap:10px;margin-top:14px">
            <button class="btn btn-primary wide" id="lsGo"><svg><use href="#i-arrow"/></svg>Открыть кабинет</button>
            <button class="btn btn-ghost" id="lsBack" style="background:var(--surface2);color:var(--ink);border-color:var(--line2)">Выйти</button>
          </div>
        </div>
      </div>

      <div class="ff">
        <span><b>Министерство просвещения РФ</b></span>
        <span>среда: production · демо-данные</span>
      </div>
    </div>
    <div class="under">© 2026 ЕИС УБФ · Единая информационная система учёта библиотечного фонда общеобразовательных учреждений</div>
  </div>
</div>

<div id="toasts"></div>

<script>
const $=s=>document.querySelector(s);
const esc=s=>String(s).replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));

/* тосты */
function toast(t,s,type='ok'){
  const el=document.createElement('div');el.className='toast '+type;
  const ic=type==='err'?'i-x':type==='warn'?'i-alert':'i-check';
  el.innerHTML=`<div class="t-ic"><svg><use href="#${ic}"/></svg></div><div><div class="t-t">${esc(t)}</div>${s?`<div class="t-s">${esc(s)}</div>`:''}</div>`;
  $('#toasts').appendChild(el);
  setTimeout(()=>{el.classList.add('out');setTimeout(()=>el.remove(),300)},3600);
}

/* тема */
function setTheme(t){document.documentElement.dataset.theme=t;localStorage.setItem('eis-theme',t)}
const saved=localStorage.getItem('eis-theme');if(saved)setTheme(saved);
$('#themeBtn').addEventListener('click',()=>setTheme(document.documentElement.dataset.theme==='dark'?'light':'dark'));

/* часы */
function tick(){
  const n=new Date();
  $('#clock').textContent=n.toLocaleDateString('ru-RU',{day:'2-digit',month:'2-digit',year:'numeric'})+' · '+n.toLocaleTimeString('ru-RU');
}
tick();setInterval(tick,1000);

/* параллакс герба */
if(matchMedia('(pointer:fine)').matches){
  document.addEventListener('mousemove',e=>{
    const x=(e.clientX/innerWidth-.5)*22,y=(e.clientY/innerHeight-.5)*22;
    $('#emblem').style.transform=`translate(${x}px,${y}px)`;
  });
}

/* показ пароля */
function bindEye(btn,input){btn.addEventListener('click',()=>{
  const show=input.type==='password';input.type=show?'text':'password';
  btn.classList.toggle('show',show);input.focus();});}
bindEye($('#lEye'),$('#lPass'));

/* Caps Lock */
['keydown','keyup'].forEach(ev=>$('#lPass').addEventListener(ev,e=>{
  if(e.getModifierState)$('#capsHint').classList.toggle('on',e.getModifierState('CapsLock'));
}));
$('#lPass').addEventListener('blur',()=>$('#capsHint').classList.remove('on'));

/* валидация и отправка */
const emailOk=v=>/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
function mark(inp,errEl,bad){inp.classList.toggle('err',bad);if(errEl)errEl.classList.toggle('on',bad);return !bad}
['lEmail','lPass'].forEach(id=>{
  $('#'+id).addEventListener('input',e=>{e.target.classList.remove('err');
    const map={lEmail:'eEmail',lPass:'ePass'};
    const er=$('#'+map[id]);if(er)er.classList.remove('on');});
});

function shake(){const c=$('#formCard');c.classList.remove('shake');void c.offsetWidth;c.classList.add('shake')}

$('#loginForm').addEventListener('submit',e=>{
  const okE=mark($('#lEmail'),$('#eEmail'),!emailOk($('#lEmail').value.trim()));
  const okP=mark($('#lPass'),$('#ePass'),$('#lPass').value.length<6);
  if(!okE||!okP){e.preventDefault();shake();toast('Проверьте данные входа','Заполните поля корректно','err');return}
  
  // Если валидация прошла, имитируем успешный вход (для демо). 
  // В реальном Laravel это обработает бэкенд и сделает редирект.
  e.preventDefault(); 
  openSession($('#lEmail').value.trim());
});

/* сеанс */
function openSession(email){
  $('#panelLogin').style.display='none';
  const s=$('#loginSuccess');s.style.display='block';s.classList.add('show');
  $('#lsAva').textContent=email.slice(0,2).toUpperCase();
  $('#lsName').textContent=email;
  const bar=$('#lsBar'),step=$('#lsStep');bar.style.width='0';
  const steps=['Проверка прав доступа…','Подключение к единой базе данных…','Загрузка библиотечного фонда…','Кабинет готов'];
  let p=0;const iv=setInterval(()=>{
    p+=Math.random()*13+5;
    if(p>=100){p=100;clearInterval(iv);step.textContent=steps[3];}
    bar.style.width=p+'%';
    step.textContent=steps[Math.min(3,Math.floor(p/30))];
  },140);
  toast('Вход выполнен',email,'ok');
}

$('#lsBack').addEventListener('click',()=>{
  $('#loginSuccess').classList.remove('show');$('#loginSuccess').style.display='none';
  $('#panelLogin').style.display='block';$('#lPass').value='';
});

$('#lsGo').addEventListener('click',()=>{
  toast('Переход', 'В реальном приложении здесь будет редирект на /dashboard', 'warn');
  // window.location.href = '/dashboard';
});

@if ($errors->any())
  toast('Ошибка входа', @json($errors->first()), 'err');
@endif
@if (session('status'))
  toast('Информация', @json(session('status')), 'ok');
@endif
</script>
</body>
</html>