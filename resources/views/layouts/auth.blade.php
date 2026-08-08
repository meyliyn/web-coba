<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('auth-title', 'Masuk') – ChemEdu SMA</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html, body {
      font-family: 'Inter', sans-serif;
      background-color: #090a12;
      color: #f1f0ff;
      min-height: 100%;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: #090a12; }
    ::-webkit-scrollbar-thumb { background: rgba(99,102,241,0.3); border-radius: 9999px; }
    ::-webkit-scrollbar-thumb:hover { background: rgba(99,102,241,0.5); }

    /* Glass auth card */
    .auth-glass {
      background: rgba(19, 21, 40, 0.75);
      backdrop-filter: blur(28px) saturate(190%);
      -webkit-backdrop-filter: blur(28px) saturate(190%);
      border: 1px solid rgba(120, 120, 255, 0.15);
      border-radius: 28px;
      box-shadow: 0 30px 70px rgba(0, 0, 0, 0.6), inset 0 1px 0 rgba(255, 255, 255, 0.1);
      position: relative;
    }

    /* Inputs */
    .auth-input {
      width: 100%;
      padding: 13px 16px 13px 44px;
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(120, 120, 255, 0.15);
      border-radius: 14px;
      font-size: 14px;
      color: #f1f0ff;
      transition: all 0.25s ease;
      outline: none;
    }
    .auth-input::placeholder { color: #6b698a; }
    .auth-input:focus {
      border-color: #818cf8;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2), 0 0 20px rgba(99, 102, 241, 0.15);
      background: rgba(255, 255, 255, 0.07);
    }
    .input-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #6b698a;
      pointer-events: none;
      transition: color 0.25s;
    }
    .input-wrapper:focus-within .input-icon {
      color: #818cf8;
    }

    /* Button */
    .auth-btn {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #6366f1 0%, #4f46e5 50%, #2dd4bf 100%);
      color: white;
      border: none;
      border-radius: 14px;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 8px 25px rgba(99, 102, 241, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.2);
      letter-spacing: 0.02em;
    }
    .auth-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 35px rgba(99, 102, 241, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.3);
    }
    .auth-btn:active { transform: translateY(0); }

    /* Particles */
    .particle {
      position: absolute;
      border-radius: 50%;
      animation: floatUp linear infinite;
    }
    @keyframes floatUp {
      0%   { transform: translateY(100vh) scale(0); opacity: 0; }
      10%  { opacity: 0.8; }
      90%  { opacity: 0.8; }
      100% { transform: translateY(-100px) scale(1); opacity: 0; }
    }

    /* Form animation */
    @keyframes formSlideIn {
      from { opacity: 0; transform: translateY(20px) scale(0.97); filter: blur(4px); }
      to   { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
    }
    .auth-glass { animation: formSlideIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) both; }
  </style>
</head>
<body class="min-h-screen flex flex-col justify-between relative overflow-x-hidden overflow-y-auto antialiased">

  {{-- Ambient Glowing Background Orbs --}}
  <div class="fixed inset-0 pointer-events-none" style="z-index:0; overflow:hidden;">
    <div class="absolute w-[600px] h-[600px] rounded-full top-[-150px] left-[-100px]"
         style="background:radial-gradient(circle, rgba(99,102,241,0.15) 0%, transparent 70%);"></div>
    <div class="absolute w-[650px] h-[650px] rounded-full bottom-[-200px] right-[-150px]"
         style="background:radial-gradient(circle, rgba(45,212,191,0.12) 0%, transparent 70%);"></div>
    <div class="absolute w-[400px] h-[400px] rounded-full top-[45%] left-[65%]"
         style="background:radial-gradient(circle, rgba(236,72,153,0.08) 0%, transparent 70%);"></div>
  </div>

  {{-- Floating Particles --}}
  <div id="particles" class="fixed inset-0 pointer-events-none" style="z-index:1;"></div>

  {{-- Top Bar / Branding Badge --}}
  <header class="relative z-10 w-full max-w-6xl mx-auto px-4 pt-6 flex items-center justify-between">
    <a href="/" class="flex items-center gap-3 group">
      <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white transition-all duration-300 group-hover:scale-105"
           style="background: linear-gradient(135deg, #6366f1, #2dd4bf); box-shadow: 0 4px 15px rgba(99,102,241,0.35);">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
      </div>
      <span class="text-xl font-extrabold tracking-tight">
        <span style="color:#f1f0ff;">Chem</span><span style="background:linear-gradient(135deg,#818cf8,#2dd4bf);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Edu</span>
      </span>
    </a>

    <div class="text-xs font-semibold px-3 py-1.5 rounded-full"
         style="background:rgba(99,102,241,0.1); border:1px solid rgba(120,120,255,0.2); color:#a5b4fc;">
      Platform Kimia SMA
    </div>
  </header>

  {{-- Main Scrollable Content Container --}}
  <main class="relative z-10 w-full max-w-md mx-auto px-4 py-8 sm:py-12 my-auto">
    <div class="auth-glass overflow-hidden">
      {{-- Glowing Accent Top Bar --}}
      <div class="h-[3px] w-full bg-gradient-to-r from-indigo-500 via-teal-400 to-rose-400"></div>

      <div class="p-6 sm:p-8 md:p-10">
        {{-- Header / Logo --}}
        <div class="text-center mb-7">
          <div class="w-16 h-16 rounded-2xl mx-auto mb-3 flex items-center justify-center transition-transform hover:scale-105 duration-300"
               style="background: linear-gradient(135deg, #6366f1, #2dd4bf); box-shadow: 0 8px 25px rgba(99,102,241,0.35);">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
          </div>
          <h1 class="text-2xl font-extrabold tracking-tight text-white">
            Chem<span style="background:linear-gradient(135deg,#818cf8,#2dd4bf);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Edu</span>
          </h1>
          <p class="text-xs mt-1.5" style="color:#a5a3c4;">Media Pembelajaran & Laboratorium Kimia Interaktif</p>
        </div>

        {{-- Tab Toggle --}}
        <div class="flex rounded-xl p-1 mb-6 gap-1" style="background:rgba(255,255,255,0.04); border:1px solid rgba(120,120,255,0.12);">
          <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-all duration-300 flex items-center justify-center gap-1.5
            {{ request()->routeIs('login')
                ? 'bg-indigo-500/20 text-indigo-300 shadow-sm border border-indigo-500/30'
                : 'text-slate-400 hover:text-slate-200 border border-transparent' }}">
            🔐 Masuk
          </a>
          <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-all duration-300 flex items-center justify-center gap-1.5
            {{ request()->routeIs('register')
                ? 'bg-indigo-500/20 text-indigo-300 shadow-sm border border-indigo-500/30'
                : 'text-slate-400 hover:text-slate-200 border border-transparent' }}">
            📝 Daftar Akun
          </a>
        </div>

        @yield('auth-content')
      </div>
    </div>

    {{-- Footer credit --}}
    <p class="text-center text-xs mt-6 font-medium flex items-center justify-center gap-2" style="color:#6b698a;">
      <span class="w-1.5 h-1.5 rounded-full bg-teal-400 animate-pulse"></span>
      &copy; {{ date('Y') }} ChemEdu — Kelompok 8 Media Kimia SMA
    </p>
  </main>

  {{-- Footer space --}}
  <footer class="relative z-10 py-3"></footer>

  <script>
    // Floating particles
    const pc = document.getElementById('particles');
    for (let i = 0; i < 22; i++) {
      const p = document.createElement('div');
      const s = Math.random() * 4 + 2;
      p.className = 'particle';
      const hue = Math.random() > 0.5 ? '239' : '174'; // indigo or teal
      p.style.cssText = `width:${s}px;height:${s}px;left:${Math.random()*100}%;background:hsla(${hue},70%,65%,0.35);animation-duration:${Math.random()*15+10}s;animation-delay:${Math.random()*10}s;box-shadow:0 0 ${s*3}px hsla(${hue},70%,65%,0.2);`;
      pc.appendChild(p);
    }
    // Toggle password
    function togglePwd(id) {
      const el = document.getElementById(id);
      if (el) el.type = el.type === 'password' ? 'text' : 'password';
    }
  </script>
  @stack('auth-scripts')
</body>
</html>
