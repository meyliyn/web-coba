@extends('layouts.app')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">

  {{-- ══════════════════════════════════════════
       HERO WELCOME BANNER — Animated Gradient
       ══════════════════════════════════════════ --}}
  <div class="hero-banner p-8 relative overflow-hidden" style="min-height:200px;">
    <div class="hero-orb"></div>
    <div class="hero-orb-2"></div>

    {{-- Molecule decoration --}}
    <div class="absolute right-8 top-1/2 -translate-y-1/2 pointer-events-none select-none hidden lg:block">
      <svg width="160" height="160" viewBox="0 0 160 160" fill="none" xmlns="http://www.w3.org/2000/svg" style="opacity:0.12;">
        <circle cx="80" cy="80" r="28" stroke="white" stroke-width="2"/>
        <circle cx="80" cy="16" r="12" fill="white"/>
        <circle cx="80" cy="144" r="12" fill="white"/>
        <circle cx="16" cy="80" r="12" fill="white"/>
        <circle cx="144" cy="80" r="12" fill="white"/>
        <circle cx="30" cy="30" r="8" fill="rgba(255,255,255,0.6)"/>
        <circle cx="130" cy="30" r="8" fill="rgba(255,255,255,0.6)"/>
        <circle cx="30" cy="130" r="8" fill="rgba(255,255,255,0.6)"/>
        <circle cx="130" cy="130" r="8" fill="rgba(255,255,255,0.6)"/>
        <line x1="80" y1="52" x2="80" y2="28" stroke="white" stroke-width="1.5" stroke-dasharray="3 3"/>
        <line x1="80" y1="108" x2="80" y2="132" stroke="white" stroke-width="1.5" stroke-dasharray="3 3"/>
        <line x1="28" y1="80" x2="52" y2="80" stroke="white" stroke-width="1.5" stroke-dasharray="3 3"/>
        <line x1="108" y1="80" x2="132" y2="80" stroke="white" stroke-width="1.5" stroke-dasharray="3 3"/>
        <line x1="57" y1="57" x2="38" y2="38" stroke="white" stroke-width="1.5" stroke-dasharray="3 3"/>
        <line x1="103" y1="57" x2="122" y2="38" stroke="white" stroke-width="1.5" stroke-dasharray="3 3"/>
        <line x1="57" y1="103" x2="38" y2="122" stroke="white" stroke-width="1.5" stroke-dasharray="3 3"/>
        <line x1="103" y1="103" x2="122" y2="122" stroke="white" stroke-width="1.5" stroke-dasharray="3 3"/>
      </svg>
    </div>

    <div class="relative z-10">
      {{-- Role badge --}}
      <div class="mb-4">
        <span class="badge {{ auth()->user()->isGuru() ? 'badge-amber' : 'badge-teal' }}">
          <span class="w-1.5 h-1.5 rounded-full {{ auth()->user()->isGuru() ? 'bg-amber-400' : 'bg-teal-400' }}"></span>
          {{ auth()->user()->isGuru() ? '👨‍🏫 Guru Kimia' : '🎓 Siswa' }}
        </span>
      </div>

      {{-- Greeting --}}
      <h2 class="text-3xl lg:text-4xl font-extrabold tracking-tight text-white leading-tight">
        Selamat Datang,<br>
        <span style="background: linear-gradient(135deg, #a5b4fc, #2dd4bf); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
          {{ auth()->user()->nama ?? auth()->user()->name }}!
        </span>
      </h2>
      <p class="text-sm font-medium mt-2" style="color: rgba(165,163,196,0.85);">
        Platform Kimia Asam Basa Interaktif &mdash; Kelompok 8 · Universitas Malang
      </p>

      {{-- CTA Buttons --}}
      <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('materi.index') }}" class="btn-primary">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
          Mulai Belajar
        </a>
        <a href="{{ route('simulasi.index') }}" class="btn-ghost">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
          Buka Simulasi
        </a>
        <a href="{{ route('quiz.index') }}" class="btn-ghost">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
          Mulai Quiz
        </a>
      </div>
    </div>
  </div>

  {{-- ══════════════════════════════════════════
       STATS — Bento Grid Cards
       ══════════════════════════════════════════ --}}
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

    <div class="pro-card p-6 text-center group" style="animation-delay:0.05s">
      <div class="icon-box icon-teal mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/></svg>
      </div>
      <div class="text-3xl font-black tracking-tighter stat-number" style="color:#2dd4bf;">{{ number_format($stats['rata_rata'], 0) }}</div>
      <div class="text-xs font-semibold uppercase tracking-widest mt-1" style="color:#6b698a;">Rata-rata Nilai</div>
    </div>

    <div class="pro-card p-6 text-center group" style="animation-delay:0.10s">
      <div class="icon-box icon-emerald mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
      </div>
      <div class="text-3xl font-black tracking-tighter stat-number" style="color:#34d399;">{{ $stats['tertinggi'] }}</div>
      <div class="text-xs font-semibold uppercase tracking-widest mt-1" style="color:#6b698a;">Nilai Tertinggi</div>
    </div>

    <div class="pro-card p-6 text-center group" style="animation-delay:0.15s">
      <div class="icon-box icon-indigo mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
      </div>
      <div class="text-3xl font-black tracking-tighter stat-number" style="color:#818cf8;">{{ $stats['total_quiz'] }}</div>
      <div class="text-xs font-semibold uppercase tracking-widest mt-1" style="color:#6b698a;">Quiz Dikerjakan</div>
    </div>

    <div class="pro-card p-6 text-center group" style="animation-delay:0.20s">
      <div class="icon-box icon-violet mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
      </div>
      <div class="text-3xl font-black tracking-tighter stat-number" style="color:#a78bfa;">6</div>
      <div class="text-xs font-semibold uppercase tracking-widest mt-1" style="color:#6b698a;">Topik Materi</div>
    </div>

  </div>

  {{-- ══════════════════════════════════════════
       MAIN GRID — 2 Columns
       ══════════════════════════════════════════ --}}
  <div class="grid md:grid-cols-2 gap-6">

    {{-- Nilai Terakhir --}}
    <div class="pro-card p-6 flex flex-col" style="animation-delay:0.08s">
      <div class="flex items-center justify-between mb-5">
        <h3 class="font-bold text-sm uppercase tracking-wider flex items-center gap-2" style="color:#a5a3c4;">
          <div class="icon-box icon-indigo" style="width:32px;height:32px;border-radius:8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/></svg>
          </div>
          Nilai Quiz Terakhir
        </h3>
        <span class="badge badge-indigo">Terbaru</span>
      </div>

      @if($nilaiTerakhir)
        <div class="text-center py-4 flex-1 flex flex-col justify-center">
          {{-- Big Score --}}
          <div class="relative inline-block mx-auto mb-4">
            <div class="w-28 h-28 rounded-full mx-auto flex items-center justify-center relative"
                 style="background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(45,212,191,0.15)); border: 2px solid rgba(99,102,241,0.25);">
              <div class="text-5xl font-black tracking-tighter" style="color:{{ $nilaiTerakhir->skor >= 80 ? '#2dd4bf' : ($nilaiTerakhir->skor >= 60 ? '#fbbf24' : '#f87171') }};">
                {{ $nilaiTerakhir->skor }}
              </div>
            </div>
          </div>

          <div class="text-base font-bold mb-1" style="color:#a5a3c4;">
            Grade: <span style="color:{{ $nilaiTerakhir->skor >= 70 ? '#2dd4bf' : '#fbbf24' }};">{{ $nilaiTerakhir->grade }}</span>
          </div>
          <div class="text-sm mb-4" style="color:#6b698a;">
            {{ $nilaiTerakhir->benar }} / {{ $nilaiTerakhir->total_soal }} jawaban benar
            <span class="mx-2" style="color:#3d3d55;">·</span>
            {{ $nilaiTerakhir->created_at->diffForHumans() }}
          </div>

          {{-- Progress bar --}}
          <div class="progress-track mx-4">
            <div class="progress-fill" style="width:{{ $nilaiTerakhir->skor }}%"></div>
          </div>
        </div>

        <a href="{{ route('quiz.index') }}" class="btn-teal w-full justify-center mt-4">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.68"/></svg>
          Coba Lagi
        </a>

      @else
        <div class="text-center py-10 flex-1 flex flex-col justify-center items-center">
          <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-4 mx-auto"
               style="background: rgba(99,102,241,0.1); border: 1px solid rgba(99,102,241,0.2);">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color:#6366f1;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          </div>
          <p class="font-semibold text-sm mb-1" style="color:#a5a3c4;">Belum ada quiz dikerjakan</p>
          <p class="text-xs mb-5" style="color:#6b698a;">Mulai quiz untuk melihat perkembangan belajarmu</p>
          <a href="{{ route('quiz.index') }}" class="btn-primary">Mulai Quiz Sekarang</a>
        </div>
      @endif
    </div>

    {{-- Quick Navigation --}}
    <div class="pro-card p-6" style="animation-delay:0.12s">
      <div class="flex items-center justify-between mb-5">
        <h3 class="font-bold text-sm uppercase tracking-wider flex items-center gap-2" style="color:#a5a3c4;">
          <div class="icon-box icon-teal" style="width:32px;height:32px;border-radius:8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
          </div>
          Menu Cepat
        </h3>
        <span class="badge badge-teal">{{ auth()->user()->isGuru() ? '3 akses guru' : '3 fitur' }}</span>
      </div>

      <div class="space-y-2">
        @php
          $menus = [
            [
              'route'  => 'materi.index',
              'icon_class' => 'icon-indigo',
              'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>',
              'title'  => 'Materi Asam Basa',
              'desc'   => '6 topik lengkap dengan penjelasan',
              'badge'  => '6 Topik',
              'badge_class' => 'badge-indigo'
            ],
            [
              'route'  => 'simulasi.index',
              'icon_class' => 'icon-teal',
              'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>',
              'title'  => 'Simulasi pH',
              'desc'   => '21 zat kimia + animasi partikel',
              'badge'  => '21 Zat',
              'badge_class' => 'badge-teal'
            ],
            [
              'route'  => 'quiz.index',
              'icon_class' => 'icon-amber',
              'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
              'title'  => 'Quiz Sumatif',
              'desc'   => '10 soal + koreksi otomatis',
              'badge'  => '10 Soal',
              'badge_class' => 'badge-amber'
            ],
          ];
        @endphp

        @foreach($menus as $m)
          <a href="{{ route($m['route']) }}"
             class="flex items-center gap-4 p-3 rounded-xl transition-all duration-200 group border border-transparent"
             style="hover:background:var(--glass-hover);"
             onmouseenter="this.style.background='rgba(30,30,65,0.8)'; this.style.borderColor='rgba(120,120,255,0.2)';"
             onmouseleave="this.style.background='transparent'; this.style.borderColor='transparent';">
            <div class="icon-box {{ $m['icon_class'] }} group-hover:scale-105 transition-transform">
              {!! $m['icon'] !!}
            </div>
            <div class="flex-1 min-w-0">
              <div class="font-semibold text-sm" style="color:#f1f0ff;">{{ $m['title'] }}</div>
              <div class="text-xs mt-0.5 truncate" style="color:#6b698a;">{{ $m['desc'] }}</div>
            </div>
            <div class="flex items-center gap-2">
              <span class="badge {{ $m['badge_class'] }} hidden sm:inline-flex">{{ $m['badge'] }}</span>
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color:#3d3d55;" class="group-hover:translate-x-0.5 group-hover:text-indigo-400 transition-all"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
          </a>
        @endforeach

        @if(auth()->user()->isGuru())
          <div class="border-t mt-2 pt-2" style="border-color:rgba(120,120,255,0.1);">
            <a href="{{ route('nilai.index') }}"
               class="flex items-center gap-4 p-3 rounded-xl transition-all duration-200 group border border-transparent"
               onmouseenter="this.style.background='rgba(30,30,65,0.8)'; this.style.borderColor='rgba(120,120,255,0.2)';"
               onmouseleave="this.style.background='transparent'; this.style.borderColor='transparent';">
              <div class="icon-box icon-violet group-hover:scale-105 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20v-6M6 20V10M18 20V4"/></svg>
              </div>
              <div class="flex-1 min-w-0">
                <div class="font-semibold text-sm" style="color:#f1f0ff;">Rekap Nilai Siswa</div>
                <div class="text-xs mt-0.5" style="color:#6b698a;">Pantau perkembangan semua murid</div>
              </div>
              <div class="flex items-center gap-2">
                <span class="badge badge-violet hidden sm:inline-flex">Guru</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color:#3d3d55;" class="group-hover:translate-x-0.5 transition-all"><polyline points="9 18 15 12 9 6"/></svg>
              </div>
            </a>
          </div>
        @endif
      </div>
    </div>

  </div>

</div>
@endsection
