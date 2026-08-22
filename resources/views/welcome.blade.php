<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kitob.tj</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/inter@5.0.8/index.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        primary: { 50:'#eff6ff',100:'#dbeafe',200:'#bfdbfe',300:'#93c5fd',400:'#60a5fa',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a' },
                        accent: { 50:'#f0fdf4',100:'#dcfce7',200:'#bbf7d0',300:'#86efac',400:'#4ade80',500:'#22c55e',600:'#16a34a',700:'#15803d' }
                    }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }
        .glass { backdrop-filter: blur(20px); background: rgba(255,255,255,0.8); }
        .dark .glass { background: rgba(15,23,42,0.85); }
        .gradient-hero { background: linear-gradient(135deg, #1a365d 0%, #1e40af 40%, #2563eb 70%, #3b82f6 100%); }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-float-delay { animation: float 6s ease-in-out 2s infinite; }
        .animate-float-delay2 { animation: float 6s ease-in-out 4s infinite; }
        @keyframes float { 0%,100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        @keyframes fadeInUp { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }
        @keyframes slideInLeft { from { opacity:0; transform:translateX(-40px); } to { opacity:1; transform:translateX(0); } }
        @keyframes slideInRight { from { opacity:0; transform:translateX(40px); } to { opacity:1; transform:translateX(0); } }
        @keyframes scaleIn { from { opacity:0; transform:scale(0.9); } to { opacity:1; transform:scale(1); } }
        @keyframes countUp { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }
        @keyframes drawLine { from { stroke-dashoffset: 1000; } to { stroke-dashoffset: 0; } }
        @keyframes pulse-dot { 0%,100% { transform:scale(1); opacity:1; } 50% { transform:scale(1.5); opacity:0.5; } }
        .animate-fadeInUp { animation: fadeInUp 0.6s ease-out forwards; }
        .animate-slideInLeft { animation: slideInLeft 0.6s ease-out forwards; }
        .animate-slideInRight { animation: slideInRight 0.6s ease-out forwards; }
        .animate-scaleIn { animation: scaleIn 0.4s ease-out forwards; }
        .stagger-1 { animation-delay: 0.1s; opacity:0; }
        .stagger-2 { animation-delay: 0.2s; opacity:0; }
        .stagger-3 { animation-delay: 0.3s; opacity:0; }
        .stagger-4 { animation-delay: 0.4s; opacity:0; }
        .stagger-5 { animation-delay: 0.5s; opacity:0; }
        .sidebar-link { transition: all 0.2s ease; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(59,130,246,0.1); color: #2563eb; }
        .dark .sidebar-link:hover, .dark .sidebar-link.active { background: rgba(59,130,246,0.15); color: #60a5fa; }
        .stat-card { transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .table-row { transition: background 0.15s ease; }
        .table-row:hover { background: rgba(59,130,246,0.05); }
        .dark .table-row:hover { background: rgba(59,130,246,0.1); }
        .page { display:none; }
        .page.active { display:block; }
        .badge { display:inline-flex; align-items:center; padding:2px 10px; border-radius:9999px; font-size:0.75rem; font-weight:600; }
        .badge-new { background:#dcfce7; color:#15803d; }
        .badge-good { background:#dbeafe; color:#1d4ed8; }
        .badge-ok { background:#fef9c3; color:#a16207; }
        .badge-damaged { background:#fed7aa; color:#c2410c; }
        .badge-written-off { background:#fecaca; color:#b91c1c; }
        .dark .badge-new { background:#166534; color:#86efac; }
        .dark .badge-good { background:#1e3a5f; color:#93c5fd; }
        .dark .badge-ok { background:#713f12; color:#fde047; }
        .dark .badge-damaged { background:#7c2d12; color:#fdba74; }
        .dark .badge-written-off { background:#7f1d1d; color:#fca5a5; }
        .progress-bar { height:8px; border-radius:4px; overflow:hidden; background:#e2e8f0; }
        .dark .progress-bar { background:#334155; }
        .progress-fill { height:100%; border-radius:4px; transition: width 1s ease; }
        .modal-overlay { position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:100; display:flex; align-items:center; justify-content:center; }
        .notification { position:fixed; top:20px; right:20px; z-index:200; animation: slideInRight 0.3s ease-out; }
        ::-webkit-scrollbar { width:6px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:#94a3b8; border-radius:3px; }
        .dark ::-webkit-scrollbar-thumb { background:#475569; }
        .hero-pattern { background-image: radial-gradient(circle at 20% 50%, rgba(59,130,246,0.15) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(139,92,246,0.1) 0%, transparent 50%), radial-gradient(circle at 60% 80%, rgba(34,197,94,0.08) 0%, transparent 50%); }
        .dark .hero-pattern { background-image: radial-gradient(circle at 20% 50%, rgba(59,130,246,0.1) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(139,92,246,0.05) 0%, transparent 50%); }
        .tab-btn { transition: all 0.2s; border-bottom: 2px solid transparent; }
        .tab-btn.active { border-bottom-color: #2563eb; color: #2563eb; }
        .dark .tab-btn.active { border-bottom-color: #60a5fa; color: #60a5fa; }
        .step-line { position:absolute; top:28px; left:28px; width:calc(100% - 56px); height:2px; background:linear-gradient(90deg, #3b82f6, #8b5cf6); }
        .feature-card-hover:hover .feature-icon { transform: scale(1.15) rotate(-5deg); }
        .feature-icon { transition: transform 0.3s ease; }
        .faq-item { transition: all 0.3s ease; }
        .faq-item.open { background: rgba(59,130,246,0.05); border-color: #3b82f6; }
        .dark .faq-item.open { background: rgba(59,130,246,0.1); }
        .counter { font-variant-numeric: tabular-nums; }
        .timeline-dot { animation: pulse-dot 2s ease-in-out infinite; }
        .security-grid-item { transition: all 0.3s ease; }
        .security-grid-item:hover { transform: translateY(-6px); box-shadow: 0 25px 50px rgba(0,0,0,0.1); }
        .marquee { animation: marquee 30s linear infinite; }
        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
    </style>
</head>
<body class="bg-gray-50 dark:bg-slate-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">

<!-- ============ LANDING PAGE ============ -->
<div id="page-landing" class="page active">
    <!-- Navbar -->
    <nav class="fixed top-0 w-full z-50 glass border-b border-gray-200/50 dark:border-slate-700/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-600 to-primary-800 flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div>
                    <div class="font-bold text-sm leading-tight">kitob.tj</div>
                    <div class="text-[10px] text-gray-500 dark:text-gray-400 leading-tight">Учет библиотечного фонда</div>
                </div>
            </div>
            
            <!-- Меню с data-i18n для перевода -->
            <div class="hidden md:flex items-center gap-6">
                <a href="#features" data-i18n="features" class="text-sm text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition">Возможности</a>
                <a href="#how-it-works" data-i18n="howItWorks" class="text-sm text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition">Как работает</a>
                <a href="#stats" data-i18n="stats" class="text-sm text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition">Статистика</a>
                <a href="#security" data-i18n="security" class="text-sm text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition">Безопасность</a>
                <a href="#faq" data-i18n="faq" class="text-sm text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition">FAQ</a>
            </div>
            
            <div class="flex items-center gap-3">
                <!-- Select с правильным фоном, чтобы выбор был виден -->
                <select id="language-select" onchange="changeLanguage(this.value)" class="text-sm bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-lg px-2 py-1.5 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 transition cursor-pointer">
                    <option value="ru">🇷🇺 RU</option>
                    <option value="en">🇬🇧 EN</option>
                    <option value="kz">🇰🇿 KZ</option>
                </select>
                
                <button onclick="toggleTheme()" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-800 transition" title="Переключить тему">
                    <svg id="theme-icon-light" class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
<button onclick="window.location.href='{{ route('login') }}'" class="px-4 py-2 text-sm font-medium text-primary-700 dark:text-primary-300 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg transition">Войти</button>
<button onclick="window.location.href='{{ route('register') }}'" class="px-4 py-2 text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 rounded-lg shadow-md hover:shadow-lg transition">Регистрация</button></div>
        </div>
    </div>
</nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center hero-pattern overflow-hidden pt-16">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-primary-400/10 rounded-full blur-3xl animate-float"></div>
            <div class="absolute top-1/2 -left-20 w-72 h-72 bg-accent-400/10 rounded-full blur-3xl animate-float-delay"></div>
            <div class="absolute bottom-20 right-1/4 w-64 h-64 bg-purple-400/10 rounded-full blur-3xl animate-float-delay2"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="animate-fadeInUp">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 text-xs font-semibold mb-6">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            Государственная информационная система
                        </span>
                    </div>
                    <h1 class="animate-fadeInUp stagger-1 text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                        Единая система учета
                        <span class="bg-gradient-to-r from-primary-600 to-primary-400 dark:from-primary-400 dark:to-primary-300 bg-clip-text text-transparent"> школьных учебников</span>
                    </h1>
                    <p class="animate-fadeInUp stagger-2 text-lg text-gray-600 dark:text-gray-400 mb-8 max-w-xl">
                        Автоматизация учета библиотечного фонда, формирование потребности в учебниках, контроль обеспеченности и аналитическая отчетность для всех школ страны.
                    </p>
                    <div class="animate-fadeInUp stagger-3 flex flex-wrap gap-4">
                      <button onclick="window.location.href='{{ route('login') }}'" class="px-8 py-3.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
    Начать работу →
</button>
                        <a href="#how-it-works" class="px-8 py-3.5 bg-white dark:bg-slate-800 hover:bg-gray-50 dark:hover:bg-slate-700 text-gray-700 dark:text-gray-200 font-semibold rounded-xl shadow-md border border-gray-200 dark:border-slate-600 transition-all duration-300">
                            Как это работает
                        </a>
                    </div>
                    <div class="animate-fadeInUp stagger-4 mt-10 flex items-center gap-8">
                        <div><div class="text-2xl font-bold text-primary-600 dark:text-primary-400">{{ number_format($publicStats['schools']) }}</div><div class="text-xs text-gray-500 dark:text-gray-400">Школ подключено</div></div>
                        <div class="w-px h-10 bg-gray-200 dark:bg-slate-700"></div>
                        <div><div class="text-2xl font-bold text-primary-600 dark:text-primary-400">{{ number_format($publicStats['textbooks']) }}</div><div class="text-xs text-gray-500 dark:text-gray-400">Учебников учтено</div></div>
                        <div class="w-px h-10 bg-gray-200 dark:bg-slate-700"></div>
                        <div><div class="text-2xl font-bold text-primary-600 dark:text-primary-400">{{ $publicStats['coverage'] }}%</div><div class="text-xs text-gray-500 dark:text-gray-400">Обеспеченность</div></div>
                    </div>
                </div>
                <div class="hidden lg:block animate-fadeInUp stagger-3">
                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-primary-500/20 to-purple-500/20 rounded-3xl blur-2xl"></div>
                        <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-200/50 dark:border-slate-700/50 p-6">
                            <div class="flex items-center gap-2 mb-4">
                                <div class="w-3 h-3 rounded-full bg-red-400"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                                <div class="w-3 h-3 rounded-full bg-green-400"></div>
                                <span class="ml-2 text-xs text-gray-400">dashboard.eisub.gov</span>
                            </div>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-slate-700/50 rounded-xl">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        </div>
                                        <div><div class="text-sm font-semibold">Математика, 5 класс</div><div class="text-xs text-gray-500">Мерсон А.В. — 2024</div></div>
                                    </div>
                                    <span class="badge badge-good">Хорошее</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-slate-700/50 rounded-xl">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </div>
                                        <div><div class="text-sm font-semibold">Русский язык, 3 класс</div><div class="text-xs text-gray-500">Иванова Т.С. — 2023</div></div>
                                    </div>
                                    <span class="badge badge-new">Новая</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-slate-700/50 rounded-xl">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                                        </div>
                                        <div><div class="text-sm font-semibold">Естествознание, 4 класс</div><div class="text-xs text-gray-500">Ким Е.В. — 2024</div></div>
                                    </div>
                                    <span class="badge badge-ok">Удовл.</span>
                                </div>
                                <div class="mt-4 p-4 bg-gradient-to-r from-primary-50 to-blue-50 dark:from-primary-900/20 dark:to-blue-900/20 rounded-xl">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">Обеспеченность школы №42</span>
                                        <span class="text-sm font-bold text-primary-600 dark:text-primary-400">94%</span>
                                    </div>
                                    <div class="progress-bar"><div class="progress-fill bg-gradient-to-r from-primary-500 to-primary-400" style="width:94%"></div></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ 6 ВОЗМОЖНОСТЕЙ ============ -->
    <section id="features" class="py-24 bg-white dark:bg-slate-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-3 py-1 rounded-full bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 text-xs font-semibold mb-4">ФУНКЦИОНАЛЬНОСТЬ</span>
                <h2 class="text-3xl sm:text-4xl font-bold mb-4">6 ключевых возможностей системы</h2>
                <p class="text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">Полный набор инструментов для эффективного управления библиотечным фондом образовательных учреждений</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="feature-card-hover group p-6 rounded-2xl border border-gray-200 dark:border-slate-700 hover:border-primary-300 dark:hover:border-primary-600 hover:shadow-xl transition-all duration-300 bg-white dark:bg-slate-800">
                    <div class="feature-icon w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mb-5 shadow-lg shadow-blue-500/20">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Учет библиотечного фонда</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Полный контроль каждого экземпляра учебника: от поступления до списания. 5 состояний книг, отслеживание в реальном времени.</p>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded">Инвентаризация</span>
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded">5 состояний</span>
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded">Списание</span>
                    </div>
                </div>
                <!-- Feature 2 -->
                <div class="feature-card-hover group p-6 rounded-2xl border border-gray-200 dark:border-slate-700 hover:border-green-300 dark:hover:border-green-600 hover:shadow-xl transition-all duration-300 bg-white dark:bg-slate-800">
                    <div class="feature-icon w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center mb-5 shadow-lg shadow-green-500/20">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Аналитика и отчеты</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Автоматическое формирование отчетов по школе, району, городу, области и стране. Визуальные дашборды и графики.</p>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 rounded">5 уровней</span>
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 rounded">Дашборды</span>
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 rounded">Графики</span>
                    </div>
                </div>
                <!-- Feature 3 -->
                <div class="feature-card-hover group p-6 rounded-2xl border border-gray-200 dark:border-slate-700 hover:border-purple-300 dark:hover:border-purple-600 hover:shadow-xl transition-all duration-300 bg-white dark:bg-slate-800">
                    <div class="feature-icon w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-violet-600 flex items-center justify-center mb-5 shadow-lg shadow-purple-500/20">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Расчет потребности</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Автоматический расчет дефицита учебников на основе количества учеников и состояния фонда. Формулы утверждены государством.</p>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 rounded">Авто-расчет</span>
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 rounded">Дефицит</span>
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 rounded">Прогноз</span>
                    </div>
                </div>
                <!-- Feature 4 -->
                <div class="feature-card-hover group p-6 rounded-2xl border border-gray-200 dark:border-slate-700 hover:border-amber-300 dark:hover:border-amber-600 hover:shadow-xl transition-all duration-300 bg-white dark:bg-slate-800">
                    <div class="feature-icon w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center mb-5 shadow-lg shadow-amber-500/20">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Государственный справочник</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Централизованный справочник учебников с полной информацией: класс, предмет, автор, год издания, язык обучения.</p>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 rounded">Централизованный</span>
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 rounded">1-11 классы</span>
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 rounded">Все предметы</span>
                    </div>
                </div>
                <!-- Feature 5 -->
                <div class="feature-card-hover group p-6 rounded-2xl border border-gray-200 dark:border-slate-700 hover:border-rose-300 dark:hover:border-rose-600 hover:shadow-xl transition-all duration-300 bg-white dark:bg-slate-800">
                    <div class="feature-icon w-14 h-14 rounded-2xl bg-gradient-to-br from-rose-500 to-pink-600 flex items-center justify-center mb-5 shadow-lg shadow-rose-500/20">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Импорт и Экспорт Excel</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Массовая загрузка данных из Excel, выгрузка отчетов, фондов и статистики. Поддержка XLSX и XLS форматов.</p>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400 rounded">XLSX/XLS</span>
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400 rounded">Массовый</span>
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400 rounded">Шаблоны</span>
                    </div>
                </div>
                <!-- Feature 6 -->
                <div class="feature-card-hover group p-6 rounded-2xl border border-gray-200 dark:border-slate-700 hover:border-cyan-300 dark:hover:border-cyan-600 hover:shadow-xl transition-all duration-300 bg-white dark:bg-slate-800">
                    <div class="feature-icon w-14 h-14 rounded-2xl bg-gradient-to-br from-cyan-500 to-teal-600 flex items-center justify-center mb-5 shadow-lg shadow-cyan-500/20">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Безопасность и контроль</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Ролевая модель доступа, подтверждение регистраций администратором, полное журналирование всех действий пользователей.</p>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-cyan-50 dark:bg-cyan-900/20 text-cyan-600 dark:text-cyan-400 rounded">2 роли</span>
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-cyan-50 dark:bg-cyan-900/20 text-cyan-600 dark:text-cyan-400 rounded">Аудит</span>
                        <span class="px-2 py-0.5 text-[10px] font-medium bg-cyan-50 dark:bg-cyan-900/20 text-cyan-600 dark:text-cyan-400 rounded">Шифрование</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ КАК ЭТО РАБОТАЕТ ============ -->
    <section id="how-it-works" class="py-24 bg-gray-50 dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-3 py-1 rounded-full bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 text-xs font-semibold mb-4">ПРОЦЕСС</span>
                <h2 class="text-3xl sm:text-4xl font-bold mb-4">Как это работает</h2>
                <p class="text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">Четыре простых шага от регистрации до полной автоматизации учета учебников</p>
            </div>

            <!-- Steps -->
            <div class="relative mb-20">
                <!-- Connection Line -->
                <div class="hidden lg:block absolute top-[60px] left-[12.5%] right-[12.5%] h-0.5 bg-gradient-to-r from-blue-400 via-purple-400 to-green-400"></div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Step 1 -->
                    <div class="relative text-center group">
                        <div class="relative z-10 w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mx-auto mb-5 shadow-xl shadow-blue-500/25 group-hover:scale-110 transition-transform duration-300">
                            <span class="text-2xl font-bold text-white">1</span>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Регистрация</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Библиотекарь школы регистрируется в системе и заполняет данные об образовательном учреждении</p>
                    </div>
                    <!-- Step 2 -->
                    <div class="relative text-center group">
                        <div class="relative z-10 w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500 to-violet-600 flex items-center justify-center mx-auto mb-5 shadow-xl shadow-purple-500/25 group-hover:scale-110 transition-transform duration-300">
                            <span class="text-2xl font-bold text-white">2</span>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Подтверждение</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Главный администратор проверяет данные и подтверждает регистрацию пользователя в системе</p>
                    </div>
                    <!-- Step 3 -->
                    <div class="relative text-center group">
                        <div class="relative z-10 w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center mx-auto mb-5 shadow-xl shadow-amber-500/25 group-hover:scale-110 transition-transform duration-300">
                            <span class="text-2xl font-bold text-white">3</span>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Заполнение фонда</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Библиотекарь выбирает учебники из государственного справочника и указывает количество экземпляров</p>
                    </div>
                    <!-- Step 4 -->
                    <div class="relative text-center group">
                        <div class="relative z-10 w-16 h-16 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center mx-auto mb-5 shadow-xl shadow-green-500/25 group-hover:scale-110 transition-transform duration-300">
                            <span class="text-2xl font-bold text-white">4</span>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Аналитика</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Система автоматически рассчитывает потребность, формирует отчеты и показывает дефицит учебников</p>
                    </div>
                </div>
            </div>

            <!-- Visual Flow -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-gray-200 dark:border-slate-700 p-8 lg:p-12">
                <div class="grid lg:grid-cols-2 gap-10 items-center">
                    <div>
                        <h3 class="text-2xl font-bold mb-4">Автоматический расчет потребности</h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-6">Система использует утвержденные формулы для расчета обеспеченности учебниками каждого класса</p>
                        <div class="space-y-4">
                            <div class="p-4 bg-blue-50 dark:bg-blue-900/10 rounded-xl border border-blue-100 dark:border-blue-800/30">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-6 h-6 rounded bg-blue-500 flex items-center justify-center"><span class="text-[10px] font-bold text-white">1</span></div>
                                    <span class="text-sm font-semibold">Ввод данных</span>
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Количество учеников класса + данные из справочника учебников</p>
                            </div>
                            <div class="p-4 bg-purple-50 dark:bg-purple-900/10 rounded-xl border border-purple-100 dark:border-purple-800/30">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-6 h-6 rounded bg-purple-500 flex items-center justify-center"><span class="text-[10px] font-bold text-white">2</span></div>
                                    <span class="text-sm font-semibold">Автоматический расчет</span>
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Дефицит = (Кол-во учеников × Норматив) − Пригодные экземпляры</p>
                            </div>
                            <div class="p-4 bg-green-50 dark:bg-green-900/10 rounded-xl border border-green-100 dark:border-green-800/30">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-6 h-6 rounded bg-green-500 flex items-center justify-center"><span class="text-[10px] font-bold text-white">3</span></div>
                                    <span class="text-sm font-semibold">Результат</span>
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Процент обеспеченности, дефицит, необходимое количество для закупки</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-slate-700/50 rounded-2xl p-6">
                        <div class="text-sm font-semibold mb-4 text-center">Пример расчета — 1 класс</div>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-3 bg-white dark:bg-slate-800 rounded-xl">
                                <span class="text-sm text-gray-600 dark:text-gray-300">Количество учеников</span>
                                <span class="text-lg font-bold text-blue-600">120</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-white dark:bg-slate-800 rounded-xl">
                                <span class="text-sm text-gray-600 dark:text-gray-300">Учебник: Букварь</span>
                                <span class="text-sm text-gray-500">1 экз/ученик</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-white dark:bg-slate-800 rounded-xl">
                                <span class="text-sm text-gray-600 dark:text-gray-300">Необходимо</span>
                                <span class="text-lg font-bold">120</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-white dark:bg-slate-800 rounded-xl">
                                <span class="text-sm text-gray-600 dark:text-gray-300">Рабочих книг</span>
                                <span class="text-lg font-bold text-green-600">90</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-red-50 dark:bg-red-900/20 rounded-xl border border-red-200 dark:border-red-800/30">
                                <span class="text-sm font-semibold text-red-700 dark:text-red-400">Дефицит</span>
                                <span class="text-xl font-extrabold text-red-600">-30</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-white dark:bg-slate-800 rounded-xl">
                                <span class="text-sm text-gray-600 dark:text-gray-300">Обеспеченность</span>
                                <div class="flex items-center gap-2">
                                    <div class="progress-bar w-20"><div class="progress-fill bg-orange-400" style="width:75%"></div></div>
                                    <span class="text-lg font-bold text-orange-500">75%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ РАСШИРЕННАЯ СТАТИСТИКА ============ -->
    <section id="stats" class="py-24 gradient-hero relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-10 left-10 w-40 h-40 border border-white/20 rounded-full"></div>
            <div class="absolute bottom-10 right-10 w-60 h-60 border border-white/20 rounded-full"></div>
            <div class="absolute top-1/2 left-1/2 w-80 h-80 border border-white/10 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-blue-200 text-xs font-semibold mb-4 backdrop-blur">МАСШТАБ СИСТЕМЫ</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Статистика о системе</h2>
                <p class="text-blue-200 max-w-2xl mx-auto">Ключевые показатели внедрения единой информационной системы учета библиотечного фонда</p>
            </div>

            <!-- Main Stats -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-12">
                <div class="text-center p-6 bg-white/10 backdrop-blur rounded-2xl border border-white/10 hover:bg-white/15 transition">
                    <div class="text-4xl font-extrabold text-white mb-2">{{ number_format($publicStats['schools']) }}</div>
                    <div class="text-blue-200 text-sm">Общеобразовательных учреждений</div>
                    <div class="mt-2 text-xs text-blue-300">из 12 800 запланированных</div>
                </div>
                <div class="text-center p-6 bg-white/10 backdrop-blur rounded-2xl border border-white/10 hover:bg-white/15 transition">
                    <div class="text-4xl font-extrabold text-white mb-2">{{ number_format($publicStats['textbooks']) }}</div>
                    <div class="text-blue-200 text-sm">Единиц учебной литературы</div>
                    <div class="mt-2 text-xs text-blue-300">учтено в системе</div>
                </div>
                <div class="text-center p-6 bg-white/10 backdrop-blur rounded-2xl border border-white/10 hover:bg-white/15 transition">
                    <div class="text-4xl font-extrabold text-white mb-2">{{ number_format($publicStats['students']) }}</div>
                    <div class="text-blue-200 text-sm">Учеников охвачено</div>
                    <div class="mt-2 text-xs text-blue-300">1-11 классы</div>
                </div>
                <div class="text-center p-6 bg-white/10 backdrop-blur rounded-2xl border border-white/10 hover:bg-white/15 transition">
                    <div class="text-4xl font-extrabold text-white mb-2">{{ $publicStats['coverage'] }}%</div>
                    <div class="text-blue-200 text-sm">Средняя обеспеченность</div>
                    <div class="mt-2 text-xs text-blue-300">по стране</div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="grid lg:grid-cols-2 gap-6 mb-12">
                <div class="p-6 bg-white/10 backdrop-blur rounded-2xl border border-white/10">
                    <h3 class="text-white font-bold mb-4">Фонд учебников по языкам</h3>
                    <canvas id="landingChart1" height="180"></canvas>
                </div>
                <div class="p-6 bg-white/10 backdrop-blur rounded-2xl border border-white/10">
                    <h3 class="text-white font-bold mb-4">Состояние библиотечного фонда</h3>
                    <canvas id="landingChart2" height="180"></canvas>
                </div>
            </div>

            <!-- Additional Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="text-center p-4 bg-white/5 backdrop-blur rounded-xl border border-white/10">
                    <div class="text-2xl font-bold text-white">{{ number_format($publicStats['librarians']) }}</div>
                    <div class="text-blue-300 text-xs mt-1">Библиотекарей</div>
                </div>
                <div class="text-center p-4 bg-white/5 backdrop-blur rounded-xl border border-white/10">
                    <div class="text-2xl font-bold text-white">{{ number_format($publicStats['catalog_count']) }}</div>
                    <div class="text-blue-300 text-xs mt-1">Учебников в справочнике</div>
                </div>
                
                <div class="text-center p-4 bg-white/5 backdrop-blur rounded-xl border border-white/10">
                    <div class="text-2xl font-bold text-white">{{ number_format($publicStats['active_users']) }}</div>
                    <div class="text-blue-300 text-xs mt-1">Активных пользователей</div>
                </div>
                <div class="text-center p-4 bg-white/5 backdrop-blur rounded-xl border border-white/10">
                    <div class="text-2xl font-bold text-white">{{ number_format($publicStats['deficit']) }}</div>
                    <div class="text-blue-300 text-xs mt-1">Дефицит (необходимо)</div>
                </div>
                <div class="text-center p-4 bg-white/5 backdrop-blur rounded-xl border border-white/10">
                    <div class="text-2xl font-bold text-white">{{ number_format($publicStats['purchase_requests']) }}</div>
                    <div class="text-blue-300 text-xs mt-1">Заявок ожидают рассмотрения</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ ДОПОЛНИТЕЛЬНЫЕ ВОЗМОЖНОСТИ (3) ============ -->
    <section id="extra-features" class="py-24 bg-white dark:bg-slate-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-3 py-1 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 text-xs font-semibold mb-4">ДОПОЛНИТЕЛЬНО</span>
                <h2 class="text-3xl sm:text-4xl font-bold mb-4">Ещё 3 преимущества</h2>
                <p class="text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">Дополнительные возможности, которые делают систему незаменимым инструментом</p>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Extra 1: Real-time Monitoring -->
                <div class="relative p-8 rounded-3xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white overflow-hidden group">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="relative">
                        <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Мониторинг в реальном времени</h3>
                        <p class="text-white/80 text-sm mb-6">Администратор видит состояние всех библиотек страны в режиме реального времени. Мгновенное обновление данных при любых изменениях.</p>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2 text-sm text-white/90">
                                <svg class="w-4 h-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Live-дашборд администратора
                            </div>
                            <div class="flex items-center gap-2 text-sm text-white/90">
                                <svg class="w-4 h-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Уведомления об изменениях
                            </div>
                            <div class="flex items-center gap-2 text-sm text-white/90">
                                <svg class="w-4 h-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Карта покрытия школ
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Extra 2: Multi-level Reporting -->
                <div class="relative p-8 rounded-3xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white overflow-hidden group">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="relative">
                        <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Многоуровневая отчетность</h3>
                        <p class="text-white/80 text-sm mb-6">Формирование отчетов на 5 уровнях: школа → район → город → область → страна. Автоматическая агрегация данных.</p>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2 text-sm text-white/90">
                                <svg class="w-4 h-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                5 уровней агрегации
                            </div>
                            <div class="flex items-center gap-2 text-sm text-white/90">
                                <svg class="w-4 h-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Экспорт в Excel и PDF
                            </div>
                            <div class="flex items-center gap-2 text-sm text-white/90">
                                <svg class="w-4 h-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Настраиваемые шаблоны
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Extra 3: Adaptive Interface -->
                <div class="relative p-8 rounded-3xl bg-gradient-to-br from-orange-500 to-rose-600 text-white overflow-hidden group">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="relative">
                        <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Адаптивный интерфейс</h3>
                        <p class="text-white/80 text-sm mb-6">Работайте с системы с любого устройства: компьютер, планшет или смартфон. Светлая и темная тема для комфорта.</p>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2 text-sm text-white/90">
                                <svg class="w-4 h-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Мобильная версия
                            </div>
                            <div class="flex items-center gap-2 text-sm text-white/90">
                                <svg class="w-4 h-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Темная / светлая тема
                            </div>
                            <div class="flex items-center gap-2 text-sm text-white/90">
                                <svg class="w-4 h-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Быстрая навигация
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ БЕЗОПАСНОСТЬ ============ -->
    <section id="security" class="py-24 bg-gray-50 dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-3 py-1 rounded-full bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 text-xs font-semibold mb-4">ЗАЩИТА ДАННЫХ</span>
                <h2 class="text-3xl sm:text-4xl font-bold mb-4">Безопасность и соответствие</h2>
                <p class="text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">Система соответствует государственным стандартам защиты информации</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="security-grid-item p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-500/20">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="font-bold mb-2">Ролевой доступ</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Строгое разграничение: библиотекарь видит только свою школу, администратор — всю систему</p>
                </div>
                <div class="security-grid-item p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-green-500/20">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <h3 class="font-bold mb-2">Шифрование TLS</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Все данные передаются по защищенному каналу. Пароли хранятся в хешированном виде (bcrypt)</p>
                </div>
                <div class="security-grid-item p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500 to-violet-600 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-purple-500/20">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    </div>
                    <h3 class="font-bold mb-2">Аудит действий</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Полное журналирование: кто, что и когда изменил. Логи хранятся и доступны для проверки</p>
                </div>
                <div class="security-grid-item p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-amber-500/20">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                    </div>
                    <h3 class="font-bold mb-2">Резервное копирование</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Ежедневное автоматическое резервное копирование базы данных. Хранение в течение 90 дней</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ О СИСТЕМЕ (About) ============ -->
    <section id="about" class="py-24 bg-white dark:bg-slate-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 text-xs font-semibold mb-4">О ПРОЕКТЕ</span>
                    <h2 class="text-3xl sm:text-4xl font-bold mb-6">О системе</h2>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">kitob.tj — централизованная государственная информационная система, разработанная для автоматизации учета библиотечного фонда общеобразовательных учреждений.</p>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">Система обеспечивает полный цикл управления учебниками: от формирования государственного справочника до аналитической отчетности на уровне страны.</p>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div><div class="font-semibold text-sm">Централизованное управление</div><div class="text-xs text-gray-500 dark:text-gray-400">Единая база данных для всех школ страны</div></div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div><div class="font-semibold text-sm">Разграничение доступа</div><div class="text-xs text-gray-500 dark:text-gray-400">Каждая школа работает только со своей библиотекой</div></div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div><div class="font-semibold text-sm">Автоматические расчеты</div><div class="text-xs text-gray-500 dark:text-gray-400">Мгновенное вычисление дефицита и обеспеченности</div></div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-slate-800 rounded-2xl p-8 border border-gray-200 dark:border-slate-700">
                    <h3 class="font-bold text-lg mb-6">Технологический стек</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-white dark:bg-slate-700 rounded-xl text-center hover:shadow-lg transition">
                            <div class="text-2xl mb-1">⚡</div>
                            <div class="font-semibold text-sm">Laravel 13</div>
                            <div class="text-xs text-gray-500">Backend</div>
                        </div>
                        <div class="p-4 bg-white dark:bg-slate-700 rounded-xl text-center hover:shadow-lg transition">
                            <div class="text-2xl mb-1">🎨</div>
                            <div class="font-semibold text-sm">Blade + Tailwind</div>
                            <div class="text-xs text-gray-500">Frontend</div>
                        </div>
                        <div class="p-4 bg-white dark:bg-slate-700 rounded-xl text-center hover:shadow-lg transition">
                            <div class="text-2xl mb-1">🗄️</div>
                            <div class="font-semibold text-sm">MySQL</div>
                            <div class="text-xs text-gray-500">База данных</div>
                        </div>
                        <div class="p-4 bg-white dark:bg-slate-700 rounded-xl text-center hover:shadow-lg transition">
                            <div class="text-2xl mb-1">📊</div>
                            <div class="font-semibold text-sm">Laravel Excel</div>
                            <div class="text-xs text-gray-500">Импорт/Экспорт</div>
                        </div>
                    </div>
                    <div class="mt-6 p-4 bg-primary-50 dark:bg-primary-900/20 rounded-xl">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                                <svg class="w-5 h-5 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <div>
                                <div class="text-sm font-bold text-primary-700 dark:text-primary-300">Высокая производительность</div>
                                <div class="text-xs text-primary-600/70 dark:text-primary-400/70">Обработка до 10 000 запросов/сек</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FAQ ============ -->
    <section id="faq" class="py-24 bg-gray-50 dark:bg-slate-900">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-3 py-1 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 text-xs font-semibold mb-4">ВОПРОСЫ</span>
                <h2 class="text-3xl sm:text-4xl font-bold mb-4">Часто задаваемые вопросы</h2>
                <p class="text-gray-500 dark:text-gray-400">Ответы на популярные вопросы о системе</p>
            </div>

            <div class="space-y-3">
                <div class="faq-item bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden">
                    <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-5 text-left">
                        <span class="font-semibold text-sm pr-4">Кто может зарегистрироваться в системе?</span>
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-content hidden px-5 pb-5">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Регистрация доступна для библиотекарей общеобразовательных учреждений. После регистрации учетная запись должна быть подтверждена главным администратором системы. Только после подтверждения библиотекарь получает доступ к личному кабинету.</p>
                    </div>
                </div>
                <div class="faq-item bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden">
                    <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-5 text-left">
                        <span class="font-semibold text-sm pr-4">Может ли библиотекарь добавлять новые учебники в справочник?</span>
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-content hidden px-5 pb-5">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Нет. Государственный справочник учебников управляется исключительно главным администратором. Библиотекарь может только выбирать учебники из утвержденного справочника и добавлять их в фонд своей школы с указанием количества экземпляров.</p>
                    </div>
                </div>
                <div class="faq-item bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden">
                    <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-5 text-left">
                        <span class="font-semibold text-sm pr-4">Как рассчитывается дефицит учебников?</span>
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-content hidden px-5 pb-5">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Дефицит рассчитывается по формуле: <strong>Дефицит = (Количество учеников × Рекомендуемое кол-во на ученика) − Пригодные экземпляры</strong>. Пригодными считаются учебники в состояниях "Новая", "Хорошее состояние" и "Удовлетворительное". Поврежденные и списанные не учитываются.</p>
                    </div>
                </div>
                <div class="faq-item bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden">
                    <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-5 text-left">
                        <span class="font-semibold text-sm pr-4">Какие форматы файлов поддерживаются для импорта/экспорта?</span>
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-content hidden px-5 pb-5">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Система поддерживает форматы XLSX и XLS (Microsoft Excel). Для импорта доступны шаблоны: загрузка фонда, массовое обновление количества, обновление состояния. Для экспорта: полный фонд, отчеты, потребность, статистика.</p>
                    </div>
                </div>
                <div class="faq-item bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden">
                    <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-5 text-left">
                        <span class="font-semibold text-sm pr-4">Видит ли библиотекарь данные других школ?</span>
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-content hidden px-5 pb-5">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Нет. Каждый библиотекарь имеет доступ исключительно к библиотечному фонду своей школы. Данные других школ недоступны. Только главный администратор видит полную информацию по всем школам страны.</p>
                    </div>
                </div>
                <div class="faq-item bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden">
                    <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-5 text-left">
                        <span class="font-semibold text-sm pr-4">Какие состояния учебников предусмотрены в системе?</span>
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0 transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-content hidden px-5 pb-5">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Предусмотрено 5 состояний: <strong>Новая</strong>, <strong>Хорошее состояние</strong>, <strong>Удовлетворительное</strong>, <strong>Поврежденная</strong>, <strong>Списанная</strong>. Первые три считаются пригодными для использования, поврежденные требуют восстановления, списанные выводятся из фонда.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ CTA ============ -->
    <section class="py-20 bg-white dark:bg-slate-800/50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="p-10 rounded-3xl bg-gradient-to-br from-primary-600 to-primary-800 relative overflow-hidden">
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-0 right-0 w-60 h-60 bg-white rounded-full -translate-y-1/2 translate-x-1/2"></div>
                    <div class="absolute bottom-0 left-0 w-40 h-40 bg-white rounded-full translate-y-1/2 -translate-x-1/2"></div>
                </div>
                <div class="relative">
                    <h2 class="text-3xl font-bold text-white mb-4">Готовы начать работу?</h2>
                    <p class="text-blue-200 mb-8 max-w-lg mx-auto">Зарегистрируйтесь в системе и обеспечьте свою школу эффективным инструментом учета библиотечного фонда</p>
                    <div class="flex flex-wrap justify-center gap-4">
               <button onclick="window.location.href='{{ route('register') }}'" class="px-8 py-3.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
    Регистрация
</button>

<a href="{{ route('login') }}" class="px-8 py-3.5 bg-white/10 backdrop-blur text-white font-semibold rounded-xl border border-white/20 hover:bg-white/20 transition-all inline-block text-center">
    Войти в систему
</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 dark:bg-slate-950 text-gray-400 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-primary-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <span class="text-sm font-semibold text-gray-300">kitob.tj</span>
                    </div>
                    <p class="text-xs">Единая информационная система учета библиотечного фонда общеобразовательных учреждений.</p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-gray-300 mb-3">Система</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#features" class="hover:text-white transition">Возможности</a></li>
                        <li><a href="#how-it-works" class="hover:text-white transition">Как работает</a></li>
                        <li><a href="#stats" class="hover:text-white transition">Статистика</a></li>
                        <li><a href="#security" class="hover:text-white transition">Безопасность</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-gray-300 mb-3">Поддержка</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#faq" class="hover:text-white transition">FAQ</a></li>
                        <li><a href="#" class="hover:text-white transition">Документация</a></li>
                        <li><a href="#" class="hover:text-white transition">Техподдержка</a></li>
                        <li><a href="#" class="hover:text-white transition">Обратная связь</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-gray-300 mb-3">Контакты</h4>
                    <ul class="space-y-2 text-xs">
                        <li>support@eisub.gov</li>
                        <li>+7 (700) 123-45-67</li>
                        <li>Пн-Пт: 9:00 — 18:00</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-xs">Министерство образования и науки • Государственная информационная система</div>
                <div class="text-xs">kitob.tj  © 2026. Все права защищены.</div>
            </div>
        </div>
    </footer>
</div>

<!-- ============ LOGIN PAGE ============ -->
<div id="page-login" class="page">
    <div class="min-h-screen flex">
        <div class="hidden lg:flex lg:w-1/2 gradient-hero items-center justify-center p-12 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-20 left-20 w-32 h-32 border border-white/30 rounded-full"></div>
                <div class="absolute bottom-32 right-20 w-48 h-48 border border-white/20 rounded-full"></div>
            </div>
            <div class="relative text-center">
                <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center mx-auto mb-8">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h2 class="text-3xl font-bold text-white mb-4">kitob.tj</h2>
                <p class="text-blue-200 max-w-sm">Единая информационная система учета библиотечного фонда</p>
            </div>
        </div>
        <div class="flex-1 flex items-center justify-center p-8">
            <div class="w-full max-w-md">
                <button onclick="showPage('landing')" class="flex items-center gap-2 text-sm text-gray-500 hover:text-primary-600 mb-8 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    На главную
                </button>
                <h1 class="text-2xl font-bold mb-2">Вход в систему</h1>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-8">Введите учетные данные для доступа к личному кабинету</p>
                <form onsubmit="handleLogin(event)" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium mb-1.5">Email</label>
                        <input type="email" value="librarian@school42.edu" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none transition text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1.5">Пароль</label>
                        <input type="password" value="password123" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none transition text-sm">
                    </div>
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" checked class="rounded border-gray-300 text-primary-600 focus:ring-primary-500"> Запомнить</label>
                        <a href="#" class="text-sm text-primary-600 hover:underline">Забыли пароль?</a>
                    </div>
                    <button type="submit" class="w-full py-3 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all">Войти</button>
                </form>
                <div class="mt-6 text-center text-sm text-gray-500">
                    Нет аккаунта? <button onclick="showPage('register')" class="text-primary-600 hover:underline font-medium">Зарегистрироваться</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============ REGISTER PAGE ============ -->
<div id="page-register" class="page">
    <div class="min-h-screen flex">
        <div class="hidden lg:flex lg:w-1/2 gradient-hero items-center justify-center p-12 relative overflow-hidden">
            <div class="relative text-center">
                <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center mx-auto mb-8">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <h2 class="text-3xl font-bold text-white mb-4">Присоединяйтесь</h2>
                <p class="text-blue-200 max-w-sm">Зарегистрируйтесь для доступа к системе учета библиотечного фонда</p>
            </div>
        </div>
        <div class="flex-1 flex items-center justify-center p-8">
            <div class="w-full max-w-md">
                <button onclick="showPage('landing')" class="flex items-center gap-2 text-sm text-gray-500 hover:text-primary-600 mb-8 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    На главную
                </button>
                <h1 class="text-2xl font-bold mb-2">Регистрация</h1>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-8">Заполните данные для создания учетной записи библиотекаря</p>
                <form onsubmit="handleRegister(event)" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div><label class="block text-sm font-medium mb-1.5">Фамилия</label><input type="text" value="Иванова" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none transition text-sm"></div>
                        <div><label class="block text-sm font-medium mb-1.5">Имя</label><input type="text" value="Мария" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none transition text-sm"></div>
                    </div>
                    <div><label class="block text-sm font-medium mb-1.5">Отчество</label><input type="text" value="Петровна" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none transition text-sm"></div>
                    <div><label class="block text-sm font-medium mb-1.5">Email</label><input type="email" value="ivanova@school42.edu" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none transition text-sm"></div>
                    <div><label class="block text-sm font-medium mb-1.5">Школа</label>
                        <select class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none transition text-sm">
                            <option>СОШ №42 им. Абая, г. Астана</option><option>СОШ №15, г. Алматы</option><option>СОШ №7, г. Шымкент</option>
                        </select>
                    </div>
                    <div><label class="block text-sm font-medium mb-1.5">Пароль</label><input type="password" value="password123" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none transition text-sm"></div>
                    <div><label class="flex items-start gap-2 text-xs text-gray-500"><input type="checkbox" checked class="mt-0.5 rounded border-gray-300 text-primary-600"> Я согласен с условиями использования</label></div>
                    <button type="submit" class="w-full py-3 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all">Зарегистрироваться</button>
                </form>
                <div class="mt-4 text-center text-sm text-gray-500">Уже есть аккаунт? <button onclick="showPage('login')" class="text-primary-600 hover:underline font-medium">Войти</button></div>
            </div>
        </div>
    </div>
</div>

<!-- ============ ROLE SELECTION ============ -->
<div id="page-role-select" class="page">
    <div class="min-h-screen flex items-center justify-center p-8">
        <div class="w-full max-w-2xl">
            <h1 class="text-2xl font-bold mb-2 text-center">Выберите роль для демонстрации</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mb-8 text-center">Выберите роль, чтобы увидеть соответствующий интерфейс системы</p>
            <div class="grid sm:grid-cols-2 gap-6">
                <button onclick="enterAs('librarian')" class="p-8 rounded-2xl border-2 border-gray-200 dark:border-slate-700 hover:border-primary-500 dark:hover:border-primary-500 hover:shadow-xl transition-all duration-300 text-left group">
                    <div class="w-14 h-14 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-1">Библиотекарь</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Управление фондом школы, учет учебников, формирование потребности</p>
                </button>
                <button onclick="enterAs('admin')" class="p-8 rounded-2xl border-2 border-gray-200 dark:border-slate-700 hover:border-primary-500 dark:hover:border-primary-500 hover:shadow-xl transition-all duration-300 text-left group">
                    <div class="w-14 h-14 rounded-xl bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-1">Главный администратор</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Управление пользователями, справочником, отчетность по всей стране</p>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============ LIBRARIAN DASHBOARD ============ -->
<div id="page-librarian" class="page">
    <div class="flex min-h-screen">
        <aside id="sidebar-lib" class="fixed inset-y-0 left-0 w-64 bg-white dark:bg-slate-800 border-r border-gray-200 dark:border-slate-700 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
            <div class="p-5 border-b border-gray-200 dark:border-slate-700">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-primary-600 to-primary-800 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div><div class="font-bold text-sm">kitob.tj</div><div class="text-[10px] text-gray-500">Кабинет библиотекаря</div></div>
                </div>
            </div>
            <nav class="p-3 space-y-1">
                <a href="#" onclick="switchLibTab('dashboard')" class="sidebar-link active flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium" data-tab="dashboard">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h２a２ ２ ０１２８４７７１８４７７１８４７７１８４７７１８４７７１８４７７１８４７７１８４７７１８４７７１８４７７１８４７７１８４７７１８４７７１８４７７１８４十七世紀的中國文化與社會發展》
                    Дашборд
                </a>
                <a href="#" onclick="switchLibTab('fund')" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium" data-tab="fund">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Библиотечный фонд
                </a>
                <a href="#" onclick="switchLibTab('catalog')" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium" data-tab="catalog">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Справочник учебников
                </a>
                <a href="#" onclick="switchLibTab('demand')" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium" data-tab="demand">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    Потребность
                </a>
                <a href="#" onclick="switchLibTab('import-export')" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium" data-tab="import-export">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    Импорт / Экспорт
                </a>
                <a href="#" onclick="switchLibTab('stats')" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium" data-tab="stats">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Статистика
                </a>
            </nav>
            <div class="absolute bottom-0 left-0 right-0 p-3 border-t border-gray-200 dark:border-slate-700">
                <div class="flex items-center gap-3 px-3 py-2">
                    <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-sm font-bold text-blue-600 dark:text-blue-400">МИ</div>
                    <div class="flex-1 min-w-0"><div class="text-sm font-medium truncate">Иванова М.П.</div><div class="text-xs text-gray-500">СОШ №42</div></div>
                    <button onclick="showPage('landing')" class="p-1.5 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg transition"><svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg></button>
                </div>
            </div>
        </aside>
        <main class="flex-1 lg:ml-64">
            <header class="sticky top-0 z-30 glass border-b border-gray-200/50 dark:border-slate-700/50">
                <div class="flex items-center justify-between px-4 sm:px-6 h-16">
                    <div class="flex items-center gap-3">
                        <button onclick="toggleSidebar('sidebar-lib')" class="lg:hidden p-2 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
                        <h1 id="lib-page-title" class="text-lg font-bold">Дашборд</h1>
                    </div>
                    <div class="flex items-center gap-3">
                        <button onclick="toggleTheme()" class="p-2 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg transition"><svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg></button>
                    </div>
                </div>
            </header>

            <div id="lib-tab-dashboard" class="lib-tab p-4 sm:p-6">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="stat-card p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700">
                        <div class="flex items-center justify-between mb-3"><div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center"><svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg></div><span class="text-xs text-green-600 font-semibold bg-green-50 dark:bg-green-900/20 px-2 py-0.5 rounded-full">+12%</span></div>
                        <div class="text-2xl font-bold">4 856</div><div class="text-xs text-gray-500 dark:text-gray-400">Всего учебников</div>
                    </div>
                    <div class="stat-card p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700">
                        <div class="flex items-center justify-between mb-3"><div class="w-10 h-10 rounded-xl bg-green-100 dark:bg-green-900/30 flex items-center justify-center"><svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><span class="text-xs text-green-600 font-semibold bg-green-50 dark:bg-green-900/20 px-2 py-0.5 rounded-full">+5%</span></div>
                        <div class="text-2xl font-bold">3 942</div><div class="text-xs text-gray-500 dark:text-gray-400">Пригодных</div>
                    </div>
                    <div class="stat-card p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700">
                        <div class="flex items-center justify-between mb-3"><div class="w-10 h-10 rounded-xl bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center"><svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg></div><span class="text-xs text-red-600 font-semibold bg-red-50 dark:bg-red-900/20 px-2 py-0.5 rounded-full">-3%</span></div>
                        <div class="text-2xl font-bold">412</div><div class="text-xs text-gray-500 dark:text-gray-400">Поврежденных</div>
                    </div>
                    <div class="stat-card p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700">
                        <div class="flex items-center justify-between mb-3"><div class="w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center"><svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg></div><span class="text-xs font-semibold bg-blue-50 dark:bg-blue-900/20 text-blue-600 px-2 py-0.5 rounded-full">94%</span></div>
                        <div class="text-2xl font-bold">94%</div><div class="text-xs text-gray-500 dark:text-gray-400">Обеспеченность</div>
                    </div>
                </div>
                <div class="grid lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700">
                        <div class="flex items-center justify-between mb-4"><h3 class="font-bold">Состояние фонда по классам</h3></div>
                        <canvas id="libChart1" height="200"></canvas>
                    </div>
                    <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700">
                        <h3 class="font-bold mb-4">Дефицит учебников</h3>
                        <div class="space-y-4">
                            <div><div class="flex justify-between text-sm mb-1"><span>1 класс</span><span class="font-semibold text-red-600">-30</span></div><div class="progress-bar"><div class="progress-fill bg-red-400" style="width:25%"></div></div></div>
                            <div><div class="flex justify-between text-sm mb-1"><span>2 класс</span><span class="font-semibold text-orange-500">-12</span></div><div class="progress-bar"><div class="progress-fill bg-orange-400" style="width:10%"></div></div></div>
                            <div><div class="flex justify-between text-sm mb-1"><span>3 класс</span><span class="font-semibold text-green-600">0</span></div><div class="progress-bar"><div class="progress-fill bg-green-400" style="width:100%"></div></div></div>
                            <div><div class="flex justify-between text-sm mb-1"><span>4 класс</span><span class="font-semibold text-orange-500">-8</span></div><div class="progress-bar"><div class="progress-fill bg-orange-400" style="width:7%"></div></div></div>
                            <div><div class="flex justify-between text-sm mb-1"><span>5 класс</span><span class="font-semibold text-red-600">-45</span></div><div class="progress-bar"><div class="progress-fill bg-red-400" style="width:38%"></div></div></div>
                        </div>
                        <div class="mt-6 p-3 bg-red-50 dark:bg-red-900/20 rounded-xl">
                            <div class="text-sm font-bold text-red-700 dark:text-red-400">Общий дефицит: 95 экземпляров</div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="lib-tab-fund" class="lib-tab p-4 sm:p-6 hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div><h2 class="text-xl font-bold">Библиотечный фонд СОШ №42</h2><p class="text-sm text-gray-500">Управление учебниками вашей школы</p></div>
                    <button onclick="openModal('add-book-modal')" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl shadow transition flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>Добавить учебник</button>
                </div>
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-slate-700/50"><tr><th class="text-left px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Учебник</th><th class="text-left px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Класс</th><th class="text-center px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Всего</th><th class="text-center px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Пригодных</th><th class="text-center px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Состояние</th></tr></thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                                <tr class="table-row"><td class="px-4 py-3"><div class="font-medium">Букварь</div><div class="text-xs text-gray-500">Ахметова Ж.С. — 2024</div></td><td class="px-4 py-3"><span class="px-2 py-0.5 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 rounded text-xs font-medium">1 класс</span></td><td class="px-4 py-3 text-center font-semibold">120</td><td class="px-4 py-3 text-center"><span class="text-green-600 font-semibold">90</span></td><td class="px-4 py-3 text-center"><span class="badge badge-good">Хорошее</span></td></tr>
                                <tr class="table-row"><td class="px-4 py-3"><div class="font-medium">Математика</div><div class="text-xs text-gray-500">Мерсон А.В. — 2024</div></td><td class="px-4 py-3"><span class="px-2 py-0.5 bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-300 rounded text-xs font-medium">5 класс</span></td><td class="px-4 py-3 text-center font-semibold">150</td><td class="px-4 py-3 text-center"><span class="text-green-600 font-semibold">135</span></td><td class="px-4 py-3 text-center"><span class="badge badge-new">Новая</span></td></tr>
                                <tr class="table-row"><td class="px-4 py-3"><div class="font-medium">Русский язык</div><div class="text-xs text-gray-500">Иванова Т.С. — 2023</div></td><td class="px-4 py-3"><span class="px-2 py-0.5 bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-300 rounded text-xs font-medium">3 класс</span></td><td class="px-4 py-3 text-center font-semibold">100</td><td class="px-4 py-3 text-center"><span class="text-orange-600 font-semibold">72</span></td><td class="px-4 py-3 text-center"><span class="badge badge-ok">Удовлетворительное</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="lib-tab-catalog" class="lib-tab p-4 sm:p-6 hidden">
                <div class="mb-6"><h2 class="text-xl font-bold">Государственный справочник учебников</h2><p class="text-sm text-gray-500">Выберите учебник из справочника для добавления в фонд</p></div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 hover:shadow-lg transition"><div class="flex items-start justify-between mb-3"><span class="px-2 py-0.5 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 rounded text-xs font-medium">1 класс</span></div><h4 class="font-bold mb-1">Букварь</h4><p class="text-xs text-gray-500 mb-3">Ахметова Ж.С. • 2024 г.</p><button class="w-full py-2 text-sm font-medium text-primary-600 bg-primary-50 dark:bg-primary-900/20 hover:bg-primary-100 rounded-lg transition">+ Добавить в фонд</button></div>
                    <div class="p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 hover:shadow-lg transition"><div class="flex items-start justify-between mb-3"><span class="px-2 py-0.5 bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-300 rounded text-xs font-medium">5 класс</span></div><h4 class="font-bold mb-1">Математика</h4><p class="text-xs text-gray-500 mb-3">Мерсон А.В. • 2024 г.</p><button class="w-full py-2 text-sm font-medium text-primary-600 bg-primary-50 dark:bg-primary-900/20 hover:bg-primary-100 rounded-lg transition">+ Добавить в фонд</button></div>
                    <div class="p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 hover:shadow-lg transition"><div class="flex items-start justify-between mb-3"><span class="px-2 py-0.5 bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-300 rounded text-xs font-medium">3 класс</span></div><h4 class="font-bold mb-1">Русский язык</h4><p class="text-xs text-gray-500 mb-3">Иванова Т.С. • 2023 г.</p><button class="w-full py-2 text-sm font-medium text-primary-600 bg-primary-50 dark:bg-primary-900/20 hover:bg-primary-100 rounded-lg transition">+ Добавить в фонд</button></div>
                </div>
            </div>

            <div id="lib-tab-demand" class="lib-tab p-4 sm:p-6 hidden">
                <div class="mb-6"><h2 class="text-xl font-bold">Потребность в учебниках</h2><p class="text-sm text-gray-500">Автоматически рассчитанный дефицит на 2024-2025 уч. год</p></div>
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-slate-700/50"><tr><th class="text-left px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Учебник</th><th class="text-center px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Учеников</th><th class="text-center px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Необходимо</th><th class="text-center px-4 py-3 font-semibold text-xs text-gray-500 uppercase">В наличии</th><th class="text-center px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Дефицит</th></tr></thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                                <tr class="table-row"><td class="px-4 py-3 font-medium">Букварь (1 кл)</td><td class="px-4 py-3 text-center">120</td><td class="px-4 py-3 text-center">120</td><td class="px-4 py-3 text-center">90</td><td class="px-4 py-3 text-center"><span class="text-red-600 font-bold">-30</span></td></tr>
                                <tr class="table-row"><td class="px-4 py-3 font-medium">Математика (5 кл)</td><td class="px-4 py-3 text-center">120</td><td class="px-4 py-3 text-center">120</td><td class="px-4 py-3 text-center">75</td><td class="px-4 py-3 text-center"><span class="text-red-600 font-bold">-45</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="lib-tab-import-export" class="lib-tab p-4 sm:p-6 hidden">
                <div class="mb-6"><h2 class="text-xl font-bold">Импорт и Экспорт данных</h2></div>
                <div class="grid lg:grid-cols-2 gap-6">
                    <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700">
                        <h3 class="font-bold text-lg mb-4">Импорт</h3>
                        <div class="border-2 border-dashed border-gray-300 dark:border-slate-600 rounded-xl p-8 text-center"><svg class="w-10 h-10 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg><p class="text-sm text-gray-500">Перетащите файл или <span class="text-primary-600 font-medium">выберите</span></p></div>
                    </div>
                    <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700">
                        <h3 class="font-bold text-lg mb-4">Экспорт</h3>
                        <div class="space-y-2">
                            <button class="w-full py-3 text-sm font-medium border border-gray-200 dark:border-slate-600 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-700 transition text-left px-4">📊 Полный фонд библиотеки</button>
                            <button class="w-full py-3 text-sm font-medium border border-gray-200 dark:border-slate-600 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-700 transition text-left px-4">📋 Отчет по школе</button>
                            <button class="w-full py-3 text-sm font-medium border border-gray-200 dark:border-slate-600 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-700 transition text-left px-4">📝 Потребность в учебниках</button>
                        </div>
                    </div>
                </div>
            </div>

            <div id="lib-tab-stats" class="lib-tab p-4 sm:p-6 hidden">
                <div class="mb-6"><h2 class="text-xl font-bold">Статистика СОШ №42</h2></div>
                <div class="grid lg:grid-cols-2 gap-6">
                    <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700"><h3 class="font-bold mb-4">Распределение по состоянию</h3><canvas id="libChart2" height="200"></canvas></div>
                    <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700"><h3 class="font-bold mb-4">Обеспеченность по классам</h3><canvas id="libChart3" height="200"></canvas></div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- ============ ADMIN DASHBOARD ============ -->
<div id="page-admin" class="page">
    <div class="flex min-h-screen">
        <aside id="sidebar-admin" class="fixed inset-y-0 left-0 w-64 bg-white dark:bg-slate-800 border-r border-gray-200 dark:border-slate-700 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
            <div class="p-5 border-b border-gray-200 dark:border-slate-700">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-purple-600 to-purple-800 flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div>
                    <div><div class="font-bold text-sm">kitob.tj</div><div class="text-[10px] text-gray-500">Панель администратора</div></div>
                </div>
            </div>
            <nav class="p-3 space-y-1">
                <a href="#" onclick="switchAdminTab('dashboard')" class="sidebar-link active flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium" data-tab="dashboard"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a２ ２ ０１２８４７７１８４７７１８４７７１８４７７１８４７７１８４７７１８４７７１８４７７１８４十七世紀的中國文化與社會發展》
                <a href="#" onclick="switchAdminTab('schools')" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium" data-tab="schools"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>Школы</a>
                <a href="#" onclick="switchAdminTab('textbooks')" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium" data-tab="textbooks"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>Справочник</a>
                <a href="#" onclick="switchAdminTab('reports')" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium" data-tab="reports"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>Отчеты</a>
                <a href="#" onclick="switchAdminTab('analytics')" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium" data-tab="analytics"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>Аналитика</a>
            </nav>
            <div class="absolute bottom-0 left-0 right-0 p-3 border-t border-gray-200 dark:border-slate-700">
                <div class="flex items-center gap-3 px-3 py-2">
                    <div class="w-8 h-8 rounded-full bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center text-sm font-bold text-purple-600 dark:text-purple-400">АД</div>
                    <div class="flex-1 min-w-0"><div class="text-sm font-medium truncate">Администратор</div><div class="text-xs text-gray-500">Главный админ</div></div>
                    <button onclick="showPage('landing')" class="p-1.5 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg transition"><svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg></button>
                </div>
            </div>
        </aside>
        <main class="flex-1 lg:ml-64">
            <header class="sticky top-0 z-30 glass border-b border-gray-200/50 dark:border-slate-700/50">
                <div class="flex items-center justify-between px-4 sm:px-6 h-16">
                    <div class="flex items-center gap-3">
                        <button onclick="toggleSidebar('sidebar-admin')" class="lg:hidden p-2 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
                        <h1 id="admin-page-title" class="text-lg font-bold">Обзор системы</h1>
                    </div>
                    <button onclick="toggleTheme()" class="p-2 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg transition"><svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg></button>
                </div>
            </header>

            <div id="admin-tab-dashboard" class="admin-tab p-4 sm:p-6">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="stat-card p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700"><div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center mb-3"><svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg></div><div class="text-2xl font-bold">12 400</div><div class="text-xs text-gray-500">Школ в системе</div></div>
                    <div class="stat-card p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700"><div class="w-10 h-10 rounded-xl bg-green-100 dark:bg-green-900/30 flex items-center justify-center mb-3"><svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div><div class="text-2xl font-bold">12 680</div><div class="text-xs text-gray-500">Пользователей</div></div>
                    <div class="stat-card p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700"><div class="w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center mb-3"><svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg></div><div class="text-2xl font-bold">3.2 млн</div><div class="text-xs text-gray-500">Учебников учтено</div></div>
                    <div class="stat-card p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700"><div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center mb-3"><svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg></div><div class="text-2xl font-bold">98.5%</div><div class="text-xs text-gray-500">Ср. обеспеченность</div></div>
                </div>
                <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 mb-6">
                    <div class="flex items-center justify-between mb-4"><h3 class="font-bold">Ожидают подтверждения</h3><span class="px-2 py-0.5 bg-red-100 dark:bg-red-900/30 text-red-600 text-xs font-bold rounded-full">3 новых</span></div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-amber-50 dark:bg-amber-900/10 rounded-xl border border-amber-200 dark:border-amber-800/30">
                            <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-sm font-bold text-blue-600">СА</div><div><div class="text-sm font-medium">Сатыбалдиева А.Ж.</div><div class="text-xs text-gray-500">СОШ №15, г. Алматы</div></div></div>
                            <div class="flex gap-2"><button class="px-3 py-1.5 text-xs font-medium bg-green-600 hover:bg-green-700 text-white rounded-lg transition">Подтвердить</button><button class="px-3 py-1.5 text-xs font-medium bg-red-100 dark:bg-red-900/30 hover:bg-red-200 text-red-600 rounded-lg transition">Отклонить</button></div>
                        </div>
                    </div>
                </div>
                <div class="grid lg:grid-cols-2 gap-6">
                    <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700"><h3 class="font-bold mb-4">Обеспеченность по регионам</h3><canvas id="adminChart1" height="200"></canvas></div>
                    <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700"><h3 class="font-bold mb-4">Динамика подключений</h3><canvas id="adminChart2" height="200"></canvas></div>
                </div>
            </div>

            <div id="admin-tab-users" class="admin-tab p-4 sm:p-6 hidden">
                <div class="mb-6"><h2 class="text-xl font-bold">Управление пользователями</h2></div>
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden">
                    <table class="w-full text-sm"><thead class="bg-gray-50 dark:bg-slate-700/50"><tr><th class="text-left px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Пользователь</th><th class="text-left px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Школа</th><th class="text-center px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Статус</th><th class="text-center px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Действия</th></tr></thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                        <tr class="table-row"><td class="px-4 py-3"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-xs font-bold text-blue-600">МИ</div><div><div class="font-medium">Иванова М.П.</div><div class="text-xs text-gray-500">ivanova@school42.edu</div></div></div></td><td class="px-4 py-3">СОШ №42, г. Астана</td><td class="px-4 py-3 text-center"><span class="badge badge-new">Активен</span></td><td class="px-4 py-3 text-center"><button class="px-2 py-1 text-xs bg-red-100 text-red-600 rounded-lg">Блокировать</button></td></tr>
                        <tr class="table-row"><td class="px-4 py-3"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-xs font-bold text-green-600">СА</div><div><div class="font-medium">Сатыбалдиева А.Ж.</div><div class="text-xs text-gray-500">satybaldieva@school15.edu</div></div></div></td><td class="px-4 py-3">СОШ №15, г. Алматы</td><td class="px-4 py-3 text-center"><span class="badge badge-ok">Ожидает</span></td><td class="px-4 py-3 text-center"><div class="flex justify-center gap-1"><button class="px-2 py-1 text-xs bg-green-600 text-white rounded-lg">✓</button><button class="px-2 py-1 text-xs bg-red-100 text-red-600 rounded-lg">✗</button></div></td></tr>
                    </tbody></table>
                </div>
            </div>

            <div id="admin-tab-schools" class="admin-tab p-4 sm:p-6 hidden">
                <div class="mb-6"><h2 class="text-xl font-bold">Список школ</h2></div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700"><h4 class="font-bold text-sm mb-1">СОШ №42 им. Абая</h4><p class="text-xs text-gray-500 mb-3">г. Астана</p><div class="mt-3"><div class="flex justify-between text-xs mb-1"><span>Обеспеченность</span><span class="font-bold text-green-600">94%</span></div><div class="progress-bar"><div class="progress-fill bg-green-400" style="width:94%"></div></div></div></div>
                    <div class="p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700"><h4 class="font-bold text-sm mb-1">СОШ №15</h4><p class="text-xs text-gray-500 mb-3">г. Алматы</p><div class="mt-3"><div class="flex justify-between text-xs mb-1"><span>Обеспеченность</span><span class="font-bold text-green-600">97%</span></div><div class="progress-bar"><div class="progress-fill bg-green-400" style="width:97%"></div></div></div></div>
                    <div class="p-5 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700"><h4 class="font-bold text-sm mb-1">СОШ №7</h4><p class="text-xs text-gray-500 mb-3">г. Шымкент</p><div class="mt-3"><div class="flex justify-between text-xs mb-1"><span>Обеспеченность</span><span class="font-bold text-orange-500">68%</span></div><div class="progress-bar"><div class="progress-fill bg-orange-400" style="width:68%"></div></div></div></div>
                </div>
            </div>

            <div id="admin-tab-textbooks" class="admin-tab p-4 sm:p-6 hidden">
                <div class="flex items-center justify-between mb-6"><h2 class="text-xl font-bold">Государственный справочник</h2><button class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl shadow transition">+ Создать учебник</button></div>
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden">
                    <table class="w-full text-sm"><thead class="bg-gray-50 dark:bg-slate-700/50"><tr><th class="text-left px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Название</th><th class="text-left px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Автор</th><th class="text-center px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Класс</th><th class="text-center px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Год</th><th class="text-center px-4 py-3 font-semibold text-xs text-gray-500 uppercase">Действия</th></tr></thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                        <tr class="table-row"><td class="px-4 py-3 font-medium">Букварь</td><td class="px-4 py-3">Ахметова Ж.С.</td><td class="px-4 py-3 text-center"><span class="px-2 py-0.5 bg-blue-50 dark:bg-blue-900/20 text-blue-700 rounded text-xs font-medium">1</span></td><td class="px-4 py-3 text-center">2024</td><td class="px-4 py-3 text-center"><button class="p-1.5 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg"><svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></button></td></tr>
                        <tr class="table-row"><td class="px-4 py-3 font-medium">Математика</td><td class="px-4 py-3">Мерсон А.В.</td><td class="px-4 py-3 text-center"><span class="px-2 py-0.5 bg-green-50 dark:bg-green-900/20 text-green-700 rounded text-xs font-medium">5</span></td><td class="px-4 py-3 text-center">2024</td><td class="px-4 py-3 text-center"><button class="p-1.5 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg"><svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></button></td></tr>
                    </tbody></table>
                </div>
            </div>

            <div id="admin-tab-reports" class="admin-tab p-4 sm:p-6 hidden">
                <div class="mb-6"><h2 class="text-xl font-bold">Аналитические отчеты</h2></div>
                <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700">
                    <h3 class="font-bold mb-4">Национальный отчет — 2024-2025 уч. год</h3>
                    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
                        <div class="text-center p-3 bg-gray-50 dark:bg-slate-700 rounded-xl"><div class="text-lg font-bold">12 400</div><div class="text-[10px] text-gray-500">Школ</div></div>
                        <div class="text-center p-3 bg-gray-50 dark:bg-slate-700 rounded-xl"><div class="text-lg font-bold">1.8 млн</div><div class="text-[10px] text-gray-500">Учеников</div></div>
                        <div class="text-center p-3 bg-gray-50 dark:bg-slate-700 rounded-xl"><div class="text-lg font-bold">3.2 млн</div><div class="text-[10px] text-gray-500">Учебников</div></div>
                        <div class="text-center p-3 bg-gray-50 dark:bg-slate-700 rounded-xl"><div class="text-lg font-bold text-green-600">98.5%</div><div class="text-[10px] text-gray-500">Обеспеченность</div></div>
                        <div class="text-center p-3 bg-gray-50 dark:bg-slate-700 rounded-xl"><div class="text-lg font-bold text-red-500">48K</div><div class="text-[10px] text-gray-500">Дефицит</div></div>
                    </div>
                </div>
            </div>

            <div id="admin-tab-analytics" class="admin-tab p-4 sm:p-6 hidden">
                <div class="mb-6"><h2 class="text-xl font-bold">Аналитика</h2></div>
                <div class="grid lg:grid-cols-2 gap-6">
                    <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700"><h3 class="font-bold mb-4">Состояние фонда по стране</h3><canvas id="adminChart3" height="200"></canvas></div>
                    <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700"><h3 class="font-bold mb-4">Топ-10 школ по дефициту</h3><canvas id="adminChart4" height="200"></canvas></div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Modal -->
<div id="add-book-modal" class="modal-overlay hidden" onclick="if(event.target===this)closeModal('add-book-modal')">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-lg mx-4 animate-scaleIn">
        <div class="flex items-center justify-between p-5 border-b border-gray-200 dark:border-slate-700"><h3 class="font-bold text-lg">Добавить учебник в фонд</h3><button onclick="closeModal('add-book-modal')" class="p-1.5 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></div>
        <div class="p-5 space-y-4">
            <div><label class="block text-sm font-medium mb-1.5">Учебник из справочника</label><select class="w-full px-3 py-2.5 rounded-xl border border-gray-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-sm"><option>Букварь — Ахметова Ж.С. (1 класс)</option><option>Математика — Мерсон А.В. (5 класс)</option></select></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium mb-1.5">Количество</label><input type="number" value="120" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-sm"></div>
                <div><label class="block text-sm font-medium mb-1.5">Состояние</label><select class="w-full px-3 py-2.5 rounded-xl border border-gray-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-sm"><option>Новая</option><option>Хорошее</option><option>Удовлетворительное</option></select></div>
            </div>
        </div>
        <div class="flex justify-end gap-3 p-5 border-t border-gray-200 dark:border-slate-700"><button onclick="closeModal('add-book-modal')" class="px-4 py-2 text-sm font-medium border border-gray-200 dark:border-slate-600 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-700 transition">Отмена</button><button onclick="closeModal('add-book-modal');showNotification('Учебник добавлен')" class="px-6 py-2 text-sm font-medium bg-primary-600 hover:bg-primary-700 text-white rounded-xl shadow transition">Добавить</button></div>
    </div>
</div>

<!-- Notification -->
<div id="notification" class="notification hidden">
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl border border-gray-200 dark:border-slate-700 p-4 flex items-center gap-3 max-w-sm">
        <div class="w-8 h-8 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
        <p id="notification-text" class="text-sm font-medium">Успешно!</p>
    </div>
</div>

<script>
function showPage(page) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.getElementById('page-' + page).classList.add('active');
    window.scrollTo(0, 0);
}
function enterAs(role) {
    if (role === 'librarian') { showPage('librarian'); setTimeout(initLibrarianCharts, 100); }
    else { showPage('admin'); setTimeout(initAdminCharts, 100); }
}
function handleLogin(e) { e.preventDefault(); showPage('role-select'); }
function handleRegister(e) { e.preventDefault(); showNotification('Регистрация отправлена на подтверждение'); setTimeout(() => showPage('login'), 1500); }
function toggleTheme() { document.documentElement.classList.toggle('dark'); localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light'); }
if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark');
function toggleSidebar(id) { document.getElementById(id).classList.toggle('-translate-x-full'); }
function switchLibTab(tab) {
    document.querySelectorAll('.lib-tab').forEach(t => t.classList.add('hidden'));
    document.getElementById('lib-tab-' + tab).classList.remove('hidden');
    document.querySelectorAll('#sidebar-lib .sidebar-link').forEach(l => l.classList.remove('active'));
    document.querySelector(`#sidebar-lib [data-tab="${tab}"]`).classList.add('active');
    const titles = { dashboard:'Дашборд', fund:'Библиотечный фонд', catalog:'Справочник учебников', demand:'Потребность', 'import-export':'Импорт / Экспорт', stats:'Статистика' };
    document.getElementById('lib-page-title').textContent = titles[tab] || tab;
    if (tab === 'stats') setTimeout(initLibStatsCharts, 100);
}
function switchAdminTab(tab) {
    document.querySelectorAll('.admin-tab').forEach(t => t.classList.add('hidden'));
    document.getElementById('admin-tab-' + tab).classList.remove('hidden');
    document.querySelectorAll('#sidebar-admin .sidebar-link').forEach(l => l.classList.remove('active'));
    document.querySelector(`#sidebar-admin [data-tab="${tab}"]`).classList.add('active');
    const titles = { dashboard:'Обзор системы', users:'Пользователи', schools:'Школы', textbooks:'Справочник учебников', reports:'Отчеты', analytics:'Аналитика' };
    document.getElementById('admin-page-title').textContent = titles[tab] || tab;
    if (tab === 'analytics') setTimeout(initAdminAnalyticsCharts, 100);
}
function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
function showNotification(text) { const n = document.getElementById('notification'); document.getElementById('notification-text').textContent = text; n.classList.remove('hidden'); setTimeout(() => n.classList.add('hidden'), 3000); }
function toggleFaq(btn) {
    const item = btn.closest('.faq-item');
    const content = item.querySelector('.faq-content');
    const arrow = item.querySelector('.faq-arrow');
    const isOpen = item.classList.contains('open');
    // Close all
    document.querySelectorAll('.faq-item').forEach(fi => { fi.classList.remove('open'); fi.querySelector('.faq-content').classList.add('hidden'); fi.querySelector('.faq-arrow').style.transform = ''; });
    if (!isOpen) { item.classList.add('open'); content.classList.remove('hidden'); arrow.style.transform = 'rotate(180deg)'; }
}

// Counter animation
function animateCounters() {
    document.querySelectorAll('.counter[data-target]').forEach(counter => {
        const target = parseInt(counter.dataset.target);
        const duration = 2000;
        const start = performance.now();
        function update(now) {
            const elapsed = now - start;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            counter.textContent = Math.floor(target * eased).toLocaleString();
            if (progress < 1) requestAnimationFrame(update);
        }
        requestAnimationFrame(update);
    });
}

// Landing Charts
let landingChartsInit = false;
function initLandingCharts() {
    if (landingChartsInit) return;
    landingChartsInit = true;
    const ctx1 = document.getElementById('landingChart1');
    const ctx2 = document.getElementById('landingChart2');
    const languageLabels=@json($publicStats['language_labels']); const languageData=@json($publicStats['language_data']);
    const statusLabels=@json($publicStats['status_labels']); const statusData=@json($publicStats['status_data']);
    if (ctx1) new Chart(ctx1, { type:'bar', data:{ labels:languageLabels, datasets:[{label:'Экземпляров',data:languageData,backgroundColor:['#60a5fa','#34d399','#a78bfa'],borderRadius:8}] }, options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:'rgba(255,255,255,0.1)'},ticks:{color:'rgba(255,255,255,0.6)'}},x:{grid:{display:false},ticks:{color:'rgba(255,255,255,0.7)'}}}} });
    if (ctx2) new Chart(ctx2, { type:'doughnut', data:{ labels:statusLabels, datasets:[{data:statusData,backgroundColor:['#34d399','#60a5fa','#fbbf24','#fb923c','#f87171'],borderWidth:0}] }, options:{responsive:true,plugins:{legend:{position:'bottom',labels:{color:'rgba(255,255,255,0.7)',boxWidth:12,padding:10,font:{size:11}}}},cutout:'60%'} });
}

let chartsInitialized = { lib: false, admin: false };
function initLibrarianCharts() {
    if (chartsInitialized.lib) return; chartsInitialized.lib = true;
    const ctx = document.getElementById('libChart1'); if (!ctx) return;
    new Chart(ctx, { type:'bar', data:{ labels:['1 класс','2 класс','3 класс','4 класс','5 класс','6 класс','7 класс'], datasets:[{label:'Новые',data:[80,60,45,90,120,70,55],backgroundColor:'#22c55e',borderRadius:4},{label:'Хорошее',data:[30,40,35,25,30,45,30],backgroundColor:'#3b82f6',borderRadius:4},{label:'Удовл.',data:[10,15,20,5,10,15,10],backgroundColor:'#f59e0b',borderRadius:4},{label:'Поврежд.',data:[5,8,12,3,5,8,7],backgroundColor:'#ef4444',borderRadius:4}] }, options:{responsive:true,plugins:{legend:{position:'bottom',labels:{boxWidth:12,padding:15,font:{size:11}}}},scales:{x:{stacked:true,grid:{display:false}},y:{stacked:true,grid:{color:'rgba(0,0,0,0.05)'}}}} });
}
function initLibStatsCharts() {
    const ctx2 = document.getElementById('libChart2'); const ctx3 = document.getElementById('libChart3');
    if (ctx2 && !ctx2._ci) { ctx2._ci=true; new Chart(ctx2,{type:'doughnut',data:{labels:['Новая','Хорошее','Удовлетворительное','Поврежденная','Списанная'],datasets:[{data:[1200,2742,500,412,502],backgroundColor:['#22c55e','#3b82f6','#f59e0b','#ef4444','#6b7280'],borderWidth:0}]},options:{responsive:true,plugins:{legend:{position:'bottom',labels:{boxWidth:12,padding:10,font:{size:11}}}},cutout:'65%'}}); }
    if (ctx3 && !ctx3._ci) { ctx3._ci=true; new Chart(ctx3,{type:'bar',data:{labels:['1кл','2кл','3кл','4кл','5кл','6кл','7кл','8кл','9кл','10кл','11кл'],datasets:[{label:'%',data:[75,89,100,93,62,95,88,97,100,98,96],backgroundColor:function(c){const v=c.raw;return v>=95?'#22c55e':v>=80?'#3b82f6':v>=70?'#f59e0b':'#ef4444';},borderRadius:6}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{max:100,grid:{color:'rgba(0,0,0,0.05)'}},x:{grid:{display:false}}}}}); }
}
function initAdminCharts() {
    if (chartsInitialized.admin) return; chartsInitialized.admin=true;
    const ctx1=document.getElementById('adminChart1'); const ctx2=document.getElementById('adminChart2');
    if(ctx1) new Chart(ctx1,{type:'bar',data:{labels:['Астана','Алматы','Шымкент','Караганда','Актобе','Атырау','Павлодар'],datasets:[{label:'%',data:[98.5,97.2,96.8,95.1,94.3,93.7,92.1],backgroundColor:'#3b82f6',borderRadius:6}]},options:{indexAxis:'y',responsive:true,plugins:{legend:{display:false}},scales:{x:{max:100,grid:{color:'rgba(0,0,0,0.05)'}},y:{grid:{display:false}}}}});
    if(ctx2) new Chart(ctx2,{type:'line',data:{labels:['Янв','Фев','Мар','Апр','Май','Июн','Июл','Авг','Сен','Окт','Ноя','Дек'],datasets:[{label:'Школы',data:[450,520,680,890,1100,980,750,1200,1450,1380,1100,900],borderColor:'#3b82f6',backgroundColor:'rgba(59,130,246,0.1)',fill:true,tension:0.4,pointRadius:3}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{grid:{color:'rgba(0,0,0,0.05)'}},x:{grid:{display:false}}}}});
}
function initAdminAnalyticsCharts() {
    const ctx3=document.getElementById('adminChart3'); const ctx4=document.getElementById('adminChart4');
    if(ctx3&&!ctx3._ci){ctx3._ci=true;new Chart(ctx3,{type:'pie',data:{labels:['Пригодные','Поврежденные','Списанные'],datasets:[{data:[2850000,215000,135000],backgroundColor:['#22c55e','#f59e0b','#ef4444'],borderWidth:0}]},options:{responsive:true,plugins:{legend:{position:'bottom',labels:{boxWidth:12,padding:15,font:{size:11}}}}}});}
    if(ctx4&&!ctx4._ci){ctx4._ci=true;new Chart(ctx4,{type:'bar',data:{labels:['СОШ №108','СОШ №7','СОШ №55','СОШ №23','СОШ №91','СОШ №34','СОШ №67','СОШ №12','СОШ №78','СОШ №45'],datasets:[{label:'Дефицит',data:[320,280,245,210,195,180,165,150,135,120],backgroundColor:'#ef4444',borderRadius:6}]},options:{indexAxis:'y',responsive:true,plugins:{legend:{display:false}},scales:{x:{grid:{color:'rgba(0,0,0,0.05)'}},y:{grid:{display:false}}}}});}
}

// Intersection Observer
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => { if (entry.isIntersecting) { entry.target.style.opacity='1'; entry.target.style.transform='translateY(0)'; } });
}, { threshold: 0.1 });

document.addEventListener('DOMContentLoaded', () => {
    // Animate elements on scroll
    document.querySelectorAll('.stat-card, .feature-card-hover, .security-grid-item').forEach(el => {
        el.style.opacity = '0'; el.style.transform = 'translateY(20px)'; el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });
    // Counter animation
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => { if (entry.isIntersecting) { animateCounters(); counterObserver.disconnect(); } });
    }, { threshold: 0.3 });
    const counterEl = document.querySelector('.counter[data-target]');
    if (counterEl) counterObserver.observe(counterEl);
    // Landing charts
    const chartObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => { if (entry.isIntersecting) { initLandingCharts(); chartObserver.disconnect(); } });
    }, { threshold: 0.2 });
    const chartEl = document.getElementById('landingChart1');
    if (chartEl) chartObserver.observe(chartEl.closest('section') || chartEl);
});
</script>
</body>
</html>
