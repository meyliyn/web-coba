<?php
/**
 * ChemEdu SMA - Netlify Exporter & Generator
 * Generates 100% Client-Side Static Website in `dist/`
 */

$distDir = __DIR__ . DIRECTORY_SEPARATOR . 'dist';
$publicDir = __DIR__ . DIRECTORY_SEPARATOR . 'public';

echo "🚀 Membangun versi statis ChemEdu SMA untuk Netlify...\n";

// Helper Delete & Recreate Directory
function deleteDir($dirPath) {
    if (!is_dir($dirPath)) return;
    $files = scandir($dirPath);
    foreach ($files as $file) {
        if ($file != "." && $file != "..") {
            if (is_dir("$dirPath/$file")) {
                deleteDir("$dirPath/$file");
            } else {
                unlink("$dirPath/$file");
            }
        }
    }
    rmdir($dirPath);
}

deleteDir($distDir);
mkdir($distDir, 0777, true);

foreach (['css', 'js', 'simulasi', 'materi', 'quiz', 'login', 'register', 'dashboard'] as $folder) {
    mkdir($distDir . DIRECTORY_SEPARATOR . $folder, 0777, true);
}

// Copy Static Assets
function copyFolder($src, $dst) {
    if (!is_dir($src)) return;
    @mkdir($dst, 0777, true);
    $dir = opendir($src);
    while (false !== ($file = readdir($dir))) {
        if (($file != '.') && ($file != '..')) {
            if (is_dir($src . '/' . $file)) {
                copyFolder($src . '/' . $file, $dst . '/' . $file);
            } else {
                copy($src . '/' . $file, $dst . '/' . $file);
            }
        }
    }
    closedir($dir);
}

copyFolder($publicDir . '/css', $distDir . '/css');
copyFolder($publicDir . '/js', $distDir . '/js');

// Valid SVG Favicon
$svgFavicon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#6366f1"/><stop offset="100%" stop-color="#2dd4bf"/></linearGradient></defs><rect width="100" height="100" rx="24" fill="url(#g)"/><path d="M40 25v22M60 25v22M35 25h30M60 47a20 20 0 1 1-20 0" stroke="#ffffff" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg>';
file_put_contents($distDir . '/favicon.svg', $svgFavicon);
file_put_contents($publicDir . '/favicon.svg', $svgFavicon);

if (file_exists($publicDir . '/favicon.ico') && filesize($publicDir . '/favicon.ico') > 0) {
    copy($publicDir . '/favicon.ico', $distDir . '/favicon.ico');
} else {
    // Write valid minimal ico/svg fallback
    file_put_contents($distDir . '/favicon.ico', $svgFavicon);
}

if (file_exists($publicDir . '/robots.txt') && filesize($publicDir . '/robots.txt') > 0) {
    copy($publicDir . '/robots.txt', $distDir . '/robots.txt');
} else {
    file_put_contents($distDir . '/robots.txt', "User-agent: *\nAllow: /\n");
}

// Netlify _redirects file
$redirects = "/dashboard /dashboard/index.html 200\n/simulasi /simulasi/index.html 200\n/materi /materi/index.html 200\n/quiz /quiz/index.html 200\n/login /login/index.html 200\n/register /register/index.html 200\n";
file_put_contents($distDir . '/_redirects', $redirects);

// Shared Navigation Header for Static ChemEdu
function getNav($active = 'dashboard', $depth = 1) {
    $prefix = $depth === 0 ? '' : ($depth === 1 ? '../' : '../../');
    $dbActive = $active === 'dashboard' ? 'shadow-[inset_0_0_0_1px_rgba(99,102,241,0.3)] bg-indigo-500/10 text-indigo-300' : 'text-slate-400 hover:text-white hover:bg-white/5';
    $mtActive = $active === 'materi' ? 'shadow-[inset_0_0_0_1px_rgba(99,102,241,0.3)] bg-indigo-500/10 text-indigo-300' : 'text-slate-400 hover:text-white hover:bg-white/5';
    $smActive = $active === 'simulasi' ? 'shadow-[inset_0_0_0_1px_rgba(99,102,241,0.3)] bg-indigo-500/10 text-indigo-300' : 'text-slate-400 hover:text-white hover:bg-white/5';
    $qzActive = $active === 'quiz' ? 'shadow-[inset_0_0_0_1px_rgba(99,102,241,0.3)] bg-indigo-500/10 text-indigo-300' : 'text-slate-400 hover:text-white hover:bg-white/5';

    return <<<HTML
  <nav class="sticky top-0 z-40 w-full" style="background: rgba(7, 7, 17, 0.88); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(99, 102, 241, 0.15);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16 items-center">
        <div class="flex items-center">
          <a href="{$prefix}dashboard/index.html" class="flex items-center gap-3 mr-8 group">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white transition-all duration-300 group-hover:scale-105"
                 style="background: linear-gradient(135deg, #6366f1, #2dd4bf); box-shadow: 0 4px 15px rgba(99,102,241,0.35);">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
            </div>
            <span class="text-xl font-extrabold tracking-tight">
              <span style="color:#f1f0ff;">Chem</span><span style="background:linear-gradient(135deg,#818cf8,#2dd4bf);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Edu</span>
            </span>
          </a>

          <div class="hidden lg:flex lg:items-center lg:gap-1">
            <a href="{$prefix}dashboard/index.html" class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-[13px] font-semibold transition-all duration-300 {$dbActive}">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
              <span>Dashboard</span>
            </a>
            <a href="{$prefix}materi/index.html" class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-[13px] font-semibold transition-all duration-300 {$mtActive}">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
              <span>Materi</span>
            </a>
            <a href="{$prefix}simulasi/index.html" class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-[13px] font-semibold transition-all duration-300 {$smActive}">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
              <span>Simulasi</span>
            </a>
            <a href="{$prefix}quiz/index.html" class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-[13px] font-semibold transition-all duration-300 {$qzActive}">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
              <span>Quiz</span>
            </a>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <div class="flex items-center gap-2.5 px-3 py-1.5 rounded-xl border border-indigo-500/20 bg-indigo-500/5">
            <div class="w-7 h-7 rounded-lg bg-teal-400/20 text-teal-300 flex items-center justify-center font-bold text-xs">🎓</div>
            <div class="text-left">
              <div class="text-xs font-bold text-white leading-tight">Siswa ChemEdu</div>
              <div class="text-[10px] text-teal-400">Kelas XI MIPA</div>
            </div>
          </div>
          <a href="{$prefix}login/index.html" class="p-2 rounded-xl text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition-colors" title="Ganti Akun / Keluar">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          </a>
        </div>
      </div>
    </div>
  </nav>
HTML;
}

function getFooter() {
    return <<<HTML
  <footer class="mt-auto py-8 text-center text-xs text-slate-500 border-t border-indigo-500/10">
    <div class="max-w-7xl mx-auto px-4">
      &copy; 2026 ChemEdu SMA &mdash; Asam Basa Interaktif &bull; Kelompok 8 Pendidikan Kimia
    </div>
  </footer>
HTML;
}

// 1. Generate dist/login/index.html
$loginPage = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk ke ChemEdu SMA</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="../css/chemeddu.css">
</head>
<body class="bg-[#070711] text-[#f1f0ff] min-h-screen flex items-center justify-center p-4 selection:bg-indigo-500 selection:text-white">
  <div class="w-full max-w-md p-8 rounded-3xl border border-indigo-500/20 bg-[#0e0e24]/90 backdrop-blur-xl shadow-2xl space-y-6">
    <div class="text-center space-y-2">
      <div class="w-14 h-14 mx-auto rounded-2xl flex items-center justify-center text-white shadow-xl"
           style="background: linear-gradient(135deg, #6366f1, #2dd4bf); box-shadow: 0 8px 25px rgba(99,102,241,0.45);">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
      </div>
      <h1 class="text-2xl font-black text-white tracking-tight">
        <span>Chem</span><span class="bg-gradient-to-r from-indigo-400 to-teal-300 bg-clip-text text-transparent">Edu</span>
      </h1>
      <p class="text-xs text-slate-400 font-medium">Platform Pembelajaran Kimia Interaktif SMA</p>
    </div>

    <div class="p-4 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 text-xs space-y-2">
      <div class="font-bold text-indigo-300 flex items-center gap-1.5">
        <span>⚡</span> Masuk Langsung (Akun Demo):
      </div>
      <div class="grid grid-cols-2 gap-2 pt-1">
        <button onclick="loginAs('murid')" class="py-2 px-3 rounded-xl bg-teal-500/20 hover:bg-teal-500/30 text-teal-200 border border-teal-500/30 font-bold text-xs flex items-center justify-center gap-1.5 transition-all">
          <span>🎓</span> Masuk Siswa
        </button>
        <button onclick="loginAs('guru')" class="py-2 px-3 rounded-xl bg-indigo-500/20 hover:bg-indigo-500/30 text-indigo-200 border border-indigo-500/30 font-bold text-xs flex items-center justify-center gap-1.5 transition-all">
          <span>👨‍🏫</span> Masuk Guru
        </button>
      </div>
    </div>

    <form onsubmit="handleFormLogin(event)" class="space-y-4">
      <div>
        <label class="block text-xs font-semibold text-slate-300 mb-1">Username / Email</label>
        <input type="text" id="username" value="murid_demo" required class="w-full px-4 py-3 rounded-xl bg-slate-900/80 border border-white/10 text-white text-xs focus:outline-none focus:border-teal-400 transition-all">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-300 mb-1">Password</label>
        <input type="password" id="password" value="murid123" required class="w-full px-4 py-3 rounded-xl bg-slate-900/80 border border-white/10 text-white text-xs focus:outline-none focus:border-teal-400 transition-all">
      </div>
      <button type="submit" class="w-full py-3.5 rounded-xl font-bold text-sm text-white bg-gradient-to-r from-indigo-500 to-teal-400 shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
        Masuk ke Pembelajaran &rarr;
      </button>
    </form>
  </div>

  <script>
    function loginAs(role) {
      localStorage.setItem('chemedu_role', role);
      localStorage.setItem('chemedu_user', role === 'guru' ? 'Bpk. Guru Kimia' : 'Ahmad Siswa XI');
      window.location.href = '../dashboard/index.html';
    }
    function handleFormLogin(e) {
      e.preventDefault();
      const u = document.getElementById('username').value;
      loginAs(u.includes('guru') ? 'guru' : 'murid');
    }
  </script>
</body>
</html>
HTML;
file_put_contents($distDir . '/login/index.html', $loginPage);
file_put_contents($distDir . '/register/index.html', str_replace('Masuk ke ChemEdu SMA', 'Daftar Akun ChemEdu', $loginPage));

// 2 & 3. Generate dist/index.html and dist/dashboard/index.html
function getDashboardHtml($depth = 1) {
    $prefix = $depth === 0 ? '' : ($depth === 1 ? '../' : '../../');
    $navDash = getNav('dashboard', $depth);
    $footer = getFooter();
    return <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard ChemEdu SMA</title>
  <link rel="icon" type="image/svg+xml" href="{$prefix}favicon.svg">
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{$prefix}css/chemeddu.css">
</head>
<body class="bg-[#070711] text-[#f1f0ff] min-h-screen flex flex-col selection:bg-indigo-500 selection:text-white">
  {$navDash}

  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full space-y-8">
    
    <!-- Hero Banner -->
    <div class="hero-banner p-8 relative overflow-hidden" style="min-height:200px; border-radius: 28px; background: linear-gradient(135deg, rgba(99,102,241,0.18), rgba(45,212,191,0.12)); border: 1px solid rgba(99,102,241,0.25);">
      <div class="relative z-10 space-y-3">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-teal-400/10 text-teal-300 border border-teal-400/30">
          <span class="w-1.5 h-1.5 rounded-full bg-teal-400"></span>
          <span>🎓 Siswa Aktif &bull; Fase F Kurikulum Merdeka</span>
        </div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight">
          Selamat Datang di <span class="bg-gradient-to-r from-indigo-400 via-teal-300 to-emerald-400 bg-clip-text text-transparent">ChemEdu SMA</span>
        </h1>
        <p class="text-sm text-slate-300 max-w-2xl leading-relaxed">
          Media pembelajaran kimia asam-basa interaktif terintegrasi laboratorium virtual dan evaluasi berbasis komputer (CBT).
        </p>

        <div class="flex flex-wrap gap-3 pt-3">
          <a href="{$prefix}materi/index.html" class="px-5 py-2.5 rounded-xl font-bold text-xs text-white bg-gradient-to-r from-indigo-500 to-teal-400 shadow-xl hover:scale-105 transition-all flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
            <span>Mulai Belajar Materi</span>
          </a>
          <a href="{$prefix}simulasi/index.html" class="px-5 py-2.5 rounded-xl font-bold text-xs text-white bg-white/10 hover:bg-white/15 border border-white/10 transition-all flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
            <span>Buka Laboratorium Virtual</span>
          </a>
          <a href="{$prefix}quiz/index.html" class="px-5 py-2.5 rounded-xl font-bold text-xs text-white bg-white/10 hover:bg-white/15 border border-white/10 transition-all flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <span>Kerjakan Kuis CBT</span>
          </a>
        </div>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <div class="p-5 rounded-2xl bg-[#0e0e24] border border-white/5 space-y-1">
        <div class="text-xs text-slate-400">Total Modul Materi</div>
        <div class="text-2xl font-black text-indigo-400">12 Modul</div>
        <div class="text-[11px] text-teal-400 font-semibold">Tersedia Lengkap</div>
      </div>
      <div class="p-5 rounded-2xl bg-[#0e0e24] border border-white/5 space-y-1">
        <div class="text-xs text-slate-400">Laboratorium Virtual</div>
        <div class="text-2xl font-black text-teal-300">3 Simulasi</div>
        <div class="text-[11px] text-emerald-400 font-semibold">pH &bull; Ikatan &bull; Ptable</div>
      </div>
      <div class="p-5 rounded-2xl bg-[#0e0e24] border border-white/5 space-y-1">
        <div class="text-xs text-slate-400">Rata-rata Nilai CBT</div>
        <div class="text-2xl font-black text-amber-300">94.0</div>
        <div class="text-[11px] text-amber-400 font-semibold">Sangat Baik</div>
      </div>
      <div class="p-5 rounded-2xl bg-[#0e0e24] border border-white/5 space-y-1">
        <div class="text-xs text-slate-400">Status Kelulusan</div>
        <div class="text-2xl font-black text-emerald-400">TUNTAS</div>
        <div class="text-[11px] text-emerald-300 font-semibold">Fase F Terpenuhi</div>
      </div>
    </div>

    <!-- Quick Access Modules -->
    <div class="space-y-4">
      <div class="flex justify-between items-center">
        <h2 class="text-lg font-bold text-white">Modul Pembelajaran Utama</h2>
        <a href="{$prefix}materi/index.html" class="text-xs text-teal-300 font-semibold hover:underline">Lihat Semua Modul &rarr;</a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="p-6 rounded-3xl border border-indigo-500/20 bg-[#0e0e24] flex flex-col justify-between hover:border-teal-400/50 transition-all">
          <div class="space-y-3">
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold text-teal-300 bg-teal-400/10 border border-teal-400/30">Kelas XI SMA</span>
            <h3 class="text-base font-bold text-white">Teori Asam Basa &amp; Derajat Ionisasi</h3>
            <p class="text-xs text-slate-400 leading-relaxed">Arrhenius, Bronsted-Lowry, Lewis, serta penentuan konsentrasi ion H⁺ dan OH⁻.</p>
          </div>
          <div class="pt-6">
            <a href="{$prefix}simulasi/index.html" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-teal-400 text-white font-bold text-xs text-center block shadow-lg">Buka Modul &rarr;</a>
          </div>
        </div>

        <div class="p-6 rounded-3xl border border-indigo-500/20 bg-[#0e0e24] flex flex-col justify-between hover:border-teal-400/50 transition-all">
          <div class="space-y-3">
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold text-teal-300 bg-teal-400/10 border border-teal-400/30">Kelas XI SMA</span>
            <h3 class="text-base font-bold text-white">Titrasi Asam Basa &amp; Kurva Netralisasi</h3>
            <p class="text-xs text-slate-400 leading-relaxed">Metode titrimetri kuantitatif, pemilihan indikator warna, dan titik stoikiometri.</p>
          </div>
          <div class="pt-6">
            <a href="{$prefix}simulasi/index.html" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-teal-400 text-white font-bold text-xs text-center block shadow-lg">Buka Modul &rarr;</a>
          </div>
        </div>

        <div class="p-6 rounded-3xl border border-indigo-500/20 bg-[#0e0e24] flex flex-col justify-between hover:border-teal-400/50 transition-all">
          <div class="space-y-3">
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold text-teal-300 bg-teal-400/10 border border-teal-400/30">Kelas XI SMA</span>
            <h3 class="text-base font-bold text-white">Larutan Penyangga (Buffer) &amp; Hidrolisis</h3>
            <p class="text-xs text-slate-400 leading-relaxed">Prinsip mempertahankan pH pada sistem biologis manusia dan aplikasi industri kimia.</p>
          </div>
          <div class="pt-6">
            <a href="{$prefix}simulasi/index.html" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-teal-400 text-white font-bold text-xs text-center block shadow-lg">Buka Modul &rarr;</a>
          </div>
        </div>
      </div>
    </div>

  </main>

  {$footer}
</body>
</html>
HTML;
}

file_put_contents($distDir . '/index.html', getDashboardHtml(0));
file_put_contents($distDir . '/dashboard/index.html', getDashboardHtml(1));

$footer = getFooter();

// 4. Generate dist/simulasi/index.html (Virtual Lab with pH, Periodic Table & Chemical Bonding)
$navSim = getNav('simulasi', 1);
$simPage = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simulasi & Laboratorium Virtual – ChemEdu SMA</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="../css/chemeddu.css">
</head>
<body class="bg-[#070711] text-[#f1f0ff] min-h-screen flex flex-col selection:bg-indigo-500 selection:text-white">
  {$navSim}

  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <div class="mb-2"><span class="badge badge-teal">🧪 Laboratorium Virtual</span></div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Simulasi Interaktif &amp; Partikel Kimia</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1">Eksperimen skala pH larutan, visualisasi ikatan molekul, dan penjelajahan tabel periodik.</p>
      </div>

      <div class="flex flex-wrap gap-2">
        <button onclick="showTab('ph')" id="btn-tab-ph" class="px-4 py-2 rounded-xl text-xs font-bold bg-gradient-to-r from-indigo-500 to-teal-400 text-white shadow-lg">
          🧪 Pengujian pH
        </button>
        <button onclick="showTab('ptable')" id="btn-tab-ptable" class="px-4 py-2 rounded-xl text-xs font-bold bg-white/5 hover:bg-white/10 text-slate-300">
          🌐 Tabel Periodik
        </button>
        <button onclick="showTab('ikatan')" id="btn-tab-ikatan" class="px-4 py-2 rounded-xl text-xs font-bold bg-white/5 hover:bg-white/10 text-slate-300">
          ⚛️ Ikatan Kimia
        </button>
      </div>
    </div>

    {{-- Tab 1: pH Simulator --}}
    <div id="tab-ph" class="space-y-6">
      <div class="p-8 rounded-3xl border border-indigo-500/20 bg-[#0e0e24] shadow-2xl">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
          
          <div class="md:col-span-5 flex flex-col items-center justify-center p-6 rounded-2xl bg-black/40 border border-white/5">
            <div class="relative w-44 h-56 border-4 border-t-0 border-slate-300/50 rounded-b-3xl overflow-hidden flex flex-col justify-end p-2" style="background: rgba(255,255,255,0.03);">
              <div id="sim-beaker-fluid" class="w-full h-40 rounded-b-2xl relative overflow-hidden flex items-center justify-center transition-all duration-300" style="background: #10b981;">
                <span id="sim-beaker-text" class="text-white font-bold text-xs drop-shadow">pH 7.00 • Netral</span>
              </div>
            </div>
            <div class="mt-4 text-center">
              <span id="sim-sample-name" class="font-bold text-sm text-white">Air Murni (H₂O)</span>
            </div>
          </div>

          <div class="md:col-span-7 space-y-6">
            <div class="flex items-center justify-between p-4 rounded-xl bg-white/5 border border-white/10">
              <span class="text-xs text-slate-300 font-semibold">Skala pH Larutan:</span>
              <span id="sim-ph-badge" class="font-black text-2xl text-teal-300">7.00</span>
            </div>

            <div class="space-y-2">
              <input type="range" min="0" max="14" step="0.1" value="7" class="w-full h-3.5 rounded-lg appearance-none cursor-pointer"
                     style="background: linear-gradient(to right, #ef4444, #f59e0b, #eab308, #10b981, #06b6d4, #6366f1, #8b5cf6, #d946ef);"
                     oninput="updateSimPh(this.value)">
              <div class="flex justify-between text-[10px] text-slate-400 font-mono">
                <span>0 (Asam Kuat)</span>
                <span>7 (Netral)</span>
                <span>14 (Basa Kuat)</span>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div class="p-3.5 rounded-xl bg-slate-900 border border-white/5 text-xs">
                <span class="text-slate-400">Lakmus Merah:</span>
                <div id="sim-lm" class="font-bold text-slate-200 mt-1">Tetap Merah</div>
              </div>
              <div class="p-3.5 rounded-xl bg-slate-900 border border-white/5 text-xs">
                <span class="text-slate-400">Lakmus Biru:</span>
                <div id="sim-lb" class="font-bold text-slate-200 mt-1">Tetap Biru</div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    {{-- Tab 2: Periodic Table --}}
    <div id="tab-ptable" class="hidden space-y-4">
      <div class="p-6 rounded-3xl border border-indigo-500/20 bg-[#0e0e24]">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-3 mb-4">
          <h2 class="text-base font-bold text-white">Tabel Periodik 118 Unsur Kimia</h2>
          <input type="text" id="ptable-search" placeholder="Cari unsur (mis: H, Fe, Oksigen)..." oninput="searchPtable(this.value)"
                 class="px-4 py-2 rounded-xl bg-slate-900 border border-white/10 text-xs text-white focus:outline-none focus:border-teal-400 w-full sm:w-64">
        </div>
        <div id="ptable-container" class="grid grid-cols-6 sm:grid-cols-10 md:grid-cols-18 gap-1 overflow-x-auto pb-4">
        </div>
      </div>
    </div>

    {{-- Tab 3: Chemical Bonding --}}
    <div id="tab-ikatan" class="hidden space-y-4">
      <div class="p-8 rounded-3xl border border-indigo-500/20 bg-[#0e0e24] text-center space-y-4">
        <h2 class="text-lg font-bold text-white">Visualisasi Ikatan Kovalen &amp; Ionik</h2>
        <p class="text-xs text-slate-400 max-w-md mx-auto">Model serah terima elektron (NaCl) dan pemakaian bersama elektron (H₂O).</p>
        <div class="py-6 flex justify-center">
          <canvas id="ikatan-canvas" width="400" height="200" class="rounded-2xl border border-white/10 bg-black/40"></canvas>
        </div>
      </div>
    </div>

  </main>

  {$footer}

  <script src="../js/ptable-118.js"></script>
  <script>
    function showTab(t) {
      ['tab-ph', 'tab-ptable', 'tab-ikatan'].forEach(id => document.getElementById(id).classList.add('hidden'));
      document.getElementById('tab-' + t).classList.remove('hidden');

      ['btn-tab-ph', 'btn-tab-ptable', 'btn-tab-ikatan'].forEach(id => {
        document.getElementById(id).className = 'px-4 py-2 rounded-xl text-xs font-bold bg-white/5 hover:bg-white/10 text-slate-300';
      });
      document.getElementById('btn-tab-' + t).className = 'px-4 py-2 rounded-xl text-xs font-bold bg-gradient-to-r from-indigo-500 to-teal-400 text-white shadow-lg';
    }

    function updateSimPh(val) {
      const ph = parseFloat(val);
      document.getElementById('sim-ph-badge').innerText = ph.toFixed(2);
      let col = '#10b981';
      let lm = 'Tetap Merah';
      let lb = 'Tetap Biru';
      let text = 'pH ' + ph.toFixed(2) + ' • Netral';

      if (ph < 7) {
        col = ph < 3 ? '#ef4444' : '#f59e0b';
        lb = 'Berubah Merah 🔴';
        text = 'pH ' + ph.toFixed(2) + ' • Asam';
      } else if (ph > 7) {
        col = ph > 11 ? '#8b5cf6' : '#06b6d4';
        lm = 'Berubah Biru 🔵';
        text = 'pH ' + ph.toFixed(2) + ' • Basa';
      }

      document.getElementById('sim-beaker-fluid').style.backgroundColor = col;
      document.getElementById('sim-beaker-text').innerText = text;
      document.getElementById('sim-lm').innerText = lm;
      document.getElementById('sim-lb').innerText = lb;
    }
  </script>
</body>
</html>
HTML;
file_put_contents($distDir . '/simulasi/index.html', $simPage);

// 5. Generate dist/materi/index.html
$navMat = getNav('materi', 1);
$materiPage = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Materi & Modul Kimia – ChemEdu SMA</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="../css/chemeddu.css">
</head>
<body class="bg-[#070711] text-[#f1f0ff] min-h-screen flex flex-col selection:bg-indigo-500 selection:text-white">
  {$navMat}

  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full space-y-8">
    <div class="hero-banner p-7 rounded-3xl bg-indigo-950/30 border border-indigo-500/20">
      <div class="mb-2"><span class="badge badge-indigo">📚 E-Modul Pembelajaran</span></div>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Modul &amp; Bahan Ajar Kimia SMA</h1>
      <p class="text-xs sm:text-sm text-slate-400 mt-1">Daftar materi pembelajaran terstruktur Kurikulum Merdeka Fase F lengkap dengan rangkuman dan LKPD praktikum.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="p-6 rounded-3xl border border-indigo-500/20 bg-[#0e0e24] flex flex-col justify-between hover:border-teal-400/50 transition-all">
        <div class="space-y-3">
          <span class="px-2.5 py-1 rounded-full text-[11px] font-bold text-teal-300 bg-teal-400/10 border border-teal-400/30">Kelas XI SMA</span>
          <h2 class="text-base font-bold text-white">Larutan Asam &amp; Basa</h2>
          <p class="text-xs text-slate-400 leading-relaxed">Pengertian konsep asam basa Arrhenius, Bronsted-Lowry, Lewis, ionisasi, dan perhitungan pH larutan kuat &amp; lemah.</p>
        </div>
        <div class="pt-6">
          <a href="../simulasi/index.html" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-teal-400 text-white font-bold text-xs text-center block shadow-lg">Buka Modul &amp; Lab &rarr;</a>
        </div>
      </div>

      <div class="p-6 rounded-3xl border border-indigo-500/20 bg-[#0e0e24] flex flex-col justify-between hover:border-teal-400/50 transition-all">
        <div class="space-y-3">
          <span class="px-2.5 py-1 rounded-full text-[11px] font-bold text-teal-300 bg-teal-400/10 border border-teal-400/30">Kelas XI SMA</span>
          <h2 class="text-base font-bold text-white">Titrasi Asam Basa</h2>
          <p class="text-xs text-slate-400 leading-relaxed">Prosedur standarisasi larutan analit, pemilihan indikator asam basa, serta kurva titrasi asam kuat dan basa kuat.</p>
        </div>
        <div class="pt-6">
          <a href="../simulasi/index.html" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-teal-400 text-white font-bold text-xs text-center block shadow-lg">Buka Modul &amp; Lab &rarr;</a>
        </div>
      </div>

      <div class="p-6 rounded-3xl border border-indigo-500/20 bg-[#0e0e24] flex flex-col justify-between hover:border-teal-400/50 transition-all">
        <div class="space-y-3">
          <span class="px-2.5 py-1 rounded-full text-[11px] font-bold text-teal-300 bg-teal-400/10 border border-teal-400/30">Kelas XI SMA</span>
          <h2 class="text-base font-bold text-white">Larutan Penyangga (Buffer)</h2>
          <p class="text-xs text-slate-400 leading-relaxed">Mekanisme kerja larutan penyangga asam dan basa dalam mempertahankan kestabilan pH darah serta larutan kimia.</p>
        </div>
        <div class="pt-6">
          <a href="../simulasi/index.html" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-teal-400 text-white font-bold text-xs text-center block shadow-lg">Buka Modul &amp; Lab &rarr;</a>
        </div>
      </div>
    </div>
  </main>

  {$footer}
</body>
</html>
HTML;
file_put_contents($distDir . '/materi/index.html', $materiPage);

// 6. Generate dist/quiz/index.html
$navQz = getNav('quiz', 1);
$quizPage = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kuis CBT Online – ChemEdu SMA</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="../css/chemeddu.css">
</head>
<body class="bg-[#070711] text-[#f1f0ff] min-h-screen flex flex-col selection:bg-indigo-500 selection:text-white">
  {$navQz}

  <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full space-y-8">
    <div id="quiz-intro" class="p-8 rounded-3xl border border-indigo-500/20 bg-[#0e0e24] shadow-2xl text-center space-y-4">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-indigo-500/20 text-indigo-300 flex items-center justify-center text-3xl">📝</div>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Evaluasi Kuis Asam &amp; Basa Kimia SMA</h1>
      <p class="text-xs sm:text-sm text-slate-400 max-w-xl mx-auto">
        Ujian Computer-Based Testing (CBT) formatif untuk menguji pemahaman teori asam-basa, derajat ionisasi, dan perhitungan pH.
      </p>
      <div class="pt-4 flex justify-center">
        <button onclick="startCbt()" class="px-8 py-3.5 rounded-xl font-bold text-sm text-white bg-gradient-to-r from-indigo-500 to-teal-400 shadow-xl hover:scale-105 transition-all">
          Mulai Ujian CBT &rarr;
        </button>
      </div>
    </div>

    <div id="quiz-box" class="hidden p-8 rounded-3xl border border-indigo-500/20 bg-[#0e0e24] shadow-2xl space-y-6">
      <div class="flex justify-between items-center border-b border-white/10 pb-4">
        <span class="text-xs font-bold text-teal-300" id="q-number">Soal 1 dari 5</span>
        <span class="text-xs font-mono text-amber-300 bg-amber-500/10 px-3 py-1 rounded-full border border-amber-500/30">⏱️ Waktu Aktif</span>
      </div>

      <div class="text-sm font-semibold text-white leading-relaxed" id="q-text">
        Pertanyaan...
      </div>

      <div class="space-y-3" id="q-options">
      </div>

      <div class="pt-4 border-t border-white/10 flex justify-between">
        <button onclick="prevQ()" id="btn-prev" class="px-5 py-2.5 rounded-xl bg-white/5 text-slate-300 text-xs font-semibold hover:bg-white/10">Sebelumnya</button>
        <button onclick="nextQ()" id="btn-next" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-teal-400 text-white text-xs font-bold shadow-lg">Selanjutnya &rarr;</button>
      </div>
    </div>

    <div id="quiz-score" class="hidden p-8 rounded-3xl border border-emerald-500/30 bg-[#0e0e24] shadow-2xl text-center space-y-5">
      <div class="w-16 h-16 mx-auto rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center text-3xl">🏆</div>
      <h2 class="text-xl font-bold text-white">Hasil Evaluasi Anda</h2>
      <div class="text-5xl font-black text-teal-300" id="score-val">100</div>
      <p class="text-xs text-slate-400">Selamat! Nilai Anda telah tercatat pada portofolio pembelajaran.</p>
      <div class="pt-4 flex justify-center gap-3">
        <button onclick="location.reload()" class="px-6 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold">Ulangi Kuis</button>
        <a href="../dashboard/index.html" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-teal-400 text-white text-xs font-bold">Kembali ke Dashboard</a>
      </div>
    </div>
  </main>

  {$footer}

  <script>
    const questions = [
      { q: "Menurut Arrhenius, senyawa yang melepaskan ion H⁺ di dalam air adalah...", opts: ["Asam", "Basa", "Garam", "Oksida Basa"], ans: 0 },
      { q: "Larutan dengan [H⁺] = 10⁻⁴ M memiliki nilai pH sebesar...", opts: ["4", "10", "7", "1"], ans: 0 },
      { q: "Kertas lakmus merah akan berubah menjadi warna biru pada larutan...", opts: ["NaOH (Basa)", "HCl (Asam)", "Air Murni", "CH₃COOH"], ans: 0 },
      { q: "Reaksi antara asam kuat HCl dan basa kuat NaOH menghasilkan...", opts: ["Garam NaCl dan Air", "Gas Hidrogen", "Asam Lemah", "Gas Klorin"], ans: 0 },
      { q: "Campuran CH₃COOH dan CH₃COONa membentuk larutan penyangga tipe...", opts: ["Penyangga Asam", "Penyangga Basa", "Netral", "Garam Tak Terhidrolisis"], ans: 0 }
    ];

    let current = 0;
    let answers = {};

    function startCbt() {
      document.getElementById('quiz-intro').classList.add('hidden');
      document.getElementById('quiz-box').classList.remove('hidden');
      render();
    }

    function render() {
      const q = questions[current];
      document.getElementById('q-number').innerText = 'Soal ' + (current + 1) + ' dari ' + questions.length;
      document.getElementById('q-text').innerText = q.q;

      const c = document.getElementById('q-options');
      c.innerHTML = '';

      q.opts.forEach((opt, idx) => {
        const isSel = answers[current] === idx;
        const d = document.createElement('div');
        d.className = 'p-3.5 rounded-xl border cursor-pointer text-xs font-medium transition-all ' + (isSel ? 'bg-indigo-500/20 border-teal-400 text-white shadow-md' : 'bg-white/[0.03] border-white/10 text-slate-300 hover:bg-white/[0.06]');
        d.innerText = String.fromCharCode(65 + idx) + '. ' + opt;
        d.onclick = () => { answers[current] = idx; render(); };
        c.appendChild(d);
      });

      document.getElementById('btn-prev').style.visibility = current === 0 ? 'hidden' : 'visible';
      document.getElementById('btn-next').innerText = current === questions.length - 1 ? 'Selesai & Kumpulkan' : 'Selanjutnya →';
    }

    function prevQ() {
      if (current > 0) { current--; render(); }
    }

    function nextQ() {
      if (current < questions.length - 1) {
        current++; render();
      } else {
        let correct = 0;
        questions.forEach((q, idx) => { if (answers[idx] === q.ans) correct++; });
        document.getElementById('quiz-box').classList.add('hidden');
        document.getElementById('quiz-score').classList.remove('hidden');
        document.getElementById('score-val').innerText = Math.round((correct / questions.length) * 100);
      }
    }
  </script>
</body>
</html>
HTML;
file_put_contents($distDir . '/quiz/index.html', $quizPage);

echo "🎉 Build Netlify selesai! Folder dist/ dan netlify.toml siap digunakan 100% di Netlify.\n";
