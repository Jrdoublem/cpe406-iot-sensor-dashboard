<?php ?>
<!DOCTYPE html>
<html lang="th" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CPE406 – Sensor Monitor</title>
  <meta name="description" content="Modern IoT sensor dashboard for temperature, humidity, and light monitoring" />
  <meta name="theme-color" content="#4F46E5" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: { sans: ['Prompt','system-ui','sans-serif'] },
          keyframes: {
            floaty: { '0%,100%': { transform:'translateY(0)' }, '50%': { transform:'translateY(-2px)' } }
          },
          animation: { floaty:'floaty 3s ease-in-out infinite' }
        }
      }
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <style>
    .bg-grid {
      background-image:
        radial-gradient(transparent 1px, rgba(0,0,0,0.03) 1px),
        radial-gradient(transparent 1px, rgba(0,0,0,0.03) 1px);
      background-size: 24px 24px, 24px 24px;
      background-position: 0 0, 12px 12px;
    }
    .dark .bg-grid {
      background-image:
        radial-gradient(transparent 1px, rgba(255,255,255,0.04) 1px),
        radial-gradient(transparent 1px, rgba(255,255,255,0.04) 1px);
    }
    .pretty-range{ -webkit-appearance:none; appearance:none; width:100%; height:12px; border-radius:999px; background:linear-gradient(90deg,#4F46E5 0%,#22d3ee 100%); background-size:var(--fill,0%) 100%; background-repeat:no-repeat; background-color:#e2e8f0; cursor:pointer; transition:box-shadow .2s, transform .08s }
    .dark .pretty-range{ background-color:#334155 }
    .pretty-range::-webkit-slider-runnable-track{ height:12px; border-radius:999px; background:transparent }
    .pretty-range::-webkit-slider-thumb{ -webkit-appearance:none; appearance:none; width:22px; height:22px; border-radius:50%; background:#fff; box-shadow:0 6px 18px rgba(79,70,229,.35),0 0 0 2px #4F46E5 inset; margin-top:-5px; transition:transform .12s ease, box-shadow .2s ease }
    .dark .pretty-range::-webkit-slider-thumb{ background:#0f172a; box-shadow:0 6px 18px rgba(129,140,248,.35),0 0 0 2px #818cf8 inset }
    .pretty-range:active::-webkit-slider-thumb{ transform:scale(1.08) }
    .pretty-range::-moz-range-track{ height:12px; border-radius:999px; background:transparent }
    .pretty-range::-moz-range-progress{ height:12px; border-radius:999px; background:linear-gradient(90deg,#4F46E5 0%,#22d3ee 100%) }
    .pretty-range::-moz-range-thumb{ width:22px; height:22px; border-radius:50%; border:none; background:#fff; box-shadow:0 6px 18px rgba(79,70,229,.35),0 0 0 2px #4F46E5 inset; transition:transform .12s ease, box-shadow .2s ease }
    .dark .pretty-range::-moz-range-thumb{ background:#0f172a; box-shadow:0 6px 18px rgba(129,140,248,.35),0 0 0 2px #818cf8 inset }
    .pretty-range:focus{ outline:none }
    .pretty-range:focus-visible{ box-shadow:0 0 0 6px rgba(79,70,229,.15) }
    .range-wrap{ position:relative; padding-top:8px }
    .toast-enter{ transform:translateY(-6px); opacity:0; animation:toast-in .2s ease forwards }
    .toast-exit{ animation:toast-out .3s ease forwards }
    @keyframes toast-in{ to{ transform:translateY(0); opacity:1 } }
    @keyframes toast-out{ to{ transform:translateY(-6px); opacity:0 } }
  </style>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 min-h-screen transition-colors duration-200 bg-grid">
  <header class="sticky top-0 z-50 bg-white/80 dark:bg-slate-800/80 backdrop-blur-lg border-b border-slate-200 dark:border-slate-700">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="p-2 rounded-xl bg-gradient-to-br from-indigo-500/15 to-cyan-500/15 ring-1 ring-indigo-200/40 dark:ring-indigo-400/20">
          <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/></svg>
        </div>
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">CPE406 LAB WEEK6</h1>
      </div>
      <button id="themeToggle" class="p-2.5 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800" aria-label="สลับธีม">
        <svg class="w-5 h-5 hidden dark:block text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        <svg class="w-5 h-5 block dark:hidden text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
      </button>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
    <div id="toastContainer" class="fixed top-20 right-4 z-50 space-y-2" aria-live="polite" aria-atomic="true"></div>

    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4" id="kpiCards">
      <div class="rounded-2xl shadow-sm hover:shadow-xl transition-all p-5 border bg-gradient-to-br from-orange-50 to-red-50 dark:from-orange-900/20 dark:to-red-900/20 border-orange-100 dark:border-orange-800/30 hover:-translate-y-0.5">
        <div class="flex items-center justify-between mb-3">
          <div class="p-2.5 bg-orange-100 dark:bg-orange-800/40 rounded-xl ring-1 ring-orange-300/40 dark:ring-orange-400/20">
            <!-- ไอคอนอุณหภูมิแบบเทอร์โมมิเตอร์ -->
            <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 3a2 2 0 00-2 2v8.126a4 4 0 106 3.464V5a2 2 0 00-2-2h-2z"/>
              <path stroke-width="2" stroke-linecap="round" d="M12 11v6"/>
            </svg>
          </div>
          <span class="relative text-xs font-medium text-orange-700 dark:text-orange-300 bg-orange-100 dark:bg-orange-800/40 px-2.5 py-1 rounded-full">
            Live
            <span class="absolute -right-1 -top-1 h-2 w-2 rounded-full bg-orange-500 animate-ping"></span>
          </span>
        </div>
        <h3 class="text-sm font-medium text-slate-600 dark:text-slate-400 mb-1">อุณหภูมิ</h3>
        <div class="flex items-baseline gap-2">
          <span id="kpiTemp" class="text-3xl font-bold text-slate-900 dark:text-white">--</span>
          <span class="text-lg text-slate-600 dark:text-slate-400">°C</span>
        </div>
      </div>

      <div class="rounded-2xl shadow-sm hover:shadow-xl transition-all p-5 border bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 border-blue-100 dark:border-blue-800/30 hover:-translate-y-0.5">
        <div class="flex items-center justify-between mb-3">
          <div class="p-2.5 bg-blue-100 dark:bg-blue-800/40 rounded-xl ring-1 ring-blue-300/40 dark:ring-blue-400/20">
            <!-- ไอคอนหยดน้ำความชื้น -->
            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 2.5c3.5 4.6 6 7.7 6 11a6 6 0 11-12 0c0-3.3 2.5-6.4 6-11z"/>
            </svg>
          </div>
          <span class="relative text-xs font-medium text-blue-700 dark:text-blue-300 bg-blue-100 dark:bg-blue-800/40 px-2.5 py-1 rounded-full">
            Live
            <span class="absolute -right-1 -top-1 h-2 w-2 rounded-full bg-blue-500 animate-ping"></span>
          </span>
        </div>
        <h3 class="text-sm font-medium text-slate-600 dark:text-slate-400 mb-1">ความชื้น</h3>
        <div class="flex items-baseline gap-2">
          <span id="kpiHumid" class="text-3xl font-bold text-slate-900 dark:text-white">--</span>
          <span class="text-lg text-slate-600 dark:text-slate-400">%</span>
        </div>
      </div>

      <div class="rounded-2xl shadow-sm hover:shadow-xl transition-all p-5 border bg-gradient-to-br from-yellow-50 to-amber-50 dark:from-yellow-900/20 dark:to-amber-900/20 border-yellow-100 dark:border-yellow-800/30 hover:-translate-y-0.5">
        <div class="flex items-center justify-between mb-3">
          <div class="p-2.5 bg-yellow-100 dark:bg-yellow-800/40 rounded-xl ring-1 ring-yellow-300/40 dark:ring-yellow-400/20">
            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2m0 14v2m9-9h-2M5 12H3m13.657 6.657l-1.414-1.414M6.757 6.757 5.343 5.343M18 12a6 6 0 11-12 0 6 6 0 0112 0z"/>
            </svg>
          </div>
          <span class="relative text-xs font-medium text-yellow-700 dark:text-yellow-300 bg-yellow-100 dark:bg-yellow-800/40 px-2.5 py-1 rounded-full">
            Live
            <span class="absolute -right-1 -top-1 h-2 w-2 rounded-full bg-yellow-500 animate-ping"></span>
          </span>
        </div>
        <h3 class="text-sm font-medium text-slate-600 dark:text-slate-400 mb-1">แสงสว่าง</h3>
        <div class="flex items-baseline gap-2">
          <span id="kpiLight" class="text-3xl font-bold text-slate-900 dark:text-white">--</span>
          <span class="text-lg text-slate-600 dark:text-slate-400">lux</span>
        </div>
      </div>
    </section>

    <section class="bg-white/90 dark:bg-slate-800/90 backdrop-blur rounded-2xl shadow-lg p-6 sm:p-8 border border-slate-200 dark:border-slate-700">
      <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
        <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
        ควบคุมค่าเซ็นเซอร์
      </h2>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
        <div class="space-y-3">
          <label for="temp" class="flex items-center justify-between text-sm font-semibold text-slate-700 dark:text-slate-300">
            <span class="flex items-center gap-2">
              <svg class="w-4 h-4 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 3a2 2 0 00-2 2v8.126a4 4 0 106 3.464V5a2 2 0 00-2-2h-2z"/><path stroke-width="2" stroke-linecap="round" d="M12 11v6"/>
              </svg>
              อุณหภูมิ
            </span>
            <span class="text-orange-600 dark:text-orange-400">°C</span>
          </label>
          <div class="range-wrap">
            <input id="temp" type="range" min="10" max="45" step="0.1" value="28" class="pretty-range" aria-label="ปรับอุณหภูมิ" aria-valuemin="10" aria-valuemax="45" />
          </div>
          <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
            <span>10°C</span><span id="tempVal" class="text-lg font-bold text-slate-900 dark:text-white">28.0</span><span>45°C</span>
          </div>
        </div>

        <div class="space-y-3">
          <label for="humid" class="flex items-center justify-between text-sm font-semibold text-slate-700 dark:text-slate-300">
            <span class="flex items-center gap-2">
              <svg class="w-4 h-4 text-blue-500" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.5c3.5 4.6 6 7.7 6 11a6 6 0 11-12 0c0-3.3 2.5-6.4 6-11z"/></svg>
              ความชื้น
            </span>
            <span class="text-blue-600 dark:text-blue-400">%</span>
          </label>
          <div class="range-wrap">
            <input id="humid" type="range" min="20" max="100" step="1" value="65" class="pretty-range" aria-label="ปรับความชื้น" aria-valuemin="20" aria-valuemax="100" />
          </div>
          <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
            <span>20%</span><span id="humidVal" class="text-lg font-bold text-slate-900 dark:text-white">65</span><span>100%</span>
          </div>
        </div>

        <div class="space-y-3">
          <label for="light" class="flex items-center justify-between text-sm font-semibold text-slate-700 dark:text-slate-300">
            <span class="flex items-center gap-2">
              <svg class="w-4 h-4 text-yellow-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2m0 14v2m9-9h-2M5 12H3m13.657 6.657l-1.414-1.414M6.757 6.757 5.343 5.343M18 12a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
              แสงสว่าง
            </span>
            <span class="text-yellow-600 dark:text-yellow-400">lux</span>
          </label>
          <div class="range-wrap">
            <input id="light" type="range" min="0" max="2000" step="10" value="400" class="pretty-range" aria-label="ปรับแสงสว่าง" aria-valuemin="0" aria-valuemax="2000" />
          </div>
          <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
            <span>0</span><span id="lightVal" class="text-lg font-bold text-slate-900 dark:text-white">400</span><span>2000</span>
          </div>
        </div>

        <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-4 md:col-span-3">
          <button id="btnSubmit" class="flex-1 sm:flex-none px-8 py-3.5 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
            <svg id="btnIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            <span id="btnText">ส่งค่าเซ็นเซอร์</span>
          </button>
          <div id="statusMsg" class="text-sm text-slate-600 dark:text-slate-400 sm:flex-1" role="status" aria-live="polite" aria-atomic="true"></div>
        </div>
      </div>
    </section>

    <section class="bg-white/90 dark:bg-slate-800/90 backdrop-blur rounded-2xl shadow-lg p-6 sm:p-8 border border-slate-200 dark:border-slate-700">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <h2 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
          กราฟแสดงผลแบบเรียลไทม์
        </h2>
        <div class="flex items-center gap-2">
          <label for="limit" class="text-sm font-medium text-slate-600 dark:text-slate-400">แสดง</label>
          <select id="limit" class="px-3 py-2 bg-slate-100 dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors cursor-pointer">
            <option value="30">30 รายการ</option>
            <option value="50" selected>50 รายการ</option>
            <option value="100">100 รายการ</option>
          </select>
        </div>
      </div>

      <div id="chartSkeleton" class="hidden">
        <div class="space-y-4">
          <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-1/4"></div>
          <div class="h-64 bg-slate-200 dark:bg-slate-700 rounded"></div>
          <div class="flex gap-4">
            <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded flex-1"></div>
            <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded flex-1"></div>
            <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded flex-1"></div>
          </div>
        </div>
      </div>

      <div id="chartWrapper"><canvas id="chart" class="max-h-96"></canvas></div>
      <p class="mt-4 text-xs text-slate-500 dark:text-slate-400 text-center">ข้อมูลถูกดึงจาก Database และอัพเดทแบบเรียลไทม์</p>
    </section>
  </main>

  <footer class="border-t border-slate-200 dark:border-slate-700 mt-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 text-center text-sm text-slate-600 dark:text-slate-400">
      <p>IoT Dashboard v2.0 • Powered by PHP, Tailwind CSS & Chart.js</p>
    </div>
  </footer>

  <script>
    const DOM={html:document.documentElement,themeToggle:document.getElementById('themeToggle'),temp:document.getElementById('temp'),humid:document.getElementById('humid'),light:document.getElementById('light'),tempVal:document.getElementById('tempVal'),humidVal:document.getElementById('humidVal'),lightVal:document.getElementById('lightVal'),btnSubmit:document.getElementById('btnSubmit'),btnIcon:document.getElementById('btnIcon'),btnText:document.getElementById('btnText'),statusMsg:document.getElementById('statusMsg'),limitSel:document.getElementById('limit'),chartCanvas:document.getElementById('chart'),chartSkeleton:document.getElementById('chartSkeleton'),chartWrapper:document.getElementById('chartWrapper'),kpiTemp:document.getElementById('kpiTemp'),kpiHumid:document.getElementById('kpiHumid'),kpiLight:document.getElementById('kpiLight'),toastContainer:document.getElementById('toastContainer')};
    let chart=null;

    function getStoredTheme(){return localStorage.getItem('iot-theme')||(window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light')}
    function applyTheme(theme){theme==='dark'?DOM.html.classList.add('dark'):DOM.html.classList.remove('dark');localStorage.setItem('iot-theme',theme);if(chart)updateChartTheme()}
    function toggleTheme(){const c=DOM.html.classList.contains('dark')?'dark':'light';applyTheme(c==='dark'?'light':'dark')}
    applyTheme(getStoredTheme());DOM.themeToggle.addEventListener('click',toggleTheme);

    function showToast(message,type='info'){const toast=document.createElement('div');const colors={success:'bg-green-500',error:'bg-red-500',info:'bg-indigo-500',warning:'bg-yellow-500'};const icons={success:'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',error:'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>',info:'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',warning:'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>'};
      toast.className=`${colors[type]} text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 min-w-[280px] max-w-md toast-enter`;
      toast.innerHTML=`<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">${icons[type]}</svg><span class="font-medium">${message}</span>`;
      DOM.toastContainer.appendChild(toast);
      setTimeout(()=>{toast.classList.remove('toast-enter');toast.classList.add('toast-exit');setTimeout(()=>toast.remove(),300)},3000)
    }

    function setRangeFill(input){const min=parseFloat(input.min),max=parseFloat(input.max),val=parseFloat(input.value);const pct=((val-min)/(max-min))*100;input.style.setProperty('--fill',pct+'%')}
    function updateLabels(){DOM.tempVal.textContent=Number(DOM.temp.value).toFixed(1);DOM.humidVal.textContent=DOM.humid.value;DOM.lightVal.textContent=DOM.light.value;DOM.temp.setAttribute('aria-valuenow',DOM.temp.value);DOM.humid.setAttribute('aria-valuenow',DOM.humid.value);DOM.light.setAttribute('aria-valuenow',DOM.light.value);setRangeFill(DOM.temp);setRangeFill(DOM.humid);setRangeFill(DOM.light);saveUIState()}
    ;[DOM.temp,DOM.humid,DOM.light].forEach(el=>{el.addEventListener('input',updateLabels);el.addEventListener('change',updateLabels);window.addEventListener('resize',updateLabels)})
    function saveUIState(){localStorage.setItem('iot-slider-values',JSON.stringify({temp:DOM.temp.value,humid:DOM.humid.value,light:DOM.light.value}))}
    function restoreUIState(){const saved=localStorage.getItem('iot-slider-values');if(saved){try{const v=JSON.parse(saved);DOM.temp.value=v.temp||28;DOM.humid.value=v.humid||65;DOM.light.value=v.light||400}catch(e){}}}

    function getChartTheme(){const dark=DOM.html.classList.contains('dark');return{grid:dark?'rgba(148,163,184,0.1)':'rgba(148,163,184,0.2)',text:dark?'rgb(148,163,184)':'rgb(71,85,105)',temp:dark?'rgb(251,146,60)':'rgb(249,115,22)',humid:dark?'rgb(96,165,250)':'rgb(59,130,246)',light:dark?'rgb(250,204,21)':'rgb(234,179,8)'}}
    function makeArea(ctx,hex,opacityTop=.22,opacityBottom=0){const g=ctx.createLinearGradient(0,0,0,280);g.addColorStop(0,hex.replace('rgb','rgba').replace(')',`,${opacityTop})`));g.addColorStop(1,hex.replace('rgb','rgba').replace(')',`,${opacityBottom})`));return g}

    function createChart(){const t=getChartTheme();const ctx=DOM.chartCanvas.getContext('2d');chart=new Chart(DOM.chartCanvas,{type:'line',data:{labels:[],datasets:[{label:'อุณหภูมิ (°C)',data:[],borderColor:t.temp,backgroundColor:makeArea(ctx,t.temp),borderWidth:2.5,tension:.35,fill:true,pointRadius:0,pointHoverRadius:4},{label:'ความชื้น (%)',data:[],borderColor:t.humid,backgroundColor:makeArea(ctx,t.humid),borderWidth:2.5,tension:.35,fill:true,pointRadius:0,pointHoverRadius:4},{label:'แสงสว่าง (lux)',data:[],borderColor:t.light,backgroundColor:makeArea(ctx,t.light),borderWidth:2.5,tension:.35,fill:true,pointRadius:0,pointHoverRadius:4}]},options:{responsive:true,maintainAspectRatio:true,interaction:{mode:'index',intersect:false},plugins:{legend:{position:'top',labels:{color:t.text,font:{size:13,family:'Prompt',weight:'500'},padding:15,usePointStyle:true,pointStyle:'line'}},tooltip:{backgroundColor:DOM.html.classList.contains('dark')?'rgba(15,23,42,0.95)':'rgba(255,255,255,0.95)',titleColor:t.text,bodyColor:t.text,borderColor:t.grid,borderWidth:1,padding:12,displayColors:true,callbacks:{label:(c)=>{let l=c.dataset.label?c.dataset.label+': ':'';return l+(typeof c.parsed.y==='number'?c.parsed.y.toFixed(1):c.parsed.y)}}}},scales:{x:{grid:{color:t.grid,display:true},ticks:{color:t.text,font:{size:11,family:'Prompt'},maxRotation:45,minRotation:0},title:{display:true,text:'เวลา',color:t.text,font:{size:13,family:'Prompt',weight:'600'}}},y:{beginAtZero:true,grid:{color:t.grid},ticks:{color:t.text,font:{size:11,family:'Prompt'}},title:{display:true,text:'ค่า',color:t.text,font:{size:13,family:'Prompt',weight:'600'}}}}}})}
    function updateChartTheme(){if(!chart)return;const t=getChartTheme();const ctx=DOM.chartCanvas.getContext('2d');const colors=[t.temp,t.humid,t.light];chart.data.datasets.forEach((ds,i)=>{ds.borderColor=colors[i];ds.backgroundColor=makeArea(ctx,colors[i])});chart.options.plugins.legend.labels.color=t.text;chart.options.plugins.tooltip.backgroundColor=DOM.html.classList.contains('dark')?'rgba(15,23,42,0.95)':'rgba(255,255,255,0.95)';chart.options.plugins.tooltip.titleColor=t.text;chart.options.plugins.tooltip.bodyColor=t.text;chart.options.plugins.tooltip.borderColor=t.grid;chart.options.scales.x.grid.color=t.grid;chart.options.scales.x.ticks.color=t.text;chart.options.scales.x.title.color=t.text;chart.options.scales.y.grid.color=t.grid;chart.options.scales.y.ticks.color=t.text;chart.options.scales.y.title.color=t.text;chart.update('none')}

    async function loadData(){const limit=DOM.limitSel.value;DOM.chartSkeleton.classList.remove('hidden');DOM.chartWrapper.classList.add('hidden');try{const res=await fetch(`api/fetch.php?limit=${limit}`);const js=await res.json();if(!js.ok){showToast('ไม่สามารถดึงข้อมูลได้','error');return}const rows=js.data;if(rows.length===0){showToast('ยังไม่มีข้อมูลในระบบ','info');return}const latest=rows[rows.length-1];DOM.kpiTemp.textContent=parseFloat(latest.temp).toFixed(1);DOM.kpiHumid.textContent=parseInt(latest.humid,10);DOM.kpiLight.textContent=parseInt(latest.light,10);chart.data.labels=rows.map(r=>{const dt=new Date(r.created_at);return dt.toLocaleString('th-TH',{month:'short',day:'numeric',hour:'2-digit',minute:'2-digit'})});chart.data.datasets[0].data=rows.map(r=>parseFloat(r.temp));chart.data.datasets[1].data=rows.map(r=>parseFloat(r.humid));chart.data.datasets[2].data=rows.map(r=>parseInt(r.light,10));chart.update()}catch(e){showToast('เกิดข้อผิดพลาดในการดึงข้อมูล','error')}finally{DOM.chartSkeleton.classList.add('hidden');DOM.chartWrapper.classList.remove('hidden')}}
    DOM.limitSel.addEventListener('change',loadData);

    async function handleSubmit(){const payload={temp:Number(DOM.temp.value),humid:Number(DOM.humid.value),light:Number(DOM.light.value)};DOM.btnSubmit.disabled=true;DOM.btnText.textContent='กำลังส่ง...';DOM.btnIcon.innerHTML=`<svg class="animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;DOM.statusMsg.textContent='กำลังบันทึกข้อมูล...';try{const res=await fetch('api/insert.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)});const js=await res.json();if(js.ok){DOM.btnIcon.innerHTML=`<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`;DOM.btnText.textContent='บันทึกสำเร็จ!';DOM.statusMsg.textContent='✅ ข้อมูลถูกบันทึกแล้ว';showToast('บันทึกข้อมูลเซ็นเซอร์สำเร็จ','success');await loadData()}else{throw new Error(js.error||'บันทึกไม่สำเร็จ')}}catch(e){DOM.btnIcon.innerHTML=`<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>`;DOM.btnText.textContent='เกิดข้อผิดพลาด';DOM.statusMsg.textContent='❌ '+e.message;showToast(e.message,'error')}finally{setTimeout(()=>{DOM.btnSubmit.disabled=false;DOM.btnIcon.innerHTML=`<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>`;DOM.btnText.textContent='ส่งค่าเซ็นเซอร์';DOM.statusMsg.textContent=''},2000)}}
    DOM.btnSubmit.addEventListener('click',handleSubmit);

    function init(){restoreUIState();updateLabels();createChart();loadData()}
    if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',init)}else{init()}
  </script>
</body>
</html>
