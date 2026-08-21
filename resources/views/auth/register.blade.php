<!DOCTYPE html>
<html lang="ru" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Регистрация — kitob.tj</title>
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
.field select{appearance:none;background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%237E8C84' stroke-width='2.5'><path d='M6 9l6 6 6-6'/></svg>");background-repeat:no-repeat;background-position:right 13px center;padding-right:34px;cursor:pointer}
.frow2{display:grid;grid-template-columns:1fr 1fr;gap:13px}
.agree{display:flex;gap:10px;align-items:flex-start;font-size:12px;color:var(--ink2);margin:4px 0 18px;cursor:pointer}.agree input{width:16px;height:16px;margin-top:1px;accent-color:var(--green2);cursor:pointer}.agree.err-cb{color:var(--red)}
.lnk{font-size:12.5px;font-weight:600;color:var(--green2);transition:.14s;text-decoration:none}.lnk:hover{color:var(--gold)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 18px;border-radius:11px;font-size:14px;font-weight:700;transition:.16s;white-space:nowrap;border:1px solid transparent;position:relative}
.btn svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2}.btn:active{transform:translateY(1px)}
.btn-gold{background:var(--gold2);color:#1a1206;box-shadow:0 10px 22px -10px var(--gold)}.btn-gold:hover{filter:brightness(1.06);transform:translateY(-1px)}
.btn.wide{width:100%}.btn.loading{pointer-events:none;opacity:.85}.btn.loading::after{content:"";width:15px;height:15px;border:2.5px solid rgba(26,18,6,.3);border-top-color:#1a1206;border-radius:50%;animation:spin .7s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.form-foot{font-size:12.5px;color:var(--ink3);margin-top:18px;text-align:center}.form-foot a{color:var(--green2);font-weight:700;font-size:12.5px}.form-foot a:hover{text-decoration:underline}
.success{display:none}.success.show{display:block;animation:pop .5s cubic-bezier(.2,.8,.3,1)}
@keyframes pop{from{opacity:0;transform:scale(.95) translateY(12px)}to{opacity:1;transform:none}}
.okring{width:66px;height:66px;border-radius:50%;background:var(--ok-soft);display:grid;place-items:center;margin-bottom:18px}
.okring svg{width:30px;height:30px;stroke:var(--ok);fill:none;stroke-width:2.6;stroke-linecap:round;stroke-dasharray:34;stroke-dashoffset:34;animation:draw .7s .25s forwards}
@keyframes draw{to{stroke-dashoffset:0}}
.badge{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600}.badge::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
.b-gold{background:var(--gold-soft);color:var(--gold)}
.sess{display:flex;gap:13px;align-items:center;background:var(--surface2);border:1px solid var(--line2);border-radius:12px;padding:14px 16px;margin:16px 0}
.sess .ava{width:44px;height:44px;border-radius:11px;display:grid;place-items:center;font-weight:800;font-size:14px;flex:0 0 44px;color:#fff;background:linear-gradient(135deg,var(--green2),var(--green));text-transform:uppercase}
.sess .sn{font-weight:700;font-size:13.5px;word-break:break-all}.sess .ss{font-size:11.5px;color:var(--ink3);margin-top:2px}
.tline{margin:22px 0 8px;display:flex;flex-direction:column}
.tl-i{display:grid;grid-template-columns:26px 1fr;gap:14px;padding-bottom:20px;position:relative}
.tl-i::before{content:"";position:absolute;left:12px;top:28px;bottom:0;width:2px;background:var(--line)}
.tl-i:last-child::before{display:none}
.tl-dot{width:26px;height:26px;border-radius:50%;display:grid;place-items:center;background:var(--ok);color:#fff}
.tl-dot svg{width:13px;height:13px;stroke:#fff;fill:none;stroke-width:3}
.tl-dot.wait{background:var(--gold-soft)}
.tl-dot.wait::after{content:"";width:9px;height:9px;border-radius:50%;background:var(--gold2);animation:pl 1.8s infinite}
.tl-dot.idle{background:var(--surface3)}
.tl-i b{font-size:13.5px;display:block}.tl-i span{font-size:12px;color:var(--ink3)}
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
.pwbar{height:5px;border-radius:4px;background:var(--surface3);overflow:hidden;margin-top:8px}.pwbar i{display:block;height:100%;width:0;border-radius:4px;transition:width .35s cubic-bezier(.2,.7,.3,1),background .35s}
.pwt{font-size:10.5px;color:var(--ink3);margin-top:5px}
@media(max-width:560px){.frow2{grid-template-columns:1fr}.topline{padding:14px 16px}.govline span{display:none}.stage{padding:70px 14px 30px}.fb{padding:20px 18px}}
</style>
</head>
<body>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
<defs>
<symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></symbol>
<symbol id="i-moon" viewBox="0 0 24 24"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></symbol>
<symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></symbol>
<symbol id="i-lock" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></symbol>
<symbol id="i-user" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
<symbol id="i-eye" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></symbol>
<symbol id="i-eyeoff" viewBox="0 0 24 24"><path d="M17.94 17.94A10.4 10.4 0 0 1 12 20c-7 0-10-8-10-8a19.8 19.8 0 0 1 5.06-5.94M9.9 4.24A9.5 9.5 0 0 1 12 4c7 0 10 8 10 8a19.9 19.9 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24M1 1l22 22"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
<symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
<symbol id="i-key" viewBox="0 0 24 24"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6M15.5 7.5l3 3L22 7l-3-3"/></symbol>
<symbol id="i-alert" viewBox="0 0 24 24"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/></symbol>
</defs>
</svg>

<div class="bg-dots"></div>
<div class="bg-glow g1"></div>
<div class="bg-glow g2"></div>
<div class="bg-emblem" id="emblem"></div>

<div class="topline">
  <div class="govline">Официальный портал · <b>Министерство просвещения Российской Федерации</b> <span>· ЕИС УБФ v1.0.0</span></div>
  <button class="theme-btn" id="themeBtn" aria-label="Сменить тему">
    <svg class="sun"><use href="#i-sun"/></svg><svg class="moon"><use href="#i-moon"/></svg>
  </button>
</div>

<div class="stage">
  <div>
    <div class="form-card" id="formCard">
      <div class="fh">
        <img src="https://image.qwenlm.ai/public_source/0401ab40-3ae9-4a89-b9d3-626c47ee9289/13b06f11c-a14d-4dfd-8140-c96c17279a14.png" alt="Герб ЕИС УБФ">
        <div><b>kitob.tj</b><span>Единая система учёта библиотечного фонда</span></div>
      </div>
      <div class="fstatus">
        <span class="st"><i></i>Все сервисы работают</span>
        <span id="clock">—</span>
      </div>

      <div class="fb">
        <!-- ======== РЕГИСТРАЦИЯ ======== -->
        <div class="panel active" id="panelReg">
          <h2>Регистрация</h2>
          <p class="fs">Заявка ожидает подтверждения главного администратора. До подтверждения доступ к системе закрыт.</p>

          <form id="regForm" method="POST" action="{{ route('register') }}">
            @csrf
            <div class="field">
              <label for="rFio">Фамилия, имя, отчество <span class="req">*</span></label>
              <div class="inp has-lead">
                <input type="text" id="rFio" name="name" required placeholder="Иванова Мария Петровна">
                <svg class="lead"><use href="#i-user"/></svg>
              </div>
              <span class="ferr" id="eFio">Укажите полные фамилию, имя и отчество</span>
            </div>
            <div class="field">
              <label for="rEmail">Электронная почта <span class="req">*</span></label>
              <div class="inp has-lead">
                <input type="email" id="rEmail" name="email" required placeholder="имя@школа.ru">
                <svg class="lead"><use href="#i-mail"/></svg>
              </div>
              <span class="ferr" id="eREmail">Укажите корректный адрес электронной почты</span>
            </div>
            
            <div class="frow2">
              <!-- Регион скрыт через JS в оригинале, оставлен для структуры -->
              <div class="field" id="regionField" style="display:none;">
                <label for="rRegion">Регион <span class="req">*</span></label>
                <select id="rRegion"><option value="">Выберите…</option><option>г. Москва</option><option>г. Санкт-Петербург</option><option>Респ. Татарстан</option><option>Свердловская обл.</option><option>Краснодарский край</option><option>Новосибирская обл.</option><option>Ростовская обл.</option></select>
                <span class="ferr" id="eRegion">Выберите регион</span>
              </div>
              <div class="field" style="grid-column: 1 / -1;">
                <label for="rSchool">Школа <span class="req">*</span></label>
                <select id="rSchool" name="school_id" required><option value="">Выберите…</option>
                  @if(isset($schools))
                    @foreach($schools as $school)
                      <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>{{ $school->name }}</option>
                    @endforeach
                  @endif
                </select>
                <span class="ferr" id="eSchool">Выберите школу</span>
              </div>
            </div>

            <div class="field">
              <label for="rPass">Пароль <span class="req">*</span></label>
              <div class="inp has-lead">
                <input type="password" id="rPass" name="password" required placeholder="Не менее 8 символов" autocomplete="new-password">
                <svg class="lead"><use href="#i-lock"/></svg>
                <button type="button" class="eye" id="rEye" aria-label="Показать пароль"><svg class="e-on"><use href="#i-eye"/></svg><svg class="e-off"><use href="#i-eyeoff"/></svg></button>
              </div>
              <div class="pwbar"><i id="pwBar"></i></div>
              <div class="pwt" id="pwText">Надёжность пароля: —</div>
              <span class="ferr" id="eRPass">Пароль должен содержать не менее 8 символов</span>
            </div>
            <div class="field">
              <label for="rPass2">Подтверждение пароля <span class="req">*</span></label>
              <div class="inp has-lead">
                <input type="password" id="rPass2" name="password_confirmation" required placeholder="Повторите пароль" autocomplete="new-password">
                <svg class="lead"><use href="#i-key"/></svg>
              </div>
              <span class="ferr" id="eRPass2">Пароли не совпадают</span>
            </div>
            
            <label class="agree" id="agreeWrap">
              <input type="checkbox" id="rAgree" name="agree" required>
              <span>Согласен(на) на обработку персональных данных и подтверждаю, что являюсь сотрудником указанной образовательной организации.</span>
            </label>
            
            <button type="submit" class="btn btn-gold wide" id="regBtn"><svg><use href="#i-check"/></svg>Отправить заявку</button>
          </form>
          <div class="form-foot">Уже есть подтверждённая учётная запись? <a href="{{ route('login') }}">Войти</a></div>
        </div>

        <!-- ======== УСПЕХ: РЕГИСТРАЦИЯ ======== -->
        <div class="success" id="regSuccess">
          <div class="okring"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></div>
          <h2>Заявка отправлена</h2>
          <p class="fs">Доступ к системе будет открыт после подтверждения главного администратора.</p>
          <div class="sess"><div class="ava" id="rsAva">—</div><div><div class="sn" id="rsName">—</div><div class="ss" id="rsSchool">—</div></div><span class="badge b-gold" style="margin-left:auto">ожидает</span></div>
          <div class="tline">
            <div class="tl-i"><div class="tl-dot"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></div><div><b>Заявка создана</b><span id="rsTime">—</span></div></div>
            <div class="tl-i"><div class="tl-dot wait"></div><div><b>Подтверждение главного администратора</b><span>Обычно занимает до одного рабочего дня</span></div></div>
            <div class="tl-i"><div class="tl-dot idle"></div><div><b>Доступ к личному кабинету</b><span>Уведомление придёт на электронную почту</span></div></div>
          </div>
          <button class="btn btn-primary wide" id="backToLogin"><svg><use href="#i-check"/></svg>Понятно, вернуться ко входу</button>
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
bindEye($('#rEye'),$('#rPass'));

/* валидация полей */
const emailOk=v=>/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
function mark(inp,errEl,bad){inp.classList.toggle('err',bad);if(errEl)errEl.classList.toggle('on',bad);return !bad}
['rFio','rEmail','rPass','rPass2'].forEach(id=>{
  $('#'+id).addEventListener('input',e=>{e.target.classList.remove('err');
    const map={rFio:'eFio',rEmail:'eREmail',rPass:'eRPass',rPass2:'eRPass2'};
    const er=$('#'+map[id]);if(er)er.classList.remove('on');});
});
$('#rSchool').addEventListener('change',e=>{e.target.classList.remove('err');$('#eSchool').classList.remove('on')});

function shake(){const c=$('#formCard');c.classList.remove('shake');void c.offsetWidth;c.classList.add('shake')}

/* надёжность пароля */
$('#rPass').addEventListener('input',e=>{
  const v=e.target.value;let sc=0;
  if(v.length>=8)sc++;
  if(/[a-zа-яё]/.test(v)&&/[A-ZА-ЯЁ]/.test(v))sc++;
  if(/\d/.test(v))sc++;
  if(v.length>=12||/[^A-Za-zА-Яа-яЁё0-9]/.test(v))sc++;
  if(!v)sc=0;
  const bar=$('#pwBar'),txt=$('#pwText');
  bar.style.width=[0,25,50,75,100][sc]+'%';
  bar.style.background=['','var(--red)','var(--warn)','var(--gold2)','var(--ok)'][sc];
  txt.textContent='Надёжность пароля: '+['—','слабый','средний','хороший','надёжный'][sc];
  txt.style.color=sc>=4?'var(--ok)':sc>=2?'var(--warn)':'var(--ink3)';
});

/* отправка регистрации */
$('#regForm').addEventListener('submit',e=>{
  const okF=mark($('#rFio'),$('#eFio'),$('#rFio').value.trim().split(/\s+/).length<2||$('#rFio').value.trim().length<8);
  const okE=mark($('#rEmail'),$('#eREmail'),!emailOk($('#rEmail').value.trim()));
  const okP=mark($('#rPass'),$('#eRPass'),$('#rPass').value.length<8);
  const okP2=mark($('#rPass2'),$('#eRPass2'),$('#rPass2').value!==$('#rPass').value||!$('#rPass2').value);
  const okA=$('#rAgree').checked;
  $('#agreeWrap').classList.toggle('err-cb',!okA);
  
  if(!(okF&&okE&&okP&&okP2&&okA)){
    e.preventDefault();
    shake();
    toast('Заявка не отправлена','Проверьте выделенные поля и согласие','err');
    return;
  }
  
  // Демо-режим: предотвращаем реальную отправку, показываем успех
  e.preventDefault();
  const btn=$('#regBtn');btn.classList.add('loading');
  
  setTimeout(()=>{
    btn.classList.remove('loading');
    const fio=$('#rFio').value.trim();
    const parts=fio.split(/\s+/);
    $('#rsAva').textContent=((parts[0]||'?')[0]+((parts[1]||'?')[0])).toUpperCase();
    $('#rsName').textContent=fio;
    
    const schoolSelect = $('#rSchool');
    const schoolName = schoolSelect.options[schoolSelect.selectedIndex].text;
    $('#rsSchool').textContent = schoolName;
    
    const n=new Date(),p=x=>String(x).padStart(2,'0');
    $('#rsTime').textContent=`${p(n.getDate())}.${p(n.getMonth()+1)}.${n.getFullYear()}, ${p(n.getHours())}:${p(n.getMinutes())}`;
    
    $('#panelReg').style.display='none';
    const s=$('#regSuccess');s.style.display='block';s.classList.add('show');
    toast('Заявка на регистрацию принята','Ожидайте подтверждения главного администратора','ok');
  },1000);
});

$('#rAgree').addEventListener('change',()=>$('#agreeWrap').classList.remove('err-cb'));

$('#backToLogin').addEventListener('click',()=>{
  window.location.href = "{{ route('login') }}"; // Или просто редирект на страницу входа
});

/* Дополнительная логика из оригинального скрипта */
(() => {
  // Добавление поля языка обучения
  const languageField = document.createElement('div');
  languageField.className = 'field';
  languageField.innerHTML = `<label for="studyLanguage">Язык обучения <span class="req">*</span></label><select id="studyLanguage" name="study_language" required><option value="">Выберите язык</option><option value="tajik">Таджикский</option><option value="russian">Русский</option><option value="uzbek">Узбекский</option></select>`;
  
  const frow2 = document.querySelector('.frow2');
  if (frow2) {
    frow2.after(languageField);
  }

  // Остановка всплытия для корректной обработки Laravel
  document.addEventListener('submit', event => {
    if (event.target.id === 'regForm') event.stopImmediatePropagation();
  }, true);

  @if ($errors->any())
    toast('Заявка не отправлена', @json($errors->first()), 'err');
  @endif
  @if (session('status'))
    toast('Информация', @json(session('status')), 'ok');
  @endif
})();
</script>
</body>
</html>