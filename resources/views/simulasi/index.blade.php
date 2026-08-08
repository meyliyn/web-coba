@extends('layouts.app')
@section('page-title', 'Laboratorium & Simulasi')

@section('content')
<div class="space-y-6">

  {{-- Header --}}
  <div class="rounded-2xl p-8 bg-slate-900 border border-slate-800 text-white shadow-sm relative overflow-hidden flex items-center justify-between flex-wrap gap-5">
    <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjEiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wNSkiLz48L3N2Zz4=')] opacity-50"></div>
    <div class="relative z-10 flex gap-4 items-center">
      <div class="w-14 h-14 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-3xl flex-shrink-0 shadow-inner">⚗️</div>
      <div>
        <h2 class="text-2xl font-bold tracking-tight">Laboratorium &amp; Simulasi Interaktif</h2>
        <p class="text-slate-400 font-medium text-sm mt-1">Eksperimen pH, Ptable Dynamic Periodic Table, dan Visualisasi Mikro</p>
      </div>
    </div>
    <div class="relative z-10 flex gap-2 bg-slate-800 p-1.5 rounded-lg text-xs font-semibold border border-slate-700 overflow-x-auto">
      <button id="tabBtnPh" onclick="switchSimTab('ph')" class="px-4 py-2.5 rounded bg-slate-700 shadow-sm border border-slate-600 text-white transition-all whitespace-nowrap">
        🧪 Simulator pH &amp; Larutan
      </button>
      <button id="tabBtnIkatan" onclick="switchSimTab('ikatan')" class="px-4 py-2.5 rounded text-slate-400 hover:text-white hover:bg-slate-700 transition-all whitespace-nowrap">
        ⚛️ Simulasi Ikatan Kimia
      </button>
      <button id="tabBtnPtable" onclick="switchSimTab('ptable')" class="px-4 py-2.5 rounded text-slate-400 hover:text-white hover:bg-slate-700 transition-all whitespace-nowrap">
        🌐 Live Ptable.com (#Properties)
      </button>
    </div>
  </div>

  {{-- TAB 1: PH SIMULATOR --}}
  <div id="simTabPh" class="space-y-6">
    {{-- Micro Animation Panel --}}
    <div class="pro-card p-6 border-slate-200">
      <h3 class="font-bold text-slate-800 mb-2 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-teal-600"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/><line x1="21.17" y1="8" x2="12" y2="8"/><line x1="3.95" y1="6.06" x2="8.54" y2="14"/><line x1="10.88" y1="21.94" x2="15.46" y2="14"/></svg>
        Visualisasi Skala Mikro
      </h3>
      <p class="text-xs text-slate-500 font-medium mb-4">Animasi partikel berubah sesuai zat & konsentrasi yang dipilih.</p>
      
      <div class="p-1.5 bg-slate-900 rounded-xl shadow-inner border border-slate-800">
        <canvas id="micro-canvas" height="180" class="w-full rounded-lg bg-slate-950 block"></canvas>
      </div>
      
      <div id="micro-legend" class="flex flex-wrap gap-3 mt-4 text-xs justify-center font-medium"></div>
      
      <div class="mt-5 max-w-2xl mx-auto">
        <div class="flex justify-between text-xs font-semibold mb-2">
          <span class="text-slate-600">Derajat Ionisasi (α)</span>
          <span id="micro-ionpct" class="text-teal-600 font-bold">0%</span>
        </div>
        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden shadow-inner border border-slate-200">
          <div id="micro-ionbar-fill" class="h-3 rounded-full transition-all duration-500 bg-gradient-to-r from-teal-500 to-indigo-500" style="width:0%"></div>
        </div>
        <div class="flex justify-between text-[10px] uppercase font-bold tracking-wider text-slate-400 mt-2">
          <span>0% (Molekul Utuh)</span><span>100% (Terionisasi Sempurna)</span>
        </div>
      </div>
      
      <div id="micro-desc" class="mt-4 text-sm text-center text-slate-600 font-medium px-4"></div>
      
      <div class="mt-6 bg-slate-50 border border-slate-100 p-4 rounded-xl">
        <p class="text-xs font-bold text-slate-700 mb-3 text-center uppercase tracking-wider">Proses Ionisasi: Molekul Utuh → Terionisasi Sempurna</p>
        <div class="flex items-stretch gap-1 overflow-x-auto pb-1" id="ion-journey-strip"></div>
        <div class="flex justify-between text-[10px] font-bold text-slate-400 mt-2 px-1 uppercase tracking-wide">
          <span>← Molekul Utuh (α≈0%)</span><span>Terionisasi Sempurna (α=100%) →</span>
        </div>
      </div>
    </div>

    {{-- Main Simulator --}}
    <div class="pro-card p-6 border-slate-200">
      <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-teal-600"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
        Pilih Zat & Konsentrasi (21 Zat)
      </h3>
      <div class="grid lg:grid-cols-2 gap-10">
        {{-- Left: Substance grid + slider --}}
        <div>
          <div id="sim-substances" class="grid grid-cols-3 gap-2 max-h-80 overflow-y-auto p-1 pr-2"></div>
          <div class="mt-8 bg-slate-50 border border-slate-200 p-4 rounded-xl">
            <label class="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-3">Konsentrasi (Molaritas)</label>
            <input type="range" id="conc-slider" min="0.0001" max="1.0" step="0.0001" value="0.1" class="w-full">
            <div class="flex justify-between text-xs font-bold text-slate-500 mt-2">
              <span>0.0001 M</span>
              <span id="conc-val" class="font-mono text-teal-700 text-sm bg-teal-50 px-2 py-0.5 rounded border border-teal-100">0.1000 M</span>
              <span>1.0 M</span>
            </div>
          </div>
          <div id="sim-detail" class="text-xs font-medium bg-slate-100 border border-slate-200 p-3 rounded-lg mt-4 text-slate-600 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            Klik zat di atas untuk melihat detailnya. pH dihitung secara otomatis.
          </div>
        </div>

        {{-- Right: Visual pH display --}}
        <div class="flex flex-col items-center bg-slate-50 border border-slate-100 p-8 rounded-3xl relative overflow-hidden">
          {{-- Subtle ambient glow behind the beaker --}}
          <div class="absolute inset-0 bg-gradient-to-b from-transparent to-slate-200/50 pointer-events-none"></div>

          <svg viewBox="0 0 200 240" class="w-full h-72 filter drop-shadow-2xl overflow-visible relative z-10">
            <defs>
              <!-- Glass reflection gradients -->
              <linearGradient id="glass" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.9"/>
                <stop offset="12%" stop-color="#ffffff" stop-opacity="0.1"/>
                <stop offset="50%" stop-color="#ffffff" stop-opacity="0.0"/>
                <stop offset="88%" stop-color="#ffffff" stop-opacity="0.2"/>
                <stop offset="100%" stop-color="#ffffff" stop-opacity="0.7"/>
              </linearGradient>
              <linearGradient id="liquid-shade" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#000000" stop-opacity="0.25"/>
                <stop offset="25%" stop-color="#000000" stop-opacity="0.0"/>
                <stop offset="75%" stop-color="#ffffff" stop-opacity="0.05"/>
                <stop offset="100%" stop-color="#000000" stop-opacity="0.35"/>
              </linearGradient>
              <linearGradient id="probe-grad" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#1e293b"/>
                <stop offset="50%" stop-color="#475569"/>
                <stop offset="100%" stop-color="#0f172a"/>
              </linearGradient>
              <clipPath id="beaker-clip">
                <rect x="40" y="30" width="120" height="190" rx="16"/>
              </clipPath>
              <!-- Soft shadow filter -->
              <filter id="soft-shadow" x="-20%" y="-20%" width="140%" height="140%">
                <feGaussianBlur stdDeviation="6" result="blur"/>
                <feComposite in="SourceGraphic" in2="blur" operator="over"/>
              </filter>
            </defs>

            <!-- Table Shadow -->
            <ellipse cx="100" cy="225" rx="75" ry="14" fill="#000000" opacity="0.12" filter="url(#soft-shadow)"/>

            <!-- Liquid Base -->
            <g clip-path="url(#beaker-clip)">
              <!-- Main liquid block -->
              <rect id="liquid-fill" x="40" y="80" width="120" height="140" fill="#0d9488" style="transition: fill 0.5s cubic-bezier(0.4, 0, 0.2, 1)"/>
              <!-- Volumetric shading for liquid -->
              <rect x="40" y="80" width="120" height="140" fill="url(#liquid-shade)" pointer-events="none"/>
            </g>
            
            <!-- Liquid Top Surface (3D depth) -->
            <g>
              <ellipse id="liquid-top" cx="100" cy="80" rx="60" ry="10" fill="#0d9488" style="transition: fill 0.5s cubic-bezier(0.4, 0, 0.2, 1)"/>
              <!-- Surface shading overlays -->
              <ellipse cx="100" cy="80" rx="60" ry="10" fill="#000000" opacity="0.15" pointer-events="none"/>
              <ellipse cx="100" cy="80" rx="56" ry="7" fill="#ffffff" opacity="0.1" pointer-events="none"/>
              <!-- Liquid ring highlight -->
              <ellipse cx="100" cy="80" rx="60" ry="10" fill="none" stroke="#ffffff" stroke-width="1.5" opacity="0.25" pointer-events="none"/>
            </g>

            <!-- Modern Digital pH Probe -->
            <!-- Probe Rod -->
            <rect x="92" y="-10" width="16" height="180" rx="8" fill="url(#probe-grad)"/>
            <!-- Sensor details -->
            <rect x="92" y="20" width="16" height="6" fill="#0ea5e9"/>
            <rect x="92" y="30" width="16" height="2" fill="#334155"/>
            <!-- LED Indicator Track -->
            <rect x="96" y="40" width="8" height="120" rx="4" fill="#020617" opacity="0.8"/>
            <!-- Active LED Bar (Animated by JS) -->
            <rect id="thermo-fill" x="96" y="100" width="8" height="60" rx="4" fill="#ef4444" style="transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1)"/>
            
            <!-- Sensor Head/Housing -->
            <rect x="88" y="170" width="24" height="35" rx="6" fill="#334155" filter="url(#soft-shadow)"/>
            <rect x="90" y="172" width="20" height="31" rx="4" fill="url(#probe-grad)"/>
            <!-- Glowing Sensor Bulb -->
            <circle id="thermo-bulb" cx="100" cy="208" r="7" fill="#ef4444" filter="url(#soft-shadow)" style="transition: fill 0.5s cubic-bezier(0.4, 0, 0.2, 1)"/>
            <circle cx="100" cy="208" r="4" fill="#ffffff" opacity="0.3" pointer-events="none"/>

            <!-- Beaker Glass Shell (Front) -->
            <!-- Glass body -->
            <rect x="40" y="30" width="120" height="190" rx="16" fill="none" stroke="#e2e8f0" stroke-width="3" opacity="0.8"/>
            <rect x="40" y="30" width="120" height="190" rx="16" fill="url(#glass)" pointer-events="none"/>
            <!-- Top Rim (Lip) -->
            <ellipse cx="100" cy="30" rx="64" ry="12" fill="none" stroke="#e2e8f0" stroke-width="4" opacity="0.9"/>
            <ellipse cx="100" cy="30" rx="64" ry="12" fill="url(#glass)" pointer-events="none"/>
            <!-- Pouring spout detail -->
            <path d="M 162 30 Q 174 25 170 20" fill="none" stroke="#e2e8f0" stroke-width="4" stroke-linecap="round" opacity="0.9"/>

            <!-- Volume Markings (Sleek/Modern) -->
            <g font-family="'Inter', sans-serif" font-size="11" fill="#64748b" font-weight="700">
              <!-- 150ml -->
              <line x1="160" y1="80" x2="174" y2="80" stroke="#64748b" stroke-width="2.5" stroke-linecap="round"/>
              <text x="182" y="84">150</text>
              
              <!-- 100ml -->
              <line x1="160" y1="125" x2="174" y2="125" stroke="#64748b" stroke-width="2.5" stroke-linecap="round"/>
              <text x="182" y="129">100</text>
              
              <!-- 50ml -->
              <line x1="160" y1="170" x2="174" y2="170" stroke="#64748b" stroke-width="2.5" stroke-linecap="round"/>
              <text x="182" y="174">50</text>
            </g>
          </svg>

          <div class="mt-4 text-center">
            <div id="ph-number" class="text-7xl font-black text-slate-800 tracking-tighter">7.00</div>
            <div id="ph-status" class="px-5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide mt-2 bg-slate-200 text-slate-700 inline-block border border-slate-300">Netral</div>
          </div>

          <div class="w-full max-w-sm mt-6 relative px-2">
            <div class="rounded-full overflow-hidden h-3 shadow-inner border border-slate-300" style="background:linear-gradient(to right,#b91c1c,#dc2626,#ea580c,#d97706,#ca8a04,#4d7c0f,#16a34a,#0891b2,#0284c7,#1d4ed8,#4f46e5,#7c3aed,#6d28d9,#4c1d95,#1e0050)"></div>
            <div id="ph-cursor" class="absolute w-4 h-6 bg-slate-800 rounded shadow-md -top-1.5 transform -translate-x-1/2 transition-all border border-slate-600" style="left:50%"></div>
          </div>

          <div class="flex gap-4 mt-6 w-full max-w-sm">
            <div class="flex-1 bg-white border border-red-200 rounded-xl p-3 text-center shadow-sm">
              <div class="font-bold text-red-600 text-[10px] uppercase tracking-widest">[H₃O⁺]</div>
              <div id="h3o-val" class="font-mono text-sm font-bold mt-1 text-slate-700">1×10⁻⁷ M</div>
            </div>
            <div class="flex-1 bg-white border border-blue-200 rounded-xl p-3 text-center shadow-sm">
              <div class="font-bold text-blue-600 text-[10px] uppercase tracking-widest">[OH⁻]</div>
              <div id="oh-val" class="font-mono text-sm font-bold mt-1 text-slate-700">1×10⁻⁷ M</div>
            </div>
          </div>
          <div class="mt-4 w-full max-w-sm bg-white border border-slate-200 rounded-xl p-3 text-xs font-medium text-center shadow-sm flex items-center justify-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-slate-400"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
            <span class="font-bold text-slate-700">Indikator Universal:</span> <span id="indicator-text" class="text-teal-700 font-bold bg-teal-50 px-2 py-0.5 rounded border border-teal-100">Hijau (netral)</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- TAB 2: PTABLE DYNAMIC PERIODIC TABLE EMBED --}}
  <div id="simTabPtable" class="hidden space-y-4">
    <div class="pro-card p-6 border-slate-200">
      <div class="flex items-center justify-between mb-5 flex-wrap gap-4">
        <div>
          <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-teal-600"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="9" y1="3" x2="9" y2="21"/></svg>
            Ptable.com — Dynamic Periodic Table (#Properties)
          </h3>
          <p class="text-xs font-medium text-slate-500 mt-1">Tabel periodik interaktif lengkap dengan sifat fisik, orbital, isotop, dan senyawa.</p>
        </div>
        <a href="https://ptable.com/?lang=en#Properties" target="_blank" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold text-xs shadow-sm transition-all flex items-center gap-2">
          Buka Ptable.com di Tab Baru 
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
        </a>
      </div>

      <div class="rounded-xl overflow-hidden shadow-sm border border-slate-200 bg-white">
        <iframe src="https://ptable.com/?lang=en#Properties" class="w-full h-[700px] border-0" loading="lazy"></iframe>
      </div>
    </div>
  </div>

  {{-- TAB 3: IKATAN KIMIA --}}
  <div id="simTabIkatan" class="hidden space-y-6">
    <div class="pro-card p-6 border-slate-200">
      <h3 class="text-lg font-bold text-slate-800 mb-2 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-teal-600"><circle cx="12" cy="12" r="10"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/><line x1="2" y1="12" x2="22" y2="12"/></svg>
        Pilih Senyawa (Ikatan Ionik & Kovalen)
      </h3>
      <p class="text-xs text-slate-500 font-medium mb-6">Pilih senyawa untuk melihat bagaimana atom-atomnya berikatan dengan membagi atau mentransfer elektron valensi.</p>
      
      <!-- Compound Selector Grid -->
      <div id="bond-compounds" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 mb-6">
        <!-- Generated by ikatan.js -->
      </div>

      <!-- Animation Area -->
      <div class="relative bg-slate-900 rounded-2xl border border-slate-800 p-2 shadow-inner overflow-hidden flex flex-col items-center justify-center min-h-[320px]">
        
        <!-- Controls overlay -->
        <div class="absolute top-4 right-4 z-10 flex gap-2">
          <button id="bond-btn-play" class="bg-teal-600 hover:bg-teal-500 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-lg transition-all flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
            Simulasikan!
          </button>
          <button id="bond-btn-reset" class="bg-slate-700 hover:bg-slate-600 text-white px-3 py-2 rounded-lg text-xs font-bold shadow-lg transition-all flex items-center gap-1" title="Reset">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
          </button>
        </div>
        
        <!-- Interactive Canvas -->
        <canvas id="bond-canvas" width="800" height="400" class="w-full max-w-3xl block"></canvas>
        
        <!-- Dynamic Label (Status) -->
        <div id="bond-status" class="absolute bottom-4 bg-slate-800/80 backdrop-blur border border-slate-700 text-slate-300 px-4 py-2 rounded-full text-xs font-bold tracking-wide">
          Pilih Senyawa
        </div>
      </div>

      <!-- Explanation Panel -->
      <div class="mt-6 bg-slate-50 border border-slate-200 p-5 rounded-2xl">
        <div class="flex items-start gap-4">
          <div id="bond-type-badge" class="px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider bg-slate-200 text-slate-600 flex-shrink-0 mt-1">
            -
          </div>
          <div>
            <h4 id="bond-desc-title" class="font-bold text-slate-800 text-sm mb-1">Penjelasan Ikatan</h4>
            <p id="bond-desc-text" class="text-sm text-slate-600 leading-relaxed font-medium">
              Silakan pilih senyawa di atas dan klik "Simulasikan!" untuk melihat proses pembentukan ikatan kimianya.
            </p>
            
            <div id="geometry-container" class="mt-3 hidden items-center gap-2">
              <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Bentuk Geometri:</span>
              <span id="bond-geometry-badge" class="px-2.5 py-1 bg-indigo-50 border border-indigo-200 text-indigo-700 rounded text-xs font-bold shadow-sm">
                Linier
              </span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

</div>

@push('scripts')
<script src="{{ asset('js/simulasi.js') }}"></script>
<script src="{{ asset('js/ikatan.js') }}"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    if(typeof initSimulasi === 'function') initSimulasi();
    if(typeof initIkatan === 'function') initIkatan();
  });

  function switchSimTab(tab) {
    const tabs = ['ph', 'ptable', 'ikatan'];
    
    tabs.forEach(t => {
      const el = document.getElementById('simTab' + t.charAt(0).toUpperCase() + t.slice(1));
      const btn = document.getElementById('tabBtn' + t.charAt(0).toUpperCase() + t.slice(1));
      
      if (el) el.classList.toggle('hidden', tab !== t);
      
      if (btn) {
        if (tab === t) {
          btn.classList.add('bg-slate-700', 'text-white', 'shadow-sm', 'border', 'border-slate-600');
          btn.classList.remove('text-slate-400', 'hover:text-white', 'hover:bg-slate-700');
        } else {
          btn.classList.remove('bg-slate-700', 'text-white', 'shadow-sm', 'border', 'border-slate-600');
          btn.classList.add('text-slate-400', 'hover:text-white', 'hover:bg-slate-700');
        }
      }
    });
  }
</script>
@endpush
@endsection
