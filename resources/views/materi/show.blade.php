@extends('layouts.app')
@section('page-title', $materi->judul . ' — Modul Kimia')

@section('content')
<div class="space-y-6">

  {{-- Top Navigation & Actions --}}
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div class="flex items-center gap-2 text-sm" style="color:#6b698a;">
      <a href="{{ route('materi.index') }}" class="hover:text-indigo-400 transition-colors flex items-center gap-1">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        Semua Materi
      </a>
      <span>/</span>
      <span class="badge {{ $materi->kelas_badge_class }}">{{ $materi->kelas_display }}</span>
      <span>/</span>
      <span class="truncate max-w-[200px] sm:max-w-xs" style="color:#a5a3c4;">{{ $materi->judul }}</span>
    </div>

    @if(auth()->check() && auth()->user()->isGuru())
      <div class="flex items-center gap-2">
        @if(!$materi->is_published)
          <span class="badge badge-amber text-xs">⚠️ Status: Draft (Belum Dipublish)</span>
        @endif
        <a href="{{ route('guru.materi.edit', $materi) }}" class="btn-primary text-xs px-3.5 py-1.5 flex items-center gap-1.5">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          Edit Materi Ini
        </a>
      </div>
    @endif
  </div>

  {{-- Hero Header Banner --}}
  <div class="hero-banner p-7 sm:p-8 relative overflow-hidden">
    <div class="hero-orb" style="width:220px;height:220px;right:-30px;top:-30px;"></div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center gap-6">
      <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl flex items-center justify-center text-3xl sm:text-4xl flex-shrink-0 shadow-lg"
           style="background: linear-gradient(135deg, rgba(99,102,241,0.3), rgba(45,212,191,0.3)); border:1px solid rgba(120,120,255,0.3);">
        {{ $materi->icon ?? '📖' }}
      </div>
      <div class="flex-1">
        <div class="flex flex-wrap items-center gap-2 mb-2">
          <span class="badge {{ $materi->kelas_badge_class }}">{{ $materi->kelas_display }}</span>
          @php $videoList = $materi->video_list; @endphp
          @if(!empty($videoList))
            <span class="badge badge-teal">🎬 {{ count($videoList) }} Video Pembelajaran</span>
          @endif
          @if($materi->pdf_file)
            <span class="badge badge-indigo">📄 Buku Digital (PDF)</span>
          @endif
          @if($materi->simulasi_key)
            <span class="badge badge-teal">⚡ Lab Virtual</span>
          @endif
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white mb-2">{{ $materi->judul }}</h1>
        @if($materi->deskripsi)
          <p class="text-sm leading-relaxed max-w-3xl" style="color:rgba(165,163,196,0.9);">{{ $materi->deskripsi }}</p>
        @endif
        <div class="mt-3 text-xs text-slate-400 flex items-center gap-2">
          <span>👨‍🏫 Pengampu: <strong class="text-slate-200">{{ $materi->guru ? $materi->guru->nama : 'Guru Kimia ChemEdu' }}</strong></span>
          <span>•</span>
          <span>Diperbarui: {{ $materi->updated_at->translatedFormat('d F Y') }}</span>
        </div>
      </div>
    </div>
  </div>

  @php
    // Determine default active tab
    $hasVideos = !empty($videoList);
    $hasPdf = !empty($materi->pdf_file);
    if ($hasVideos) {
      $defaultTab = 'tab-video';
    } elseif ($hasPdf) {
      $defaultTab = 'tab-book';
    } else {
      $defaultTab = 'tab-sections';
    }
  @endphp

  {{-- View Mode Selector Tabs --}}
  <div class="flex flex-wrap items-center gap-2 p-2 rounded-2xl" style="background:rgba(20,20,50,0.5); border:1px solid rgba(120,120,255,0.15);">
    
    @if($hasVideos)
      <button type="button" onclick="switchTab('tab-video')" id="btn-tab-video"
              class="tab-btn px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $defaultTab === 'tab-video' ? 'active-tab' : '' }}"
              style="{{ $defaultTab === 'tab-video' ? 'background:rgba(99,102,241,0.25); border:1px solid rgba(99,102,241,0.4); color:#c7d2fe;' : 'background:transparent; border:1px solid transparent; color:#a5a3c4;' }}">
        <span>🎬</span>
        <span>Video Pembelajaran Interaktif ({{ count($videoList) }})</span>
      </button>
    @endif

    <button type="button" onclick="switchTab('tab-book')" id="btn-tab-book"
            class="tab-btn px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $defaultTab === 'tab-book' ? 'active-tab' : '' }}"
            style="{{ $defaultTab === 'tab-book' ? 'background:rgba(99,102,241,0.25); border:1px solid rgba(99,102,241,0.4); color:#c7d2fe;' : 'background:transparent; border:1px solid transparent; color:#a5a3c4;' }}">
      <span>📖</span>
      <span>Buku Digital Interaktif (PDF)</span>
      @if($hasPdf)
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
      @endif
    </button>

    <button type="button" onclick="switchTab('tab-sections')" id="btn-tab-sections"
            class="tab-btn px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $defaultTab === 'tab-sections' ? 'active-tab' : '' }}"
            style="{{ $defaultTab === 'tab-sections' ? 'background:rgba(99,102,241,0.25); border:1px solid rgba(99,102,241,0.4); color:#c7d2fe;' : 'background:transparent; border:1px solid transparent; color:#a5a3c4;' }}">
      <span>📑</span>
      <span>Rangkuman & Poin Bab</span>
    </button>

    @if($materi->simulasi_key)
      <a href="{{ route('simulasi.index') }}"
         class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 ml-auto"
         style="background:rgba(45,212,191,0.12); border:1px solid rgba(45,212,191,0.3); color:#5eead4;">
        <span>⚡</span>
        <span>Buka Laboratorium Virtual</span>
      </a>
    @endif
  </div>

  {{-- ══════════════════════════════════════════════════════════ --}}
  {{-- TAB 1: MULTI-VIDEO PEMBELAJARAN INTERAKTIF --}}
  {{-- ══════════════════════════════════════════════════════════ --}}
  @if($hasVideos)
    <div id="tab-video" class="tab-content space-y-6 {{ $defaultTab === 'tab-video' ? '' : 'hidden' }}">
      <div class="pro-card p-6 sm:p-7 space-y-6">
        
        {{-- Video Top Bar --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-indigo-500/15">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-rose-500/20 text-rose-400 text-xl flex-shrink-0">
              🎬
            </div>
            <div>
              <h3 class="font-bold text-base text-white flex items-center gap-2">
                Video Pembelajaran Interaktif Pilihan
                <span class="badge badge-teal text-[10px]">{{ count($videoList) }} Video Tersedia</span>
              </h3>
              <p class="text-xs text-slate-400">Pilih video dari playlist di bawah untuk menonton materi konsep dan pembahasan soal</p>
            </div>
          </div>
          <span class="badge badge-indigo text-xs self-start sm:self-auto">
            👨‍🏫 {{ $materi->guru ? $materi->guru->nama : 'Guru Kimia' }}
          </span>
        </div>

        {{-- Cinema Player Area --}}
        <div class="grid lg:grid-cols-3 gap-6">
          {{-- Main Video Player Frame (2 cols) --}}
          <div class="lg:col-span-2 space-y-3">
            <div class="relative w-full rounded-2xl overflow-hidden shadow-2xl bg-black border border-indigo-500/20" style="padding-bottom:56.25%;">
              <iframe id="main-video-iframe"
                      src="{{ $videoList[0]['embed_url'] }}"
                      frameborder="0"
                      allowfullscreen
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                      class="absolute inset-0 w-full h-full"></iframe>
            </div>

            {{-- Currently Playing Label & Quick Controls --}}
            <div class="p-4 rounded-xl flex items-center justify-between"
                 style="background:rgba(20,20,50,0.5); border:1px solid rgba(120,120,255,0.15);">
              <div class="flex items-center gap-3 overflow-hidden">
                <span class="w-2.5 h-2.5 rounded-full bg-teal-400 animate-pulse flex-shrink-0"></span>
                <div class="truncate">
                  <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Sedang Diputar:</div>
                  <div id="playing-video-title" class="text-xs font-bold text-white truncate">{{ $videoList[0]['judul'] }}</div>
                </div>
              </div>
              <div class="flex items-center gap-2 flex-shrink-0">
                <button type="button" onclick="navigateVideo(-1)" id="btn-prev-video"
                        class="btn-ghost text-xs px-2.5 py-1.5 flex items-center gap-1" title="Video Sebelumnya">
                  ⏮️ Prev
                </button>
                <button type="button" onclick="navigateVideo(1)" id="btn-next-video"
                        class="btn-primary text-xs px-3 py-1.5 flex items-center gap-1" title="Video Selanjutnya">
                  Next ⏭️
                </button>
              </div>
            </div>
          </div>

          {{-- Playlist Selector (1 col) --}}
          <div class="space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-indigo-500/10">
              <h4 class="text-xs font-bold text-indigo-300 uppercase tracking-wider flex items-center gap-1.5">
                <span>📑</span> Playlist Materi ({{ count($videoList) }})
              </h4>
              <span class="text-[10px] text-slate-400">Klik untuk memutar</span>
            </div>

            <div class="space-y-2.5 max-h-[420px] overflow-y-auto pr-1">
              @foreach($videoList as $idx => $v)
                <div onclick="selectVideo({{ $idx }})"
                     id="playlist-item-{{ $idx }}"
                     class="playlist-item p-3 rounded-xl transition-all cursor-pointer flex gap-3 items-center {{ $idx === 0 ? 'active-video-item' : '' }}"
                     style="{{ $idx === 0 ? 'background:rgba(99,102,241,0.25); border:1px solid rgba(99,102,241,0.4);' : 'background:rgba(20,20,50,0.35); border:1px solid rgba(120,120,255,0.1);' }}">
                  
                  {{-- Thumbnail / Number Badge --}}
                  <div class="relative w-16 h-11 rounded-lg overflow-hidden flex-shrink-0 bg-black/40 flex items-center justify-center border border-indigo-500/20">
                    <img src="{{ $v['thumbnail'] }}" alt="thumb" class="w-full h-full object-cover opacity-75">
                    <div class="absolute inset-0 flex items-center justify-center bg-black/30 text-white text-xs font-bold">
                      ▶
                    </div>
                  </div>

                  {{-- Video Info --}}
                  <div class="flex-1 min-w-0">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-teal-400 flex items-center gap-1">
                      <span>Video #{{ $idx + 1 }}</span>
                      @if($idx === 0)
                        <span class="text-[9px] px-1.5 py-0.2 rounded bg-teal-500/20 text-teal-300">Utama</span>
                      @endif
                    </div>
                    <div class="text-xs font-semibold text-slate-200 truncate mt-0.5" title="{{ $v['judul'] }}">
                      {{ $v['judul'] }}
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        {{-- Video Guide & Study Notes --}}
        <div class="grid md:grid-cols-2 gap-4 pt-2">
          <div class="p-4 rounded-xl space-y-2" style="background:rgba(99,102,241,0.06); border:1px solid rgba(120,120,255,0.15);">
            <h4 class="text-xs font-bold text-indigo-300 uppercase tracking-wider flex items-center gap-1.5">
              <span>💡</span> Tips Belajar Lewat Video:
            </h4>
            <p class="text-xs text-slate-300 leading-relaxed">
              Anda dapat berpindah antar video konsep maupun pembahasan soal menggunakan playlist di samping. Catat istilah penting atau buka tab <strong>Buku Digital Interaktif (PDF)</strong> untuk membaca berkas modul materi.
            </p>
          </div>

          <div class="p-4 rounded-xl space-y-2" style="background:rgba(45,212,191,0.06); border:1px solid rgba(45,212,191,0.2);">
            <h4 class="text-xs font-bold text-teal-300 uppercase tracking-wider flex items-center gap-1.5">
              <span>🧪</span> Langkah Uji Pemahaman:
            </h4>
            <p class="text-xs text-slate-300 leading-relaxed">
              Setelah selesai menonton materi video, ujilah pemahaman Anda di <strong>Quiz Interaktif</strong> atau eksplorasi reaksi kimia di <strong>Laboratorium Virtual</strong>.
            </p>
          </div>
        </div>

      </div>
    </div>
  @endif

  {{-- ══════════════════════════════════════════════════════════ --}}
  {{-- TAB 2: BUKU DIGITAL INTERAKTIF (FILE PDF ASLI GURU)     --}}
  {{-- ══════════════════════════════════════════════════════════ --}}
  <div id="tab-book" class="tab-content space-y-4 {{ $defaultTab === 'tab-book' ? '' : 'hidden' }}">
    <div class="pro-card p-4 sm:p-7 space-y-5" id="pdf-book-wrapper">
      
      {{-- Book Top Bar Controls --}}
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-indigo-500/15">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-indigo-500/20 text-indigo-300 text-xl flex-shrink-0">
            📖
          </div>
          <div>
            <h3 class="font-bold text-sm sm:text-base text-white flex items-center gap-2">
              Buku Digital Interaktif
              @if($materi->pdf_file)
                <span class="badge badge-indigo text-[10px]">Dokumen PDF Siap Baca</span>
              @else
                <span class="badge badge-amber text-[10px]">Belum Ada Berkas PDF</span>
              @endif
            </h3>
            <p class="text-xs text-slate-400">
              @if($materi->pdf_file)
                Berkas PDF materi resmi yang diunggah oleh guru pengampu mata pelajaran
              @else
                Guru belum mengunggah file PDF buku digital untuk materi ini
              @endif
            </p>
          </div>
        </div>

        {{-- Action Buttons --}}
        @if($materi->pdf_file)
          <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ $materi->pdf_url }}" target="_blank"
               class="btn-ghost text-xs px-3.5 py-2 flex items-center gap-1.5" title="Buka PDF di tab peramban baru">
              <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
              <span>Buka di Tab Baru ↗</span>
            </a>

            <a href="{{ $materi->pdf_url }}" download
               class="btn-ghost text-xs px-3.5 py-2 flex items-center gap-1.5">
              <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
              <span>Unduh PDF</span>
            </a>

            <button type="button" onclick="togglePdfFullscreen()"
                    class="btn-primary text-xs px-3.5 py-2 flex items-center gap-1.5">
              <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/></svg>
              <span>Layar Penuh</span>
            </button>
          </div>
        @endif
      </div>

      {{-- PDF READER VIEWER --}}
      @if($materi->pdf_file)
        <div class="space-y-3">
          <div class="relative w-full rounded-2xl overflow-hidden shadow-2xl border border-indigo-500/20"
               style="height: 800px; background: #0e1126;">
            <iframe id="pdf-viewer-frame"
                    src="{{ $materi->pdf_url }}#toolbar=1&navpanes=1&scrollbar=1&view=FitH"
                    type="application/pdf"
                    class="w-full h-full border-0">
            </iframe>
          </div>
          <div class="flex items-center justify-between text-xs text-slate-400 px-1">
            <span class="flex items-center gap-1.5">
              <span class="w-2 h-2 rounded-full bg-teal-400"></span>
              <span>Dokumen: <strong class="text-slate-200">{{ basename($materi->pdf_file) }}</strong></span>
            </span>
            <span>Gunakan toolbar PDF untuk navigasi halaman, zoom, dan pencarian kata.</span>
          </div>
        </div>
      @else
        {{-- EMPTY STATE: NO PDF FILE UPLOADED --}}
        <div class="p-10 sm:p-14 text-center rounded-2xl space-y-4"
             style="background:rgba(20,20,50,0.3); border:1px dashed rgba(120,120,255,0.2);">
          <div class="w-16 h-16 rounded-2xl mx-auto flex items-center justify-center text-3xl bg-indigo-500/10 text-indigo-300 border border-indigo-500/20">
            📄
          </div>
          <div class="space-y-1 max-w-md mx-auto">
            <h4 class="text-base font-bold text-white">Belum Ada Berkas PDF Buku Digital</h4>
            <p class="text-xs text-slate-400 leading-relaxed">
              Guru pengampu belum mengunggah file PDF untuk materi <strong>{{ $materi->judul }}</strong>. Anda dapat mempelajari materi ini lewat tab <strong>Rangkuman & Poin Bab</strong> atau <strong>Video Pembelajaran</strong>.
            </p>
          </div>

          @if(auth()->check() && auth()->user()->isGuru())
            <div class="pt-2">
              <a href="{{ route('guru.materi.edit', $materi) }}" class="btn-primary text-xs px-4 py-2 inline-flex items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                Unggah Berkas PDF Sekarang
              </a>
            </div>
          @endif
        </div>
      @endif

    </div>
  </div>

  {{-- ══════════════════════════════════════════════════════════ --}}
  {{-- TAB 3: RANGKUMAN & POIN BAB                               --}}
  {{-- ══════════════════════════════════════════════════════════ --}}
  <div id="tab-sections" class="tab-content space-y-6 {{ $defaultTab === 'tab-sections' ? '' : 'hidden' }}">
    
    {{-- Sub-Topik Overview Pills --}}
    @if(!empty($materi->sub) && is_array($materi->sub))
      <div class="pro-card p-5">
        <h3 class="text-xs font-bold uppercase tracking-wider mb-3 flex items-center gap-2" style="color:#a5a3c4;">
          <span class="w-2 h-2 rounded-full bg-teal-400 inline-block"></span>
          Topik yang Dipelajari Dalam Modul Ini:
        </h3>
        <div class="flex flex-wrap gap-2">
          @foreach($materi->sub as $subItem)
            <span class="px-3 py-1.5 rounded-xl text-xs font-medium flex items-center gap-1.5"
                  style="background:rgba(99,102,241,0.08); border:1px solid rgba(120,120,255,0.15); color:#c7d2fe;">
              📌 {{ $subItem }}
            </span>
          @endforeach
        </div>
      </div>
    @endif

    {{-- Konten Pembahasan Sections --}}
    @if(!empty($materi->sections) && is_array($materi->sections))
      <div class="space-y-6">
        @foreach($materi->sections as $index => $sec)
          <div class="pro-card p-6 sm:p-7 space-y-4">
            <div class="flex items-center gap-3 pb-3" style="border-bottom:1px solid rgba(120,120,255,0.1);">
              <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl flex-shrink-0"
                   style="background:rgba(99,102,241,0.15); border:1px solid rgba(99,102,241,0.25);">
                {{ $sec['icon'] ?? '📖' }}
              </div>
              <h3 class="text-lg font-bold text-white">{{ $sec['judul'] }}</h3>
            </div>

            <div class="prose max-w-none text-sm leading-relaxed" style="color:#cbd5e1;">
              {!! \App\Models\Materi::formatSectionContent($sec['isi']) !!}
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="pro-card p-10 text-center">
        <p class="text-sm font-semibold" style="color:#a5a3c4;">
          Konten ringkasan materi sedang dilengkapi oleh guru.
        </p>
      </div>
    @endif

  </div>

  {{-- Interactive Media Feature Widget --}}
  @if($materi->simulasi_key)
    <div class="pro-card p-6 space-y-4">
      <div class="flex items-center justify-between">
        <h3 class="text-base font-bold flex items-center gap-2" style="color:#f1f0ff;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:#2dd4bf;"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
          Media Simulasi Interaktif Terintegrasi
        </h3>
        <a href="{{ route('simulasi.index') }}" class="btn-ghost text-xs px-3 py-1">
          Buka Lab Lengkap →
        </a>
      </div>

      <div class="p-6 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-4"
           style="background:linear-gradient(135deg, rgba(99,102,241,0.12), rgba(45,212,191,0.08)); border:1px solid rgba(99,102,241,0.25);">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0"
               style="background:rgba(45,212,191,0.15); border:1px solid rgba(45,212,191,0.3);">
            ⚡
          </div>
          <div>
            <h4 class="font-bold text-sm" style="color:#f1f0ff;">Uji Konsep Lewat Simulasi Langsung</h4>
            <p class="text-xs mt-0.5" style="color:#a5a3c4;">
              Eksplorasi modul <strong>{{ $materi->judul }}</strong> menggunakan simulator virtual interaktif ChemEdu.
            </p>
          </div>
        </div>
        <a href="{{ route('simulasi.index') }}" class="btn-primary flex-shrink-0 text-xs px-4 py-2.5">
          🚀 Buka Laboratorium Simulasi
        </a>
      </div>
    </div>
  @endif

  {{-- Bottom Navigation --}}
  <div class="pro-card p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <a href="{{ route('materi.index') }}" class="btn-ghost flex items-center gap-2">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Kembali ke Daftar Materi
    </a>
    <a href="{{ route('quiz.index') }}" class="btn-primary flex items-center gap-2">
      Uji Pemahaman di Quiz Interaktif
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
    </a>
  </div>

</div>

@push('styles')
<style>
/* Video Playlist Item Active */
.active-video-item {
  box-shadow: 0 0 15px rgba(99,102,241,0.3);
}
</style>
@endpush

@push('scripts')
<script>
// ── Video Playlist Data & Selector ──
const videoData = @json($videoList ?? []);
let currentVideoIndex = 0;

function selectVideo(index) {
  if (!videoData || !videoData[index]) return;
  currentVideoIndex = index;
  const vid = videoData[index];

  const iframe = document.getElementById('main-video-iframe');
  const titleEl = document.getElementById('playing-video-title');

  if (iframe) iframe.src = vid.embed_url;
  if (titleEl) titleEl.innerText = vid.judul;

  // Highlight active playlist item
  document.querySelectorAll('.playlist-item').forEach((el, idx) => {
    if (idx === index) {
      el.style.background = 'rgba(99,102,241,0.25)';
      el.style.borderColor = 'rgba(99,102,241,0.4)';
      el.classList.add('active-video-item');
    } else {
      el.style.background = 'rgba(20,20,50,0.35)';
      el.style.borderColor = 'rgba(120,120,255,0.1)';
      el.classList.remove('active-video-item');
    }
  });
}

function navigateVideo(direction) {
  if (!videoData || videoData.length === 0) return;
  let newIdx = currentVideoIndex + direction;
  if (newIdx < 0) newIdx = videoData.length - 1;
  if (newIdx >= videoData.length) newIdx = 0;
  selectVideo(newIdx);
}

// ── Tab Switching ──
function switchTab(tabId) {
  document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.style.background = 'transparent';
    btn.style.borderColor = 'transparent';
    btn.style.color = '#a5a3c4';
  });

  const targetTab = document.getElementById(tabId);
  const targetBtn = document.getElementById('btn-' + tabId);

  if (targetTab) targetTab.classList.remove('hidden');
  if (targetBtn) {
    targetBtn.style.background = 'rgba(99,102,241,0.25)';
    targetBtn.style.borderColor = 'rgba(99,102,241,0.4)';
    targetBtn.style.color = '#c7d2fe';
  }
}

// ── PDF Fullscreen Toggle ──
function togglePdfFullscreen() {
  const container = document.getElementById('pdf-book-wrapper');
  if (!container) return;

  if (!document.fullscreenElement) {
    container.requestFullscreen().catch(err => {
      alert(`Gagal mengaktifkan mode layar penuh: ${err.message}`);
    });
  } else {
    document.exitFullscreen();
  }
}
</script>
@endpush
@endsection
